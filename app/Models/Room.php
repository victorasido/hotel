<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'room_number',
        'type',
        'price_per_night',
        'status',
        'description',
        'floor',
        'capacity',
    ];

    /**
     * Cast attributes to correct types automatically.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'floor'           => 'integer',
            'capacity'        => 'integer',
        ];
    }

    // =========================================================================
    // Relationships
    // =========================================================================

    /**
     * All reservations ever made for this room.
     *
     * Usage: $room->reservations
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // =========================================================================
    // Scopes — reusable query constraints
    // =========================================================================

    /**
     * Scope: only rooms currently available.
     *
     * Usage: Room::available()->get()
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    /**
     * Scope: filter by room type.
     *
     * Usage: Room::ofType('suite')->get()
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    /**
     * Check if this room is currently available.
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }
}
