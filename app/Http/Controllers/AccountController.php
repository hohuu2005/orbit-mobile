<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\ProfileRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function orders(Request $request): View
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->paginate(8);

        return view('account.orders', compact('orders'));
    }

    public function showOrder(Order $order): View
    {
        // Khách chỉ xem được đơn của chính mình
        Gate::authorize('view-order', $order);

        $order->load('items.product');

        return view('account.order-show', compact('order'));
    }

    public function cancelOrder(Request $request, Order $order, OrderService $service): RedirectResponse
    {
        Gate::authorize('view-order', $order);

        $data = $request->validate(['cancel_reason' => ['nullable', 'string', 'max:255']]);

        if (! $order->canBeCancelledByCustomer()) {
            return back()->with('error', 'Đơn hàng đã được cửa hàng xử lý nên không tự hủy được. Hãy liên hệ cửa hàng.');
        }

        try {
            $service->changeStatus($order, OrderStatus::Cancelled, $data['cancel_reason'] ?? 'Khách tự hủy');
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'Đã hủy đơn hàng '.$order->code.'.');
    }

    public function profile(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    public function updateProfile(ProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Đã lưu thông tin cá nhân.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Đã đổi mật khẩu.');
    }
}
