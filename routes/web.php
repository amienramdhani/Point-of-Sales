<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect sesuai role setelah login
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->hasRole('kasir')) {
        return redirect()->route('kasir.dashboard');
    } elseif ($user->hasRole('waiter')) {
        return redirect()->route('waiter.dashboard');
    } elseif ($user->hasRole('kitchen')) {
        return redirect()->route('kitchen.dashboard');
    }

    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // Category Routes
    Route::resource('/categories', \App\Http\Controllers\Admin\CategoryController::class);
    // Menus Routes
    Route::resource('/menus', \App\Http\Controllers\Admin\MenuController::class);
    // Tables Routes
    Route::resource('tables', \App\Http\Controllers\Admin\TableController::class);
    Route::post('tables/{table}/update-status', [\App\Http\Controllers\Admin\TableController::class, 'updateStatus'])
        ->name('tables.update-status');

     // User Management Routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])
        ->name('users.toggle-status');

    // Report Routes
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/sales', [\App\Http\Controllers\Admin\ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/menu', [\App\Http\Controllers\Admin\ReportController::class, 'menu'])->name('reports.menu');
    Route::get('/reports/export-pdf', [\App\Http\Controllers\Admin\ReportController::class, 'exportPDF'])->name('reports.export-pdf');
});

// Kasir Routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('dashboard');

    // Order Routes
    Route::get('/orders', [\App\Http\Controllers\Kasir\OrderController::class, 'index'])->name('orders.index');
    Route::post('orders/select-menu', [\App\Http\Controllers\Kasir\OrderController::class, 'selectMenu'])->name('orders.select-menu');
    Route::get('/orders/create', [\App\Http\Controllers\Kasir\OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [\App\Http\Controllers\Kasir\OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}/edit', [\App\Http\Controllers\Kasir\OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}', [\App\Http\Controllers\Kasir\OrderController::class, 'update'])->name('orders.update');
    Route::get('/orders/{order}', [\App\Http\Controllers\Kasir\OrderController::class, 'show'])->name('orders.show');
    Route::delete('orders/{order}', [\App\Http\Controllers\Kasir\OrderController::class, 'destroy'])->name('orders.destroy');
    Route::post('/orders/{order}/update-status', [\App\Http\Controllers\Kasir\OrderController::class, 'updateStatus'])->name('orders.update-status');

    // Transaction Routes
    Route::get('/transactions', [\App\Http\Controllers\Kasir\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/pending-orders', [\App\Http\Controllers\Kasir\TransactionController::class, 'pendingOrders'])->name('transactions.pending-orders');
    Route::get('/transactions/create/{order}', [\App\Http\Controllers\Kasir\TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions/{order}', [\App\Http\Controllers\Kasir\TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [\App\Http\Controllers\Kasir\TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/print', [\App\Http\Controllers\Kasir\TransactionController::class, 'print'])->name('transactions.print');
    Route::post('/transactions/{transaction}/cancel', [\App\Http\Controllers\Kasir\TransactionController::class, 'cancel'])->name('transactions.cancel');
});

// Waiter Routes
Route::middleware(['auth', 'role:waiter'])->prefix('waiter')->name('waiter.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'waiter'])->name('dashboard');

    // Custom routes HARUS di atas resource route
    Route::post('/orders/select-menu', [\App\Http\Controllers\Waiter\OrderController::class, 'selectMenu'])->name('orders.select-menu');
    Route::get('/orders/{order}/data', [\App\Http\Controllers\Waiter\OrderController::class, 'getOrderData'])->name('orders.data');
    Route::post('/orders/{order}/update-status', [\App\Http\Controllers\Waiter\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/{order}/print', [\App\Http\Controllers\Waiter\OrderController::class, 'print'])->name('orders.print');

    // Resource route di paling bawah
    Route::resource('orders', \App\Http\Controllers\Waiter\OrderController::class);
});


// Kitchen Routes
Route::middleware(['auth', 'role:kitchen'])->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kitchen'])->name('dashboard');

    Route::get('/orders', [\App\Http\Controllers\Kitchen\KitchenController::class, 'index'])->name('orders.index');
    Route::get('/orders/data', [\App\Http\Controllers\Kitchen\KitchenController::class, 'getOrders'])->name('orders.data'); // NEW
    Route::post('/orders/{order}/update-status', [\App\Http\Controllers\Kitchen\KitchenController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::post('/items/{item}/update-status', [\App\Http\Controllers\Kitchen\KitchenController::class, 'updateItemStatus'])->name('items.update-status');
});

require __DIR__.'/auth.php';
