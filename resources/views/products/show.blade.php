@extends('layouts.app')
@section('title', $product->name)
@section('header', 'Detail Produk')

@section('content')
<div class="grid max-w-3xl grid-cols-1 gap-4 md:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:row-span-2">
        @if($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="w-full rounded-xl object-cover">
        @else
            <div class="flex h-48 items-center justify-center rounded-xl bg-slate-100 text-5xl text-slate-300">🛒</div>
        @endif
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
        <h2 class="text-xl font-bold">{{ $product->name }}</h2>
        <p class="text-sm text-slate-500">Kategori: {{ $product->category->name ?? '-' }}</p>
        <dl class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-slate-500">Harga</dt><dd class="font-semibold text-brand-600">{{ money($product->price) }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Stok</dt><dd>{{ $product->stock }} unit</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd>{{ ucfirst($product->status) }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Dibuat</dt><dd>{{ $product->created_at->format('d M Y H:i') }}</dd></div>
        </dl>
        <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>
        <div class="mt-6 flex gap-2">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('products.edit', $product) }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700">Ubah</a>
            @endif
            <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm hover:bg-slate-50">Kembali</a>
        </div>
    </div>
</div>
@endsection
