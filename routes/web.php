<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SidebarItemController as AdminSidebarItemController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{category:slug}', [HomeController::class, 'category'])->name('categories.show');
Route::get('/category/{category:slug}/{product:slug}', [HomeController::class, 'showInCategory'])
    ->name('categories.products.show');
Route::get('/products/{product:slug}', [HomeController::class, 'show'])->name('products.show');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/sync/{product}', [CartController::class, 'syncQuantity'])->name('sync-quantity');
    Route::patch('/update/{product}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{product}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::get('/my-orders/{order}', [OrderController::class, 'showFromEmail'])
    ->middleware('signed')
    ->name('orders.email_view');

Route::middleware('auth')->group(function () {
    Route::get('/checkout/buy', fn () => redirect()->route('cart.index'));
    Route::post('/checkout/buy', [OrderController::class, 'buy'])->name('checkout.buy');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');
});

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->middleware('permission:view dashboard')
            ->name('dashboard');

        Route::middleware('permission:manage categories')->group(function () {
            Route::resource('categories', AdminCategoryController::class)->except(['show']);
            Route::patch('categories/{category}/toggle-status', [AdminCategoryController::class, 'toggleStatus'])
                ->name('categories.toggle-status');
        });

        Route::middleware('permission:manage products')->group(function () {
            Route::post('products/reorder', [AdminProductController::class, 'reorder'])
                ->name('products.reorder');
            Route::resource('products', AdminProductController::class)->except(['show']);
            Route::patch('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])
                ->name('products.toggle-status');
        });

        Route::middleware('permission:manage orders')->group(function () {
            Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
            Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        });

        Route::middleware('permission:manage sidebar')->group(function () {
            Route::get('/sidebar-items', [AdminSidebarItemController::class, 'index'])->name('sidebar-items.index');
            Route::post('/sidebar-items', [AdminSidebarItemController::class, 'store'])->name('sidebar-items.store');
            Route::post('/sidebar-items/reorder', [AdminSidebarItemController::class, 'reorder'])->name('sidebar-items.reorder');
            Route::put('/sidebar-items/{sidebarItem}', [AdminSidebarItemController::class, 'update'])->name('sidebar-items.update');
            Route::delete('/sidebar-items/{sidebarItem}', [AdminSidebarItemController::class, 'destroy'])->name('sidebar-items.destroy');
        });

        Route::middleware('permission:manage roles')->group(function () {
            Route::get('/roles', [AdminRoleController::class, 'index'])->name('roles.index');
            Route::post('/permissions', [AdminRoleController::class, 'storePermission'])->name('permissions.store');
            Route::put('/permissions/{permission}', [AdminRoleController::class, 'updatePermission'])->name('permissions.update');
            Route::delete('/permissions/{permission}', [AdminRoleController::class, 'destroyPermission'])->name('permissions.destroy');
            Route::put('/roles/{role}', [AdminRoleController::class, 'update'])->name('roles.update');
            Route::delete('/roles/{role}', [AdminRoleController::class, 'destroy'])->name('roles.destroy');
        });

        Route::post('/roles', [AdminRoleController::class, 'store'])
            ->middleware('permission:manage users|manage roles')
            ->name('roles.store');

        Route::middleware('permission:manage users')->group(function () {
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });
    });
