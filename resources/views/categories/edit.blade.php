@extends('layouts.app')
@section('title', 'Ubah Kategori')
@section('header', 'Ubah Kategori')

@section('content')
<form method="POST" action="{{ route('categories.update', $category) }}" class="max-w-xl rounded-2xl border bg-white p-6 shadow-sm">
    @method('PATCH')
    @csrf
    <div class="space-y-4">
        <div>
            <label class="mb-1 block text-sm font-medium">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Deskripsi (opsional)</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="flex gap-2">
            <button class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Perbarui</button>
            <a href="{{ route('categories.index') }}" class="rounded-lg border px-5 py-2.5 text-sm hover:bg-slate-50">Batal</a>
        </div>
    </div>
</form>
@endsection
