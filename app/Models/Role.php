<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    // =========================================================================
    // Relationships
    // =========================================================================

    /**
     * A role can be assigned to many users.
     *
     * Usage: $role->users
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
