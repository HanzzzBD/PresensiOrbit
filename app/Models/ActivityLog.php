<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    // Allowed enums
    public const ACTION_UPDATE_LOCATION = 'update_location';
    public const ACTION_CREATE_STUDENT = 'create_student';
    public const ACTION_UPDATE_STUDENT = 'update_student';
    public const ACTION_DELETE_STUDENT = 'delete_student';
    public const ACTION_RESET_DAY = 'reset_day';
    public const ACTION_RESET_RANGE = 'reset_range';
    public const ACTION_RESET_ALL = 'reset_all';

    public const ENTITY_LOCATION = 'location';
    public const ENTITY_STUDENT = 'siswa';
    public const ENTITY_RESET = 'reset';

    public static function actionOptions(): array
    {
        return [
            self::ACTION_UPDATE_LOCATION,
            self::ACTION_CREATE_STUDENT,
            self::ACTION_UPDATE_STUDENT,
            self::ACTION_DELETE_STUDENT,
            self::ACTION_RESET_DAY,
            self::ACTION_RESET_RANGE,
            self::ACTION_RESET_ALL,
        ];
    }

    public static function entityOptions(): array
    {
        return [
            self::ENTITY_LOCATION,
            self::ENTITY_STUDENT,
            self::ENTITY_RESET,
        ];
    }

    protected $fillable = [
        'admin_email',
        'admin_name',
        'action',
        'entity_type',
        'entity_id',
        'notes',
        'meta_before',
        'meta_after',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'meta_before' => 'array',
        'meta_after' => 'array',
    ];
}


