<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $monthStart = now()->startOfMonth();

        $chart = collect(range(6, 0))->map(function ($i) {
            $day = now()->subDays($i)->startOfDay();
            $total = Sale::whereBetween('created_at', [$day, (clone $day)->endOfDay()])->sum('total');

            return [
                'date' => $day->toDateString(),
                'label' => $day->translatedFormat('d M'),
                'total' => (float) $total,
            ];
        });

        $topProducts = SaleItem::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('product_id')->orderByDesc('qty')->take(5)->get()
            ->map(fn ($row) => [
                'product' => $row->product?->name,
                'quantity_sold' => (int) $row->qty,
            ]);

        return response()->json([
            'revenue_month' => (float) Sale::where('created_at', '>=', $monthStart)->sum('total'),
            'revenue_today' => (float) Sale::whereDate('created_at', today())->sum('total'),
            'transactions_month' => Sale::where('created_at', '>=', $monthStart)->count(),
            'products_total' => Product::active()->count(),
            'low_stock_count' => Product::active()->where('stock', '<=', (int) Setting::get('low_stock_threshold', 10))->count(),
            'sales_chart_7d' => $chart,
            'top_products' => $topProducts,
        ]);
    }
}
