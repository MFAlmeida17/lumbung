<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username')->nullable()->unique()->after('name');
            $t->string('role', 20)->default('kasir')->after('password');
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('sku')->unique(); $t->string('name');
            $t->string('category')->default('Umum'); $t->string('unit', 20)->default('pcs');
            $t->unsignedInteger('buy_price')->default(0); $t->unsignedInteger('sell_price')->default(0);
            $t->unsignedInteger('min_stock')->default(0); $t->timestamps();
        });
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('type', 10); $t->integer('qty'); $t->date('moved_at')->index();
            $t->string('note')->nullable(); $t->foreignId('user_id')->constrained();
            $t->timestamp('prepared_at')->nullable(); $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action'); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('audit_logs'); Schema::dropIfExists('stock_movements'); Schema::dropIfExists('products');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['username', 'role']));
    }
};
