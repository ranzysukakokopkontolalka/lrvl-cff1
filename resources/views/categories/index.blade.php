@extends('layouts.app')
@section('title', 'Kategori')
@section('header', 'Kategori Produk')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('categories.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Tambah Kategori</a>
</div>
<div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
        <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Deskripsi</th><th class="px-4 py-3 text-center">Jumlah Produk</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($categories as $category)
            <tr class="border-t border-slate-100">
                <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                <td class="px-4 py-3 text-slate-500">{{ Str::limit($category->description, 60) }}</td>
                <td class="px-4 py-3 text-center"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs">{{ $category->products_count }}</span></td>
                <td class="px-4 py-3">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('categories.edit', $category) }}" class="rounded-lg px-2 py-1 text-xs text-sky-600 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg px-2 py-1 text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400">Belum ada kategori.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
