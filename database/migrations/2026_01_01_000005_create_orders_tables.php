<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('customer_name');
            $t->string('email');
            $t->string('phone', 20);
            $t->text('delivery_address')->nullable();
            $t->enum('order_type', ['delivery', 'pickup', 'dine_in'])->default('delivery');
            $t->enum('payment_method', ['cod', 'cash_at_restaurant', 'online'])->default('cod');
            $t->enum('status', ['pending','confirmed','preparing','ready','out_for_delivery','completed','cancelled'])->default('pending');
            $t->decimal('subtotal', 10, 2);
            $t->decimal('tax', 10, 2)->default(0);
            $t->decimal('total', 10, 2);
            $t->text('notes')->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('food_id')->nullable()->constrained('foods')->nullOnDelete();
            $t->string('food_name');
            $t->decimal('price', 10, 2);
            $t->unsignedInteger('quantity');
            $t->decimal('line_total', 10, 2);
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
