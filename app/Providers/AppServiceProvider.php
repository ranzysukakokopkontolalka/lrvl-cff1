<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bagikan nilai pengaturan ke semua view bila tabel sudah ada.
        View::composer('*', function ($view) {
            if (Schema::hasTable('settings')) {
                $settings = Setting::pluck('value', 'key');
                $view->with('appSettings', $settings);

                config(['app.name' => $settings->get('app_name', config('app.name'))]);
            }
        });
    }
}
