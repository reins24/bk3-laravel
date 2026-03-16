<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    const ROLE_ADMIN   = 'admin';
    const ROLE_CHECKER = 'checker';
    const ROLE_PENULIS = 'penulis';

    const ROLES = [
        self::ROLE_ADMIN   => 'Admin',
        self::ROLE_CHECKER => 'Checker',
        self::ROLE_PENULIS => 'Penulis',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isChecker(): bool
    {
        return $this->role === self::ROLE_CHECKER;
    }

    public function isPenulis(): bool
    {
        return $this->role === self::ROLE_PENULIS;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
