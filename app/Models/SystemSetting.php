<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'description',
    ];

    /**
     * In-memory runtime cache for the current request
     */
    protected static array $runtimeCache = [];

    /**
     * Get a setting value with default fallback and caching
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, static::$runtimeCache)) {
            return static::$runtimeCache[$key];
        }

        try {
            $setting = Cache::remember('sys_setting_' . $key, 3600, function () use ($key) {
                return static::where('key', $key)->first();
            });

            if (!$setting) {
                static::$runtimeCache[$key] = $default;
                return $default;
            }

            $val = static::castValue($setting->value, $setting->type);
            static::$runtimeCache[$key] = $val;
            return $val;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Set a setting value, clearing cache
     */
    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'string'): static
    {
        $stringValue = is_array($value) ? json_encode($value) : (string)$value;

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $stringValue,
                'group' => $group,
                'type' => $type,
            ]
        );

        Cache::forget('sys_setting_' . $key);
        Cache::forget('sys_settings_all');
        static::$runtimeCache[$key] = static::castValue($stringValue, $type);

        return $setting;
    }

    /**
     * Cast value based on type definition
     */
    protected static function castValue(mixed $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer', 'int' => (int)$value,
            'float' => (float)$value,
            'json', 'array' => json_decode($value, true) ?? [],
            default => (string)$value,
        };
    }

    /**
     * Get all settings grouped by their category
     */
    public static function getAllGrouped(): array
    {
        $all = static::all();
        $grouped = [];
        foreach ($all as $item) {
            $grouped[$item->group][$item->key] = static::castValue($item->value, $item->type);
        }
        return $grouped;
    }

    /**
     * Get all settings in a specific group as key-value pairs
     */
    public static function getGroup(string $group): array
    {
        $items = static::where('group', $group)->get();
        $res = [];
        foreach ($items as $item) {
            $res[$item->key] = static::castValue($item->value, $item->type);
        }
        return $res;
    }

    /**
     * Clear all cached system settings
     */
    public static function clearCache(): void
    {
        Cache::flush();
        static::$runtimeCache = [];
    }
}
