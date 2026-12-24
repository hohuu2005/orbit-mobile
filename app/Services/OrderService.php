<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Nghiệp vụ đơn hàng: đặt hàng, đổi trạng thái, hủy đơn.
 * Mọi thay đổi tồn kho đều nằm trong transaction để không bị lệch số liệu.
 */
class OrderService
{
    public function __construct(protected CartService $cart)
    {
    }

    /**
     * Tạo đơn hàng từ giỏ hàng hiện tại.
     *
     * @param  array{receiver_name: string, receiver_phone: string, shipping_address: string, note?: ?string, payment_method: string}  $data
     */
    public function placeOrder(User $user, array $data): Order
    {
        $lines = $this->cart->items();
        if ($lines->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Giỏ hàng đang trống.']);
        }

        $order = DB::transaction(function () use ($user, $data, $lines) {
            $subtotal = 0;
            $rows = [];

            foreach ($lines as $line) {
                // Khóa dòng sản phẩm để hai người không mua trùng chiếc cuối cùng
                $product = Product::whereKey($line->product->id)->lockForUpdate()->first();

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm \"{$line->product->name}\" đã ngừng kinh doanh.",
                    ]);
                }
                if ($product->stock < $line->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Sản phẩm \"{$product->name}\" chỉ còn {$product->stock} chiếc, không đủ số lượng bạn đặt.",
                    ]);
                }

                $lineTotal = $product->final_price * $line->quantity;
                $subtotal += $lineTotal;
                $rows[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->final_price,
                    'quantity' => $line->quantity,
                    'line_total' => $lineTotal,
                ];

                $product->decrement('stock', $line->quantity);
            }

            $shipping = $this->cart->shippingFee($subtotal);

            $order = Order::create([
                'code' => $this->generateCode(),
                'user_id' => $user->id,
                'receiver_name' => $data['receiver_name'],
                'receiver_phone' => $data['receiver_phone'],
                'shipping_address' => $data['shipping_address'],
                'note' => $data['note'] ?? null,
                'payment_method' => $data['payment_method'],
                'status' => OrderStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
            ]);
            $order->items()->createMany($rows);

            return $order;
        });

        $this->cart->clear();

        return $order;
    }

    /** Đổi trạng thái đơn theo đúng luồng cho phép trong OrderStatus::nextStatuses(). */
    public function changeStatus(Order $order, OrderStatus $next, ?string $reason = null): Order
    {
        if (! $order->status->canChangeTo($next)) {
            throw ValidationException::withMessages([
                'status' => "Không thể chuyển đơn từ \"{$order->status->label()}\" sang \"{$next->label()}\".",
            ]);
        }

        return DB::transaction(function () use ($order, $next, $reason) {
            $order->load('items');

            if ($next === OrderStatus::Cancelled) {
                // Hủy đơn: trả hàng về kho
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
                $order->cancel_reason = $reason ?: 'Không ghi lý do';
            }

            if ($next === OrderStatus::Completed) {
                // Giao thành công: cộng vào số lượng đã bán
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('sold_count', $item->quantity);
                    }
                }
            }

            $order->status = $next;
            $order->save();

            return $order;
        });
    }

    protected function generateCode(): string
    {
        do {
            $code = 'OB'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
