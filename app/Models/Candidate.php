<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
    protected $fillable = [
        'position_id',
        'user_id',
        'manifesto',
        'status',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // Candidate belongs to a position
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    // Candidate belongs to a student
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Candidate approved by an electoral officer
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Candidate can receive many votes
    public function ballots(): HasMany
    {
        return $this->hasMany(Ballot::class);
    }
}