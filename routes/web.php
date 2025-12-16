<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEnd\Auth\RegisterController;
use App\Http\Controllers\FrontEnd\Auth\ForgotPasswordController;
use App\Http\Controllers\Backend\Auth\AdminForgotPasswordController;
use App\Http\Controllers\FrontEnd\WishlistController;
use App\Http\Controllers\FrontEnd\CartController;
use App\Http\Controllers\FrontEnd\ProductController;
use App\Http\Controllers\FrontEnd\BlogController;
use App\Http\Controllers\FrontEnd\ContactController;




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
Route::group(['prefix' => 'admin'], function () {
	Route::get('/login', action: 'Backend\Auth\LoginController@showFormAdminLogin')->name(ADMIN_LOGIN);
    Route::post('/login', 'Backend\Auth\LoginController@login')->name(ADMIN_POST_LOGIN);
    // Logout
    Route::post('/logout', 'Backend\Auth\LogoutController@logout')->name(ADMIN_LOGOUT);
	Route::get('/forgot-password', [AdminForgotPasswordController::class, 'showForgotForm'])
    ->name(ADMIN_FORGOT_PASSWORD);

	Route::post('/forgot-password', [AdminForgotPasswordController::class, 'sendResetLink'])
		->name(ADMIN_SEND_RESET);

	/* ADMIN RESET PASSWORD */
	Route::get('/reset-password/{token}', [AdminForgotPasswordController::class, 'showResetForm'])
		->name(ADMIN_RESET_FORM);

	Route::post('/reset-password', [AdminForgotPasswordController::class, 'resetPassword'])
		->name(ADMIN_RESET_PASSWORD);
    Route::group([
        'middleware' => 'auth:admin',
    ], function () {
        // Profile
		Route::get('/dashboard', 'Backend\HomeController@index')->name(ADMIN_HOME); 
		Route::post('/dashboard', 'Backend\HomeController@store')->name('dashboard.store');
		Route::group(['prefix'=>'dashboard'],function(){
			Route::post('table', 'Backend\HomeController@store_table')->name('store.table');
			Route::post('total', 'Backend\HomeController@store_total')->name('store.total');
		});
		Route::resource('account', 'Backend\AccountController');
		Route::resource('remove', 'Backend\RemoveController');

		Route::resource('product', 'Backend\ProductController');
        Route::resource('blog', 'Backend\BlogController');
		Route::resource('product-gallery','Backend\GalleryController');
		Route::resource('slider','Backend\SliderController');
		Route::resource('category','Backend\CategoryController');
		Route::resource('coupon','Backend\CouponController');
		Route::resource('order','Backend\OrderController');
		Route::resource('contacts','Backend\ContactController');

		Route::resource('sorting', 'Backend\SortingController')->only('store');
		Route::resource('list', 'Backend\SubCategoryController');

		// Status All
		Route::resource('status','Backend\StatusController')->only('store');
    });
    
});


