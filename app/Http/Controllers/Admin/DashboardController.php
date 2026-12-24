<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const LOW_STOCK = 5; // tồn kho từ 5 trở xuống thì cảnh báo

    public function index(): View
    {
        $byStatus = Order::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        // Doanh thu 7 ngày gần nhất, chỉ tính đơn đã hoàn thành
        $recentCompleted = Order::where('status', OrderStatus::Completed->value)
            ->where('updated_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['total', 'updated_at']);
        $days = collect(range(6, 0))->map(function ($ago) use ($recentCompleted) {
            $day = now()->subDays($ago);

            return [
                'label' => $day->format('d/m'),
                'revenue' => (int) $recentCompleted->filter(fn ($o) => $o->updated_at->isSameDay($day))->sum('total'),
            ];
        });

        return view('admin.dashboard', [
            'revenue' => (int) Order::where('status', OrderStatus::Completed->value)->sum('total'),
            'orderCount' => Order::count(),
            'pendingCount' => (int) ($byStatus[OrderStatus::Pending->value] ?? 0),
            'productCount' => Product::count(),
            'customerCount' => User::where('role', UserRole::Customer->value)->count(),
            'byStatus' => $byStatus,
            'statuses' => OrderStatus::cases(),
            'days' => $days,
            'maxRevenue' => max(1, $days->max('revenue')),
            'lowStock' => Product::active()->where('stock', '<=', self::LOW_STOCK)->orderBy('stock')->take(8)->get(),
            'recentOrders' => Order::with('user')->latest()->take(6)->get(),
            'topProducts' => Product::where('sold_count', '>', 0)->orderByDesc('sold_count')->take(5)->get(),
        ]);
    }
}
