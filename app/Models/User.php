<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'sports_school_id',
        'role',
        'is_active',
        'profile_photo_path',
        'documents',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * The relationships that should always be loaded.
     *
     * @var array<int, string>
     */
    protected $with = [
        'sportsSchool',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'documents' => 'array',
        ];
    }

    /**
     * Relación con escuela deportiva
     */
    public function sportsSchool()
    {
        return $this->belongsTo(SportsSchool::class);
    }

    /**
     * Verificar si el usuario es master
     */
    public function isMaster(): bool
    {
        return $this->role === 'master';
    }

    /**
     * Verificar si el usuario es administrador de escuela
     */
    public function isSchoolAdmin(): bool
    {
        return $this->role === 'school_admin';
    }

    /**
     * Verificar si el usuario es entrenador
     */
    public function isCoach(): bool
    {
        return $this->role === 'coach';
    }

    /**
     * Verificar si el usuario es estudiante
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Scope para filtrar por rol
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Scope para usuarios activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Equipos donde es entrenador
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'teams_coaches')->withTimestamps();
    }

    public function coachProfiles()
    {
        return $this->hasMany(CoachProfile::class);
    }

    /**
     * Ejercicios favoritos del usuario
     */
    public function favoriteExercises()
    {
        return $this->belongsToMany(Exercise::class, 'exercise_user_favorites')
                    ->withTimestamps();
    }
}
