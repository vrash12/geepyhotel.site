<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    public const ROLES = ['guest', 'receptionist', 'admin'];

    /**
     * Default attributes.
     */
    protected $attributes = [
        'role' => 'guest',
    ];

    /**
     * Mass-assignable attributes.
     * Make sure your `users` table has matching columns for the profile fields.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',

        // Guest profile basics
        'phone',
        'dob',
        'nationality',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'postal_code',
        'country',
    ];

    /**
     * Hidden attributes.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'dob'               => 'date',
        'role'              => 'string',
    ];

    /**
     * Role helpers.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isReceptionist(): bool
    {
        return $this->role === 'receptionist';
    }

    public function isGuestRole(): bool
    {
        return $this->role === 'guest';
    }

    /**
     * Relationships.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Computed attributes.
     * Get a nicely joined full address string.
     */
    protected function fullAddress(): Attribute
    {
        return Attribute::get(function () {
            $parts = array_filter([
                $this->address_line1,
                $this->address_line2,
                $this->city,
                $this->state,
                $this->postal_code,
                $this->country,
            ]);

            return implode(', ', $parts);
        });
    }
}
