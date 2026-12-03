<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Traits\BelongsToSportsSchool;

class Season extends Model
{
    use SoftDeletes, BelongsToSportsSchool;

    protected $fillable = [
        'season',
        'description',
        'sports_school_id',
        'from_year',
        'to_year',
        'cuota',
        'start_date',
        'end_date',
        'inscription_start_at',
        'inscription_end_at',
        'precio_preinscripcion',
        'created_user',
        'updated_user',
    ];

    protected $casts = [
        'from_year' => 'integer',
        'to_year' => 'integer',
        'cuota' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'inscription_start_at' => 'date',
        'inscription_end_at' => 'date',
    ];

    /**
     * Get the sports school that owns the season.
     */
    public function sportsSchool(): BelongsTo
    {
        return $this->belongsTo(SportsSchool::class);
    }

    /**
     * Get the players associated with the season.
     */
    public function players()
    {
        return $this->belongsToMany(Player::class, 'seasons_players')
            ->withTimestamps()
            ->withPivot('created_user', 'updated_user', 'deleted_at')
            ->wherePivot('deleted_at', null);
    }

    /**
     * Get the sections associated with the season.
     */
    public function sections()
    {
        return $this->belongsToMany(Section::class, 'season_section')
            ->withTimestamps()
            ->withPivot('price', 'created_user', 'updated_user', 'deleted_at')
            ->wherePivot('deleted_at', null);
    }

    /**
     * Get the teams associated with the season.
     */
    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function coachProfiles()
    {
        return $this->hasMany(CoachProfile::class);
    }

    public function memberTypes()
    {
        return $this->hasMany(MemberType::class);
    }

    public function memberSeasons()
    {
        return $this->hasMany(MemberSeason::class);
    }

    /**
     * Scope para obtener la temporada en curso
     */
    public function scopeCurrent($query)
    {
        $today = now()->toDateString();
        return $query->where('start_date', '<=', $today)
                    ->where('end_date', '>=', $today);
    }
}
