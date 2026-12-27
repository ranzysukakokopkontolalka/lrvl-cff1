@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('header', 'Kasir / Transaksi Baru')

@section('content')
<form method="POST" action="{{ route('sales.store') }}" id="sale-form">
    @csrf
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
        <!-- Item belanja -->
        <div class="rounded-2xl border bg-white p-5 shadow-sm xl:col-span-2">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-semibold">Item Produk</h2>
                <button type="button" id="add-row" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs text-white hover:bg-slate-700">+ Tambah Baris</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-2">Produk</th>
                        <th class="py-2 w-24">Qty</th>
                        <th class="py-2 text-right">Subtotal</th>
                        <th class="py-2 w-10"></th>
                    </tr>
                    </thead>
                    <tbody id="rows"></tbody>
                </table>
            </div>
        </div>

        <!-- Ringkasan & data pembeli -->
        <div class="space-y-4">
            <div class="rounded-2xl border bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-semibold">Data Pembeli</h2>
                <div class="space-y-3 text-sm">
                    <input type="text" name="customer_name" placeholder="Nama pelanggan (opsional)"
                           class="w-full rounded-lg border px-3 py-2.5 focus:border-brand-500 focus:outline-none">
                    <select name="payment_method" class="w-full rounded-lg border px-3 py-2.5 focus:border-brand-500 focus:outline-none">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="kartu">Kartu Debit/Kredit</option>
                    </select>
                    <input type="number" name="paid_amount" min="0" step="1" placeholder="Jumlah bayar (opsional)"
                           class="w-full rounded-lg border px-3 py-2.5 focus:border-brand-500 focus:outline-none">
                    <textarea name="note" rows="2" placeholder="Catatan struk (opsional)"
                              class="w-full rounded-lg border px-3 py-2.5 focus:border-brand-500 focus:outline-none"></textarea>
                </div>
            </div>

            <div class="rounded-2xl border bg-white p-5 shadow-sm text-sm">
                <div class="flex justify-between py-1"><span class="text-slate-500">Subtotal</span><span id="subtotal">Rp 0</span></div>
                <div class="flex justify-between py-1"><span class="text-slate-500">Pajak ({{ (int) setting_value('tax_rate', 11) }}%)</span><span id="tax">Rp 0</span></div>
                <div class="flex justify-between border-t py-2 text-base font-bold"><span>Total</span><span id="grand-total" class="text-brand-600">Rp 0</span></div>
                <button type="submit" class="mt-3 w-full rounded-lg bg-brand-600 py-3 font-semibold text-white hover:bg-brand-700">Simpan Transaksi</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const products = @json($productList);
    const taxRate = {{ (int) setting_value('tax_rate', 11) }};
    const rows = document.getElementById('rows');

    function formatRupiah(n) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
    }

    function rowTemplate(selectedId = '', qty = 1) {
        const options = products.map(p => `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}" ${p.id == selectedId ? 'selected' : ''}>${p.name} — ${formatRupiah(p.price)} (stok ${p.stock})</option>`).join('');
        return `
            <tr class="row border-t border-slate-100">
                <td class="py-2 pr-2">
                    <select name="items[__INDEX__][product_id]" class="product-select w-full rounded-lg border px-2 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        <option value="">— pilih produk —</option>${options}
                    </select>
                </td>
                <td class="py-2 pr-2">
                    <input type="number" name="items[__INDEX__][quantity]" min="1" value="${qty}" class="qty w-full rounded-lg border px-2 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </td>
                <td class="py-2 text-right subtotal font-medium">Rp 0</td>
                <td class="py-2 text-right">
                    <button type="button" class="remove-row text-red-500 hover:underline">✕</button>
                </td>
            </tr>`;
    }

    function recalc() {
        let subtotal = 0;
        document.querySelectorAll('#rows .row').forEach(row => {
            const select = row.querySelector('.product-select');
            const qty = parseInt(row.querySelector('.qty').value || 0);
            const price = parseFloat(select.selectedOptions[0]?.dataset.price || 0);
            const line = price * qty;
            row.querySelector('.subtotal').textContent = formatRupiah(line);
            subtotal += line;
        });
        const tax = subtotal * taxRate / 100;
        document.getElementById('subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('tax').textContent = formatRupiah(tax);
        document.getElementById('grand-total').textContent = formatRupiah(subtotal + tax);
    }

    function addRow(id = '', qty = 1) {
        const tr = document.createElement('tr');
        tr.className = 'row border-t border-slate-100';
        tr.innerHTML = rowTemplate(id, qty).replaceAll('__INDEX__', Date.now() + Math.random());
        rows.appendChild(tr);
        tr.querySelector('.product-select').addEventListener('change', recalc);
        tr.querySelector('.qty').addEventListener('input', recalc);
        tr.querySelector('.remove-row').addEventListener('click', () => { tr.remove(); recalc(); });
        recalc();
    }

    document.getElementById('add-row').addEventListener('click', () => addRow());
    addRow();
</script>
@endpush
