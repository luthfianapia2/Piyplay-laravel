<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // role sengaja tidak bisa diisi dari form, supaya pendaftar tidak bisa jadi admin
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password'];

    // ERD tidak memakai kolom remember_token
    protected $rememberTokenName = '';

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}