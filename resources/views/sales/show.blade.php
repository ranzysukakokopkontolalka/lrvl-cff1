@extends('layouts.app')
@section('title', $sale->number)
@section('header', 'Struk '.$sale->number)

@section('content')
<div class="max-w-3xl space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border bg-white p-5 shadow-sm">
        <div class="text-sm">
            <p class="text-lg font-bold">{{ $sale->number }}</p>
            <p class="text-slate-500">{{ $sale->created_at->format('d F Y H:i') }} · Kasir {{ $sale->user->name ?? '-' }}</p>
            <p class="text-slate-500">Pelanggan: {{ $sale->customer_name ?? 'Umum' }} · Metode: {{ ucfirst($sale->payment_method) }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('sales.print', $sale) }}" target="_blank" class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700">🖨 Cetak Struk</a>
            <a href="{{ route('sales.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700">+ Transaksi Baru</a>
            @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('sales.destroy', $sale) }}" onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
                    @csrf @method('DELETE')
                    <button class="rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50">Hapus</button>
                </form>
            @endif
        </div>
    </div>

    <div class="rounded-2xl border bg-white p-5 shadow-sm">
        <table class="w-full text-sm">
            <thead class="text-left text-xs uppercase text-slate-500">
            <tr><th class="py-2">Produk</th><th class="py-2 text-center">Qty</th><th class="py-2 text-right">Harga</th><th class="py-2 text-right">Subtotal</th></tr>
            </thead>
            <tbody>
            @foreach($sale->items as $item)
                <tr class="border-t border-slate-100">
                    <td class="py-2">{{ $item->product->name ?? 'Produk dihapus' }}</td>
                    <td class="py-2 text-center">{{ $item->quantity }}</td>
                    <td class="py-2 text-right">{{ money($item->unit_price) }}</td>
                    <td class="py-2 text-right">{{ money($item->subtotal) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4 space-y-1 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span>{{ money($sale->subtotal) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Pajak</span><span>{{ money($sale->tax) }}</span></div>
            <div class="flex justify-between border-t pt-2 text-base font-bold"><span>Total</span><span class="text-brand-600">{{ money($sale->total) }}</span></div>
            @if(!is_null($sale->paid_amount))
                <div class="flex justify-between"><span class="text-slate-500">Dibayar</span><span>{{ money($sale->paid_amount) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Kembalian</span><span>{{ money(max(0, $sale->paid_amount - $sale->total)) }}</span></div>
            @endif
        </div>
        @if($sale->note)
            <p class="mt-3 rounded-lg bg-slate-50 p-3 text-xs text-slate-500">Catatan: {{ $sale->note }}</p>
        @endif
    </div>
</div>
@endsection
