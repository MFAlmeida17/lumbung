<?php
namespace Database\Seeders;
use App\Models\{Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach ([['Hj. Siti Rahma', 'admin'], ['Bambang Hermawan', 'gudang'], ['Dewi Lestari', 'kasir']] as [$n, $u]) {
            User::forceCreate(['name' => $n, 'username' => $u, 'email' => "$u@lumbung.local", 'password' => Hash::make("$u-ganti-sekarang"), 'role' => $u]);
        }
        $admin = User::where('username', 'admin')->first();
        foreach ([['BRS-5K', 'Beras medium 5 kg', 'Sembako', 'karung', 58000, 65000, 20, 60], ['MNY-1L', 'Minyak goreng 1 L', 'Sembako', 'botol', 15500, 18000, 30, 80],
                  ['GLA-1K', 'Gula pasir 1 kg', 'Sembako', 'kg', 14000, 17000, 25, 20], ['TEH-25', 'Teh celup isi 25', 'Minuman', 'kotak', 5500, 8000, 20, 90]] as $x) {
            $p = Product::create(['sku' => $x[0], 'name' => $x[1], 'category' => $x[2], 'unit' => $x[3], 'buy_price' => $x[4], 'sell_price' => $x[5], 'min_stock' => $x[6]]);
            $p->movements()->create(['type' => 'IN', 'qty' => $x[7], 'moved_at' => today()->subDays(9), 'note' => 'Stok awal', 'user_id' => $admin->id]);
        }
    }
}
