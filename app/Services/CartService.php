<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Giỏ hàng lưu trong session dưới dạng [product_id => số lượng].
 * Giá luôn lấy lại từ CSDL khi hiển thị, không tin dữ liệu phía trình duyệt.
 */
class CartService
{
    public const SESSION_KEY = 'cart';
    public const MAX_QTY_PER_ITEM = 5;            // mỗi sản phẩm mua tối đa 5 chiếc một đơn
    public const FREE_SHIPPING_FROM = 2_000_000;  // đơn từ 2 triệu được miễn phí giao hàng
    public const SHIPPING_FEE = 30_000;

    /** @return array<int, int> */
    protected function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    protected function save(array $cart): void
    {
        session([self::SESSION_KEY => $cart]);
    }

    /** Số lượng được phép đặt: không quá tồn kho và không quá giới hạn mỗi đơn. */
    public function allowedQuantity(Product $product, int $wanted): int
    {
        return max(0, min($wanted, $product->stock, self::MAX_QTY_PER_ITEM));
    }

    /** Thêm sản phẩm vào giỏ. Trả về số lượng thực tế trong giỏ sau khi thêm. */
    public function add(Product $product, int $quantity = 1): int
    {
        $cart = $this->raw();
        $new = $this->allowedQuantity($product, ($cart[$product->id] ?? 0) + $quantity);
        if ($new > 0) {
            $cart[$product->id] = $new;
        } else {
            unset($cart[$product->id]);
        }
        $this->save($cart);

        return $new;
    }

    public function update(Product $product, int $quantity): int
    {
        $cart = $this->raw();
        $new = $this->allowedQuantity($product, $quantity);
        if ($new > 0) {
            $cart[$product->id] = $new;
        } else {
            unset($cart[$product->id]);
        }
        $this->save($cart);

        return $new;
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /** Tổng số chiếc trong giỏ (hiển thị trên biểu tượng giỏ hàng). */
    public function count(): int
    {
        return array_sum($this->raw());
    }

    /**
     * Danh sách dòng giỏ hàng kèm thông tin sản phẩm mới nhất.
     * Sản phẩm đã ngừng bán hoặc bị xóa sẽ tự động bị loại khỏi giỏ.
     *
     * @return Collection<int, object{product: Product, quantity: int, line_total: int}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();
        if ($cart === []) {
            return collect();
        }

        $products = Product::active()->with('brand')->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $clean = [];
        $lines = collect();
        foreach ($cart as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                continue;
            }
            $clean[$id] = $qty;
            $lines->push((object) [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $product->final_price * $qty,
            ]);
        }
        if (count($clean) !== count($cart)) {
            $this->save($clean);
        }

        return $lines;
    }

    public function subtotal(?Collection $items = null): int
    {
        return (int) ($items ?? $this->items())->sum('line_total');
    }

    public function shippingFee(int $subtotal): int
    {
        return ($subtotal === 0 || $subtotal >= self::FREE_SHIPPING_FROM) ? 0 : self::SHIPPING_FEE;
    }
}
