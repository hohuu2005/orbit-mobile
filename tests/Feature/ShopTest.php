<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_TC_012_trang_chu_va_trang_chi_tiet_hien_san_pham(): void
    {
        $product = Product::factory()->create(['name' => 'Máy Thử Nghiệm X', 'slug' => 'may-thu-nghiem-x', 'is_featured' => true]);

        $this->get('/')->assertOk()->assertSee('Máy Thử Nghiệm X');
        $this->get('/products/may-thu-nghiem-x')->assertOk()->assertSee($product->sku)->assertSee('Thông số kỹ thuật');
    }

    public function test_TC_013_tim_kiem_theo_tu_khoa(): void
    {
        Product::factory()->create(['name' => 'Sao Hỏa Pro']);
        Product::factory()->create(['name' => 'Sao Kim Lite']);

        $this->get('/products?q=Hỏa')->assertOk()->assertSee('Sao Hỏa Pro')->assertDontSee('Sao Kim Lite');
        $this->get('/products?q=khong-co-may-nay')->assertOk()->assertSee('Không có sản phẩm nào khớp');
    }

    public function test_TC_014_loc_theo_hang_khoang_gia_va_con_hang(): void
    {
        $alpha = Brand::factory()->create(['name' => 'Alpha', 'slug' => 'alpha']);
        $beta = Brand::factory()->create(['name' => 'Beta', 'slug' => 'beta']);
        Product::factory()->create(['name' => 'Alpha Re', 'brand_id' => $alpha->id, 'price' => 5_000_000]);
        Product::factory()->create(['name' => 'Alpha Dat', 'brand_id' => $alpha->id, 'price' => 30_000_000]);
        Product::factory()->create(['name' => 'Beta Het Hang', 'brand_id' => $beta->id, 'price' => 6_000_000, 'stock' => 0]);

        $this->get('/products?brand=alpha')->assertSee('Alpha Re')->assertSee('Alpha Dat')->assertDontSee('Beta Het Hang');
        $this->get('/products?price_max=10000000')->assertSee('Alpha Re')->assertSee('Beta Het Hang')->assertDontSee('Alpha Dat');
        $this->get('/products?price_max=10000000&in_stock=1')->assertSee('Alpha Re')->assertDontSee('Beta Het Hang');
    }

    public function test_TC_015_loc_gia_dung_gia_khuyen_mai(): void
    {
        Product::factory()->create(['name' => 'May Giam Sau', 'price' => 12_000_000, 'sale_price' => 9_000_000]);

        $this->get('/products?price_max=10000000')->assertSee('May Giam Sau');
    }

    public function test_TC_016_sap_xep_theo_gia_tang_dan(): void
    {
        Product::factory()->create(['name' => 'May Dat Nhat', 'price' => 30_000_000]);
        Product::factory()->create(['name' => 'May Re Nhat', 'price' => 3_000_000]);
        Product::factory()->create(['name' => 'May Tam Trung', 'price' => 10_000_000]);

        $this->get('/products?sort=price_asc')->assertSeeInOrder(['May Re Nhat', 'May Tam Trung', 'May Dat Nhat']);
        $this->get('/products?sort=price_desc')->assertSeeInOrder(['May Dat Nhat', 'May Tam Trung', 'May Re Nhat']);
    }

    public function test_TC_017_phan_trang_12_san_pham_moi_trang(): void
    {
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();
        Product::factory()->count(15)->create(['category_id' => $category->id, 'brand_id' => $brand->id]);

        $this->get('/products')->assertOk()->assertSee('Tìm thấy 15 sản phẩm')->assertSee('Đang xem 1 đến 12');
        $this->get('/products?page=2')->assertOk()->assertSee('Đang xem 13 đến 15');
    }

    public function test_TC_018_san_pham_ngung_ban_hoac_khong_ton_tai_tra_ve_404(): void
    {
        Product::factory()->create(['slug' => 'may-ngung-ban', 'is_active' => false]);

        $this->get('/products/may-ngung-ban')->assertNotFound();
        $this->get('/products/khong-ton-tai')->assertNotFound()->assertSee('Không tìm thấy trang');
    }

    public function test_TC_019_tro_ly_chon_may_chi_goi_y_may_trong_ngan_sach_va_con_hang(): void
    {
        $phones = Category::factory()->create(['name' => 'Điện thoại', 'slug' => 'dien-thoai']);
        Product::factory()->create(['name' => 'Pin Trau Gia Tot', 'category_id' => $phones->id, 'price' => 8_000_000, 'battery_mah' => 6000]);
        Product::factory()->create(['name' => 'Pin Thuong', 'category_id' => $phones->id, 'price' => 7_000_000, 'battery_mah' => 4000]);
        Product::factory()->create(['name' => 'Vuot Ngan Sach', 'category_id' => $phones->id, 'price' => 20_000_000, 'battery_mah' => 7000]);
        Product::factory()->create(['name' => 'Da Het Hang', 'category_id' => $phones->id, 'price' => 5_000_000, 'battery_mah' => 6500, 'stock' => 0]);

        $this->get('/advisor?budget=10000000&priority=pin')
            ->assertOk()
            ->assertSeeInOrder(['Pin Trau Gia Tot', 'Pin Thuong'])
            ->assertDontSee('Vuot Ngan Sach')
            ->assertDontSee('Da Het Hang');
    }

    public function test_TC_020_so_sanh_toi_da_ba_san_pham(): void
    {
        $products = Product::factory()->count(4)->create();

        foreach ($products->take(3) as $product) {
            $this->post('/compare/'.$product->slug)->assertSessionHas('success');
        }
        $this->post('/compare/'.$products[3]->slug)->assertSessionHas('error');
        $this->assertCount(3, session('compare'));

        $this->get('/compare')->assertOk()->assertSee($products[0]->name)->assertDontSee($products[3]->name);

        $this->delete('/compare/'.$products[0]->slug);
        $this->assertCount(2, session('compare'));
    }

    public function test_TC_049_loc_danh_muc_va_ram_toi_thieu(): void
    {
        $phones = Category::factory()->create(['name' => 'Điện thoại thử', 'slug' => 'dien-thoai-thu']);
        $accessories = Category::factory()->create(['name' => 'Phụ kiện thử', 'slug' => 'phu-kien-thu']);
        Product::factory()->create(['name' => 'Điện thoại RAM cao', 'category_id' => $phones->id, 'ram_gb' => 12]);
        Product::factory()->create(['name' => 'Điện thoại RAM thấp', 'category_id' => $phones->id, 'ram_gb' => 8]);
        Product::factory()->create(['name' => 'Phụ kiện RAM cao', 'category_id' => $accessories->id, 'ram_gb' => 16]);

        $this->get('/products?category=dien-thoai-thu&ram=12')
            ->assertOk()
            ->assertSee('Điện thoại RAM cao')
            ->assertDontSee('Điện thoại RAM thấp')
            ->assertDontSee('Phụ kiện RAM cao');
    }

    public function test_TC_050_sap_xep_ban_chay_va_giam_gia(): void
    {
        $bestSeller = Product::factory()->create(['name' => 'Bán chạy nhất']);
        $bestSeller->sold_count = 20;
        $bestSeller->save();
        $lessPopular = Product::factory()->create(['name' => 'Bán ít hơn']);
        $lessPopular->sold_count = 2;
        $lessPopular->save();
        $deepDiscount = Product::factory()->create(['name' => 'Giảm sâu nhất', 'price' => 10_000_000, 'sale_price' => 5_000_000]);
        Product::factory()->create(['name' => 'Giảm nhẹ hơn', 'price' => 10_000_000, 'sale_price' => 9_000_000]);

        $this->get('/products?sort=bestseller')
            ->assertSeeInOrder([$bestSeller->name, 'Bán ít hơn']);
        $this->get('/products?sort=discount')
            ->assertSeeInOrder([$deepDiscount->name, 'Giảm nhẹ hơn']);
    }

    public function test_TC_051_san_pham_ngung_ban_khong_hien_tren_cua_hang(): void
    {
        Product::factory()->create(['name' => 'Máy đang bán', 'is_active' => true]);
        Product::factory()->create(['name' => 'Máy đã ẩn', 'is_active' => false]);

        $this->get('/products')->assertSee('Máy đang bán')->assertDontSee('Máy đã ẩn');
        $this->get('/')->assertDontSee('Máy đã ẩn');
    }

    public function test_TC_052_so_sanh_khong_them_trung_va_tu_choi_san_pham_an(): void
    {
        $active = Product::factory()->create();
        $hidden = Product::factory()->create(['is_active' => false]);

        $this->post('/compare/'.$active->slug)->assertSessionHas('success');
        $this->post('/compare/'.$active->slug)->assertSessionHas('success');
        $this->assertSame([$active->id], session('compare'));
        $this->post('/compare/'.$hidden->slug)->assertNotFound();
        $this->assertSame([$active->id], session('compare'));
    }
}
