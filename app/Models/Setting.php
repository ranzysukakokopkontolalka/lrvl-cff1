<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public $timestamps = true;

    protected $fillable = ['key', 'value', 'type'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = Cache::rememberForever("setting:{$key}", function () use ($key) {
            return static::query()->where('key', $key)->value('value');
        });

        return $value ?? $default;
    }

    public static function put(string $key, mixed $value, string $type = 'string'): void
    {
        static::updateOrCreate(compact('key'), compact('value', 'type'));
        Cache::forget("setting:{$key}");
    }

    public static function currency(): string
    {
        return (string) static::get('currency', 'Rp');
    }

    public static function taxRate(): float
    {
        return (float) static::get('tax_rate', 11);
    }
}
