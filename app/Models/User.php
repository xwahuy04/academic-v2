<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'role',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi ke Guru
    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_user', 'id');
    }

    // Helpers role
    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isGuru(): bool     { return $this->role === 'guru'; }
    public function isKepsek(): bool   { return $this->role === 'kepsek'; }
    public function isBk(): bool       { return $this->role === 'bk'; }
    public function isPiket(): bool    { return $this->role === 'piket'; }

    // Ambil inisial untuk avatar
    public function getInisialAttribute(): string
    {
        $words = explode(' ', $this->nama_lengkap);
        $init = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $init .= strtoupper(substr($w, 0, 1));
        }
        return $init ?: 'U';
    }
}
