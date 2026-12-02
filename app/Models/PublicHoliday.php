<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicHoliday extends Model
{
    use HasFactory;

    protected $table = 'public_holidays';

    protected $guarded = ['id'];

    protected $casts = [
        'holiday_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function getNameAttribute(): string
    {
        return (string)($this->attributes['holiday_name'] ?? '');
    }

    /**
     * Check if a given date is a holiday.
     */
    public static function isHoliday(string $date): ?self
    {
        return self::where('holiday_date', $date)
            ->where('is_active', true)
            ->first();
    }
}
