<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $keys = ['app_name', 'currency', 'tax_rate', 'low_stock_threshold', 'footer_note'];
        $settings = [];

        foreach ($keys as $key) {
            $settings[$key] = Setting::get($key, $this->defaults()[$key] ?? null);
        }

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'app_name' => 'required|string|max:100',
            'currency' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'low_stock_threshold' => 'required|integer|min:0',
            'footer_note' => 'nullable|string|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value, is_numeric($value) ? 'number' : 'string');
        }

        return back()->with('success', 'Pengaturan aplikasi disimpan.');
    }

    private function defaults(): array
    {
        return [
            'app_name' => 'TokoKita',
            'currency' => 'Rp',
            'tax_rate' => '11',
            'low_stock_threshold' => '10',
            'footer_note' => 'Terima kasih telah berbelanja!',
        ];
    }
}
