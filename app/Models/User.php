<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'location',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Boot: keep the redundant `is_verified` flag in lockstep with
     * Laravel's own `email_verified_at`. Any code path that marks the
     * email verified without touching this column would desync the
     * dashboard badge from the verified-or-admin middleware.
     */
    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('email_verified_at')) {
                $user->is_verified = (bool) $user->email_verified_at;
            }
        });
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function claims()
    {
        return $this->hasMany(Listing::class, 'claimed_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Roles that operate as community organisations rather than individuals. */
    public function isOrganisation(): bool
    {
        return in_array($this->role, ['junk_shop', 'school_ngo'], true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'junk_shop' => 'Junk Shop',
            'school_ngo' => 'School / NGO',
            'admin' => 'Admin',
            default => 'Resident',
        };
    }
}
