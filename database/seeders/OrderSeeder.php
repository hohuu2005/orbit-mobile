<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Một số đơn hàng mẫu ở đủ các trạng thái để trang quản trị có số liệu.
     */
    public function run(): void
    {
        $customers = User::where('role', UserRole::Customer->value)->get();
        $products = Product::where('stock', '>', 5)->get();
        $statuses = [
            OrderStatus::Completed, OrderStatus::Completed, OrderStatus::Completed, OrderStatus::Shipping,
            OrderStatus::Confirmed, OrderStatus::Pending, OrderStatus::Pending, OrderStatus::Cancelled,
            OrderStatus::Completed, OrderStatus::Shipping, OrderStatus::Pending, OrderStatus::Completed,
        ];

        foreach ($statuses as $i => $status) {
            $customer = $customers[$i % $customers->count()];
            $picked = $products->slice(($i * 3) % ($products->count() - 2), 1 + $i % 2)->values();

            $rows = [];
            $subtotal = 0;
            foreach ($picked as $k => $product) {
                $qty = 1 + ($i + $k) % 2;
                $line = $product->final_price * $qty;
                $subtotal += $line;
                $rows[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->final_price,
                    'quantity' => $qty,
                    'line_total' => $line,
                ];
                if ($status === OrderStatus::Completed) {
                    $product->increment('sold_count', $qty);
                }
                if ($status !== OrderStatus::Cancelled) {
                    $product->decrement('stock', $qty);
                }
            }

            $shipping = $subtotal >= 2_000_000 ? 0 : 30_000;
            $created = now()->subDays(12 - $i)->setTime(9 + $i % 8, 15);

            $order = new Order([
                'code' => sprintf('OB%s-%05d', $created->format('ymd'), $i + 1),
                'user_id' => $customer->id,
                'receiver_name' => $customer->name,
                'receiver_phone' => $customer->phone,
                'shipping_address' => $customer->address,
                'payment_method' => $i % 3 === 0 ? 'bank' : 'cod',
                'status' => $status,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
                'cancel_reason' => $status === OrderStatus::Cancelled ? 'Khách đổi ý, muốn chọn màu khác' : null,
            ]);
            $order->created_at = $created;
            $order->updated_at = $created;
            $order->save();
            $order->items()->createMany($rows);
        }
    }
}
