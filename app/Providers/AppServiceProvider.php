<?php
namespace App\Providers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public const PERM = [
        'admin'  => ['prod', 'del', 'in', 'out', 'adj', 'imp', 'exp', 'usr', 'log'],
        'gudang' => ['prod', 'in', 'out', 'adj', 'imp', 'exp', 'log'],
        'kasir'  => ['out', 'exp'],
    ];
    public function register(): void {}
    // $T tersedia di semua view untuk tanggal Masehi dan Hijriyah
    private function shareDates(): void { view()->share('T', \App\Support\Tgl::class); }
    public function boot(): void {
        $this->shareDates();
        foreach (['prod', 'del', 'in', 'out', 'adj', 'imp', 'exp', 'usr', 'log'] as $p) {
            Gate::define($p, fn ($u) => in_array($p, self::PERM[$u->role] ?? [], true));
        }
    }
}
