<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Brand>
 */
class BrandFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Hãng '.fake()->unique()->lexify('??????');

        return ['name' => $name, 'slug' => Str::slug($name), 'country' => 'Việt Nam'];
    }
}
