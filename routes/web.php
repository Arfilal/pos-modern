<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

// Redirect dashboard sesuai role
Route::get('/dashboard', function () {
    return match (auth()->user()?->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'kasir' => redirect()->route('pos.index'),
        'pembeli' => redirect()->route('catalog.index'),
        default => redirect()->route('login'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Admin: akses penuh ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('users', UserManagementController::class)->except(['show']);
        Route::get('/warehouse/movements', [WarehouseController::class, 'movements'])->name('warehouse.movements');
    });

    // --- Admin & Kasir ---
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
        Route::get('/pos/receipt/{invoiceNumber}', [PosController::class, 'receipt'])->name('pos.receipt');
        Route::get('/transactions', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/warehouse/restock', [WarehouseController::class, 'restock'])->name('warehouse.restock');
        Route::post('/warehouse/restock', [WarehouseController::class, 'storeRestock'])->name('warehouse.restock.store');
        Route::get('/warehouse/opname', [WarehouseController::class, 'opname'])->name('warehouse.opname');
        Route::post('/warehouse/opname', [WarehouseController::class, 'storeOpname'])->name('warehouse.opname.store');
    });

    // --- Retur: kasir/admin input & approve, pembeli input (admin approve) ---
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create');
        Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store');
    });
    Route::middleware('role:admin')->group(function () {
        Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
        Route::get('/returns/thanks', fn () => redirect()->route('returns.index'))->name('returns.thanks');
        Route::patch('/returns/{return}/approve', [ReturnController::class, 'approve'])->name('returns.approve');
        Route::patch('/returns/{return}/reject', [ReturnController::class, 'reject'])->name('returns.reject');
    });

    // --- Pembeli: katalog self-order ---
    Route::middleware('role:pembeli')->group(function () {
        Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::post('/catalog/checkout', [CatalogController::class, 'checkout'])->name('catalog.checkout');
        Route::get('/my-orders', [OrderController::class, 'mine'])->name('orders.mine');
        Route::get('/returns/request', [ReturnController::class, 'create'])->name('returns.request');
        Route::post('/buyer/returns', [ReturnController::class, 'store'])->name('buyer.returns.store');
    });

    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Halaman pembayaran simulasi (mode mock Xendit)
    Route::get('/pay/mock/{invoiceNumber}', [CatalogController::class, 'mockPay'])->name('pay.mock');
    Route::post('/pay/mock/{invoiceNumber}/complete', [CatalogController::class, 'mockComplete'])->name('pay.mock.complete');
});

require __DIR__.'/auth.php';
