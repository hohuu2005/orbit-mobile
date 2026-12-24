<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function productData(array $override = []): array
    {
        return array_merge([
            'sku' => 'OB-9001',
            'name' => 'Máy Mới Nhập',
            'brand_id' => Brand::factory()->create()->id,
            'category_id' => Category::factory()->create()->id,
            'price' => 9_990_000,
            'sale_price' => 8_990_000,
            'stock' => 7,
            'color_name' => 'Tím',
            'color_hex' => '#5B3DF5',
            'chip' => 'Chip A',
            'ram_gb' => 8,
            'storage_gb' => 256,
            'screen_inch' => 6.7,
            'battery_mah' => 5000,
            'camera_mp' => 50,
            'description' => 'Mô tả',
            'is_active' => 1,
            'is_featured' => 0,
        ], $override);
    }

    private function orderFor(Product $product, int $quantity = 2, OrderStatus $status = OrderStatus::Pending): Order
    {
        $order = Order::create([
            'code' => 'OBTEST-'.fake()->unique()->numerify('####'),
            'user_id' => User::factory()->create()->id,
            'receiver_name' => 'Khách Thử', 'receiver_phone' => '0900000000', 'shipping_address' => 'Số 1 đường Thử, Hà Nội',
            'payment_method' => 'cod', 'status' => $status,
            'subtotal' => $product->final_price * $quantity, 'shipping_fee' => 0, 'total' => $product->final_price * $quantity,
        ]);
        $order->items()->create([
            'product_id' => $product->id, 'product_name' => $product->name, 'unit_price' => $product->final_price,
            'quantity' => $quantity, 'line_total' => $product->final_price * $quantity,
        ]);

        return $order;
    }

    // ---------- Phân quyền ----------

    public function test_TC_031_khach_hang_khong_vao_duoc_trang_quan_tri(): void
    {
        $customer = User::factory()->create();

        foreach (['/admin', '/admin/products', '/admin/orders', '/admin/brands', '/admin/categories', '/admin/users'] as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }
        $this->actingAs($customer)->post('/admin/products', $this->productData())->assertForbidden();
        $this->assertSame(0, Product::count());
    }

    public function test_TC_032_nhan_vien_quan_ly_hang_va_don_nhung_khong_quan_ly_nguoi_dung(): void
    {
        $staff = User::factory()->staff()->create();
        $target = User::factory()->create();

        foreach (['/admin', '/admin/products', '/admin/orders', '/admin/brands', '/admin/categories'] as $url) {
            $this->actingAs($staff)->get($url)->assertOk();
        }
        $this->actingAs($staff)->get('/admin/users')->assertForbidden();
        $this->actingAs($staff)->patch('/admin/users/'.$target->id.'/role', ['role' => 'admin'])->assertForbidden();
        $this->assertSame(UserRole::Customer, $target->fresh()->role);
    }

    public function test_TC_033_quan_tri_vien_doi_vai_tro_va_khoa_tai_khoan_nguoi_khac_nhung_khong_tu_khoa_minh(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($target->email);

        $this->patch('/admin/users/'.$target->id.'/role', ['role' => 'staff'])->assertSessionHas('success');
        $this->assertSame(UserRole::Staff, $target->fresh()->role);

        $this->patch('/admin/users/'.$target->id.'/role', ['role' => 'giam-doc'])->assertSessionHasErrors('role');

        $this->patch('/admin/users/'.$target->id.'/toggle')->assertSessionHas('success');
        $this->assertFalse($target->fresh()->is_active);

        $this->patch('/admin/users/'.$admin->id.'/role', ['role' => 'customer'])->assertSessionHas('error');
        $this->patch('/admin/users/'.$admin->id.'/toggle')->assertSessionHas('error');
        $this->assertSame(UserRole::Admin, $admin->fresh()->role);
        $this->assertTrue($admin->fresh()->is_active);
    }

    // ---------- Sản phẩm ----------

    public function test_TC_034_them_sua_san_pham(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->post('/admin/products', $this->productData(['sku' => 'ob-9001']))
            ->assertRedirect('/admin/products')->assertSessionHas('success');

        $product = Product::where('sku', 'OB-9001')->firstOrFail();   // mã được tự chuyển thành chữ in hoa
        $this->assertSame('may-moi-nhap', $product->slug);
        $this->assertSame(8_990_000, $product->final_price);

        $this->put('/admin/products/'.$product->slug, $this->productData([
            'brand_id' => $product->brand_id, 'category_id' => $product->category_id,
            'name' => 'Máy Đổi Tên', 'sale_price' => '', 'stock' => 0,
        ]))->assertSessionHasNoErrors();

        $product->refresh();
        $this->assertSame('may-doi-ten', $product->slug);
        $this->assertNull($product->sale_price);
        $this->assertSame(0, $product->stock);
        $this->get('/admin/products?q=OB-9001&state=out')->assertOk()->assertSee('Máy Đổi Tên');
    }

    public function test_TC_035_san_pham_bao_loi_khi_bo_trong_sai_dinh_dang_hoac_trung_ma(): void
    {
        $staff = User::factory()->staff()->create();
        Product::factory()->create(['sku' => 'OB-0001']);

        $this->actingAs($staff)->post('/admin/products', [])
            ->assertSessionHasErrors(['sku', 'name', 'brand_id', 'category_id', 'price', 'stock', 'color_hex']);

        $this->post('/admin/products', $this->productData(['sku' => 'OB-0001']))->assertSessionHasErrors('sku');
        $this->post('/admin/products', $this->productData(['sku' => 'mã có dấu']))->assertSessionHasErrors('sku');
        $this->post('/admin/products', $this->productData(['price' => 'mười triệu']))->assertSessionHasErrors('price');
        $this->post('/admin/products', $this->productData(['price' => -5]))->assertSessionHasErrors('price');
        $this->post('/admin/products', $this->productData(['sale_price' => 99_000_000]))->assertSessionHasErrors('sale_price');
        $this->post('/admin/products', $this->productData(['stock' => -1]))->assertSessionHasErrors('stock');
        $this->post('/admin/products', $this->productData(['brand_id' => 99999]))->assertSessionHasErrors('brand_id');
        $this->post('/admin/products', $this->productData(['color_hex' => 'tím']))->assertSessionHasErrors('color_hex');
        $this->post('/admin/products', $this->productData(['image' => UploadedFile::fake()->create('virus.exe', 10)]))->assertSessionHasErrors('image');

        $this->assertSame(1, Product::count());
        $this->get('/admin/products/khong-ton-tai/edit')->assertNotFound();
    }

    public function test_TC_036_tai_anh_san_pham(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->post('/admin/products', $this->productData([
            'image' => UploadedFile::fake()->image('may.png', 300, 600),
        ]))->assertSessionHasNoErrors();

        $product = Product::firstOrFail();
        $this->assertStringStartsWith('uploads/products/', $product->image);
        $this->assertFileExists(public_path($product->image));
        File::delete(public_path($product->image));
    }

    public function test_TC_037_xoa_san_pham_chua_ban_thi_xoa_han_da_ban_thi_chi_ngung_ban(): void
    {
        $staff = User::factory()->staff()->create();
        $fresh = Product::factory()->create();
        $sold = Product::factory()->create();
        $this->orderFor($sold);

        $this->actingAs($staff)->delete('/admin/products/'.$fresh->slug)->assertSessionHas('success');
        $this->assertNull(Product::find($fresh->id));

        $this->delete('/admin/products/'.$sold->slug)->assertSessionHas('success');
        $this->assertFalse($sold->fresh()->is_active);
    }

    // ---------- Hãng, danh mục ----------

    public function test_TC_038_them_sua_xoa_hang_va_chan_trung_ten(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->post('/admin/brands', ['name' => 'Sao Mai', 'country' => 'Việt Nam'])->assertSessionHas('success');
        $brand = Brand::where('slug', 'sao-mai')->firstOrFail();

        $this->post('/admin/brands', ['name' => 'Sao Mai'])->assertSessionHasErrors('name');
        $this->post('/admin/brands', ['name' => ''])->assertSessionHasErrors('name');

        $this->put('/admin/brands/'.$brand->id, ['name' => 'Sao Mai', 'country' => 'VN'])->assertSessionHasNoErrors();
        $this->assertSame('VN', $brand->fresh()->country);

        $this->delete('/admin/brands/'.$brand->id)->assertSessionHas('success');
        $this->assertNull(Brand::find($brand->id));
    }

    public function test_TC_039_khong_xoa_duoc_hang_hoac_danh_muc_con_san_pham(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create();

        $this->actingAs($staff)->delete('/admin/brands/'.$product->brand_id)->assertSessionHas('error');
        $this->delete('/admin/categories/'.$product->category_id)->assertSessionHas('error');

        $this->assertNotNull(Brand::find($product->brand_id));
        $this->assertNotNull(Category::find($product->category_id));
    }

    public function test_TC_040_them_danh_muc(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->post('/admin/categories', ['name' => 'Máy cũ'])->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['slug' => 'may-cu']);
        $this->post('/admin/categories', ['name' => 'Máy cũ'])->assertSessionHasErrors('name');
    }

    // ---------- Đơn hàng ----------

    public function test_TC_041_xu_ly_don_theo_dung_thu_tu_va_cong_so_luong_da_ban(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['stock' => 8]);
        $order = $this->orderFor($product, 2);

        // Không được nhảy cóc từ chờ xác nhận sang hoàn thành
        $this->actingAs($staff)->patch('/admin/orders/'.$order->id.'/status', ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);

        foreach (['confirmed', 'shipping', 'completed'] as $next) {
            $this->patch('/admin/orders/'.$order->id.'/status', ['status' => $next])->assertSessionHas('success');
        }
        $this->assertSame(OrderStatus::Completed, $order->fresh()->status);
        $this->assertSame(2, $product->fresh()->sold_count);

        // Đơn đã hoàn thành thì không đổi được nữa
        $this->patch('/admin/orders/'.$order->id.'/status', ['status' => 'cancelled', 'cancel_reason' => 'Thử'])->assertSessionHas('error');
        $this->patch('/admin/orders/'.$order->id.'/status', ['status' => 'khong-co'])->assertSessionHasErrors('status');
    }

    public function test_TC_042_huy_don_can_ly_do_va_tra_hang_ve_kho(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['stock' => 8]);
        $order = $this->orderFor($product, 3, OrderStatus::Confirmed);

        $this->actingAs($staff)->patch('/admin/orders/'.$order->id.'/status', ['status' => 'cancelled'])->assertSessionHasErrors('cancel_reason');
        $this->assertSame(8, $product->fresh()->stock);

        $this->patch('/admin/orders/'.$order->id.'/status', ['status' => 'cancelled', 'cancel_reason' => 'Khách không nghe máy'])->assertSessionHas('success');
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(11, $product->fresh()->stock);
    }

    public function test_TC_043_tim_va_loc_don_hang(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create();
        $pending = $this->orderFor($product);
        $done = $this->orderFor($product, 1, OrderStatus::Completed);

        $this->actingAs($staff)->get('/admin/orders?status=pending')->assertSee($pending->code)->assertDontSee($done->code);
        $this->get('/admin/orders?q='.$done->code)->assertSee($done->code)->assertDontSee($pending->code);
        $this->get('/admin/orders/'.$done->id)->assertOk()->assertSee('không đổi được nữa');
        $this->get('/admin/orders/999999')->assertNotFound();
    }

    public function test_TC_058_tao_sua_xoa_danh_muc_va_tao_slug_hang_khong_trung(): void
    {
        $staff = User::factory()->staff()->create();
        $this->actingAs($staff);

        $this->post('/admin/categories', ['name' => 'Danh mục mới', 'description' => 'Mô tả ban đầu'])
            ->assertRedirect('/admin/categories');
        $category = Category::where('slug', 'danh-muc-moi')->firstOrFail();
        $this->put('/admin/categories/'.$category->id, [
            'name' => 'Danh mục đã sửa',
            'description' => 'Mô tả mới',
        ])->assertSessionHas('success');
        $this->assertSame('danh-muc-da-sua', $category->fresh()->slug);
        $this->assertSame('Mô tả mới', $category->fresh()->description);
        $this->delete('/admin/categories/'.$category->id)->assertSessionHas('success');
        $this->assertNull(Category::find($category->id));

        $this->post('/admin/brands', ['name' => 'Sao Mai']);
        $this->post('/admin/brands', ['name' => 'Sao-Mai']);
        $this->assertDatabaseHas('brands', ['slug' => 'sao-mai']);
        $this->assertDatabaseHas('brands', ['slug' => 'sao-mai-2']);
    }

    public function test_TC_059_quan_tri_tim_loc_va_phan_trang_san_pham(): void
    {
        $staff = User::factory()->staff()->create();
        $brand = Brand::factory()->create();
        $category = Category::factory()->create();
        Product::factory()->create([
            'name' => 'Máy khớp điều kiện',
            'sku' => 'OB-FILTER-1',
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'stock' => 0,
        ]);
        Product::factory()->create(['name' => 'Máy khác', 'sku' => 'OB-FILTER-2']);
        Product::factory()->count(10)->create();

        $this->actingAs($staff)->get('/admin/products?q=OB-FILTER-1&state=out')
            ->assertOk()
            ->assertSee('Máy khớp điều kiện')
            ->assertDontSee('Máy khác');
        $this->get('/admin/products?page=2')
            ->assertOk()
            ->assertSee('Đang xem 11 đến 12');
    }

    public function test_TC_060_quan_tri_loc_nguoi_dung_va_mo_khoa_tai_khoan(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['name' => 'Khách mục tiêu', 'email' => 'muctieu@example.com']);
        $staff = User::factory()->staff()->create();
        $locked = User::factory()->locked()->create(['email' => 'khoa@example.com']);

        $this->actingAs($admin)->get('/admin/users?q=muctieu&role=customer')
            ->assertOk()
            ->assertSee($customer->email)
            ->assertDontSee($staff->email);
        $this->patch('/admin/users/'.$locked->id.'/toggle')->assertSessionHas('success');
        $this->assertTrue($locked->fresh()->is_active);
    }

    public function test_TC_061_nhan_vien_duoc_xem_don_khach_khac_nhung_khach_bi_tu_choi(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->create();
        $product = Product::factory()->create();
        $order = $this->orderFor($product);

        $this->actingAs($staff)->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee($order->code);
        $this->actingAs($customer)->get('/admin/orders/'.$order->id)->assertForbidden();
    }

    public function test_TC_062_tong_quan_quan_tri_hien_thi_so_lieu_tu_co_so_du_lieu(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['stock' => 3]);
        $this->orderFor($product, 1, OrderStatus::Pending);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertViewHas('orderCount', 1)
            ->assertViewHas('pendingCount', 1)
            ->assertViewHas('productCount', 1)
            ->assertViewHas('customerCount', 1);
    }
}
