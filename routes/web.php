<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/* Public routes*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*Authenticated routes*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('verified')
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Verified application routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin|sales_manager|accountant|designer|craftsman')
        ->group(function () {

            Route::resource('orders', OrderController::class)
                ->only(['index', 'show']);
        });

    // Create and schedule orders
    Route::middleware('permission:create orders')->group(function () {

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
            ->name('orders.edit');

        Route::put('/orders/{order}', [OrderController::class, 'update'])
            ->name('orders.update');
    });

    // Production stage updates
    Route::post('/orders/{order}/stage', [ProductionController::class, 'stage'])
        ->middleware('permission:update production')
        ->name('orders.stage');

    // Design revisions
    Route::post('/orders/{order}/designs', [ProductionController::class, 'storeDesign'])
        ->middleware('permission:update design')
        ->name('orders.designs.store');

    Route::get('/designs/{revision}/download', [ProductionController::class, 'downloadDesign'])
        ->name('designs.download');

    /*
    |--------------------------------------------------------------------------
    | Clients
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:manage clients')->group(function () {
        Route::resource('clients', ClientController::class)
            ->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | Product catalogue
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:manage catalog')->group(function () {

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        Route::resource('products', ProductController::class)
            ->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | Materials and inventory
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:manage materials')->group(function () {

        Route::resource('materials', MaterialController::class)
            ->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | Invoices
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:manage invoices')->group(function () {

        Route::get('/invoices', [InvoiceController::class, 'index'])
            ->name('invoices.index');

        Route::post('/orders/{order}/invoice', [InvoiceController::class, 'store'])
            ->name('invoices.store');

        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])
            ->name('invoices.show');
    });

    // Invoice PDF: the controller checks whether the user can see the order.
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])
        ->name('invoices.pdf');

    /*
    |--------------------------------------------------------------------------
    | Payments
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:manage invoices')->group(function () {

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('payments.index');
    });

    Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])
        ->middleware('permission:record payments')
        ->name('payments.store');

    // Receipt access is checked against the payment's order.
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])
        ->name('payments.receipt');

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:view reports')->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{type}/export/{format}', [ReportController::class, 'export'])
            ->name('reports.export');
    });

    /*
    |--------------------------------------------------------------------------
    | AJAX endpoints used by the order interface
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:create orders')->group(function () {

        Route::get('/ajax/clients', [AjaxController::class, 'clients'])
            ->name('ajax.clients');

        Route::post('/ajax/materials', [AjaxController::class, 'materials'])
            ->name('ajax.materials');

        Route::get('/ajax/workload', [AjaxController::class, 'workload'])
            ->name('ajax.workload');
    });

    /*
    |--------------------------------------------------------------------------
    | Client portal
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:use portal')->prefix('portal')->name('portal.')->group(function () {

        Route::get('/', [PortalController::class, 'index'])
            ->name('index');

        Route::get('/invoices', [PortalController::class, 'invoices'])
            ->name('invoices');

        Route::get('/orders/{order}', [PortalController::class, 'show'])
            ->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | Employee management
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        'role:admin',
        'permission:manage users',
    ])->group(function () {

        Route::resource('users', UserController::class)
            ->except(['show']);
    });
});

/*
|--------------------------------------------------------------------------
| Authentication routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
