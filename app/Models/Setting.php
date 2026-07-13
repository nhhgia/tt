<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_content',
        'maintenance_duration',
        'maintenance_duration_minutes',
        'maintenance_duration_seconds',
        'maintenance_duration_value',
        'maintenance_duration_unit',
        'maintenance_active',
        'maintenance_start',
    ];

    protected $casts = [
        'maintenance_active' => 'boolean',
        'maintenance_start' => 'datetime',
    ];

    public static function instance()
    {
        return static::firstOrCreate([], [
            'maintenance_content' => '',
            'maintenance_duration_value' => 1,
            'maintenance_duration_unit' => 'hour',
            'maintenance_active' => false,
        ]);
    }

    public function getTotalSecondsAttribute()
    {
        $value = $this->maintenance_duration_value ?? 1;
        $unit = $this->maintenance_duration_unit ?? 'hour';

        return match ($unit) {
            'day'    => $value * 86400,
            'hour'   => $value * 3600,
            'minute' => $value * 60,
            'second' => $value,
            default  => $value * 3600,
        };
    }

    public function getUnitLabelAttribute()
    {
        return match ($this->maintenance_duration_unit) {
            'day'    => 'ngày',
            'hour'   => 'giờ',
            'minute' => 'phút',
            'second' => 'giây',
            default  => 'giờ',
        };
    }
}