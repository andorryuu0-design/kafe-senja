<?php
//bagian manager
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ManagerDashboardController;
//bagian kasir
use App\Http\Controllers\CashierDashboardController;
use App\Http\Controllers\CashierMenuController;
use App\Http\Controllers\CashierOrderController;
use App\Http\Controllers\CustomerPasswordResetController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan logout
Route::get('/login', [StaffAuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [StaffAuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [StaffAuthController::class, 'logout'])
    ->name('logout');

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Arahkan pengguna ke dashboard sesuai role
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        if (Auth::user()->role === 'manajer') {
            return redirect()->route('manajer.dashboard');
        }

        abort(403, 'Akses ditolak.');
    })->name('dashboard');

    // Khusus Kasir
    Route::middleware('role:kasir')
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        Route::get('/dashboard', [CashierDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/menu', [CashierMenuController::class, 'index'])
            ->name('menu.index');
        
        Route::get('/pesanan', [CashierOrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/create', [CashierOrderController::class, 'create'])
            ->name('pesanan.create');

        Route::post('/pesanan', [CashierOrderController::class, 'store'])
            ->name('pesanan.store');

        Route::get('/pesanan/{order}', [CashierOrderController::class, 'show'])
            ->name('pesanan.show');

        Route::patch('/pesanan/{order}/status', [CashierOrderController::class, 'updateStatus'])
            ->name('pesanan.status');

        Route::post('/pesanan/{order}/cancel', [CashierOrderController::class, 'cancel'])
            ->name('pesanan.cancel');

        Route::get('/pelanggan', [CustomerPasswordResetController::class, 'index'])
            ->name('pelanggan.index');

        Route::post('/pelanggan/{customer}/reset-password', [CustomerPasswordResetController::class, 'reset'])
            ->name('pelanggan.reset-password');

    });

    // Khusus Manajer
    Route::middleware('role:manajer')
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {

    // Stok Masuk
        Route::get('/stok-masuk', [StockInController::class, 'index'])
            ->name('stock-in.index');

        Route::get('/stok-masuk/create', [StockInController::class, 'create'])
            ->name('stock-in.create');

        Route::post('/stok-masuk', [StockInController::class, 'store'])
          ->name('stock-in.store');

        // Dashboard Manajer
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])
         ->name('dashboard');

        // Pengelolaan Menu
        Route::resource('menu', MenuController::class)
            ->except(['show', 'destroy']);

        // Mengubah status menu
        Route::patch('/menu/{menu}/status', [MenuController::class, 'toggleStatus'])
            ->name('menu.toggle-status');

        // Memperbarui harga bahan dari Supplier API
        Route::post('/supplier/update-prices', [SupplierController::class, 'updatePrices'])
             ->name('supplier.update-prices');

        // Pengelolaan Bahan Baku
        Route::resource('bahan-baku', IngredientController::class)
            ->except(['show', 'destroy']);

        // Pengelolaan Resep
        Route::resource('resep', RecipeController::class)
       ->parameters(['resep' => 'menu']);
       // Laporan Manajer
        Route::get('/laporan', [ReportController::class, 'index'])
       ->name('laporan.index');

    });

});
