<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();           // mã đơn hàng hiển thị cho khách
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('receiver_name', 100);
            $table->string('receiver_phone', 15);
            $table->string('shipping_address', 255);
            $table->string('note', 500)->nullable();
            $table->string('payment_method', 20)->default('cod'); // cod | bank
            $table->string('status', 20)->default('pending')->index(); // xem App\Enums\OrderStatus
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('shipping_fee')->default(0);
            $table->unsignedBigInteger('total');
            $table->string('cancel_reason', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // Sản phẩm bị xóa thì dòng đơn hàng vẫn giữ tên và giá đã lưu
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name', 150);
            $table->unsignedBigInteger('unit_price');
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('line_total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
