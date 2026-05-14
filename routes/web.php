<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Auth::routes();

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Product routes
Route::resource('products', 'App\Http\Controllers\ProductController')->middleware('auth');
Route::post('products/{product}/toggle-status', 'App\Http\Controllers\ProductController@toggleStatus')->name('products.toggle-status')->middleware('auth');
Route::resource('categories', 'App\Http\Controllers\CategoryController')->middleware('auth');
Route::resource('customers', 'App\Http\Controllers\CustomerController')->middleware('auth');
Route::resource('sales', 'App\Http\Controllers\SaleController')->middleware('auth');

// Order management routes
Route::get('/orders', 'App\Http\Controllers\OrderController@index')->name('orders.index')->middleware('auth');
Route::get('/orders/{order}', 'App\Http\Controllers\OrderController@show')->name('orders.show')->middleware('auth');
Route::put('/orders/{order}/status', 'App\Http\Controllers\OrderController@updateStatus')->name('orders.updateStatus')->middleware('auth');

// Stock management routes
Route::resource('stock', 'App\Http\Controllers\StockController')->middleware('auth')->except(['destroy']);

// Reports routes
Route::get('/reports', 'App\Http\Controllers\ReportController@index')->name('reports.index')->middleware('auth');
Route::get('/reports/sales/daily', 'App\Http\Controllers\ReportController@salesDaily')->name('reports.sales.daily')->middleware('auth');
Route::get('/reports/sales/monthly', 'App\Http\Controllers\ReportController@salesMonthly')->name('reports.sales.monthly')->middleware('auth');
Route::get('/reports/sales/product', 'App\Http\Controllers\ReportController@salesProduct')->name('reports.sales.product')->middleware('auth');
Route::get('/reports/sales/customer', 'App\Http\Controllers\ReportController@salesCustomer')->name('reports.sales.customer')->middleware('auth');
Route::get('/reports/stock/current', 'App\Http\Controllers\ReportController@stockCurrent')->name('reports.stock.current')->middleware('auth');
Route::get('/reports/stock/low', 'App\Http\Controllers\ReportController@stockLow')->name('reports.stock.low')->middleware('auth');
Route::get('/reports/stock/movement', 'App\Http\Controllers\ReportController@stockMovement')->name('reports.stock.movement')->middleware('auth');
Route::get('/reports/products/all', 'App\Http\Controllers\ReportController@productsAll')->name('reports.products.all')->middleware('auth');
Route::get('/reports/products/bestseller', 'App\Http\Controllers\ReportController@productsBestseller')->name('reports.products.bestseller')->middleware('auth');
Route::get('/reports/products/category', 'App\Http\Controllers\ReportController@productsCategory')->name('reports.products.category')->middleware('auth');
Route::get('/reports/customers/all', 'App\Http\Controllers\ReportController@customersAll')->name('reports.customers.all')->middleware('auth');
Route::get('/reports/customers/active', 'App\Http\Controllers\ReportController@customersActive')->name('reports.customers.active')->middleware('auth');

// API routes for real-time updates
Route::get('/api/stock/levels', 'App\Http\Controllers\ApiController@stockLevels')->name('api.stock.levels')->middleware('auth');
Route::get('/api/recent-sales', 'App\Http\Controllers\ApiController@recentSales')->name('api.recent.sales')->middleware('auth');
Route::get('/api/products/realtime', 'App\Http\Controllers\ApiController@productsRealtime')->name('api.products.realtime')->middleware('auth');

// Public API routes for marketplace
Route::get('/api/products/public', 'App\Http\Controllers\MarketplaceController@products')->name('api.products.public');
Route::get('/api/categories/public', 'App\Http\Controllers\MarketplaceController@categories')->name('api.categories.public');
Route::get('/api/stock/public', 'App\Http\Controllers\MarketplaceController@stockLevels')->name('api.stock.public');

// Marketplace routes
Route::get('/marketplace', 'App\Http\Controllers\MarketplaceController@index')->name('marketplace.index');
Route::get('/product/{slug}', 'App\Http\Controllers\MarketplaceController@productDetail')->name('marketplace.product');
Route::get('/category/{slug}', 'App\Http\Controllers\MarketplaceController@category')->name('marketplace.category');
Route::get('/search', 'App\Http\Controllers\MarketplaceController@search')->name('marketplace.search');
Route::post('/cart/add', 'App\Http\Controllers\MarketplaceController@addToCart')->name('marketplace.cart.add');
Route::get('/cart', 'App\Http\Controllers\MarketplaceController@cart')->name('marketplace.cart');
Route::post('/cart/remove', 'App\Http\Controllers\MarketplaceController@removeFromCart')->name('marketplace.cart.remove');
Route::get('/checkout', 'App\Http\Controllers\MarketplaceController@checkout')->name('marketplace.checkout');
Route::post('/checkout/process', 'App\Http\Controllers\MarketplaceController@processCheckout')->name('marketplace.checkout.process');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
