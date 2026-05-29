<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DeliveryTrackingController;
use App\Http\Controllers\DashboardController;
use App\Exports\ProductsExport;
use App\Exports\ProductsImport;


Route::view('/dashboard','dashboard')->middleware(['auth', 'verified','admin'])->name('dashboard');
Route::get('/products/export',function(){
    return Excel::download(new ProductsExport,'products.xlsx');
})->name('products.export');
Route::post('/products/import',[ProductController::class,'import'])->name('products.import');
Route::get('/',[FrontendController::class,'home'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth','admin')->group(function()
{
    Route::resource('category',CategoryController::class);
    Route::resource('subcategory',SubcategoryController::class);
    Route::resource('product',ProductController::class)->except('show');
    Route::get('/admin/orders',[CheckoutController::class,'adminOrders'])->name('admin.orders');
    Route::get('/admin/orders/{id}',[CheckoutController::class,'showAdminOrder'])->name('admin.orders.show');
    Route::post('/admin/orders/{id}/status',[CheckoutController::class,'updateOrderStatus'])->name('admin.orders.status');
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::resource('coupon',CouponController::class);
});

Route::post('/firebase-login',[AuthController::class,'firebaseLogin']);

Route::middleware('auth')->group(function(){
Route::post('/cart/add/{id}',[CartController::class,'addToCart']);
Route::get('/cart',[CartController::class,'cart']);
Route::post('/cart/increase/{id}',[CartController::class,'increase']);
Route::post('/cart/decrease/{id}',[CartController::class,'decrease']);
Route::delete('cart/remove/{id}',[CartController::class,'remove']);
Route::post('/address/store',[AddressController::class,'store'])->name('address.store');
Route::post('/address/default/{id}',[AddressController::class,'setDefault'])->name('address.default');
Route::post('/address/{address}',[AddressController::class,'destroy'])->name('address.destroy');
Route::get('/checkout',[CheckoutController::class,'index'])->name('checkout');
Route::post('/place-order',[CheckoutController::class,'placeOrder'])->name('place.order');
Route::get('/my-orders',[CheckoutController::class,'myOrders'])->name('my.orders');
Route::get('/my-orders/{id}',[CheckoutController::class,'orderDetails'])->name('order.details');
Route::post('/razorpay/order',[CheckoutController::class,'createOrder']);
Route::post('/razorpay/verify',[CheckoutController::class,'verifyPayment']);
Route::post('/apply-coupon',[CouponController::class,'applyCoupon'])->name('apply.coupon');
Route::post('/notifications/read',[NotificationController::class,'markAsRead'])->name('notifications.read');
Route::post('/delivery/update-location/{order}',[DeliveryTrackingController::class,'updateLocation'])->name('delivery.update.location');    
Route::post('/order-delivered/{order}',[CheckoutController::class,'markDelivered']);
Route::post('/update-order-status/{order}',[CheckoutController::class,'autoUpdateStatus']);
Route::get('/cart/sidebar-content',[CartController::class,'sidebarContent']);
});

Route::get('/product/{slug}',[FrontendController::class,'productDetails'])->name('product.details');

Route::get('/categories/{slug}',[FrontendController::class,'categoryPage'])->name('category.page');

Route::get('/get-subcategories/{id}',[SubcategoryController::class,'getSubcategories']);

Route::get('/categories/{categorySlug}/{subcategorySlug}',[FrontendController::class,'subcategoryProducts'])->name('subcategory.products');

Route::get('/search',[FrontendController::class,'searchPage'])->name('search.page');
Route::get('/search-suggestions',[FrontendController::class,'search']);
Route::get('/search-clear', function ()
{
    session()->forget('recent_searches');

    return redirect('/search');
})->name('search.clear');

Route::post('/remove-coupon',[CouponController::class,'removeCoupon'])->name('coupon.remove');

require __DIR__.'/auth.php';
    