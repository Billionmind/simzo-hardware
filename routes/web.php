<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderViewController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\EcocashWebhookController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ShowroomController;
use Illuminate\Support\Facades\Response;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/media/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    $mimeType = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';

    return Response::make(Storage::disk('public')->get($path), 200, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('media.public');

Route::controller(ShowroomController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/products', 'products')->name('products.index');
    Route::get('/products/{product:slug}', 'product')->name('products.show');
    Route::get('/categories', 'categories')->name('categories.index');
    Route::get('/promotions', 'promotions')->name('promotions.index');
    Route::get('/about', 'about')->name('about');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/quote', 'quote')->name('quote.index');
    Route::get('/orders/{orderNumber}/confirmation', 'orderConfirmation')->name('orders.confirmation');
});

Route::post('/quote/items/{product}', [QuoteController::class, 'addItem'])->name('quote.items.add');
Route::post('/quote/submit', [QuoteController::class, 'submit'])->name('quote.submit');
Route::post('/payments/ecocash/webhook', EcocashWebhookController::class)
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('payments.ecocash.webhook');

Route::redirect('/login', '/admin/login')->name('login');

Route::middleware('auth')->get('/backoffice/quotations/{quotation}/edit', function (\App\Models\Quotation $quotation) {
    return redirect()->route('admin.orders.show', $quotation);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/orders/{quotation}', OrderViewController::class)->name('orders.show');
        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    });
});
