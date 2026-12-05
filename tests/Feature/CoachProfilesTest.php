<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureBackAccess;
use App\Http\Middleware\EnsureSchoolUser;
use App\Livewire\Coaches\Form;
use App\Livewire\Coaches\Index;
use App\Livewire\WebClubs\CoachRegistration;
use App\Mail\CoachRegistrationConfirmation;
use App\Models\CoachDocument;
use App\Models\CoachProfile;
use App\Models\Season;
use App\Models\SportsSchool;
use App\Models\Team;
use App\Models\User;
use App\Services\TenantService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class CoachProfilesTest extends TestCase
{
    private SportsSchool $school;

    private SportsSchool $otherSchool;

    private User $admin;

    private Team $team;

    private Team $otherTeam;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'coach_profile_tests',
            'database.connections.coach_profile_tests' => [
                'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true,
            ],
            'cache.default' => 'array',
            'session.driver' => 'array',
            'app.key' => 'base64:'.base64_encode(random_bytes(32)),
        ]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach ([
            '0001_01_01_000000_create_users_table.php',
            '2025_11_24_111219_add_two_factor_columns_to_users_table.php',
            '2025_11_25_112454_create_sports_schools_table.php',
            '2025_11_25_112501_add_sports_school_fields_to_users_table.php',
            '2025_11_25_114450_create_permission_tables.php',
            '2026_02_11_000001_add_domain_to_sports_schools_table.php',
            '2025_11_28_184436_create_seasons_table.php',
            '2025_11_29_205629_add_start_end_dates_to_seasons_table.php',
            '2026_07_08_084631_add_inscription_dates_to_seasons_table.php',
        ] as $migration) {
            (require database_path('migrations/'.$migration))->up();
        }
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('season_id')->constrained();
            $table->string('team');
            $table->timestamps();
            $table->softDeletes();
        });
        (require database_path('migrations/2025_12_03_185242_create_team_user_table.php'))->up();
        Schema::rename('team_user', 'teams_coaches');
        (require database_path('migrations/2026_12_03_000001_create_coach_profiles_tables.php'))->up();
        $this->withoutVite();
        Storage::fake('coach-files');
        $this->school = SportsSchool::create(['name' => 'Club A', 'slug' => 'club-a', 'is_active' => true]);
        $this->otherSchool = SportsSchool::create(['name' => 'Club B', 'slug' => 'club-b', 'is_active' => true]);
        Role::findOrCreate('school_admin', 'web');
        Role::findOrCreate('coach', 'web');
        Role::findOrCreate('student', 'web');
        $this->admin = $this->user($this->school, 'school_admin');
        $this->team = $this->team($this->school);
        $this->otherTeam = $this->team($this->otherSchool);
        (require database_path('migrations/2026_12_03_000002_add_season_id_to_coach_profiles_table.php'))->up();
        (require database_path('migrations/2026_12_03_000003_add_type_and_label_to_coach_documents_table.php'))->up();
        $this->actingAs($this->admin);
    }

    protected function tearDown(): void
    {
        DB::purge('coach_profile_tests');
        parent::tearDown();
    }

    private function user(SportsSchool $school, string $role): User
    {
        $user = User::factory()->create(['sports_school_id' => $school->id, 'role' => $role, 'is_active' => true]);
        $user->assignRole($role);

        return $user;
    }

    private function team(SportsSchool $school): Team
    {
        $season = Season::withoutGlobalScopes()->create([
            'sports_school_id' => $school->id, 'season' => '2026/27', 'from_year' => 2026, 'to_year' => 2027,
            'start_date' => now()->subMonth()->toDateString(), 'end_date' => now()->addMonth()->toDateString(),
        ]);

        return Team::create(['team' => 'Equipo', 'season_id' => $season->id]);
    }

    public function test_create_edit_files_teams_and_keep_existing_user_assignments(): void
    {
        $this->team->coaches()->attach($this->admin->id);
        Livewire::test(Form::class)
            ->set('name', 'Ana')->set('surname', 'Pérez')->set('user_id', (string) $this->admin->id)
            ->set('team_ids', [(string) $this->team->id])
            ->set('photo', UploadedFile::fake()->image('foto.jpg'))
            ->set('signature', UploadedFile::fake()->image('firma.png'))
            ->set('documents', [UploadedFile::fake()->create('licencia.pdf', 5, 'application/pdf')])
            ->call('save')->assertHasNoErrors();

        $coach = CoachProfile::firstOrFail();
        $document = $coach->documents()->firstOrFail();
        $this->get(route('coaches.index'))->assertOk()->assertSee('Ana')->assertSee('Nuevo entrenador')
            ->assertSee('href="'.route('coaches.create').'"', false);
        $this->get(route('coaches.create'))->assertOk()->assertSee('Nuevo entrenador');
        $this->get(route('coaches.edit', $coach->id))->assertOk()
            ->assertSee('Ficha del entrenador')->assertSee('Datos personales')
            ->assertSee('Foto selfie del entrenador')->assertSee('Firma del entrenador')
            ->assertSee(route('coaches.files', [$coach->id, 'signature']));
        $this->assertSame($this->school->id, $coach->sports_school_id);
        $this->assertSame($this->team->season_id, $coach->season_id);
        $this->assertTrue($coach->teams()->whereKey($this->team->id)->exists());
        Storage::disk('coach-files')->assertExists([$coach->photo, $coach->signature, $document->path]);
        $this->get(route('coaches.files', [$coach->id, 'document', $document->id]))->assertOk()
            ->assertHeader('cache-control', 'no-store, private');
        $this->get(route('coaches.files', [$coach->id, 'photo']))->assertOk();

        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->set('surname', 'García')->set('team_ids', [])
            ->call('save')->assertHasNoErrors();
        $this->assertSame('García', $coach->fresh()->surname);
        $this->assertSame(0, $coach->teams()->count());
        $this->assertTrue($this->team->coaches()->whereKey($this->admin->id)->exists());

        $oldPhoto = $coach->photo;
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->set('photo', UploadedFile::fake()->image('nueva.png'))
            ->call('save')->assertHasNoErrors();
        Storage::disk('coach-files')->assertMissing($oldPhoto);
        Storage::disk('coach-files')->assertExists($coach->fresh()->photo);

        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->call('deleteDocument', $document->id)->call('deleteFile', 'signature');
        Storage::disk('coach-files')->assertMissing([$document->path, $coach->signature]);
        $this->assertNull($coach->fresh()->signature);
        $this->assertSame(0, $coach->documents()->count());
    }

    private function publicCoachData(): array
    {
        $signature = UploadedFile::fake()->image('firma.png');

        return [
            'name' => 'Ana', 'surname' => 'Pérez', 'dni' => '12345678a',
            'birth_date' => '1990-05-10', 'email' => 'coach@example.test',
            'phone' => '600123456', 'address' => 'Calle del Club 1',
            'town' => 'Localidad', 'province' => 'Provincia', 'zip' => '45001',
            'docFront' => UploadedFile::fake()->image('anverso.jpg'),
            'docBack' => UploadedFile::fake()->image('reverso.png'),
            'signature' => 'data:image/png;base64,'.base64_encode(file_get_contents($signature->getPathname())),
        ];
    }

    private function preparePublicCoachRegistration(): void
    {
        auth()->logout();
        $this->team->season->forceFill([
            'inscription_start_at' => today()->subDay(), 'inscription_end_at' => today()->addDay(),
        ])->save();
        app(TenantService::class)->setCurrentSchool($this->school);
        Mail::fake();
    }

    public function test_public_coach_registration_wizard_saves_private_files_without_creating_a_user(): void
    {
        $this->preparePublicCoachRegistration();
        $usersBefore = User::count();
        $this->get('http://club-a.vaed.es/panel-player-school')->assertOk()
            ->assertSee('Alta entrenador')->assertSee('/inscripcion-entrenador');
        $this->get('http://club-a.vaed.es/inscripcion-entrenador')->assertOk()
            ->assertSee('Inscripción de entrenador')->assertSee('Foto anverso')->assertSee('Foto reverso');

        $form = Livewire::test(CoachRegistration::class)
            ->set($this->publicCoachData())
            ->call('nextStep')->assertHasNoErrors()->assertSet('step', 2)->assertSee('Contacto')
            ->call('nextStep')->assertHasNoErrors()->assertSet('step', 3)->assertSee('Foto selfie del entrenador')
            ->set('photo', UploadedFile::fake()->image('selfie.jpg'))
            ->set('observations', 'Entrenadora')
            ->call('nextStep')->assertHasNoErrors()->assertSet('step', 4)->assertSee('Firma de inscripción')
            ->call('submit')->assertHasNoErrors()->assertSet('done', true);

        $coach = CoachProfile::firstOrFail();
        $this->assertSame($this->school->id, $coach->sports_school_id);
        $this->assertSame($this->team->season_id, $coach->season_id);
        $this->assertSame('12345678A', $coach->dni);
        $this->assertNull($coach->user_id);
        $this->assertSame($usersBefore, User::count());
        $this->assertSame(0, $coach->teams()->count());
        $this->assertSame(2, $coach->documents()->count());
        $paths = [$coach->photo, $coach->signature, ...$coach->documents()->pluck('path')->all()];
        Storage::disk('coach-files')->assertExists($paths);
        foreach ($paths as $path) {
            $this->assertFalse(Storage::disk('public')->exists($path));
        }
        Mail::assertSent(CoachRegistrationConfirmation::class, fn ($mail) => $mail->hasTo('coach@example.test')
            && $mail->coach->id === $coach->id && $mail->school->id === $this->school->id);
        $this->assertStringContainsString('Alta de entrenador confirmada', (new CoachRegistrationConfirmation(
            $coach, $this->school, $coach->season
        ))->render());
        $form->call('submit')->assertHasNoErrors();
        $this->assertSame(1, CoachProfile::count());
        Mail::assertSentCount(1);

        $this->actingAs($this->admin);
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->assertSee('DNI Frontal')->assertSee('DNI Trasero')->assertSee('Firma del entrenador');
        $this->get(route('coaches.files', [$coach->id, 'signature']))->assertOk()
            ->assertHeader('cache-control', 'no-store, private');
    }

    public function test_public_coach_registration_requires_both_dni_sides_contact_and_valid_signature(): void
    {
        $this->preparePublicCoachRegistration();
        $form = Livewire::test(CoachRegistration::class)
            ->call('nextStep')->assertSet('step', 1)
            ->assertHasErrors(['name', 'surname', 'dni', 'birth_date', 'docFront', 'docBack'])
            ->set($this->publicCoachData())
            ->set('signature', null)->set('email', '')
            ->call('submit')->assertHasErrors(['signature', 'email'])
            ->set('email', 'coach@example.test')
            ->set('signature', 'data:image/png;base64,'.base64_encode('not an image'))
            ->call('submit')->assertHasErrors(['signature'])
            ->set('docFront', UploadedFile::fake()->create('script.txt', 1, 'text/plain'))
            ->set('docBack', UploadedFile::fake()->create('huge.pdf', 5121, 'application/pdf'))
            ->call('submit')->assertHasErrors(['docFront', 'docBack']);
        $this->assertSame(0, CoachProfile::count());
        $this->assertSame([], Storage::disk('coach-files')->allFiles());
        Mail::assertNothingSent();
    }

    public function test_public_coach_registration_rechecks_the_club_and_open_period(): void
    {
        $this->preparePublicCoachRegistration();
        $form = Livewire::test(CoachRegistration::class)->set($this->publicCoachData());
        $this->team->season->forceFill(['inscription_end_at' => today()->subDay()])->save();
        $form->call('submit')->assertHasErrors(['registration']);
        $this->assertSame(0, CoachProfile::count());
        Livewire::test(CoachRegistration::class)->assertNotFound();

        $this->team->season->forceFill(['inscription_end_at' => today()->addDay()])->save();
        app(TenantService::class)->setCurrentSchool($this->otherSchool);
        $form->call('submit')->assertNotFound();
        $this->assertSame(0, CoachProfile::withoutGlobalScopes()->count());
    }

    public function test_public_coach_registration_rejects_duplicate_dni_only_within_the_same_club_and_season(): void
    {
        $this->preparePublicCoachRegistration();
        CoachProfile::create([
            'sports_school_id' => $this->otherSchool->id, 'season_id' => $this->otherTeam->season_id,
            'name' => 'Otro', 'surname' => 'Club', 'dni' => '12345678A',
        ]);
        Livewire::test(CoachRegistration::class)->set($this->publicCoachData())
            ->call('submit')->assertHasNoErrors()->assertSet('done', true);
        Livewire::test(CoachRegistration::class)->set($this->publicCoachData())
            ->call('submit')->assertHasErrors(['dni'])->assertSet('done', false);
        $this->assertSame(2, CoachProfile::count());
        Mail::assertSentCount(1);
    }

    public function test_public_coach_registration_removes_uploaded_files_if_saving_documents_fails(): void
    {
        $this->preparePublicCoachRegistration();
        $form = Livewire::test(CoachRegistration::class)->set($this->publicCoachData())
            ->set('photo', UploadedFile::fake()->image('selfie.jpg'));
        CoachDocument::creating(function () {
            throw new \RuntimeException('Document persistence failed.');
        });
        try {
            $this->assertThrows(fn () => $form->call('submit'), \RuntimeException::class);
        } finally {
            CoachDocument::flushEventListeners();
        }

        $this->assertSame(0, CoachProfile::count());
        $this->assertSame([], Storage::disk('coach-files')->allFiles());
        Mail::assertNothingSent();
    }

    public function test_public_coach_registration_uses_the_domain_even_when_logged_into_another_club(): void
    {
        $this->preparePublicCoachRegistration();
        $this->actingAs($this->user($this->otherSchool, 'school_admin'));
        Livewire::test(CoachRegistration::class)->set($this->publicCoachData())
            ->call('submit')->assertHasNoErrors()->assertSet('done', true);

        $coach = CoachProfile::withoutGlobalScope('sports_school')->firstOrFail();
        $this->assertSame($this->school->id, $coach->sports_school_id);
        $this->assertSame($this->team->season_id, $coach->season_id);
        $this->assertNull($coach->user_id);
        Mail::assertSent(CoachRegistrationConfirmation::class, fn ($mail) => $mail->season->id === $this->team->season_id);
    }

    public function test_public_coach_registration_reports_mail_failure_without_losing_the_saved_profile(): void
    {
        $this->preparePublicCoachRegistration();
        $pending = \Mockery::mock(\Illuminate\Mail\PendingMail::class);
        $pending->shouldReceive('send')->once()
            ->andThrow(new \Symfony\Component\Mailer\Exception\TransportException('Test SMTP failure.'));
        $mailer = \Mockery::mock(\Illuminate\Contracts\Mail\Mailer::class);
        $mailer->shouldReceive('to')->once()->andReturn($pending);
        Mail::shouldReceive('mailer')->andReturn($mailer);

        Livewire::test(CoachRegistration::class)->set($this->publicCoachData())
            ->call('submit')->assertHasNoErrors()->assertSet('done', true)
            ->assertSee('no se ha podido enviar el correo');
        $coach = CoachProfile::firstOrFail();
        $this->assertSame(2, $coach->documents()->count());
        Storage::disk('coach-files')->assertExists($coach->signature);
    }

    public function test_file_sections_are_only_shown_after_creating_the_coach(): void
    {
        $form = Livewire::test(Form::class)
            ->assertSee('Datos personales')
            ->assertDontSee('Foto del Entrenador')
            ->assertDontSee('coach-signature', false)
            ->assertDontSee('coach-document-type', false)
            ->assertDontSee('coach-documents', false);

        $form->set('name', 'Ana')->set('surname', 'Pérez')
            ->call('save')->assertHasNoErrors();

        $coach = CoachProfile::firstOrFail();
        $form->assertRedirect(route('coaches.edit', $coach->id));
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->assertSee('Foto del Entrenador')
            ->assertSee('coach-signature', false)
            ->assertSee('coach-document-type', false)
            ->assertSee('DNI Frontal')->assertSee('DNI Trasero')
            ->assertSee('coach-documents', false);
    }

    public function test_cross_club_links_and_access_are_rejected(): void
    {
        $foreignUser = $this->user($this->otherSchool, 'coach');
        Livewire::test(Form::class)
            ->set('name', 'Ana')->set('surname', 'Pérez')
            ->set('user_id', (string) $foreignUser->id)
            ->set('team_ids', [(string) $this->otherTeam->id])
            ->call('save')->assertHasErrors(['user_id', 'team_ids.0']);
        $this->assertSame(0, CoachProfile::count());

        $foreign = CoachProfile::withoutGlobalScopes()->create([
            'sports_school_id' => $this->otherSchool->id, 'name' => 'Otro', 'surname' => 'Club', 'photo' => 'photo/private.jpg',
        ]);
        Storage::disk('coach-files')->put($foreign->photo, 'private');
        $document = $foreign->documents()->create(['name' => 'privado.pdf', 'path' => 'documents/private.pdf']);
        Storage::disk('coach-files')->put($document->path, 'private');
        $this->get(route('coaches.files', [$foreign->id, 'photo']))->assertNotFound();
        $this->get(route('coaches.files', [$foreign->id, 'signature']))->assertNotFound();
        $this->get(route('coaches.files', [$foreign->id, 'document', $document->id]))->assertNotFound();
        $this->get(route('coaches.files', [$foreign->id, 'document-preview', $document->id]))->assertNotFound();
        $this->get(route('coaches.edit', $foreign->id))->assertNotFound();
        $this->assertThrows(fn () => Livewire::test(Form::class, ['coachId' => $foreign->id]), ModelNotFoundException::class);
        $this->assertThrows(fn () => Livewire::test(Index::class)->call('deleteCoach', $foreign->id), ModelNotFoundException::class);
        $this->assertNull($foreign->fresh()->deleted_at);
    }

    public function test_document_metadata_migration_preserves_existing_documents(): void
    {
        $migration = require database_path('migrations/2026_12_03_000003_add_type_and_label_to_coach_documents_table.php');
        $migration->down();
        $coach = CoachProfile::create(['sports_school_id' => $this->school->id, 'name' => 'Ana', 'surname' => 'Pérez']);
        $legacy = $coach->documents()->create(['name' => 'anterior.pdf', 'path' => 'documents/anterior.pdf']);
        $migration->up();

        $this->assertDatabaseHas('coach_documents', [
            'id' => $legacy->id, 'name' => 'anterior.pdf', 'path' => 'documents/anterior.pdf',
            'type' => null, 'label' => null,
        ]);
        Livewire::test(Form::class, ['coachId' => $coach->id])->assertSee('anterior.pdf');
    }

    public function test_identity_documents_are_uploaded_and_displayed_privately_without_losing_existing_documents(): void
    {
        $coach = CoachProfile::create(['sports_school_id' => $this->school->id, 'name' => 'Ana', 'surname' => 'Pérez']);
        $legacy = $coach->documents()->create(['name' => 'licencia.pdf', 'path' => 'documents/licencia.pdf']);
        Storage::disk('coach-files')->put($legacy->path, 'old document');

        $form = Livewire::test(Form::class, ['coachId' => $coach->id]);
        $form->set('documentType', 'dni_frontal')
            ->set('document', UploadedFile::fake()->image('frontal.jpg'))
            ->call('save')->assertHasErrors(['document'])
            ->call('uploadDocument')->assertHasNoErrors();
        $form->set('documentType', 'dni_trasero')
            ->set('document', UploadedFile::fake()->image('trasero.png'))
            ->call('uploadDocument')->assertHasNoErrors();
        $form->set('documentType', 'otros')->set('documentLabel', 'Licencia')
            ->set('document', UploadedFile::fake()->create('nueva.pdf', 5, 'application/pdf'))
            ->call('uploadDocument')->assertHasNoErrors()
            ->assertSee('DNI Frontal')->assertSee('DNI Trasero')->assertSee('Licencia')->assertSee('licencia.pdf');

        $front = $coach->documents()->where('type', 'dni_frontal')->firstOrFail();
        $back = $coach->documents()->where('type', 'dni_trasero')->firstOrFail();
        $this->assertSame('DNI Frontal', $front->label);
        $this->assertSame('DNI Trasero', $back->label);
        $this->assertSame(4, $coach->documents()->count());
        Storage::disk('coach-files')->assertExists([$front->path, $back->path, $legacy->path]);
        $this->get(route('coaches.files', [$coach->id, 'document-preview', $front->id]))->assertOk()
            ->assertHeader('cache-control', 'no-store, private');
        $this->get(route('coaches.files', [$coach->id, 'document-preview', $legacy->id]))->assertNotFound();

        $form->call('deleteDocument', $front->id);
        Storage::disk('coach-files')->assertMissing($front->path);
        Storage::disk('coach-files')->assertExists([$back->path, $legacy->path]);
    }

    public function test_typed_documents_validate_type_description_and_identity_image(): void
    {
        $coach = CoachProfile::create(['sports_school_id' => $this->school->id, 'name' => 'Ana', 'surname' => 'Pérez']);
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->set('documentType', 'dni_frontal')
            ->set('document', UploadedFile::fake()->create('dni.pdf', 5, 'application/pdf'))
            ->call('uploadDocument')->assertHasErrors(['document'])
            ->set('documentType', 'otros')
            ->set('document', UploadedFile::fake()->create('licencia.pdf', 5, 'application/pdf'))
            ->call('uploadDocument')->assertHasErrors(['documentLabel'])
            ->set('documentType', 'invalid')
            ->set('document', UploadedFile::fake()->image('foto.jpg'))
            ->call('uploadDocument')->assertHasErrors(['documentType']);
        $this->assertSame(0, $coach->documents()->count());
    }

    public function test_new_coaches_use_latest_current_season_and_reject_other_seasons(): void
    {
        $oldSeasonTeam = $this->team;
        $oldSeasonTeam->season->forceFill(['season' => 'Anterior', 'created_at' => now()->subDay()])->save();
        $latestTeam = $this->team($this->school);
        $latestTeam->season->forceFill(['season' => 'Actual', 'created_at' => now()->subHour()])->save();
        $this->team($this->school)->season->forceFill(['created_at' => now()->subDays(2)])->save();

        Livewire::test(Form::class)
            ->assertSee('Actual')->assertDontSee('Anterior')
            ->set('name', 'Ana')->set('surname', 'Pérez')
            ->set('team_ids', [(string) $oldSeasonTeam->id])
            ->call('save')->assertHasErrors(['team_ids.0']);

        Livewire::test(Form::class)
            ->set('name', 'Ana')->set('surname', 'Pérez')
            ->set('team_ids', [(string) $latestTeam->id])
            ->call('save')->assertHasNoErrors();
        $coach = CoachProfile::firstOrFail();
        $this->assertSame($latestTeam->season_id, $coach->season_id);
        $this->assertTrue($coach->teams()->whereKey($latestTeam->id)->exists());

        $latestTeam->season->update(['end_date' => now()->subDay()->toDateString()]);
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->set('team_ids', [(string) $oldSeasonTeam->id])
            ->call('save')->assertHasErrors(['team_ids.0']);
        $this->assertSame($latestTeam->season_id, $coach->fresh()->season_id);
    }

    public function test_without_a_current_season_profile_is_unassigned_and_can_later_be_assigned(): void
    {
        $this->team->season->update(['end_date' => now()->subDay()->toDateString()]);
        Livewire::test(Form::class)
            ->assertSee('Sin temporada en curso')
            ->set('name', 'Ana')->set('surname', 'Pérez')
            ->set('team_ids', [(string) $this->team->id])
            ->call('save')->assertHasErrors(['team_ids.0'])
            ->set('team_ids', [])->call('save')->assertHasNoErrors();

        $coach = CoachProfile::firstOrFail();
        $this->assertNull($coach->season_id);
        $newTeam = $this->team($this->school);
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->set('team_ids', [(string) $newTeam->id])->call('save')->assertHasNoErrors();
        $this->assertSame($newTeam->season_id, $coach->fresh()->season_id);
    }

    public function test_migration_backfills_current_season_without_removing_earlier_teams(): void
    {
        $migration = require database_path('migrations/2026_12_03_000002_add_season_id_to_coach_profiles_table.php');
        $migration->down();
        $oldTeam = $this->team;
        $oldTeam->season->forceFill(['created_at' => now()->subDay()])->save();
        $latestTeam = $this->team($this->school);
        Season::withoutGlobalScopes()->findOrFail($this->otherTeam->season_id)
            ->update(['end_date' => now()->subDay()->toDateString()]);
        $coach = CoachProfile::create(['sports_school_id' => $this->school->id, 'name' => 'Ana', 'surname' => 'Pérez']);
        $coach->teams()->attach($oldTeam->id);
        $other = CoachProfile::withoutGlobalScopes()->create([
            'sports_school_id' => $this->otherSchool->id, 'name' => 'Otro', 'surname' => 'Club',
        ]);
        $migration->up();

        $this->assertSame($latestTeam->season_id, $coach->fresh()->season_id);
        $this->assertNull(CoachProfile::withoutGlobalScopes()->findOrFail($other->id)->season_id);
        Livewire::test(Form::class, ['coachId' => $coach->id])
            ->assertSee('Asignaciones anteriores de otras temporadas')
            ->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas('coach_profile_team', ['coach_profile_id' => $coach->id, 'team_id' => $oldTeam->id]);
    }

    public function test_deleting_profile_does_not_change_legacy_assignments(): void
    {
        $this->team->coaches()->attach($this->admin->id);
        $coach = CoachProfile::create([
            'sports_school_id' => $this->school->id, 'user_id' => $this->admin->id,
            'name' => 'Ana', 'surname' => 'Pérez',
        ]);
        $coach->teams()->attach($this->team->id);

        Livewire::test(Index::class)->call('deleteCoach', $coach->id);
        $this->assertSoftDeleted($coach);
        $this->assertTrue($this->team->coaches()->whereKey($this->admin->id)->exists());
        $this->assertTrue($coach->teams()->whereKey($this->team->id)->exists());
    }

    public function test_saving_does_not_remove_assignments_to_deleted_teams(): void
    {
        $coach = CoachProfile::create([
            'sports_school_id' => $this->school->id, 'name' => 'Ana', 'surname' => 'Pérez',
        ]);
        $coach->teams()->attach($this->team->id);
        $this->team->delete();

        Livewire::test(Form::class, ['coachId' => $coach->id])->call('save')->assertHasNoErrors();
        $this->assertDatabaseHas('coach_profile_team', [
            'coach_profile_id' => $coach->id, 'team_id' => $this->team->id,
        ]);
    }

    public function test_permissions_and_file_validation(): void
    {
        Livewire::test(Form::class)
            ->set('name', 'Ana')->set('surname', 'Pérez')
            ->set('documents', [UploadedFile::fake()->create('script.txt', 1, 'text/plain')])
            ->call('save')->assertHasErrors(['documents.0']);
        $coach = CoachProfile::create(['sports_school_id' => $this->school->id, 'name' => 'Ana', 'surname' => 'Pérez']);
        $this->actingAs($this->user($this->school, 'coach'));
        $this->get(route('coaches.index'))->assertForbidden();
        $this->get(route('coaches.files', [$coach->id, 'photo']))->assertForbidden();
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('teams.index'))->assertForbidden();
        $this->get(route('players.index'))->assertForbidden();
        Livewire::test(Form::class)->assertForbidden();
    }

    public function test_player_maintenance_and_team_editor_require_an_administrator(): void
    {
        $student = $this->user($this->school, 'student');
        $this->actingAs($student);
        $this->get(route('players.index'))->assertForbidden();
        $this->get(route('players.create'))->assertForbidden();
        $this->get(route('teams.edit', $this->team->id))->assertForbidden();

        $this->admin->assignRole('coach');
        $this->actingAs($this->admin);
        $this->get(route('coaches.index'))->assertOk();
        $this->assertTrue($this->admin->can('manage-players'));
    }

    public function test_back_permissions_are_rechecked_on_livewire_updates(): void
    {
        Livewire::component('coach-access-probe', CoachAccessProbe::class);
        Route::middleware(['web', 'auth', EnsureBackAccess::class, EnsureSchoolUser::class, 'can:manage-players'])
            ->get('/coach-access-probe', fn () => Blade::render("@livewire('coach-access-probe')"));
        Route::middleware(['web', 'auth', EnsureBackAccess::class, EnsureSchoolUser::class])
            ->get('/coach-school-probe', fn () => Blade::render("@livewire('coach-access-probe')"));
        $response = $this->get('/coach-access-probe')->assertOk();
        preg_match('/wire:snapshot="([^"]+)"/', $response->getContent(), $matches);
        $this->assertArrayHasKey(1, $matches);
        $snapshot = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
        $schoolResponse = $this->get('/coach-school-probe')->assertOk();
        preg_match('/wire:snapshot="([^"]+)"/', $schoolResponse->getContent(), $schoolMatches);
        $this->assertArrayHasKey(1, $schoolMatches);
        $schoolSnapshot = html_entity_decode($schoolMatches[1], ENT_QUOTES, 'UTF-8');

        $this->admin->removeRole('school_admin');
        $this->admin->assignRole('student');
        $this->postJson('/livewire/update', [
            'components' => [['snapshot' => $snapshot, 'updates' => [], 'calls' => []]],
        ], ['X-Livewire' => 'true'])->assertForbidden();

        $this->admin->removeRole('student');
        $this->admin->assignRole('coach');
        $this->postJson('/livewire/update', [
            'components' => [['snapshot' => $schoolSnapshot, 'updates' => [], 'calls' => []]],
        ], ['X-Livewire' => 'true'])->assertForbidden();
    }
}

class CoachAccessProbe extends Component
{
    public function render(): string
    {
        return '<div>Prueba de permisos</div>';
    }
}
