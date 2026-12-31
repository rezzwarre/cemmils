<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', 'month');

        $pendingConfirmationCount = Order::where('status', Order::STATUS_AWAITING_CONFIRMATION)->count();
        $processingCount = Order::where('status', Order::STATUS_PROCESSING)->count();
        $activeProductsCount = Product::where('is_active', true)->count();

        $completedOrdersQuery = Order::where('status', Order::STATUS_COMPLETED);
        $this->applyPeriodFilter($completedOrdersQuery, $period, 'completed_at');

        $totalRevenue = (int) (clone $completedOrdersQuery)->sum('total');
        $completedOrdersCount = (clone $completedOrdersQuery)->count();

        $topProducts = OrderItem::select(
            'product_name',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_sales')
        )
            ->whereHas('order', function ($query) use ($period) {
                $query->where('status', Order::STATUS_COMPLETED);
                $this->applyPeriodFilter($query, $period, 'completed_at');
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'period',
            'pendingConfirmationCount',
            'processingCount',
            'activeProductsCount',
            'totalRevenue',
            'completedOrdersCount',
            'topProducts',
            'recentOrders'
        ));
    }

    private function applyPeriodFilter($query, string $period, string $column): void
    {
        match ($period) {
            'today' => $query->whereDate($column, today()),
            'week' => $query->where($column, '>=', now()->subDays(7)),
            'month' => $query->where($column, '>=', now()->startOfMonth()),
            default => null,
        };
    }
}
