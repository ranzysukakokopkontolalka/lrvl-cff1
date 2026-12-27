@extends('layouts.guest')
@section('title', 'Daftar')
@section('subtitle', 'Buat akun kasir baru')

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none"
               placeholder="Nama kasir">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none"
               placeholder="kasir@toko.test">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Kata Sandi</label>
        <input type="password" name="password" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none"
               placeholder="Minimal 8 karakter">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100 focus:outline-none">
    </div>
    <button type="submit" class="w-full rounded-lg bg-brand-600 py-2.5 font-semibold text-white transition hover:bg-brand-700">
        Daftar Sekarang
    </button>
    <p class="text-center text-sm text-slate-600">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:underline">Masuk di sini</a>
    </p>
</form>
@endsection
