<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role_id'];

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

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isRole(string $role): bool
    {
        $this->loadMissing('role');

        return $this->role?->name === $role;
    }

    /**
     * SATU-SATUNYA GERBANG AKSES FILAMENT
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin'     => $this->isRole('admin'),
            'mahasiswa' => $this->isRole('mahasiswa'),
            'staf'      => $this->isRole('staf'),
            'pimpinan'  => $this->isRole('pimpinan'),
            default     => false,
        };
    }



    // Helper optional
    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role?->name === 'mahasiswa';
    }

    public function isStaf(): bool
    {
        return $this->role?->name === 'staf';
    }

    public function participant()
    {
        return $this->hasOne(Participant::class);
    }
}
