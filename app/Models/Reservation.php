<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'room_id',
        'check_in_date',
        'check_out_date',
        'status',
        'total_price',
        'checked_in_at',
        'checked_out_at',
        'notes',
    ];

    /**
     * Cast attributes to their correct types.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date'  => 'date',
            'check_out_date' => 'date',
            'total_price'    => 'decimal:2',
            'checked_in_at'  => 'datetime',
            'checked_out_at' => 'datetime',
        ];
    }

    // =========================================================================
    // Relationships
    // =========================================================================

    /**
     * The guest (user) this reservation belongs to.
     *
     * Usage: $reservation->user->name
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The room this reservation is for.
     *
     * Usage: $reservation->room->room_number
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    // =========================================================================
    // Scopes
    // =========================================================================

    /**
     * Scope: reservations currently checked-in.
     *
     * Usage: Reservation::checkedIn()->get()
     */
    public function scopeCheckedIn($query)
    {
        return $query->where('status', 'checked_in');
    }

    /**
     * Scope: active reservations (confirmed or checked-in).
     *
     * Usage: Reservation::active()->get()
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['confirmed', 'checked_in']);
    }

    // =========================================================================
    // Computed Properties (Accessors)
    // =========================================================================

    /**
     * Number of nights between check-in and check-out.
     *
     * Usage: $reservation->nights
     */
    public function getNightsAttribute(): int
    {
        return $this->check_in_date->diffInDays($this->check_out_date);
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    /**
     * True if the reservation can be checked in right now
     * (status is confirmed and today is on or after check_in_date).
     */
    public function canCheckIn(): bool
    {
        return $this->status === 'confirmed'
            && now()->startOfDay()->greaterThanOrEqualTo($this->check_in_date);
    }

    /**
     * True if the reservation is currently checked in.
     */
    public function canCheckOut(): bool
    {
        return $this->status === 'checked_in';
    }
}
