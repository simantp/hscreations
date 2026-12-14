<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
    ];

    protected static function booted(): void
    {
        static::saved(function (Setting $setting) {
            Cache::forget("setting_{$setting->key}");
            Cache::forget('settings_all_grouped');

            if (! app()->runningUnitTests()) {
                if ($setting->key === 'robots_txt_custom') {
                    @file_put_contents(public_path('robots.txt'), (string) $setting->value);
                } elseif ($setting->key === 'llms_txt_custom') {
                    @file_put_contents(public_path('llms.txt'), (string) $setting->value);
                }
            }
        });

        static::deleted(function (Setting $setting) {
            Cache::forget("setting_{$setting->key}");
            Cache::forget('settings_all_grouped');
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting_{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            if (! $setting) {
                return $default;
            }

            if ($setting->type === 'boolean') {
                return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
            }

            if ($setting->type === 'json') {
                return json_decode($setting->value, true) ?? $default;
            }

            return $setting->value ?? $default;
        });
    }

    public static function set(string $key, mixed $value, string $group = 'general', string $type = 'text'): static
    {
        if (is_bool($value)) {
            $value = $value ? '1' : '0';
            $type = 'boolean';
        } elseif (is_array($value) || is_object($value)) {
            $value = json_encode($value);
            $type = 'json';
        }

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'type' => $type,
            ]
        );

        Cache::forget("setting_{$key}");
        Cache::forget('settings_all_grouped');

        return $setting;
    }

    public static function getAllGrouped(): array
    {
        return Cache::rememberForever('settings_all_grouped', function () {
            $all = static::all();
            $grouped = [];

            foreach ($all as $item) {
                $val = $item->value;
                if ($item->type === 'boolean') {
                    $val = filter_var($val, FILTER_VALIDATE_BOOLEAN);
                } elseif ($item->type === 'json') {
                    $val = json_decode($val, true);
                }
                $grouped[$item->group][$item->key] = $val;
            }

            return $grouped;
        });
    }
}
