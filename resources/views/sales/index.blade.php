@extends('layouts.app')
@section('title', 'Penjualan')
@section('header', 'Riwayat Penjualan')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('sales.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Transaksi Baru</a>
</div>
<div class="overflow-x-auto rounded-2xl border bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
        <tr>
            <th class="px-4 py-3">No. Struk</th>
            <th class="px-4 py-3">Waktu</th>
            <th class="px-4 py-3">Pelanggan</th>
            <th class="px-4 py-3">Kasir</th>
            <th class="px-4 py-3">Metode</th>
            <th class="px-4 py-3 text-right">Total</th>
            <th class="px-4 py-3"></th>
        </tr>
        </thead>
        <tbody>
        @forelse($sales as $sale)
            <tr class="border-t border-slate-100 hover:bg-slate-50">
                <td class="px-4 py-3 font-medium">{{ $sale->number }}</td>
                <td class="px-4 py-3">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-4 py-3">{{ $sale->customer_name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $sale->user->name ?? '-' }}</td>
                <td class="px-4 py-3 capitalize">{{ $sale->payment_method }}</td>
                <td class="px-4 py-3 text-right font-semibold">{{ money($sale->total) }}</td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('sales.show', $sale) }}" class="text-xs text-brand-600 hover:underline">Buka</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $sales->links() }}</div>
@endsection
