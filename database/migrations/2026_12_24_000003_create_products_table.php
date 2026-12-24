<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Không cho xóa hãng / danh mục khi còn sản phẩm (restrictOnDelete)
            $table->foreignId('brand_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('sku', 30)->unique();            // mã sản phẩm, không được trùng
            $table->string('name', 150);
            $table->string('slug', 180)->unique();          // dùng trên đường dẫn
            $table->unsignedBigInteger('price');            // giá niêm yết (đồng)
            $table->unsignedBigInteger('sale_price')->nullable(); // giá khuyến mãi, có thể để trống
            $table->unsignedInteger('stock')->default(0);   // số lượng tồn kho
            $table->unsignedInteger('sold_count')->default(0);
            $table->string('image', 255)->nullable();       // đường dẫn ảnh tải lên (nếu có)
            $table->string('color_name', 40)->nullable();
            $table->string('color_hex', 7)->default('#5B3DF5');
            // Thông số kỹ thuật dùng để lọc, so sánh và gợi ý
            $table->string('chip', 80)->nullable();
            $table->unsignedSmallInteger('ram_gb')->nullable();
            $table->unsignedSmallInteger('storage_gb')->nullable();
            $table->decimal('screen_inch', 3, 1)->nullable();
            $table->unsignedInteger('battery_mah')->nullable();
            $table->unsignedSmallInteger('camera_mp')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);    // false = ngừng kinh doanh, ẩn khỏi cửa hàng
            $table->timestamps();

            $table->index(['is_active', 'price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
