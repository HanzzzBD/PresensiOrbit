<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResetLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_email',
        'admin_name',
        'action',
        'start_date',
        'end_date',
        'affected_records',
        'notes',
    ];
}


