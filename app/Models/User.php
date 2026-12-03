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
        'nip',
        'email',
        'password',
        'role',
        'is_active',
    ];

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
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi ke data pegawai.
     */
    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Unit kerja yang dikepalai oleh user ini (untuk Kepala Bidang).
     */
    public function headedUnits()
    {
        return $this->hasMany(Unit::class, 'kepala_user_id');
    }

    /**
     * Daftar ID unit yang dikepalai oleh Kepala Bidang.
     *
     * @return array<int, int>
     */
    public function managedUnitIds(): array
    {
        return $this->headedUnits()->pluck('id')->all();
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'kepala_bidang' => 'Kepala Bidang',
            'kepala_dinas' => 'Kepala Dinas',
            'pppk' => 'Pegawai PPPK',
            default => ucfirst((string) $this->role),
        };
    }
}
