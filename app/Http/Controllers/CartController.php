<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index(): View
    {
        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal($items);
        $shipping = $this->cart->shippingFee($subtotal);

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
            'freeFrom' => CartService::FREE_SHIPPING_FROM,
            'maxQty' => CartService::MAX_QTY_PER_ITEM,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:'.CartService::MAX_QTY_PER_ITEM]]);

        if (! $product->inStock()) {
            return back()->with('error', '"'.$product->name.'" đã hết hàng.');
        }

        $wanted = (int) ($data['quantity'] ?? 1);
        $before = $this->cart->count();
        $inCart = $this->cart->add($product, $wanted);
        $added = $this->cart->count() - $before;

        if ($added < $wanted) {
            return back()->with('error', 'Chỉ thêm được '.$added.' chiếc. Mỗi đơn mua tối đa '.CartService::MAX_QTY_PER_ITEM.' chiếc và kho còn '.$product->stock.' chiếc "'.$product->name.'".');
        }

        // Nút "Mua ngay" chuyển thẳng tới giỏ hàng
        if ($request->boolean('buy_now')) {
            return redirect()->route('cart.index');
        }

        return back()->with('success', 'Đã thêm "'.$product->name.'" vào giỏ hàng (đang có '.$inCart.' chiếc).');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);

        $new = $this->cart->update($product, (int) $data['quantity']);

        if ($new === 0) {
            return back()->with('success', 'Đã bỏ "'.$product->name.'" khỏi giỏ hàng.');
        }
        if ($new < (int) $data['quantity']) {
            return back()->with('error', 'Số lượng "'.$product->name.'" được điều chỉnh về '.$new.' chiếc (giới hạn mỗi đơn hoặc tồn kho).');
        }

        return back()->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);

        return back()->with('success', 'Đã bỏ "'.$product->name.'" khỏi giỏ hàng.');
    }
}
