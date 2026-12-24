<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id', 'category_id', 'sku', 'name', 'slug', 'price', 'sale_price', 'stock',
        'image', 'color_name', 'color_hex', 'chip', 'ram_gb', 'storage_gb', 'screen_inch',
        'battery_mah', 'camera_mp', 'description', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'sale_price' => 'integer',
            'stock' => 'integer',
            'sold_count' => 'integer',
            'screen_inch' => 'float',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Dùng slug thay cho id trên đường dẫn cửa hàng: /products/iphone-16-pro-max */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Chỉ lấy sản phẩm đang kinh doanh. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Giá khách thực trả: giá khuyến mãi nếu có và thấp hơn giá niêm yết. */
    public function getFinalPriceAttribute(): int
    {
        return $this->isOnSale() ? $this->sale_price : $this->price;
    }

    public function isOnSale(): bool
    {
        return $this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        return $this->isOnSale() ? (int) round(100 - $this->sale_price / $this->price * 100) : 0;
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }
}
