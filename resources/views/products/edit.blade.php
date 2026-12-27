@extends('layouts.app')
@section('title', 'Ubah Produk')
@section('header', 'Ubah Produk: '.$product->name)

@section('content')
<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
      class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    @method('PATCH')
    @include('products.form')
    <div class="mt-6 flex gap-2">
        <button type="submit" class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">Perbarui</button>
        <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
