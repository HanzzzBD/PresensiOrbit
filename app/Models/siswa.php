<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class siswa extends Authenticatable
{
    
    protected $table = 'siswa';
    protected $primaryKey = 'email';
    public $timestamps = false;
    public $incrementing = false;
    
    protected $fillable = [
        'email',
        'nama_lengkap',
        'kelas',
        'divisi',
        'no_hp',
        'gender',
        'password',
        'remember_token',
        'avatar',
    ];


    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Use default remember token behavior from Authenticatable

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'email', 'email');
    }
}
