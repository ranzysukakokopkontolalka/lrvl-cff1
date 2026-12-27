<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Foundation\Application;

class HealthController extends Controller
{
    /**
     * Endpoint kesehatan untuk monitoring / pengecekan dari HP lewat WiFi.
     * GET /health  -> JSON status aplikasi.
     */
    public function show(Request $request)
    {
        return response()->json([
            'status' => 'ok',
            'app' => Setting::get('app_name', config('app.name')),
            'environment' => app()->environment(),
            'laravel' => Application::VERSION,
            'php' => PHP_VERSION,
            'time' => now()->toIso8601String(),
            'timezone' => config('app.timezone'),
            'client_ip' => $request->ip(),
            'database' => config('database.default'),
        ]);
    }
}
