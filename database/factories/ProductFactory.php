<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Điện thoại '.fake()->unique()->numerify('Model ####');

        return [
            'brand_id' => Brand::factory(),
            'category_id' => Category::factory(),
            'sku' => 'SP-'.fake()->unique()->numerify('#####'),
            'name' => $name,
            'slug' => Str::slug($name),
            'price' => 10_000_000,
            'sale_price' => null,
            'stock' => 10,
            'color_name' => 'Tím',
            'color_hex' => '#5B3DF5',
            'chip' => 'Chip thử nghiệm',
            'ram_gb' => 8,
            'storage_gb' => 128,
            'screen_inch' => 6.5,
            'battery_mah' => 5000,
            'camera_mp' => 50,
            'description' => 'Sản phẩm dùng cho kiểm thử.',
            'is_featured' => false,
            'is_active' => true,
        ];
    }
}
