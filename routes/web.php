<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ShopSingleController;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CouponController;
/*
Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::match(['get', 'post'], '/shop', [ShopController::class, 'index'])->name('shop');
Route::post('/shop/set-filters', [ShopController::class, 'setFilters'])->name('shop.setFilters');
Route::post('/shop/set-price-filter', [ShopController::class, 'setPriceFilter'])->name('shop.setPriceFilter');
Route::get('/shop/{id}', [ShopSingleController::class, 'index'])->name('shop.single');
Route::post('/chat', [ChatBotController::class, 'handle']);
Route::get('/search', [SearchController::class, 'search'])->name('products.search');
Route::get('/coupons-json', [CouponController::class, 'getBlogGiamGiaVouchers']);
Route::post('/apply-coupon', function(\Illuminate\Http\Request $request){
    $voucherId = $request->voucher_id;

    // TODO: Ở đây bạn có thể lấy chi tiết voucher từ BlogGiamGia hoặc database
    // rồi tính giảm giá, áp dụng vào giỏ hàng

    return response()->json(['success' => true]);
});




