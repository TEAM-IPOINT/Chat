<?php

use App\Http\Controllers\Admin\VendorDocumentController as AdminVendorDocumentController;
use App\Http\Controllers\Vendor\VendorDocumentController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Vendor\VendorRegistrationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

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


Route::middleware('auth')->group(function () {
        // Admin Vendor Management
    Route::middleware('permission:vendors.view')
        ->prefix('admin/vendors')
        ->name('admin.vendors.')
        ->group(function () {
            Route::get('/', [VendorController::class, 'index'])
                ->name('index');

            Route::get('/{vendor}', [VendorController::class, 'show'])
                ->name('show');
        });

    Route::post('/admin/vendors/{vendor}/approve', [VendorController::class, 'approve'])
        ->middleware('permission:vendors.approve')
        ->name('admin.vendors.approve');

    Route::post('/admin/vendors/{vendor}/reject', [VendorController::class, 'reject'])
        ->middleware('permission:vendors.reject')
        ->name('admin.vendors.reject');

    Route::post('/admin/vendors/{vendor}/suspend', [VendorController::class, 'suspend'])
        ->middleware('permission:vendors.suspend')
        ->name('admin.vendors.suspend');

    // Vendor Document Management
    Route::middleware('permission:vendor_documents.view')
        ->prefix('admin/vendor-documents')
        ->name('admin.vendor-documents.')
        ->group(function () {
            Route::get('/', [AdminVendorDocumentController::class, 'index'])
                ->name('index');

            Route::get('/{document}/view', [AdminVendorDocumentController::class, 'view'])
                ->name('view');
        });

    Route::post('/admin/vendor-documents/{document}/approve', [
        AdminVendorDocumentController::class,
        'approve',
    ])
        ->middleware('permission:vendor_documents.review')
        ->name('admin.vendor-documents.approve');

    Route::post('/admin/vendor-documents/{document}/reject', [
        AdminVendorDocumentController::class,
        'reject',
    ])
        ->middleware('permission:vendor_documents.review')
        ->name('admin.vendor-documents.reject');

});