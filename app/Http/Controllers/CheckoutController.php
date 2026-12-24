<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart, protected OrderService $orders)
    {
    }

    public function create(Request $request): View|RedirectResponse
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống, hãy chọn sản phẩm trước khi đặt hàng.');
        }

        $subtotal = $this->cart->subtotal($items);
        $shipping = $this->cart->shippingFee($subtotal);

        return view('checkout.create', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'user' => $request->user(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->orders->placeOrder($request->user(), $request->validated());
        } catch (ValidationException $e) {
            // Lỗi nghiệp vụ (hết hàng, giỏ trống): quay lại giỏ hàng kèm thông báo
            return redirect()->route('cart.index')->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('account.orders.show', $order)
            ->with('success', 'Đặt hàng thành công. Mã đơn của bạn là '.$order->code.'.');
    }
}
