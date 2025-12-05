<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
// use App\Http\Controllers\FrontServiceControllerr;
use App\Http\Controllers\FrontOrderController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController;
// use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\SuperAdmin\ServiceController;



// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',[FrontController::class,'index'])->name('frontend.home');
Route::get('/customer/login',[CustomerAuthController::class,'showLogin'])->name('customer.login');
Route::post('/customer/login',[CustomerAuthController::class,'doLogin'])->name('customer.doLogin');


Route::get('/select-service', [FrontController::class, 'category'])->name('step.category');

Route::get('/products', [FrontController::class,'products'])
     ->name('step.items');

/* STEP 3 */
Route::get('/pickup', [FrontController::class, 'pickup'])
     ->name('step.pickup');

// Date → Address Page
Route::post('/address', [FrontController::class,'address'])->name('step.address');

// FINAL ORDER SUBMIT
Route::post('/order', [FrontController::class,'storeOrder'])->name('order.store');

/* FINAL SUBMIT */
Route::post('/submit-order', [FrontController::class, 'storeOrder'])
     ->name('order.submit');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// // Frontend services routes
// Route::get('/services/category', [FrontController::class, 'category'])->name('services.category');
// Route::get('/services/pickup', [FrontController::class, 'pickup'])->name('services.pickup');
// Route::get('/services/products', [FrontController::class, 'products'])->name('services.products');
// Route::get('/services/wash', [FrontController::class, 'wash'])->name('services.wash');

// Admin routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders', [AdminController::class,'orders'])->name('admin.orders');
    Route::get('/admin/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/admin/order/accept/{id}', [OrderController::class, 'accept'])->name('admin.orders.accept');
    Route::post('/admin/order/reject/{id}', [OrderController::class, 'reject'])->name('admin.orders.reject');
    Route::post('/orders/{order}/add-items', [OrderController::class, 'addItems'])->name('admin.orders.addItems');
    Route::post('/orders/{order}/complete', [OrderController::class, 'complete'])->name('admin.orders.complete');
    
    Route::get('/customers', [AdminController::class, 'customers'])->name('admin.customers');
});

// SuperAdmin routes
Route::prefix('superadmin')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');
       Route::get('/admins', [SuperAdminController::class,'admins'])->name('superadmin.admins.index');
        Route::get('/admins/create', [SuperAdminController::class,'createAdmin'])->name('superadmin.admins.create');
        Route::post('/admins/store', [SuperAdminController::class,'storeAdmin'])->name('superadmin.admins.store');
        Route::post('/admins/delete/{id}', [SuperAdminController::class,'deleteAdmin'])->name('superadmin.admins.delete');
        Route::get('/customers', [SuperAdminController::class, 'customers'])->name('superadmin.customers');
         Route::get('/orders', [SuperAdminController::class, 'orders'])->name('superadmin.orders.index');

        // Reports, settings, etc (placeholders)
        Route::get('/reports', [SuperAdminController::class,'reports'])->name('superadmin.reports');
        Route::get('categories', [ServiceController::class,'categories'])->name('superadmin.categories.index');
       Route::post('categories/store', [ServiceController::class,'storeCategory'])->name('superadmin.categories.store');
       Route::delete('categories/{id}', [ServiceController::class,'deleteCategory'])->name('superadmin.categories.delete');
 
       Route::get('services', [ServiceController::class,'services'])->name('superadmin.services.index');
       Route::post('services/store', [ServiceController::class,'storeService'])->name('superadmin.services.store');
       Route::delete('services/{id}', [ServiceController::class,'deleteService'])->name('superadmin.services.delete');

       Route::get('/earnings', [SuperAdminController::class, 'earnings'])->name('superadmin.earnings.index');

        Route::get('/notifications', [SuperAdminController::class, 'notifications'])
        ->name('superadmin.notifications.index');

    Route::post('/notifications/send', [SuperAdminController::class, 'sendNotification'])
        ->name('superadmin.notifications.send');

    Route::post('/settings/update', [SuperAdminController::class, 'updateSettings'])
        ->name('superadmin.settings.update');
         
});
// Route::prefix('superadmin')
//     ->middleware(['auth','check.superadmin'])   // requires user login + superadmin role
//     ->name('superadmin.')
//     ->group(function () {
//         Route::get('/dashboard', [SuperAdminController::class,'dashboard'])->name('superadmin.dashboard');

        // Admin management
        // Route::get('/admins', [SuperAdminController::class,'admins'])->name('admins.index');
        // Route::get('/admins/create', [SuperAdminController::class,'createAdmin'])->name('admins.create');
        // Route::post('/admins', [SuperAdminController::class,'storeAdmin'])->name('admins.store');
        // Route::post('/admins/delete/{id}', [SuperAdminController::class,'deleteAdmin'])->name('admins.delete');

        // // Reports, settings, etc (placeholders)
        // Route::get('/reports', [SuperAdminController::class,'reports'])->name('reports');
    // });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
