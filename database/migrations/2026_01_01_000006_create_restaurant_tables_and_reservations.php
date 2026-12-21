<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('restaurant_tables', function (Blueprint $t) {
            $t->id();
            $t->string('table_number')->unique();
            $t->unsignedInteger('capacity');
            $t->enum('status', ['available', 'occupied'])->default('available');
            $t->timestamps();
        });
        Schema::create('reservations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('restaurant_table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();
            $t->string('name');
            $t->string('phone', 20);
            $t->string('email');
            $t->date('reservation_date');
            $t->time('reservation_time');
            $t->unsignedInteger('guests');
            $t->text('special_requests')->nullable();
            $t->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $t->timestamps();
            // Double booking rok'ta hai: same table + same date + same time
            $t->unique(['restaurant_table_id', 'reservation_date', 'reservation_time'], 'no_double_booking');
        });
    }
    public function down(): void {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('restaurant_tables');
    }
};
