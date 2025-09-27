<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\TownController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\MerchantController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SiteDetailController;
use App\Http\Controllers\Admin\CarCategoryController;
use App\Http\Controllers\Admin\CarModelController;
use App\Http\Controllers\Admin\CarBrandController;
use App\Http\Controllers\Admin\SubscribersController;
use App\Http\Controllers\Admin\ServiceCenterController;
use App\Http\Controllers\Admin\GovernorateController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\CustomePartController;


Route::post('admin/login', [AuthController::class, 'login'])->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
  //  Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::get('/login', [AuthController::class, 'Formlogin'])->name('login');
    Route::middleware('auth:admin')->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('home', [HomeController::class, 'index'])->name('home');
        Route::get('subscribe', [SubscribersController::class, 'index'])->name('subscribe');
        Route::delete('admin/subscribe/{id}', [SubscribersController::class, 'destroy'])->name('subscribe.destroy');
        Route::resource('products', ProductController::class)->names('products');
        Route::resource('offers', OfferController::class)->names('offers');

        Route::resource('categories', CategoriesController::class)->names('categories');
        Route::resource('merchants', MerchantController::class)->names('merchant');
      
        Route::resource('service-center', ServiceCenterController::class)->names('service-center');

        Route::resource('users', UserController::class)->names('users');

        Route::resource('notifications', NotificationController::class)->names('notifications');
        Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');
        Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.markAllAsRead');

        Route::post('advantage', [SiteDetailController::class, 'update'])->name('advantage.update');

        Route::resource('static-pages', SiteDetailController::class)->names('site-details');
        Route::resource('carcategory', CarCategoryController::class)->names('carcategory');
        Route::resource('carmodel', CarModelController::class)->names('carmodel');
        Route::resource('carbrand', CarBrandController::class)->names('carbrand');


        Route::post('/subscribe/notify/{id}', [SubscribersController::class, 'notify'])->name('subscribe.notify');
        Route::resource('emirates', TownController::class)->names('emirates');
        Route::resource('governorate', GovernorateController::class)->names('governorate');


        Route::resource('orders', OrderController::class)->names('orders');
        Route::get('settings', [SettingsController::class, 'index'])->name('settings');
        Route::post('settings', [SettingsController::class, 'update'])->name('setting.update');

        Route::put('products/{product}/update-status', [ProductController::class, 'updateStatus'])->name('products.updateStatus');
        Route::resource('silders', SliderController::class)->names('sliders');
        Route::get('admin/vendor-models', [SliderController::class, 'getVendorModels'])->name('vendor.models');

        Route::resource('coupons', \App\Http\Controllers\Admin\CoponController::class)->names('coupons');

       Route::resource('winches', \App\Http\Controllers\Admin\WinchController::class)->names('winches');
       Route::post('winches/{winch}/update-status', [\App\Http\Controllers\Admin\WinchController::class, 'updateStatus'])->name('winches.updateStatus');
       Route::resource('contacts', \App\Http\Controllers\Admin\ContactMessageController::class)->names('contacts');
       Route::get('/get-models-by-brand/{brand_id}', [ProductController::class, 'getModelsByBrand'])->name('getModelsByBrand');
       Route::get('vendors/{vendor}/appointments', [ServiceCenterController::class, 'apppintments'])->name('appointments');
      
       Route::resource('spiclizations', \App\Http\Controllers\Admin\SpclizationController::class)->names('spiclizations');
       Route::resource('inceptions', \App\Http\Controllers\Admin\InceptionController::class)->names('inceptions');
       Route::get('/specialties/{id}/inspections', [ServiceCenterController::class, 'getInspections']);


       Route::prefix('custom_parts')->group(function () {
            Route::get('/', [CustomePartController::class, 'index'])->name('custom_parts.index');
            Route::get('/{id}/items', [CustomePartController::class, 'showItems'])->name('custom_parts.items');
            Route::patch('/{id}/update', [CustomePartController::class, 'update'])->name('custom_parts.update');
            Route::post('/offers/{id}/accept', [CustomePartController::class, 'acceptOffer'])->name('custom_parts.accept_offer');
        });

    
        Route::resource('car_market', \App\Http\Controllers\Admin\CarMarketController::class)->names('car_sales');

    });
});