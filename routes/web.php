<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\HostController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

// Redirect root to customer menu
Route::get('/', function () {
    return redirect()->route('pelanggan.menu');
});

// Pelanggan (Customer / Guest) Routes - Public (Tanpa Login)
Route::get('/menu', [PelangganController::class, 'index'])->name('pelanggan.menu');
Route::get('/dine-in/table/{token}', [PelangganController::class, 'scanTable'])->middleware('throttle:order-status')->name('pelanggan.table.scan');
Route::get('/clear-table', [PelangganController::class, 'clearTable'])->name('pelanggan.table.clear');
Route::post('/checkout', [PelangganController::class, 'checkout'])->middleware('throttle:15,1')->name('pelanggan.checkout');
Route::get('/order/{order}/status', [PelangganController::class, 'showStatus'])->middleware('throttle:order-status')->name('pelanggan.order.status');
Route::get('/riwayat', [PelangganController::class, 'history'])->name('pelanggan.order.history');

// Role Redirect Dashboard Route (After Staff Login)
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'kasir') {
        return redirect()->route('kasir.dashboard');
    } elseif ($role === 'kitchen') {
        return redirect()->route('kitchen.dashboard');
    } elseif ($role === 'bar') {
        return redirect()->route('bar.dashboard');
    } elseif ($role === 'host') {
        return redirect()->route('host.dashboard');
    } else {
        return redirect()->route('pelanggan.menu');
    }
})->middleware(['auth'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users CRUD
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('admin.users.index');
    Route::post('/users/store', [AdminController::class, 'userStore'])->name('admin.users.store');
    Route::patch('/users/{user}/update', [AdminController::class, 'userUpdate'])->name('admin.users.update');
    Route::delete('/users/{user}/destroy', [AdminController::class, 'userDestroy'])->name('admin.users.destroy');

    // Categories CRUD
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::patch('/categories/{category}/update', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}/destroy', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Menus CRUD
    Route::get('/menus', [MenuController::class, 'index'])->name('admin.menus.index');
    Route::post('/menus/store', [MenuController::class, 'store'])->name('admin.menus.store');
    Route::patch('/menus/{menu}/update', [MenuController::class, 'update'])->name('admin.menus.update');
    Route::delete('/menus/{menu}/destroy', [MenuController::class, 'destroy'])->name('admin.menus.destroy');

    // Ingredients (Bahan Baku) CRUD & Management
    Route::get('/ingredients', [IngredientController::class, 'index'])->name('admin.ingredients.index');
    Route::post('/ingredients/store', [IngredientController::class, 'store'])->name('admin.ingredients.store');
    Route::patch('/ingredients/{ingredient}/update', [IngredientController::class, 'update'])->name('admin.ingredients.update');
    Route::post('/ingredients/{ingredient}/restock', [IngredientController::class, 'restock'])->name('admin.ingredients.restock');
    Route::delete('/ingredients/{ingredient}/destroy', [IngredientController::class, 'destroy'])->name('admin.ingredients.destroy');
    Route::get('/ingredients/logs', [IngredientController::class, 'logs'])->name('admin.ingredients.logs');

    // Recipes (Resep Menu) Management
    Route::get('/recipes', [RecipeController::class, 'index'])->name('admin.recipes.index');
    Route::get('/recipes/{menu}', [RecipeController::class, 'show'])->name('admin.recipes.show');
    Route::post('/recipes/{menu}/store', [RecipeController::class, 'store'])->name('admin.recipes.store');
    Route::patch('/recipes/{menu}/update-price', [RecipeController::class, 'updatePrice'])->name('admin.recipes.update-price');
    Route::delete('/recipes/{menu}/{recipe}/destroy', [RecipeController::class, 'destroy'])->name('admin.recipes.destroy');

    // Tables CRUD
    Route::get('/tables', [TableController::class, 'index'])->name('admin.tables.index');
    Route::post('/tables/store', [TableController::class, 'store'])->name('admin.tables.store');
    Route::patch('/tables/{table}/update', [TableController::class, 'update'])->name('admin.tables.update');
    Route::delete('/tables/{table}/destroy', [TableController::class, 'destroy'])->name('admin.tables.destroy');
    Route::get('/tables/{table}/print-qr', [TableController::class, 'downloadQr'])->name('admin.tables.print-qr');

    // Orders Management
    Route::get('/orders', [AdminController::class, 'ordersIndex'])->name('admin.orders.index');
    Route::delete('/orders/{order}/destroy', [AdminController::class, 'orderDestroy'])->name('admin.orders.destroy');

    // Reports Management
    Route::get('/reports', [SalesReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/export-pdf', [SalesReportController::class, 'exportPdf'])->middleware('throttle:export')->name('admin.reports.pdf');
    Route::get('/reports/export-excel', [SalesReportController::class, 'exportExcel'])->middleware('throttle:export')->name('admin.reports.excel');
});

// Kasir (Cashier) Panel Routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', [KasirController::class, 'index'])->name('kasir.dashboard');
    Route::post('/orders/{order}/confirm', [KasirController::class, 'confirmOrder'])->name('kasir.orders.confirm');
    Route::patch('/orders/{order}/update-items', [KasirController::class, 'updateOrderItems'])->name('kasir.orders.update-items');
    Route::post('/orders/{order}/mark-paid', [KasirController::class, 'markAsPaid'])->name('kasir.orders.mark-paid');
    Route::get('/orders/{order}/receipt', [KasirController::class, 'printReceipt'])->name('kasir.orders.receipt');
    Route::post('/orders/{order}/print-usb', [KasirController::class, 'printUsbRaw'])->middleware('throttle:kasir-print')->name('kasir.orders.print-usb');
    Route::get('/transactions', [KasirController::class, 'transactions'])->name('kasir.transactions');
    Route::get('/printer-settings', [KasirController::class, 'printerSettings'])->name('kasir.printer-settings');
    Route::post('/printer-settings/test-usb', [KasirController::class, 'testUsbPrint'])->middleware('throttle:kasir-print')->name('kasir.printer-settings.test-usb');
    Route::get('/pos', [KasirController::class, 'pos'])->name('kasir.pos');
    Route::post('/pos/store', [KasirController::class, 'posStore'])->middleware('throttle:30,1')->name('kasir.pos.store');
});

// Kitchen (Dapur Makanan) Panel Routes
Route::middleware(['auth', 'role:kitchen'])->prefix('kitchen')->group(function () {
    Route::get('/dashboard', [KitchenController::class, 'index'])->name('kitchen.dashboard');
    Route::post('/orders/{order}/update-status', [KitchenController::class, 'updateStatus'])->name('kitchen.orders.update-status');
});

// Bar (Minuman) Panel Routes
Route::middleware(['auth', 'role:bar'])->prefix('bar')->group(function () {
    Route::get('/dashboard', [KitchenController::class, 'barIndex'])->name('bar.dashboard');
    Route::post('/orders/{order}/update-status', [KitchenController::class, 'updateStatus'])->name('bar.orders.update-status');
});

// Host (Pelayanan Lapangan) Panel Routes
Route::middleware(['auth', 'role:host'])->prefix('host')->group(function () {
    Route::get('/dashboard', [HostController::class, 'index'])->name('host.dashboard');
    Route::post('/tables/{table}/status', [HostController::class, 'updateTableStatus'])->name('host.tables.update-status');
});

require __DIR__.'/auth.php';
