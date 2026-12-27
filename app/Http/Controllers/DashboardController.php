<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $monthStart = now()->startOfMonth();

        $revenueMonth = (float) Sale::where('created_at', '>=', $monthStart)->sum('total');
        $revenueToday = (float) Sale::whereDate('created_at', today())->sum('total');
        $salesMonth = Sale::where('created_at', '>=', $monthStart)->count();
        $totalProducts = Product::active()->count();

        $threshold = (int) Setting::get('low_stock_threshold', 10);
        $lowStockProducts = Product::active()->where('stock', '<=', $threshold)
            ->orderBy('stock')->take(6)->get();

        // Grafik 7 hari terakhir
        $days = collect(range(6, 0))->map(fn (int $i) => now()->subDays($i)->startOfDay());
        $salesByDay = Sale::where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')->pluck('total', 'date');

        $chartLabels = $days->map(fn (Carbon $d) => $d->translatedFormat('d M'));
        $chartData = $days->map(fn (Carbon $d) => (float) ($salesByDay[$d->toDateString()] ?? 0));

        $topProducts = SaleItem::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('product_id')->orderByDesc('qty')->take(5)->get();

        $recentSales = Sale::with('user')->latest()->take(6)->get();

        return view('dashboard.index', compact(
            'revenueMonth',
            'revenueToday',
            'salesMonth',
            'totalProducts',
            'lowStockProducts',
            'threshold',
            'chartLabels',
            'chartData',
            'topProducts',
            'recentSales'
        ));
    }
}
