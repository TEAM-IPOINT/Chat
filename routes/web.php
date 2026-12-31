<?php

use App\Http\Controllers\Vendor\VendorDocumentController;
use App\Http\Controllers\Vendor\VendorRegistrationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DeliveryController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
Route::get('/admin/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])
    ->name('admin.orders.index');
    Route::get('/admin/deliveries', [DeliveryController::class, 'index'])
    ->name('admin.deliveries.index');
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    Route::prefix('vendor')
        ->name('vendor.')
        ->group(function () {
            Route::get('/registration', [VendorRegistrationController::class, 'create'])
                ->name('registration.create');

            Route::post('/registration', [VendorRegistrationController::class, 'store'])
                ->name('registration.store');
        });

    Route::post('/vendor/documents', [VendorDocumentController::class, 'store'])
        ->name('vendor.documents.store');

    Route::delete('/vendor/documents/{vendorDocument}', [VendorDocumentController::class, 'destroy'])
        ->name('vendor.documents.destroy');
});
