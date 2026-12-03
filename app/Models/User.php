<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'phone',
    'position',
    'institution',
    'address',
    'role',
    'status',
    'last_login_at',
])]

#[Hidden([
    'password',
    'remember_token',
])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mengatur tipe data atribut pengguna.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Memeriksa apakah pengguna adalah Admin.
     * Menerima role admin atau administrator.
     */
    public function isAdmin(): bool
    {
        return in_array(
            strtolower(trim($this->role ?? '')),
            ['admin', 'administrator'],
            true
        );
    }

    /**
     * Memeriksa apakah pengguna adalah Operator.
     */
    public function isOperator(): bool
    {
        return strtolower(trim($this->role ?? '')) === 'operator';
    }

    /**
     * Memeriksa role pengguna.
     */
    public function hasRole(string $role): bool
    {
        return strtolower(trim($this->role ?? ''))
            === strtolower(trim($role));
    }

    /**
     * Memeriksa apakah pengguna merupakan Admin atau Operator.
     */
    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isOperator();
    }
}