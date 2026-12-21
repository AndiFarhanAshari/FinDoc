<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'position',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOtorisator(): bool
    {
        return $this->role === 'otorisator';
    }

    public function isKaur(): bool
    {
        return $this->isOtorisator() && $this->position === 'kaur';
    }

    public function isWadek2(): bool
    {
        return $this->isOtorisator() && $this->position === 'wadek2';
    }

    public function positionTitle(): string
    {
        return match ($this->position) {
            'kaur' => 'KaUr Keuangan dan SDM FIT',
            'wadek2' => 'Wakil Dekan II',
            'kaprodi_d3si' => 'KaProdi D3 Sistem Informasi',
            default => $this->position ? ucfirst($this->position) : ucfirst($this->role),
        };
    }

    public function isKaprodiD3si(): bool
    {
        return $this->isOtorisator() && $this->position === 'kaprodi_d3si';
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }

    public function signatures()
    {
        return $this->hasMany(Signature::class)->latest();
    }

    public function activeSignature()
    {
        return $this->hasOne(Signature::class)->where('is_active', true);
    }

    public function submissionSignatures()
    {
        return $this->hasMany(SubmissionSignature::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
