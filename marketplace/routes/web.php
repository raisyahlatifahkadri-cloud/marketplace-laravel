<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\HomeController;

//Route Umum
Route::get('/',[HomeController::class,'index'])
    ->name('home');

Route::get('/products/{id}',
    [ProductController::class, 'show'])
    ->name('products.show');

Route::view('/about','about')
    ->name('about');

//Route Dashboard
Route::get('/dashboard', 
    [DashboardController::class,'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



//route Admin
Route::middleware(['auth','role:admin'])->group(function(){

    Route::get('/admin/dashboard',
            [AdminController::class,'index'])
            ->name('admin.dashboard');

    Route::resource('categories', CategoryController::class);

    Route::get('/reports/products',
        [ReportController::class,'products'])
        ->name('reports.products');

    Route::get('/reports/orders',
        [ReportController::class,'orders'])
        ->name('reports.orders');

    Route::get('/reports/payments',
        [ReportController::class,'payments'])
        ->name('reports.payments');

    //Route pdf admin
    Route::get('/reports/products/pdf',
        [ReportController::class,'productsPdf'])
        ->name('reports.products.pdf');

    Route::get('/reports/orders/pdf',
        [ReportController::class,'ordersPdf'])
        ->name('reports.orders.pdf');

    Route::get('/reports/payments/pdf',
        [ReportController::class,'paymentsPdf'])
        ->name('reports.payments.pdf');

});

//Route Seller
Route::middleware(['auth','role:seller'])->group(function(){

    Route::get('/seller/dashboard',
        [SellerController::class,'index'])
        ->name('seller.dashboard');

    Route::resource('products', ProductController::class);

    Route::get('/products/{id}', [ProductController::class, 'show'])
    ->name('products.show');

});

//Route Customer
Route::middleware(['auth','role:customer'])->group(function(){

    Route::get('/shop',
        [ShopController::class,'index'])
        ->name('shop.index');

    Route::get('/shop/{id}',
    [ShopController::class,'show'])
    ->name('shop.show');

    Route::resource('carts', CartController::class)
        ->only(['index','store','destroy']);

    Route::get('/checkout',
        [CheckoutController::class,'index'])
        ->name('checkout.index');

    Route::post('/checkout',
        [CheckoutController::class,'store'])
        ->name('checkout.store');

    Route::patch('/carts/{cart}', 
        [CartController::class,'update'])
        ->name('carts.update');
    
    Route::resource('orders', OrderController::class)
        ->only(['index','show','destroy']);

    Route::get('/payments/{id}',
        [PaymentController::class,'create'])
        ->name('payments.create');

    Route::post('/payments',
        [PaymentController::class,'store'])
        ->name('payments.store');
});


require __DIR__.'/auth.php';
