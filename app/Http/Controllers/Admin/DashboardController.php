<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),

            // Admin marketplace earnings: 10% commission from sold products.
            'totalRevenue' => OrderItem::sum('admin_commission'),
        ];

        $latestOrders = Order::query()
            ->with('user:id,name,email')
            ->latest()
            ->take(8)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category:id,name')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(8)
            ->get();

        $monthlyCommissions = OrderItem::query()
            ->selectRaw('MONTH(created_at) as month, SUM(admin_commission) as total')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $chartLabels = [];
        $chartData = [];

        foreach (range(1, 12) as $month) {
            $chartLabels[] = Carbon::create()->month($month)->format('M');
            $chartData[] = (float) ($monthlyCommissions[$month] ?? 0);
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestOrders' => $latestOrders,
            'lowStockProducts' => $lowStockProducts,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}