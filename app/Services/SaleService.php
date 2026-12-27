<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /**
     * Buat transaksi penjualan beserta itemnya, kurangi stok, hitung pajak.
     *
     * @param  array  $data  {customer_name, payment_method, paid_amount, items:[{product_id, quantity}], note}
     */
    public function create(array $data, $user): Sale
    {
        return DB::transaction(function () use ($data, $user) {
            $items = collect($data['items'] ?? [])
                ->filter(fn (array $row) => (int) ($row['quantity'] ?? 0) > 0);

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Minimal satu item produk harus dipilih.']);
            }

            $subtotal = 0;
            $lines = [];

            foreach ($items as $row) {
                $product = Product::active()->find($row['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items.'.$row['product_id'] => 'Produk tidak ditemukan atau sedang nonaktif.',
                    ]);
                }

                $quantity = (int) $row['quantity'];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items.'.$row['product_id'] => "Stok {$product->name} hanya tersisa {$product->stock}.",
                    ]);
                }

                $subtotal += $product->price * $quantity;
                $lines[] = compact('product', 'quantity');
            }

            $taxRate = Setting::taxRate();
            $tax = round($subtotal * $taxRate / 100, 2);
            $total = round($subtotal + $tax, 2);

            $sale = Sale::create([
                'number' => null,
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'] ?? null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => isset($data['paid_amount']) && $data['paid_amount'] !== '' ? (float) $data['paid_amount'] : null,
                'payment_method' => $data['payment_method'] ?? 'tunai',
                'note' => $data['note'] ?? null,
            ]);

            foreach ($lines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $line['quantity'],
                ]);
                $product->decrement('stock', $line['quantity']);
            }

            return $sale->load('items.product', 'user');
        });
    }
}
