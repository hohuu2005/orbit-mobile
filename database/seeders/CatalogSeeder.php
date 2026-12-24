<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * Dữ liệu mẫu để minh họa. Giá và thông số mang tính tham khảo.
     */
    public function run(): void
    {
        $brands = [];
        foreach ([
            ['Apple', 'Mỹ'], ['Samsung', 'Hàn Quốc'], ['Xiaomi', 'Trung Quốc'], ['OPPO', 'Trung Quốc'],
            ['vivo', 'Trung Quốc'], ['Google', 'Mỹ'], ['realme', 'Trung Quốc'], ['Nothing', 'Anh'], ['Anker', 'Trung Quốc'],
        ] as [$name, $country]) {
            $brands[$name] = Brand::create(['name' => $name, 'slug' => Str::slug($name), 'country' => $country])->id;
        }

        $categories = [];
        foreach ([
            ['Điện thoại', 'Điện thoại thông minh các hãng'],
            ['Máy tính bảng', 'Máy tính bảng học tập và giải trí'],
            ['Đồng hồ thông minh', 'Đồng hồ theo dõi sức khỏe'],
            ['Phụ kiện', 'Tai nghe, sạc, pin dự phòng'],
        ] as [$name, $description]) {
            $categories[$name] = Category::create(['name' => $name, 'slug' => Str::slug($name), 'description' => $description])->id;
        }

        // [danh mục, hãng, tên, giá, giá KM, tồn, màu, mã màu, chip, RAM, bộ nhớ, màn hình, pin, camera, nổi bật]
        $products = [
            ['Điện thoại', 'Apple', 'iPhone 16 Pro Max 256GB', 34990000, 31490000, 18, 'Titan sa mạc', '#C2A887', 'Apple A18 Pro', 8, 256, 6.9, 4685, 48, true],
            ['Điện thoại', 'Apple', 'iPhone 16 Pro 128GB', 28990000, 26490000, 12, 'Titan tự nhiên', '#A7A29A', 'Apple A18 Pro', 8, 128, 6.3, 3582, 48, false],
            ['Điện thoại', 'Apple', 'iPhone 16 128GB', 22990000, 20490000, 25, 'Xanh lưu ly', '#6F86D6', 'Apple A18', 8, 128, 6.1, 3561, 48, true],
            ['Điện thoại', 'Apple', 'iPhone 15 128GB', 19990000, 16990000, 9, 'Hồng', '#F2B8C6', 'Apple A16 Bionic', 6, 128, 6.1, 3349, 48, false],
            ['Điện thoại', 'Apple', 'iPhone 16e 128GB', 16990000, null, 14, 'Trắng', '#E9E9EE', 'Apple A18', 8, 128, 6.1, 4005, 48, false],
            ['Điện thoại', 'Samsung', 'Galaxy S25 Ultra 256GB', 33990000, 29990000, 15, 'Xanh titan', '#7C8FA6', 'Snapdragon 8 Elite for Galaxy', 12, 256, 6.9, 5000, 200, true],
            ['Điện thoại', 'Samsung', 'Galaxy S25 256GB', 22990000, 19990000, 20, 'Xanh băng', '#A9D6E5', 'Snapdragon 8 Elite for Galaxy', 12, 256, 6.2, 4000, 50, false],
            ['Điện thoại', 'Samsung', 'Galaxy Z Fold6 256GB', 43990000, 38990000, 4, 'Xanh navy', '#2B3A67', 'Snapdragon 8 Gen 3 for Galaxy', 12, 256, 7.6, 4400, 50, true],
            ['Điện thoại', 'Samsung', 'Galaxy Z Flip6 256GB', 28990000, 22990000, 7, 'Bạc hà', '#9BE3C9', 'Snapdragon 8 Gen 3 for Galaxy', 12, 256, 6.7, 4000, 50, false],
            ['Điện thoại', 'Samsung', 'Galaxy A56 5G 128GB', 9990000, 9290000, 30, 'Xám', '#8E9196', 'Exynos 1580', 8, 128, 6.7, 5000, 50, false],
            ['Điện thoại', 'Samsung', 'Galaxy A16 128GB', 4990000, 4490000, 40, 'Đen', '#2A2A33', 'MediaTek Helio G99', 8, 128, 6.7, 5000, 50, false],
            ['Điện thoại', 'Xiaomi', 'Xiaomi 15 Ultra 512GB', 34990000, 32990000, 6, 'Bạc', '#C9CCD6', 'Snapdragon 8 Elite', 16, 512, 6.7, 5410, 200, true],
            ['Điện thoại', 'Xiaomi', 'Xiaomi 15 256GB', 22990000, 21490000, 11, 'Xanh lá', '#8FD19E', 'Snapdragon 8 Elite', 12, 256, 6.4, 5240, 50, false],
            ['Điện thoại', 'Xiaomi', 'Redmi Note 14 Pro 5G 256GB', 9490000, 8490000, 35, 'Tím', '#9B7BEA', 'Dimensity 7300 Ultra', 8, 256, 6.7, 5110, 200, true],
            ['Điện thoại', 'Xiaomi', 'Redmi 14C 128GB', 3290000, 2990000, 50, 'Xanh dương', '#4F8EF7', 'MediaTek Helio G81 Ultra', 4, 128, 6.9, 5160, 50, false],
            ['Điện thoại', 'Xiaomi', 'POCO X7 Pro 256GB', 9990000, 9490000, 0, 'Vàng', '#F5C518', 'Dimensity 8400 Ultra', 12, 256, 6.7, 6000, 50, false],
            ['Điện thoại', 'OPPO', 'OPPO Find X8 Pro 512GB', 29990000, 27990000, 8, 'Trắng ngọc trai', '#EDEBE6', 'Dimensity 9400', 16, 512, 6.8, 5910, 50, false],
            ['Điện thoại', 'OPPO', 'OPPO Reno13 5G 256GB', 15990000, 14990000, 16, 'Xanh bướm', '#7FB7F2', 'Dimensity 8350', 12, 256, 6.6, 5600, 50, false],
            ['Điện thoại', 'OPPO', 'OPPO Find N5 512GB', 44990000, null, 3, 'Đen', '#1F1F28', 'Snapdragon 8 Elite', 16, 512, 8.1, 5600, 50, false],
            ['Điện thoại', 'Google', 'Pixel 9 Pro 256GB', 25990000, null, 5, 'Hồng thạch anh', '#F0C9D0', 'Google Tensor G4', 16, 256, 6.3, 4700, 50, false],
            ['Điện thoại', 'vivo', 'vivo X200 Pro 512GB', 29990000, 27490000, 10, 'Xám titan', '#8D9099', 'Dimensity 9400', 16, 512, 6.8, 6000, 200, false],
            ['Điện thoại', 'vivo', 'vivo V50 256GB', 12990000, null, 22, 'Đỏ hồng', '#E5637C', 'Snapdragon 7 Gen 3', 12, 256, 6.8, 6000, 50, false],
            ['Điện thoại', 'realme', 'realme 14 Pro+ 5G 256GB', 11990000, 10990000, 13, 'Trắng ngọc', '#E8E6EF', 'Snapdragon 7s Gen 3', 12, 256, 6.8, 6000, 50, false],
            ['Điện thoại', 'Nothing', 'Nothing Phone (3a) 256GB', 9990000, null, 2, 'Trắng', '#F1F1F1', 'Snapdragon 7s Gen 3', 12, 256, 6.8, 5000, 50, false],
            ['Máy tính bảng', 'Apple', 'iPad Air 11 inch M3 128GB', 16990000, 15990000, 10, 'Xanh dương', '#8FB8E8', 'Apple M3', 8, 128, 11.0, 7606, 12, true],
            ['Máy tính bảng', 'Samsung', 'Galaxy Tab S10 Ultra 256GB', 28990000, 25990000, 5, 'Xám', '#7D7F86', 'Dimensity 9300+', 12, 256, 14.6, 11200, 13, false],
            ['Máy tính bảng', 'Xiaomi', 'Xiaomi Pad 7 128GB', 9490000, 8990000, 17, 'Xanh lá', '#9AD1B0', 'Snapdragon 7+ Gen 3', 8, 128, 11.2, 8850, 13, false],
            ['Đồng hồ thông minh', 'Apple', 'Apple Watch Series 10 46mm', 11990000, 10490000, 12, 'Đen bóng', '#23232B', 'Apple S10', null, 64, null, null, null, false],
            ['Đồng hồ thông minh', 'Samsung', 'Galaxy Watch7 44mm', 7990000, 5990000, 9, 'Xanh lá', '#5E7F65', 'Exynos W1000', 2, 32, 1.5, 425, null, false],
            ['Phụ kiện', 'Apple', 'AirPods Pro 2 USB-C', 6190000, 5490000, 28, 'Trắng', '#F4F4F6', 'Apple H2', null, null, null, null, null, false],
            ['Phụ kiện', 'Samsung', 'Galaxy Buds3 Pro', 5490000, 4290000, 19, 'Bạc', '#C7CBD3', null, null, null, null, null, null, false],
            ['Phụ kiện', 'Anker', 'Sạc nhanh Anker Nano 30W', 450000, 390000, 60, 'Trắng', '#FAFAFA', null, null, null, null, null, null, false],
            ['Phụ kiện', 'Xiaomi', 'Pin dự phòng Xiaomi 20000mAh 33W', 690000, null, 45, 'Đen', '#30303A', null, null, null, null, 20000, null, false],
        ];

        foreach ($products as $i => [$category, $brand, $name, $price, $sale, $stock, $color, $hex, $chip, $ram, $storage, $screen, $battery, $camera, $featured]) {
            Product::create([
                'category_id' => $categories[$category],
                'brand_id' => $brands[$brand],
                'sku' => sprintf('OB-%04d', $i + 1),
                'name' => $name,
                'slug' => Str::slug($name),
                'price' => $price,
                'sale_price' => $sale,
                'stock' => $stock,
                'color_name' => $color,
                'color_hex' => $hex,
                'chip' => $chip,
                'ram_gb' => $ram,
                'storage_gb' => $storage,
                'screen_inch' => $screen,
                'battery_mah' => $battery,
                'camera_mp' => $camera,
                'description' => "{$name} chính hãng, bảo hành 12 tháng tại ORBIT. Dữ liệu mẫu dùng cho đồ án, thông số mang tính tham khảo.",
                'is_featured' => $featured,
                'is_active' => true,
            ]);
        }
    }
}
