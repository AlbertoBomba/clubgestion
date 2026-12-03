<?php

namespace App\Models;

use App\Models\Traits\BelongsToSportsSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoachProfile extends Model
{
    use BelongsToSportsSchool, SoftDeletes;

    protected $fillable = [
        'sports_school_id', 'season_id', 'user_id', 'name', 'surname', 'dni', 'birth_date',
        'email', 'phone', 'address', 'town', 'province', 'zip', 'observations',
        'photo', 'signature', 'active',
    ];

    protected $casts = ['birth_date' => 'date', 'active' => 'boolean'];

    public function sportsSchool(): BelongsTo
    {
        return $this->belongsTo(SportsSchool::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class)->withTrashed();
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'coach_profile_team')->withTimestamps();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CoachDocument::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->name} {$this->surname}";
    }
}
