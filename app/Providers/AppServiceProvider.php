<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Một đối tượng giỏ hàng dùng chung trong suốt một request
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        // Mẫu phân trang riêng của giao diện
        Paginator::defaultView('partials.pagination');

        // Quyền: khách chỉ xem được đơn của chính mình; nhân viên xem được mọi đơn
        Gate::define('view-order', fn (User $user, Order $order) => $user->isStaff() || $order->user_id === $user->id);
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());

        // @money(1500000) -> 1.500.000 ₫
        Blade::directive('money', fn ($expression) => "<?php echo number_format((int) ($expression), 0, ',', '.').' ₫'; ?>");

        // Số lượng trong giỏ và danh sách so sánh hiển thị trên thanh đầu trang
        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
            $view->with('compareCount', count(session('compare', [])));
            $view->with('navCategories', Category::orderBy('id')->get());
        });
    }
}
