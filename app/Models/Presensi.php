<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi_new';

    protected $fillable = [
        'email',
        'date',
        'time',
        'kelas',
        'latitude',
        'longitude',
        'distance_meters',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'time' => 'datetime:H:i:s',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function siswa()
    {
        return $this->belongsTo(siswa::class, 'email', 'email');
    }
}
