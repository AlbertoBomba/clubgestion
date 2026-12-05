<?php

namespace App\Livewire\WebClubs;

use App\Mail\CoachRegistrationConfirmation;
use App\Models\CoachProfile;
use App\Models\Season;
use App\Models\SportsSchool;
use App\Services\SchoolMailer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class CoachRegistration extends Component
{
    use WithFileUploads;

    #[Locked]
    public int $schoolId;

    #[Locked]
    public int $seasonId;

    #[Locked]
    public int $step = 1;

    #[Locked]
    public bool $done = false;

    #[Locked]
    public string $doneMessage = '';

    public string $name = '';

    public string $surname = '';

    public string $dni = '';

    public string $birth_date = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $town = '';

    public string $province = '';

    public string $zip = '';

    public string $observations = '';

    public $docFront;

    public $docBack;

    public $photo;

    public ?string $signature = null;

    public function mount(): void
    {
        $school = currentSchool();
        abort_unless($school && $school->is_active, 404, 'Club no encontrado.');
        $this->schoolId = $school->id;
        $season = $this->openSeasons()->orderByDesc('created_at')->orderByDesc('id')->first();
        abort_unless($season, 404, 'No hay temporadas abiertas para inscripción en este club.');
        $this->seasonId = $season->id;
    }

    private function school(): SportsSchool
    {
        $school = currentSchool();
        abort_unless($school && $school->id === $this->schoolId, 404, 'Club no encontrado.');

        return SportsSchool::whereKey($this->schoolId)->where('is_active', true)->firstOrFail();
    }

    private function openSeasons(): Builder
    {
        return Season::withoutGlobalScope('sports_school')
            ->where('sports_school_id', $this->schoolId)
            ->whereDate('inscription_start_at', '<=', today())
            ->whereDate('inscription_end_at', '>=', today());
    }

    private function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => [
                'name' => 'required|string|max:255',
                'surname' => 'required|string|max:255',
                'birth_date' => 'required|date|before_or_equal:today',
                'dni' => 'required|string|max:20',
                'docFront' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'docBack' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ],
            2 => [
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:30',
                'address' => 'required|string|max:500',
                'town' => 'required|string|max:255',
                'province' => 'required|string|max:255',
                'zip' => 'required|string|max:20',
            ],
            3 => [
                'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'observations' => 'nullable|string|max:5000',
            ],
            4 => [
                'signature' => ['required', 'string', 'starts_with:data:image/png;base64,', 'max:500000'],
            ],
            default => [],
        };
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => 'nombre', 'surname' => 'apellidos', 'birth_date' => 'fecha de nacimiento',
            'dni' => 'DNI', 'docFront' => 'anverso del DNI', 'docBack' => 'reverso del DNI',
            'email' => 'email', 'phone' => 'teléfono', 'address' => 'dirección',
            'town' => 'localidad', 'province' => 'provincia', 'zip' => 'código postal',
            'photo' => 'foto selfie', 'observations' => 'observaciones', 'signature' => 'firma',
        ];
    }

    public function nextStep(): void
    {
        $this->school();
        if (! $this->done && $this->step < 4) {
            $this->validate($this->rulesForStep($this->step));
            $this->step++;
        }
    }

    public function prevStep(): void
    {
        $this->school();
        if (! $this->done && $this->step > 1) {
            $this->step--;
        }
    }

    public function submit(): void
    {
        $school = $this->school();
        if ($this->done) {
            return;
        }

        $key = 'coach-registration:'.$school->id.':'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'registration' => 'Demasiados intentos. Espera un minuto antes de volver a enviar el alta.',
            ]);
        }
        RateLimiter::hit($key, 60);

        $this->dni = Str::upper(preg_replace('/\s+/u', '', $this->dni));
        $rules = [];
        for ($step = 1; $step <= 4; $step++) {
            $rules = array_merge($rules, $this->rulesForStep($step));
        }
        $data = $this->validate($rules);
        $signature = base64_decode(substr($this->signature, strlen('data:image/png;base64,')), true);
        $image = $signature === false ? false : @getimagesizefromstring($signature);
        if (! $image || $image[2] !== IMAGETYPE_PNG || $image[0] > 4096 || $image[1] > 4096
            || $image[0] * $image[1] > 8000000) {
            throw ValidationException::withMessages(['signature' => 'La firma no es válida. Borra la firma y vuelve a firmar.']);
        }
        $decoded = @imagecreatefromstring($signature);
        if ($decoded === false) {
            throw ValidationException::withMessages(['signature' => 'La firma no es válida. Borra la firma y vuelve a firmar.']);
        }
        imagedestroy($decoded);

        $disk = Storage::disk('coach-files');
        $uploaded = [];
        try {
            [$coach, $season] = DB::transaction(function () use ($data, $signature, $disk, &$uploaded) {
                $season = $this->openSeasons()->whereKey($this->seasonId)->lockForUpdate()->first();
                if (! $season) {
                    throw ValidationException::withMessages(['registration' => 'El periodo de inscripción ha finalizado. Contacta con el club.']);
                }
                if (CoachProfile::withoutGlobalScope('sports_school')
                    ->where('sports_school_id', $this->schoolId)->where('season_id', $season->id)
                    ->whereRaw('UPPER(REPLACE(dni, \' \', \'\')) = ?', [$data['dni']])->exists()) {
                    throw ValidationException::withMessages(['dni' => 'Ya existe un alta con este DNI en la temporada. Contacta con el club.']);
                }

                $values = collect($data)->only([
                    'name', 'surname', 'dni', 'birth_date', 'email', 'phone',
                    'address', 'town', 'province', 'zip', 'observations',
                ])->all();
                $values['sports_school_id'] = $this->schoolId;
                $values['season_id'] = $season->id;
                $values['active'] = true;
                if ($this->photo) {
                    $values['photo'] = $this->photo->store('photo', 'coach-files');
                    $uploaded[] = $values['photo'];
                }
                $values['signature'] = 'signature/'.Str::uuid().'.png';
                $disk->put($values['signature'], $signature);
                $uploaded[] = $values['signature'];
                $coach = CoachProfile::create($values);

                foreach (['docFront' => ['dni_frontal', 'DNI Frontal'], 'docBack' => ['dni_trasero', 'DNI Trasero']] as $field => [$type, $label]) {
                    $path = $this->$field->store('documents', 'coach-files');
                    $uploaded[] = $path;
                    $coach->documents()->create([
                        'name' => mb_substr($this->$field->getClientOriginalName(), 0, 255),
                        'path' => $path, 'type' => $type, 'label' => $label,
                    ]);
                }

                return [$coach, $season];
            });
        } catch (\Throwable $exception) {
            if ($uploaded) {
                $disk->delete($uploaded);
            }
            throw $exception;
        }

        $this->done = true;
        $this->doneMessage = 'Tu alta de entrenador se ha registrado correctamente. Recibirás un correo de confirmación.';
        $this->reset('docFront', 'docBack', 'photo', 'signature');
        try {
            SchoolMailer::forSchool($school)->to($coach->email, $coach->full_name)
                ->send(new CoachRegistrationConfirmation($coach, $school, $season));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Error enviando confirmación del alta de entrenador.', [
                'coach_id' => $coach->id, 'exception' => $exception,
            ]);
            $this->doneMessage = 'Tu alta se ha guardado, pero no se ha podido enviar el correo de confirmación. Contacta con el club; no es necesario repetir el alta.';
        }
    }

    public function render(): \Illuminate\View\View
    {
        $school = $this->school();
        $season = Season::withoutGlobalScope('sports_school')
            ->where('sports_school_id', $school->id)->findOrFail($this->seasonId);

        return view('livewire.webclubs.coach-registration', compact('school', 'season'))
            ->layout('livewire.webclubs.layouts.app', ['title' => $school->name.' - Alta de entrenador']);
    }
}
