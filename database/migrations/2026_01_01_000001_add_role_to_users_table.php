<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['admin', 'customer', 'staff'])->default('customer')->after('password');
            $t->string('phone', 20)->nullable()->after('email');
            $t->text('address')->nullable()->after('phone');
        });
    }
    public function down(): void {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'phone', 'address']));
    }
};
