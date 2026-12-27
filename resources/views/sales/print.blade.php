<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $sale->number }}</title>
    <style>
        body { font-family: 'Courier New', monospace; color: #111; margin: 0; background: #f4f4f4; }
        .receipt { width: 320px; margin: 24px auto; background: #fff; padding: 20px; border-radius: 8px; }
        .center { text-align: center; }
        .row { display: flex; justify-content: space-between; font-size: 12px; margin: 3px 0; }
        .line { border-top: 1px dashed #999; margin: 8px 0; }
        table { width: 100%; font-size: 12px; border-collapse: collapse; }
        td, th { padding: 3px 0; font-size: 12px; }
        .text-right { text-align: right; }
        .toolbar { text-align: center; margin: 12px; }
        .toolbar button { padding: 8px 16px; font-size: 14px; cursor: pointer; }
        @media print { .toolbar { display: none; } body { background: #fff; } .receipt { margin: 0; } }
    </style>
</head>
<body>
<div class="toolbar">
    <button onclick="window.print()">🖨 Cetak / Simpan PDF</button>
    <button onclick="window.close()">Tutup</button>
</div>
<div class="receipt">
    <div class="center">
        <strong>{{ setting_value('app_name', config('app.name')) }}</strong><br>
        <span style="font-size:11px">Jl. Contoh No. 123, Kota Anda</span>
    </div>
    <div class="line"></div>
    <div class="row"><span>No. Struk</span><span>{{ $sale->number }}</span></div>
    <div class="row"><span>Tanggal</span><span>{{ $sale->created_at->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Kasir</span><span>{{ $sale->user->name ?? '-' }}</span></div>
    <div class="row"><span>Pelanggan</span><span>{{ $sale->customer_name ?? 'Umum' }}</span></div>
    <div class="row"><span>Metode</span><span>{{ strtoupper($sale->payment_method) }}</span></div>
    <div class="line"></div>
    <table>
        @foreach($sale->items as $item)
            <tr>
                <td colspan="2">{{ $item->product->name ?? 'Produk' }}</td>
            </tr>
            <tr>
                <td style="padding-left:10px">{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <div class="line"></div>
    <div class="row"><span>Subtotal</span><span>{{ number_format($sale->subtotal, 0, ',', '.') }}</span></div>
    <div class="row"><span>Pajak</span><span>{{ number_format($sale->tax, 0, ',', '.') }}</span></div>
    <div class="row" style="font-weight:bold"><span>TOTAL</span><span>{{ number_format($sale->total, 0, ',', '.') }}</span></div>
    @if(!is_null($sale->paid_amount))
        <div class="row"><span>Dibayar</span><span>{{ number_format($sale->paid_amount, 0, ',', '.') }}</span></div>
        <div class="row"><span>Kembalian</span><span>{{ number_format(max(0, $sale->paid_amount - $sale->total), 0, ',', '.') }}</span></div>
    @endif
    <div class="line"></div>
    <div class="center" style="font-size:11px">
        {{ setting_value('footer_note', 'Terima kasih telah berbelanja!') }}<br>
        ~~~~
    </div>
</div>
</body>
</html>
