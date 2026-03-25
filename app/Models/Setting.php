<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'options',
        'is_public',
        'sort_order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_public' => 'boolean',
    ];

    /**
     * Get a setting value by key
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $cacheKey = "setting.{$key}";
        
        return Cache::remember($cacheKey, 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            
            if (!$setting) {
                return $default;
            }

            return match ($setting->type) {
                'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'json' => json_decode($setting->value, true),
                'number' => is_numeric($setting->value) ? (int) $setting->value : $setting->value,
                default => $setting->value,
            };
        });
    }

    /**
     * Set a setting value
     */
    public static function set(string $key, mixed $value): void
    {
        $setting = static::where('key', $key)->first();
        
        $processedValue = match (gettype($value)) {
            'boolean' => $value ? '1' : '0',
            'array', 'object' => json_encode($value),
            default => (string) $value,
        };

        $type = match (gettype($value)) {
            'boolean' => 'boolean',
            'array', 'object' => 'json',
            'integer', 'double' => 'number',
            default => 'text',
        };

        if ($setting) {
            $setting->update(['value' => $processedValue, 'type' => $type]);
        } else {
            static::create([
                'key' => $key,
                'value' => $processedValue,
                'type' => $type,
                'label' => ucfirst(str_replace('_', ' ', $key)),
                'group' => 'general',
            ]);
        }

        Cache::forget("setting.{$key}");
    }

    /**
     * Get settings grouped by category
     */
    public static function getGrouped(): array
    {
        return static::orderBy('group')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('group')
            ->toArray();
    }

    /**
     * Get public settings (for frontend)
     */
    public static function getPublic(): array
    {
        return Cache::remember('settings.public', 3600, function () {
            return static::where('is_public', true)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    /**
     * Clear all settings cache
     */
    public static function clearCache(): void
    {
        Cache::flush();
    }
}
