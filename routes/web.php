<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\{
    ProfileController,
    ProductController,
    CartController,
    CategoryController,
    WishlistController,
    OrderController,
    CustomerController,
    AdminController,
    CheckoutController,
    ProductAttributeController,
    SubCategoryController,
    AttributeValueController,
    SupplierController,
    ShippingController,
    ReviewController

};
use App\Http\Controllers\Admin\AuthController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/


Route::get('/home', fn() => view('home'));
Route::get('/', fn() => view('dashboard'))->name('home');
Route::get('/product-shop/{id}', [ProductController::class, 'showShop'])->name('product.showShop');
Route::get('/product-list', [ProductController::class, 'userIndex'])->name('product.product-list');

Route::get('/product/category', [ProductController::class, 'filterByCategory'])->name('product.bycategory');
Route::get('/product/search', [ProductController::class, 'search'])->name('product.search');
Route::get('/filter-products', [ProductController::class, 'userIndex'])->name('products.filter');

Route::post('/toggle-theme', function (Request $request) {
    $current = session('theme', 'light');
    $new = $current === 'dark' ? 'light' : 'dark';
    session(['theme' => $new]);
    return back();
})->name('theme.toggle');

// Route::get('/test-error', fn() => abort(404));

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

// Route::middleware(['auth', 'web', 'verified'])->group(function () {
Route::get('/', fn() => view('dashboard'))->name('home');
Route::post('/checkout', [CheckoutController::class, 'showCheckout'])->name('checkout.index');
Route::post('/place-order', [CartController::class, 'placeOrder'])->name('order.place');
Route::get('/place-order/success', [checkoutController::class, 'successfulOrder'])->name('checkout.success');

// Profile routes
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('/my-orders', [OrderController::class, 'userOrders'])->name('myOrder.index');
Route::get('/my-orders/{order}', [OrderController::class, 'userShow'])->name('myOrder.show');

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/add', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/totals', [CartController::class, 'totals'])->name('cart.totals');

// Review
Route::resource('review', ReviewController::class)
    ->only(['store'])
    ->middleware('auth');
// });

/*
|--------------------------------------------------------------------------
| Authenticated Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Login routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes protégées pour admin
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('attribute', ProductAttributeController::class);
        Route::resource('attributeValue', AttributeValueController::class);
        Route::post('/save-attribute-values', [AttributeValueController::class, 'store'])->name('admin.attributeValue.store');
        Route::get('/subcategories/{id}', [AttributeValueController::class, 'getSubcategories']);
        Route::get('/products/{subcategoryId}', [AttributeValueController::class, 'getProducts']);
        Route::get('/subcategory-available-attributes/{id}', [AttributeValueController::class, 'getAvailableAttributes']);
        Route::resource('product', ProductController::class);
        Route::resource('category', CategoryController::class)->except(['show']);
        Route::resource('subcategory', SubCategoryController::class);
        Route::resource('order', OrderController::class);
        Route::resource('customer', CustomerController::class);
        Route::resource('supplier', SupplierController::class);
        Route::resource('shipping', ShippingController::class);
        Route::resource('review', ReviewController::class)->except(['store']);

    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
