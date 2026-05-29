<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $sellerId = auth()->id();

        $monthlySales = OrderItem::query()
            ->selectRaw('MONTH(created_at) as month, SUM(seller_earnings) as total')
            ->where('seller_id', $sellerId)
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        return view('seller.dashboard', [
            'totalProducts' => Product::where('seller_id', $sellerId)->count(),

            'totalSales' => OrderItem::where('seller_id', $sellerId)->sum('subtotal'),

            'dailySales' => OrderItem::where('seller_id', $sellerId)
                ->whereDate('created_at', today())
                ->sum('subtotal'),

            'monthlySalesTotal' => OrderItem::where('seller_id', $sellerId)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('subtotal'),

            'sellerEarnings' => OrderItem::where('seller_id', $sellerId)->sum('seller_earnings'),

            'adminCommissions' => OrderItem::where('seller_id', $sellerId)->sum('admin_commission'),

            'recentOrders' => OrderItem::with(['order', 'product'])
                ->where('seller_id', $sellerId)
                ->latest()
                ->take(8)
                ->get(),

            'bestProducts' => Product::withSum('orderItems as sold_count', 'quantity')
                ->where('seller_id', $sellerId)
                ->orderByDesc('sold_count')
                ->take(5)
                ->get(),

            'lowStockProducts' => Product::where('seller_id', $sellerId)
                ->where('stock', '<=', 5)
                ->orderBy('stock')
                ->take(8)
                ->get(),

            'chartLabels' => collect(range(1, 12))
                ->map(fn ($month) => Carbon::create()->month($month)->format('M')),

            'chartData' => collect(range(1, 12))
                ->map(fn ($month) => (float) ($monthlySales[$month] ?? 0)),
        ]);
    }
}