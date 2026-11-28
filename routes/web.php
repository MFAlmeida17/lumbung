<?php
use App\Http\Controllers\{AdminController, AuthController, InventoryController as I};
use Illuminate\Support\Facades\Route;
Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/', [I::class, 'dashboard'])->name('dash');
    Route::get('/barang', [I::class, 'products'])->name('products');
    Route::get('/barang/baru', [I::class, 'form'])->name('products.new');
    Route::get('/barang/{product}/ubah', [I::class, 'form'])->name('products.edit');
    Route::post('/barang', [I::class, 'save'])->name('products.store');
    Route::put('/barang/{product}', [I::class, 'save'])->name('products.update');
    Route::delete('/barang/{product}', [I::class, 'destroy'])->name('products.destroy');
    Route::get('/barang/{product}/kartu', [I::class, 'kartu'])->name('kartu');
    Route::get('/ekspor/barang', [I::class, 'exportProducts'])->name('export.products');
    Route::get('/ekspor/mutasi', [I::class, 'exportMoves'])->name('export.moves');
    Route::get('/templat', [I::class, 'template'])->name('template');
    Route::post('/impor', [I::class, 'import'])->name('import');
    Route::get('/mutasi', [I::class, 'moves'])->name('moves');
    Route::post('/mutasi', [I::class, 'storeMove'])->name('moves.store');
    Route::get('/mutasi/{movement}/siapkan', [I::class, 'slip'])->name('slip');
    Route::post('/mutasi/{movement}/siapkan', [I::class, 'prepare'])->name('prepare');
    Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    Route::post('/pengguna', [AdminController::class, 'storeUser'])->name('users.store');
    Route::delete('/pengguna/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/log', [AdminController::class, 'logs'])->name('logs');
});
Route::middleware('auth')->group(function () {
    $e = \App\Http\Controllers\ExtraController::class;
    Route::get('/pemasok', [$e, 'suppliers'])->name('suppliers');
    Route::post('/pemasok', [$e, 'storeSupplier'])->name('suppliers.store');
    Route::delete('/pemasok/{supplier}', [$e, 'destroySupplier'])->name('suppliers.destroy');
    Route::get('/laporan', [$e, 'report'])->name('report');
    Route::get('/akun', [$e, 'account'])->name('account');
    Route::post('/akun/sandi', [$e, 'password'])->name('account.password');
});
