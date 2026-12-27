@extends('layouts.guest')
@section('title', 'Masuk')
@section('subtitle', 'Silakan masuk untuk melanjutkan ke kasir dan dashboard')

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none"
               placeholder="admin@tokokita.test">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Kata Sandi</label>
        <input type="password" name="password" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none"
               placeholder="••••••••">
    </div>
    <div class="flex items-center justify-between text-sm">
        <label class="flex items-center gap-2 text-slate-600">
            <input type="checkbox" name="remember" class="rounded"> Ingat saya
        </label>
    </div>
    <button type="submit" class="w-full rounded-lg bg-brand-600 py-2.5 font-semibold text-white transition hover:bg-brand-700">
        Masuk
    </button>
    <p class="text-center text-sm text-slate-600">
        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-brand-600 hover:underline">Daftar kasir baru</a>
    </p>
</form>

<div class="mt-6 rounded-xl bg-slate-50 p-4 text-xs text-slate-600">
    <p class="mb-2 font-semibold text-slate-700">Akun demo bawaan:</p>
    <p>👑 Admin &nbsp;: <code>admin@tokokita.test</code> / <code>admin123</code></p>
    <p>🧾 Kasir : <code>kasir@tokokita.test</code> / <code>kasir123</code></p>
</div>
@endsection
