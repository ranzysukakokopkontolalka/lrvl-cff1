@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('header', 'Tambah Produk Baru')

@section('content')
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
      class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @include('products.form')
    <div class="mt-6 flex gap-2">
        <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Simpan Produk</button>
        <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
