@extends('layouts.app')
@section('title', 'Pengaturan')
@section('header', 'Pengaturan Aplikasi')

@section('content')
<form method="POST" action="{{ route('settings.update') }}" class="max-w-2xl space-y-4">
    @csrf
    @method('PATCH')
    <div class="rounded-2xl border bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold">Identitas Toko</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Nama Aplikasi / Toko</label>
                <input type="text" name="app_name" value="{{ $settings['app_name'] }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Simbol Mata Uang</label>
                <input type="text" name="currency" value="{{ $settings['currency'] }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Tarif Pajak (%)</label>
                <input type="number" name="tax_rate" min="0" max="100" step="0.1" value="{{ $settings['tax_rate'] }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Ambang Batas Stok Rendah</label>
                <input type="number" name="low_stock_threshold" min="0" value="{{ $settings['low_stock_threshold'] }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium">Catatan Kaki Struk</label>
                <input type="text" name="footer_note" value="{{ $settings['footer_note'] }}" class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
        </div>
    </div>
    <button type="submit" class="rounded-lg bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan Pengaturan</button>
</form>
@endsection
