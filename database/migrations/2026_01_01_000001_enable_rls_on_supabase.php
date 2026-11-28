<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
/**
 * Khusus PostgreSQL/Supabase: aktifkan Row Level Security di semua tabel schema public
 * tanpa policy, supaya tabel tidak bisa dibaca lewat Data API (REST) Supabase.
 * Laravel tetap bisa mengakses karena memakai koneksi database langsung.
 * Uji aplikasi setelah migrasi. Tabel yang dibuat belakangan perlu diaktifkan sendiri.
 */
return new class extends Migration {
    public function up(): void {
        if (DB::getDriverName() !== 'pgsql') return;
        DB::unprepared("DO \$\$ DECLARE r record; BEGIN FOR r IN SELECT tablename FROM pg_tables WHERE schemaname='public' LOOP EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', r.tablename); END LOOP; END \$\$;");
    }
    public function down(): void {}
};
