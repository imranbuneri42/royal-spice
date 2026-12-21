<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('foods', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->text('ingredients')->nullable();
            $t->decimal('price', 10, 2);
            $t->decimal('discount_price', 10, 2)->nullable(); // special offer price
            $t->string('image')->nullable();
            $t->boolean('is_available')->default(true);
            $t->boolean('is_popular')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('foods'); }
};
