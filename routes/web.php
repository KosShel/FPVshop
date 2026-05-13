<?php

declare(strict_types=1);

use App\Actions\Cart\AddToCartAction;
use App\Actions\Cart\RemoveFromCartAction;
use App\Actions\Cart\UpdateCartItemQuantityAction;
use App\Actions\Cart\ClearCartAction;
use App\Actions\Cart\ShowCartAction;
use App\Actions\ListProductsAction;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home', [
        'featuredProducts' => Product::limit(3)->get(),
    ]);
})->name('home');

Route::get('/catalogue', ListProductsAction::class)->name('catalogue');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', ShowCartAction::class)->name('show');
    Route::post('/add', AddToCartAction::class)->name('add');
    Route::patch('/update/{cartItemId}', UpdateCartItemQuantityAction::class)->name('update');
    Route::delete('/remove/{cartItemId}', RemoveFromCartAction::class)->name('remove');
    Route::delete('/clear', ClearCartAction::class)->name('clear');
});

Route::get('/checkout', [CheckoutController::class, 'show'])->middleware(['auth'])->name('checkout');

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
