@extends('layouts.app')
@section('title', 'Profil Saya')
@section('header', 'Profil Saya')

@section('content')
<div class="grid max-w-3xl grid-cols-1 gap-4">
    <div class="rounded-2xl border bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold">Data Diri</h2>
        <form method="POST" action="{{ route('profile.update') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf @method('PATCH')
            <div>
                <label class="mb-1 block text-sm font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Peran</label>
                <input type="text" value="{{ ucfirst($user->role) }}" disabled class="w-full rounded-lg border bg-slate-50 px-3 py-2.5 text-sm text-slate-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Login Terakhir</label>
                <input type="text" value="{{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah' }}" disabled class="w-full rounded-lg border bg-slate-50 px-3 py-2.5 text-sm text-slate-500">
            </div>
            <div class="sm:col-span-2">
                <button class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Perbarui Profil</button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold">Ganti Kata Sandi</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf @method('PUT')
            <div class="sm:col-span-2">
                <label class="mb-1 block text-sm font-medium">Kata Sandi Saat Ini</label>
                <input type="password" name="current_password" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Kata Sandi Baru</label>
                <input type="password" name="password" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Konfirmasi Sandi Baru</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div class="sm:col-span-2">
                <button class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Ganti Kata Sandi</button>
            </div>
        </form>
    </div>
</div>
@endsection
