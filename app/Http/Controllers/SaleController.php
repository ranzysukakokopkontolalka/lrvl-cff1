<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')->latest()->paginate(12);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::active()->with('category')->orderBy('name')->get();

        $productList = $products->map(fn (Product $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->price,
            'stock' => $p->stock,
        ])->values();

        return view('sales.create', compact('products', 'productList'));
    }

    public function store(StoreSaleRequest $request, SaleService $service)
    {
        $sale = $service->create($request->validated(), auth()->user());

        return redirect()->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->number} berhasil disimpan.");
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product', 'user');

        return view('sales.show', compact('sale'));
    }

    public function print(Sale $sale)
    {
        $sale->load('items.product', 'user');

        return view('sales.print', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        // Kembalikan stok sebelum transaksi dihapus (khusus admin).
        foreach ($sale->items as $item) {
            $item->product?->increment('stock', $item->quantity);
        }

        $sale->items()->delete();
        $sale->delete();

        return redirect()->route('sales.index')->with('success', 'Transaksi dihapus dan stok dikembalikan.');
    }
}
