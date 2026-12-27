@extends('layouts.app')
@section('title', $category->name)
@section('header', 'Kategori: '.$category->name)

@section('content')
<div class="rounded-2xl border bg-white p-6 shadow-sm">
    <p class="text-sm text-slate-500">{{ $category->description ?? 'Tanpa deskripsi.' }}</p>
    <h3 class="mb-3 mt-5 font-semibold">Produk dalam kategori ini</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2 text-right">Harga</th><th class="px-3 py-2 text-center">Stok</th></tr>
            </thead>
            <tbody>
            @foreach($category->products as $product)
                <tr class="border-t"><td class="px-3 py-2">{{ $product->name }}</td><td class="px-3 py-2 text-right">{{ money($product->price) }}</td><td class="px-3 py-2 text-center">{{ $product->stock }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <a href="{{ route('categories.index') }}" class="mt-5 inline-block rounded-lg border px-4 py-2 text-sm hover:bg-slate-50">Kembali</a>
</div>
@endsection
