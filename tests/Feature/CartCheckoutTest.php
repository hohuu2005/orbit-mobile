<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function checkoutData(array $override = []): array
    {
        return array_merge([
            'receiver_name' => 'Trần Thị Bình',
            'receiver_phone' => '0987654321',
            'shipping_address' => '55 Giải Phóng, Hai Bà Trưng, Hà Nội',
            'note' => 'Giao giờ hành chính',
            'payment_method' => 'cod',
        ], $override);
    }

    public function test_TC_021_them_cap_nhat_va_bo_san_pham_trong_gio(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->post('/cart/'.$product->slug, ['quantity' => 2])->assertSessionHas('success');
        $this->assertSame([$product->id => 2], session('cart'));

        $this->patch('/cart/'.$product->slug, ['quantity' => 4]);
        $this->assertSame([$product->id => 4], session('cart'));

        $this->get('/cart')->assertOk()->assertSee($product->name)->assertSee('40.000.000');

        $this->delete('/cart/'.$product->slug);
        $this->assertSame([], session('cart'));
        $this->get('/cart')->assertSee('Giỏ hàng đang trống');
    }

    public function test_TC_022_gio_hang_khong_vuot_qua_ton_kho_va_gioi_han_5_chiec(): void
    {
        $few = Product::factory()->create(['stock' => 2]);
        $many = Product::factory()->create(['stock' => 50]);
        $none = Product::factory()->create(['stock' => 0]);

        $this->post('/cart/'.$few->slug, ['quantity' => 3])->assertSessionHas('error');
        $this->assertSame(2, session('cart')[$few->id]);

        $this->post('/cart/'.$many->slug, ['quantity' => 5]);
        $this->post('/cart/'.$many->slug, ['quantity' => 1])->assertSessionHas('error');
        $this->assertSame(5, session('cart')[$many->id]);

        $this->post('/cart/'.$none->slug)->assertSessionHas('error');
        $this->assertArrayNotHasKey($none->id, session('cart'));

        $this->post('/cart/'.$many->slug, ['quantity' => 'abc'])->assertSessionHasErrors('quantity');
        $this->post('/cart/'.$many->slug, ['quantity' => -1])->assertSessionHasErrors('quantity');
    }

    public function test_TC_023_khach_chua_dang_nhap_khong_dat_hang_duoc(): void
    {
        $product = Product::factory()->create();
        $this->post('/cart/'.$product->slug);

        $this->get('/checkout')->assertRedirect('/login');
        $this->post('/checkout', $this->checkoutData())->assertRedirect('/login');
        $this->assertSame(0, Order::count());
    }

    public function test_TC_024_dat_hang_bao_loi_khi_thieu_hoac_sai_thong_tin(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->actingAs($user)->post('/cart/'.$product->slug);

        $this->post('/checkout', [])->assertSessionHasErrors(['receiver_name', 'receiver_phone', 'shipping_address', 'payment_method']);
        $this->post('/checkout', $this->checkoutData(['receiver_phone' => '98765']))->assertSessionHasErrors('receiver_phone');
        $this->post('/checkout', $this->checkoutData(['shipping_address' => 'Hà Nội']))->assertSessionHasErrors('shipping_address');
        $this->post('/checkout', $this->checkoutData(['payment_method' => 'the-tin-dung']))->assertSessionHasErrors('payment_method');

        $this->assertSame(0, Order::count());
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_TC_025_dat_hang_thanh_cong_tru_kho_luu_gia_va_xoa_gio(): void
    {
        $user = User::factory()->create();
        $phone = Product::factory()->create(['name' => 'Máy Chính', 'price' => 12_000_000, 'sale_price' => 10_000_000, 'stock' => 5]);
        $this->actingAs($user)->post('/cart/'.$phone->slug, ['quantity' => 2]);

        $response = $this->post('/checkout', $this->checkoutData());

        $order = Order::with('items')->firstOrFail();
        $response->assertRedirect('/account/orders/'.$order->id);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(20_000_000, $order->subtotal);
        $this->assertSame(0, $order->shipping_fee);          // đơn từ 2 triệu được miễn phí giao hàng
        $this->assertSame(20_000_000, $order->total);
        $this->assertSame('Máy Chính', $order->items[0]->product_name);
        $this->assertSame(10_000_000, $order->items[0]->unit_price);
        $this->assertSame(3, $phone->fresh()->stock);
        $this->assertSame([], session('cart', []));

        // Sau này đổi giá sản phẩm thì đơn cũ vẫn giữ giá lúc đặt
        $phone->update(['sale_price' => null, 'price' => 15_000_000]);
        $this->assertSame(10_000_000, $order->items()->first()->unit_price);
    }

    public function test_TC_026_don_duoi_2_trieu_tinh_phi_giao_hang(): void
    {
        $user = User::factory()->create();
        $cable = Product::factory()->create(['price' => 300_000, 'stock' => 5]);
        $this->actingAs($user)->post('/cart/'.$cable->slug, ['quantity' => 2]);

        $this->post('/checkout', $this->checkoutData());

        $order = Order::firstOrFail();
        $this->assertSame(600_000, $order->subtotal);
        $this->assertSame(30_000, $order->shipping_fee);
        $this->assertSame(630_000, $order->total);
    }

    public function test_TC_027_khong_dat_duoc_khi_kho_khong_con_du_hang(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 3]);
        $this->actingAs($user)->post('/cart/'.$product->slug, ['quantity' => 3]);

        // Người khác mua mất 2 chiếc trước khi khách bấm đặt hàng
        $product->update(['stock' => 1]);

        $this->post('/checkout', $this->checkoutData())->assertRedirect('/cart')->assertSessionHas('error');
        $this->assertSame(0, Order::count());
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_TC_028_khach_chi_xem_duoc_don_cua_chinh_minh(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create();
        $this->actingAs($owner)->post('/cart/'.$product->slug);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::firstOrFail();

        $this->actingAs($owner)->get('/account/orders/'.$order->id)->assertOk()->assertSee($order->code);
        $this->actingAs($other)->get('/account/orders/'.$order->id)->assertForbidden();
        $this->actingAs($other)->patch('/account/orders/'.$order->id.'/cancel')->assertForbidden();
        $this->actingAs($other)->get('/account/orders')->assertOk()->assertDontSee($order->code);
        $this->actingAs($owner)->get('/account/orders/999999')->assertNotFound();
    }

    public function test_TC_029_khach_huy_don_cho_xac_nhan_thi_hang_tra_ve_kho(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);
        $this->actingAs($user)->post('/cart/'.$product->slug, ['quantity' => 2]);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::firstOrFail();
        $this->assertSame(3, $product->fresh()->stock);

        $this->patch('/account/orders/'.$order->id.'/cancel', ['cancel_reason' => 'Đổi ý'])->assertSessionHas('success');

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame('Đổi ý', $order->fresh()->cancel_reason);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_TC_030_khach_khong_tu_huy_duoc_don_da_xac_nhan(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);
        $this->actingAs($user)->post('/cart/'.$product->slug);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::firstOrFail();
        $order->update(['status' => OrderStatus::Confirmed]);

        $this->patch('/account/orders/'.$order->id.'/cancel')->assertSessionHas('error');

        $this->assertSame(OrderStatus::Confirmed, $order->fresh()->status);
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_TC_053_cap_nhat_gio_gioi_han_so_luong_va_xoa_khi_bang_khong(): void
    {
        $product = Product::factory()->create(['stock' => 8]);

        $this->post('/cart/'.$product->slug, ['quantity' => 2]);
        $this->patch('/cart/'.$product->slug, ['quantity' => 99])
            ->assertSessionHas('error');
        $this->assertSame(5, session('cart')[$product->id]);

        $this->patch('/cart/'.$product->slug, ['quantity' => 0])
            ->assertSessionHas('success');
        $this->assertSame([], session('cart'));
        $this->assertSame(8, $product->fresh()->stock);
    }

    public function test_TC_054_san_pham_ngung_ban_duoc_loai_khoi_gio(): void
    {
        $product = Product::factory()->create();
        $this->post('/cart/'.$product->slug);

        $product->update(['is_active' => false]);
        $this->get('/cart')->assertOk()->assertSee('Giỏ hàng đang trống');

        $this->assertSame([], session('cart'));
    }

    public function test_TC_055_checkout_gio_trong_quay_ve_gio_hang(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/checkout')
            ->assertRedirect('/cart')
            ->assertSessionHas('error');
        $this->actingAs($user)->post('/checkout', $this->checkoutData())
            ->assertRedirect('/cart')
            ->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_TC_056_don_dat_dung_muc_mien_phi_giao_hang(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 1_000_000, 'stock' => 2]);
        $this->actingAs($user)->post('/cart/'.$product->slug, ['quantity' => 2]);

        $this->post('/checkout', $this->checkoutData())->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(2_000_000, $order->subtotal);
        $this->assertSame(0, $order->shipping_fee);
        $this->assertSame(2_000_000, $order->total);
        $this->assertSame(0, $product->fresh()->stock);
    }

    public function test_TC_057_dat_hang_chuyen_khoan_luu_ghi_chu_va_thong_tin_nguoi_nhan(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->actingAs($user)->post('/cart/'.$product->slug);

        $this->post('/checkout', $this->checkoutData([
            'receiver_name' => 'Người nhận khác',
            'note' => 'Gọi trước khi giao',
            'payment_method' => 'bank',
        ]))->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame('Người nhận khác', $order->receiver_name);
        $this->assertSame('Gọi trước khi giao', $order->note);
        $this->assertSame('bank', $order->payment_method);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }
}
