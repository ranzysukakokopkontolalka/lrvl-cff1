@extends('layouts.app')
@section('title', 'Produk')
@section('header', 'Daftar Produk')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
        <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700">Cari</button>
    </form>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('products.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Produk</a>
    @endif
</div>

<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
        <tr>
            <th class="px-4 py-3">Produk</th>
            <th class="px-4 py-3">Kategori</th>
            <th class="px-4 py-3 text-right">Harga</th>
            <th class="px-4 py-3 text-center">Stok</th>
            <th class="px-4 py-3 text-center">Status</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
            <tr class="border-t border-slate-100 hover:bg-slate-50">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        @if($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-10 w-10 rounded-lg object-cover">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-400">🛒</div>
                        @endif
                        <div>
                            <p class="font-medium">{{ $product->name }}</p>
                            <p class="text-xs text-slate-400">{{ Str::limit($product->description, 50) }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3">{{ $product->category->name ?? '-' }}</td>
                <td class="px-4 py-3 text-right font-medium">{{ money($product->price) }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="rounded-full px-2 py-0.5 text-xs {{ $product->stock <= 10 ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">{{ $product->stock }}</span>
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="rounded-full px-2 py-0.5 text-xs {{ $product->status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-500' }}">{{ ucfirst($product->status) }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('products.show', $product) }}" class="rounded-lg px-2 py-1 text-xs text-brand-600 hover:underline">Lihat</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('products.edit', $product) }}" class="rounded-lg px-2 py-1 text-xs text-sky-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg px-2 py-1 text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
