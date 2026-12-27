<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user', 'items.product')->latest()->paginate(15);

        return SaleResource::collection($sales);
    }

    public function show(Sale $sale)
    {
        return new SaleResource($sale->load('user', 'items.product'));
    }

    public function store(Request $request, SaleService $service)
    {
        $data = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'payment_method' => 'required|in:tunai,qris,kartu',
            'paid_amount' => 'nullable|numeric|min:0',
            'note' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $sale = $service->create($data, $request->user());

        return (new SaleResource($sale->load('user', 'items.product')))
            ->response()->setStatusCode(201);
    }
}
