<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
return new class extends Migration {
    public function up(): void {
        Schema::create('suppliers', function (Blueprint $t) {
            $t->id(); $t->string('name', 120); $t->string('phone', 40)->nullable(); $t->string('address')->nullable(); $t->timestamps();
        });
        Schema::table('stock_movements', function (Blueprint $t) {
            $t->string('doc_no', 60)->nullable();
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->string('recipient', 120)->nullable();
        });
        if (DB::getDriverName() === 'pgsql') DB::statement('ALTER TABLE suppliers ENABLE ROW LEVEL SECURITY');
    }
    public function down(): void {
        Schema::table('stock_movements', fn (Blueprint $t) => $t->dropConstrainedForeignId('supplier_id'));
        Schema::table('stock_movements', fn (Blueprint $t) => $t->dropColumn(['doc_no', 'recipient']));
        Schema::dropIfExists('suppliers');
    }
};
