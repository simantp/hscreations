<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\OrderConfirmationController;
use App\Http\Controllers\SitemapController;
use App\Livewire\ProductCatalog;
use App\Livewire\ProductDetail;
use App\Livewire\CartPage;
use App\Livewire\QuoteRequestForm;
use App\Livewire\CheckoutPage;

// Home
Route::get('/', [PageController::class, 'home'])->name('home');

// Catalog & Products
Route::get('/products', ProductCatalog::class)->name('products.index');
Route::get('/products/{categorySlug}', ProductCatalog::class)->name('products.category');
Route::get('/products/{categorySlug}/{productSlug}', ProductDetail::class)->name('products.detail');

// Services Pillars
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/services/{slug}', [PageController::class, 'serviceDetail'])->name('services.detail');

// Hyperlocal Locations Hub (Rockdale & Riverwood + St George)
Route::get('/locations', [PageController::class, 'locations'])->name('locations');

// Completed Portfolio Showcase
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');

// Multi-step Custom Quote Wizard
Route::get('/quote', QuoteRequestForm::class)->name('quote');

// Cart & Checkout
Route::get('/cart', CartPage::class)->name('cart');
Route::get('/checkout', CheckoutPage::class)->name('checkout');
Route::get('/order-confirmation/{order_number}', [OrderConfirmationController::class, 'show'])->name('order.confirmation');

// Customer Portal / Order Tracking
Route::get('/account', [PageController::class, 'accountOrders'])->name('account');
Route::get('/account/orders', [PageController::class, 'accountOrders'])->name('account.orders');

// Informational Pages
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Guides & Blog
Route::get('/blog', [PageController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');

// Dynamic XML Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Dynamic Robots.txt & LLMs.txt from Settings
Route::get('/robots.txt', function () {
    $content = setting('robots_txt_custom', "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: " . url('/sitemap.xml'));
    return response($content, 200, ['Content-Type' => 'text/plain']);
})->name('robots.txt');

Route::get('/llms.txt', function () {
    $content = setting('llms_txt_custom', "# HS Creations — Sydney Print & Signage\n> Commercial printing and signage across Rockdale & Riverwood.");
    return response($content, 200, ['Content-Type' => 'text/plain']);
})->name('llms.txt');

// Explicit Catch-All Fallback for Invalid & Non-Existent URLs
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


