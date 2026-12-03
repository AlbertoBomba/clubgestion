<?php

namespace App\Livewire\Coaches;

use App\Models\CoachProfile;
use App\Models\Season;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?int $coachId = null;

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

    public string $user_id = '';

    public bool $active = true;

    public array $team_ids = [];

    public $photo;

    public $signature;

    public array $documents = [];

    public string $documentType = '';

    public string $documentLabel = '';

    public $document;

    public function updatedDocumentType(): void
    {
        $this->reset('document', 'documentLabel');
        $this->resetValidation(['document', 'documentLabel']);
    }

    public function mount(?int $coachId = null): void
    {
        Gate::authorize('manage-coach-profiles');
        $this->coachId = $coachId;
        if ($coachId !== null) {
            $coach = $this->coach();
            foreach (['name', 'surname', 'dni', 'email', 'phone', 'address', 'town', 'province', 'zip', 'observations', 'user_id'] as $field) {
                $this->$field = (string) ($coach->$field ?? '');
            }
            $this->birth_date = $coach->birth_date?->format('Y-m-d') ?? '';
            $this->active = $coach->active;
            $season = $this->resolveSeason($coach);
            $this->team_ids = $coach->teams()->where('teams.season_id', $season?->id)
                ->whereHas('season', fn ($q) => $q->where('sports_school_id', $coach->sports_school_id))
                ->pluck('teams.id')->map(fn ($id) => (string) $id)->all();
        }
    }

    private function rulesForSeason(?int $seasonId): array
    {
        $schoolId = auth()->user()->sports_school_id;

        return [
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'dni' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'town' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'observations' => 'nullable|string|max:5000',
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('sports_school_id', $schoolId)],
            'active' => 'boolean',
            'team_ids' => 'array',
            'team_ids.*' => ['distinct', Rule::exists('teams', 'id')->where(fn ($query) => $query
                ->whereNull('deleted_at')
                ->where('season_id', $seasonId)
                ->whereIn('season_id', DB::table('seasons')->where('sports_school_id', $schoolId)->whereNull('deleted_at')->select('id')))],
            'photo' => 'nullable|image|max:2048',
            'signature' => 'nullable|image|max:2048',
            'documents' => 'array|max:10',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }

    public function save()
    {
        Gate::authorize('manage-coach-profiles');
        if ($this->document) {
            $this->addError('document', 'Pulsa «Subir Documento» antes de guardar la ficha.');

            return;
        }
        $coach = $this->coachId === null ? null : $this->coach();
        $season = $this->resolveSeason($coach);
        $data = $this->validate($this->rulesForSeason($season?->id));
        $disk = Storage::disk('coach-files');
        $uploaded = [];
        $replaced = [];

        try {
            DB::transaction(function () use (&$coach, $data, $season, &$uploaded, &$replaced) {
                $values = collect($data)->only([
                    'name', 'surname', 'dni', 'birth_date', 'email', 'phone', 'address',
                    'town', 'province', 'zip', 'observations', 'user_id', 'active',
                ])->map(fn ($value) => $value === '' ? null : $value)->all();
                $values['sports_school_id'] = auth()->user()->sports_school_id;
                $values['season_id'] = $season?->id;
                foreach (['photo', 'signature'] as $field) {
                    if ($this->$field) {
                        $path = $this->$field->store($field, 'coach-files');
                        $uploaded[] = $path;
                        if ($coach?->$field) {
                            $replaced[] = $coach->$field;
                        }
                        $values[$field] = $path;
                    }
                }
                if ($coach) {
                    $coach->update($values);
                } else {
                    $coach = CoachProfile::create($values);
                }
                $currentTeamIds = $coach->teams()
                    ->where('teams.season_id', $season?->id)
                    ->whereHas('season', fn ($query) => $query->where('sports_school_id', $values['sports_school_id']))
                    ->pluck('teams.id')->all();
                $coach->teams()->detach(array_diff($currentTeamIds, $data['team_ids']));
                $coach->teams()->syncWithoutDetaching($data['team_ids']);
                foreach ($this->documents as $document) {
                    $path = $document->store('documents', 'coach-files');
                    $uploaded[] = $path;
                    $coach->documents()->create([
                        'name' => mb_substr($document->getClientOriginalName(), 0, 255),
                        'path' => $path,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            if ($uploaded) {
                $disk->delete($uploaded);
            }
            throw $exception;
        }

        if ($replaced) {
            $disk->delete($replaced);
        }

        session()->flash('message', 'Ficha de entrenador guardada correctamente.');

        return redirect()->route('coaches.edit', $coach->id);
    }

    public function deleteDocument(int $id): void
    {
        Gate::authorize('manage-coach-profiles');
        $document = $this->coach()->documents()->findOrFail($id);
        Storage::disk('coach-files')->delete($document->path);
        $document->delete();
        session()->flash('message', 'Documento eliminado.');
    }

    public function uploadDocument(): void
    {
        Gate::authorize('manage-coach-profiles');
        $coach = $this->coach();
        $labels = [
            'dni_frontal' => 'DNI Frontal',
            'dni_trasero' => 'DNI Trasero',
            'ficha_medica' => 'Ficha Médica',
            'autorizacion' => 'Autorización',
            'otros' => 'Otros documentos',
        ];
        $this->validate([
            'documentType' => ['required', Rule::in(array_keys($labels))],
            'documentLabel' => 'required_if:documentType,otros|nullable|string|max:255',
            'document' => in_array($this->documentType, ['dni_frontal', 'dni_trasero'], true)
                ? 'required|file|mimes:jpg,jpeg,png|max:5120'
                : 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $this->document->store('documents', 'coach-files');
        if ($path === false) {
            throw new \RuntimeException('No se pudo guardar el documento del entrenador.');
        }

        try {
            $coach->documents()->create([
                'name' => mb_substr($this->document->getClientOriginalName(), 0, 255),
                'path' => $path,
                'type' => $this->documentType,
                'label' => $this->documentType === 'otros' ? $this->documentLabel : $labels[$this->documentType],
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('coach-files')->delete($path);
            throw $exception;
        }

        $this->reset('document', 'documentType', 'documentLabel');
        session()->flash('message', 'Documento subido exitosamente.');
    }

    public function deleteFile(string $kind): void
    {
        Gate::authorize('manage-coach-profiles');
        abort_unless(in_array($kind, ['photo', 'signature'], true), 404);
        $coach = $this->coach();
        if ($coach->$kind) {
            Storage::disk('coach-files')->delete($coach->$kind);
            $coach->update([$kind => null]);
        }
        session()->flash('message', 'Archivo eliminado.');
    }

    private function coach(): CoachProfile
    {
        return CoachProfile::where('sports_school_id', auth()->user()->sports_school_id)->findOrFail($this->coachId);
    }

    private function resolveSeason(?CoachProfile $coach): ?Season
    {
        $schoolId = auth()->user()->sports_school_id;
        if ($coach && $coach->season_id !== null) {
            return Season::withTrashed()->where('sports_school_id', $schoolId)->findOrFail($coach->season_id);
        }

        return Season::where('sports_school_id', $schoolId)->current()
            ->orderByDesc('created_at')->orderByDesc('id')->first();
    }

    public function render(): \Illuminate\View\View
    {
        Gate::authorize('manage-coach-profiles');
        $schoolId = auth()->user()->sports_school_id;
        $coach = $this->coachId === null ? null : $this->coach()->load('documents');
        $season = $this->resolveSeason($coach);
        $teams = Team::where('season_id', $season?->id)
            ->whereHas('season', fn ($query) => $query->where('sports_school_id', $schoolId))
            ->with('season')->orderBy('team')->get();
        $otherTeams = $coach
            ? $coach->teams()->whereNotIn('teams.id', $teams->pluck('id'))
                ->whereHas('season', fn ($query) => $query->withTrashed()->where('sports_school_id', $schoolId))
                ->with(['season' => fn ($query) => $query->withTrashed()])
                ->orderBy('team')->get()
            : collect();
        $users = User::where('sports_school_id', $schoolId)->orderBy('name')->get();

        return view('livewire.coaches.form', compact('coach', 'season', 'teams', 'otherTeams', 'users'));
    }
}
