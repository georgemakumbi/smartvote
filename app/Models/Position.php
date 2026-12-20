<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = [
        'election_id',
        'name',
        'description',
        'display_order',
    ];

    // Position belongs to an election
    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    // Position has many candidates
    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    // Position has many voter participation records
    public function participations(): HasMany
    {
        return $this->hasMany(VoterParticipation::class);
    }
}