// User
Route::group(['namespace' => 'FrontEnd'], function () {

    /* ================= AUTH ================= */

    Route::get('/login', 'Auth\LoginController@showFormAdminLogin')
        ->name(USER_LOGIN);

    Route::post('/login', 'Auth\LoginController@login')
        ->name(USER_POST_LOGIN);

    Route::get('/register', 'Auth\RegisterController@showRegister')
        ->name(USER_REGISTER);

    Route::post('/register', 'Auth\RegisterController@register');

    Route::get('/verify-email/{token}', [RegisterController::class, 'verifyEmail'])
        ->name(USER_VERIFY_EMAIL);
	/* Quên mật khẩu */
	Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
		->name(USER_FORGOT_PASSWORD);

	Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
		->name(USER_SEND_RESET);

	/* Reset mật khẩu */
	Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])
		->name(USER_RESET_FORM);

	Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
		->name(USER_RESET_PASSWORD);	

    Route::post('/logout', 'Auth\LogoutController@logout')
        ->name(USER_LOGOUT);

    /* ================= HOME ================= */

    Route::get('/', 'HomeController@index')
        ->name(ROUTE_FE_HOME);

    Route::post('/add-cart', 'HomeController@store')
        ->name('home.create');

    /* ================= PRODUCT DETAIL ================= */

    Route::get('/product-detail/{slug}', 'DetailController@show')
        ->name('product-detail.show');
	Route::get('/product-detail/create', 'DetailController@create')
        ->name('product-detail.create');

    /* ================= CART ================= */

    Route::get('/cart', 'CartController@index')
        ->name('cart.index');

    Route::post('/cart/add', 'CartController@store')
        ->name('cart.add');

    Route::post('/cart/update', 'CartController@update')
        ->name('cart.update');

    Route::post('/cart/delete', 'CartController@destroy')
        ->name('cart.delete');

    Route::post('/cart/merge', 'CartController@merge')
        ->middleware('auth')
        ->name('cart.merge');

    /* ================= CART ADDRESS ================= */

    Route::get('/cart-address', 'AddressCartController@index')
        ->name('cart.address');

    Route::post('/cart-address', 'AddressCartController@store')
        ->name('cart.address.store');

    /* ================= VNPAY ================= */

    Route::post('/cart-address-vnpay', 'VnpayController@create')
        ->name('vnpay.create');

    Route::get('/vnpay-return', 'VnpayController@return')
        ->name('vnpay.return');

    /* ================= WISHLIST ================= */

    Route::get('/wishlist', 'WishlistController@index')
        ->middleware('auth')
        ->name('wishlist.index');

    Route::post('/wishlist/add', 'WishlistController@store')
        ->middleware('auth')
        ->name('wishlist.add');

    Route::post('/wishlist/remove', 'WishlistController@destroy')
        ->middleware('auth')
        ->name('wishlist.remove');

    /* ================= ORDER HISTORY ================= */

    Route::get('/history', 'HistoryController@index')
        ->middleware('auth')
        ->name('history.index');

    Route::get('/history/{id}', 'HistoryController@show')
        ->middleware('auth')
        ->name('history.detail');

	Route::get('/account', 'AccountController@index')
        ->name(ACCOUNT_INDEX);

    Route::post('/account/update', 'AccountController@update')
        ->name(ACCOUNT_UPDATE);
	Route::get('/account/change-password-form','AccountController@password')->name(ACCOUNT_PASSWORD_FORM);
	Route::post('/account/change-password','AccountController@changePassword')->name(ACCOUNT_PASSWORD_CHANGE);

    /* ===== ORDER ===== */
	Route::get('/account/orders',
		'OrderController@index'
	)->name(ACCOUNT_ORDERS);

	Route::post('/account/orders/{code}/cancel',
		'OrderController@cancel'
	);

	Route::post('/account/orders/{code}/review',
		'OrderController@review'
	);

    /* ===== ADDRESS ===== */
	Route::get('/address', 'AddressController@index')->name(ACCOUNT_ADDRESS);
    Route::post('/address/store', 'AddressController@store')->name(ACCOUNT_ADDRESS_STORE);
    Route::post('/address/update/{id}', 'AddressController@update')->name(ACCOUNT_ADDRESS_UPDATE);
    Route::delete('/address/delete/{id}', 'AddressController@destroy')->name(ACCOUNT_ADDRESS_DELETE);


	Route::post('/wishlist/add', [WishlistController::class, 'add'])
    ->name(WISHLIST_ADD);

	Route::get('/wishlist/count', [WishlistController::class, 'count'])
		->name(WISHLIST_COUNT);
	Route::get('/product/quick-view/{id}', [\App\Http\Controllers\FrontEnd\ProductController::class, 'quickView'])
    ->name(QUICK_VIEW_PRODUCT);

	Route::prefix('cart')->group(function () {
		Route::get('/', [CartController::class, 'index'])->name(CART_INDEX);
		Route::post('/add', [CartController::class, 'add'])->name(CART_ADD);
		Route::get('/mini', [CartController::class, 'miniCart'])->name(CART_MINI);
		Route::post('/update-qty', [CartController::class, 'updateQty'])->name(CART_UPDATE_QTY);
		Route::post('/remove-item', [CartController::class, 'removeItem'])->name(CART_REMOVE_ITEM);
		Route::post('/clear', [CartController::class, 'clear'])->name(CART_CLEAR);
	});
    Route::get('/checkout', 'CheckoutController@index')->name(CHECKOUT_INDEX);
    Route::post('/checkout/apply-coupon', 'CheckoutController@applyCoupon')->name(CHECKOUT_APPLY_COUPON);
    Route::get('/checkout/district', 'CheckoutController@getDistrict')->name(CHECKOUT_GET_DISTRICT);
    Route::post('/checkout/place-order', 'CheckoutController@placeOrder')->name(CHECKOUT_PLACE);
    Route::get('/checkout/qr/{orderCode}', 'CheckoutController@qr')->name(CHECKOUT_QR);
    Route::post('/checkout/qr-confirm/{orderCode}', 'CheckoutController@confirmQr')->name(CHECKOUT_QR_CONFIRM);
    Route::get('/checkout/success/{orderCode}', 'CheckoutController@success')->name(CHECKOUT_SUCCESS);

	Route::get('/product/{slug}', [ProductController::class, 'show'])->name(PRODUCT_DETAIL);
	Route::get('/category-product/{slug}', 'CategoryController@show')->name(CATEGORY_PRODUCT);

	Route::get('/wishlist', [WishlistController::class, 'index'])->name(WISHLIST_INDEX);
	Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name(WISHLIST_REMOVE);
    Route::get('/blog', [BlogController::class, 'index'])->name(BLOG_INDEX);
    Route::get('/blog/detail/{slug}', [BlogController::class, 'detail'])->name(BLOG_DETAIL);
    Route::get('/about', [BlogController::class, 'about'])->name(ABOUT_ME);
    Route::get('/contact', [ContactController::class, 'index'])->name(CONTACT_INDEX);
    Route::post('/contact', [ContactController::class, 'form'])->name(CONTACT_FORM);
    Route::get('/search', [ProductController::class, 'search'])->name(PRODUCT_SEARCH);
});

