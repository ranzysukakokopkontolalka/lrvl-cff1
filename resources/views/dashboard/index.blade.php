@extends('layouts.app')
@section('title', 'Dashboard')
@section('header', 'Dashboard Ringkasan')

@section('content')
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Omzet Bulan Ini</p>
        <p class="mt-2 text-2xl font-bold text-brand-600">{{ money($revenueMonth) }}</p>
        <p class="mt-1 text-xs text-slate-400">Total penjualan sejak awal bulan</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Omzet Hari Ini</p>
        <p class="mt-2 text-2xl font-bold text-emerald-600">{{ money($revenueToday) }}</p>
        <p class="mt-1 text-xs text-slate-400">Transaksi berjalan hari ini</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Transaksi Bulan Ini</p>
        <p class="mt-2 text-2xl font-bold text-sky-600">{{ $salesMonth }}</p>
        <p class="mt-1 text-xs text-slate-400">Jumlah struk terbit</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
        <p class="text-sm text-slate-500">Produk Aktif</p>
        <p class="mt-2 text-2xl font-bold text-violet-600">{{ $totalProducts }}</p>
        <p class="mt-1 text-xs text-slate-400">Item siap dijual</p>
    </div>
</div>

@if($lowStockProducts->isNotEmpty())
    <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4">
        <p class="font-semibold text-amber-800">⚠ Stok menipis (di bawah {{ $threshold }} unit)</p>
        <div class="mt-2 flex flex-wrap gap-2 text-sm">
            @foreach($lowStockProducts as $p)
                <span class="rounded-full bg-white px-3 py-1 text-amber-800 border border-amber-200">
                    {{ $p->name }} — sisa {{ $p->stock }}
                </span>
            @endforeach
        </div>
    </div>
@endif

<div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-3">
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200 xl:col-span-2">
        <h2 class="font-semibold">Grafik Omzet 7 Hari Terakhir</h2>
        <canvas id="salesChart" class="mt-4 h-64"></canvas>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
        <h2 class="font-semibold">Produk Terlaris</h2>
        <ol class="mt-3 space-y-2 text-sm">
            @forelse($topProducts as $row)
                <li class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                    <span>{{ $row->product?->name ?? 'Produk terhapus' }}</span>
                    <span class="font-semibold text-brand-600">{{ $row->qty }} pcs</span>
                </li>
            @empty
                <li class="text-slate-400">Belum ada penjualan.</li>
            @endforelse
        </ol>
    </div>
</div>

<div class="mt-4 rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="font-semibold">Transaksi Terakhir</h2>
        <a href="{{ route('sales.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">+ Transaksi Baru</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-3 py-2">No. Struk</th>
                    <th class="px-3 py-2">Waktu</th>
                    <th class="px-3 py-2">Kasir</th>
                    <th class="px-3 py-2">Metode</th>
                    <th class="px-3 py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
            @foreach($recentSales as $sale)
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-3 py-2 font-medium"><a href="{{ route('sales.show', $sale) }}" class="text-brand-600 hover:underline">{{ $sale->number }}</a></td>
                    <td class="px-3 py-2">{{ $sale->created_at->format('d/m H:i') }}</td>
                    <td class="px-3 py-2">{{ $sale->user->name ?? '-' }}</td>
                    <td class="px-3 py-2 capitalize">{{ $sale->payment_method }}</td>
                    <td class="px-3 py-2 text-right font-semibold">{{ money($sale->total) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Omzet (Rp)',
                data: @json($chartData),
                borderColor: '#3b55d9',
                backgroundColor: 'rgba(79,109,245,0.12)',
                fill: true,
                tension: 0.35,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
