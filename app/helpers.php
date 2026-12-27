<?php

use App\Models\Setting;

if (! function_exists('money')) {
    /** Format angka menjadi mata uang (default Rupiah) mengikuti pengaturan aplikasi. */
    function money(mixed $value): string
    {
        $value = (float) ($value ?? 0);
        $currency = Setting::get('currency', 'Rp');

        return $currency.' '.number_format($value, 0, ',', '.');
    }
}

if (! function_exists('setting_value')) {
    function setting_value(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}
