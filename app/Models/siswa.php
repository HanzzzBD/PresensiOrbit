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
        'no_hp',
        'password',
        'remember_token',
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

    public function getRememberToken()
    {
        return null;
    }

    public function setRememberToken($value)
    {
        // Do nothing
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }
}
