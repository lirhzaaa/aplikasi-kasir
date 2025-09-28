<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Staff\ProductController as StaffProductController;
use App\Http\Controllers\Staff\SaleController as StaffSaleController;
use App\Http\Controllers\Staff\CustomerController as StaffCustomerController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::get('/test-export', function() {
    return "Export route is working!";
});

Route::get('/debug-staff-export', function() {
    $controller = new \App\Http\Controllers\Staff\SaleController();
    return $controller->export();
})->middleware('auth');

Route::get('/debug-routes', function() {
    $routes = collect(Route::getRoutes())->map(function ($route) {
        return [
            'method' => implode('|', $route->methods()),
            'uri' => $route->uri(),
            'name' => $route->getName(),
            'action' => $route->getActionName(),
        ];
    });

    return response()->json($routes);
})->middleware('auth');

Route::prefix('debug')->group(function() {
    Route::get('/syntax-check', function() {
        $files = [
            app_path('Http/Controllers/Staff/SaleController.php'),
            base_path('routes/web.php'),
            resource_path('views/staff/sales/index.blade.php'),
        ];

        $results = [];
        foreach ($files as $file) {
            $check = \App\Helpers\DebuggingHelper::checkSyntaxErrors($file);
            $results[$file] = $check;
        }

        return response()->json($results);
    });

    Route::get('/routes', function() {
        $routes = [];
        foreach (Route::getRoutes() as $route) {
            $routes[] = [
                'methods' => $route->methods(),
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'action' => $route->getActionName(),
            ];
        }
        return response()->json($routes);
    });
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LogoutController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [AdminProductController::class, 'index'])->name('index');
            Route::get('/create', [AdminProductController::class, 'create'])->name('create');
            Route::post('/', [AdminProductController::class, 'store'])->name('store');
            Route::get('/{product}', [AdminProductController::class, 'show'])->name('show');
            Route::get('/{product}/edit', [AdminProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [AdminProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [AdminProductController::class, 'destroy'])->name('destroy');
            Route::patch('/{product}/update-stock', [AdminProductController::class, 'updateStock'])->name('update-stock');
        });

        Route::prefix('customers')->name('customers.')->group(function () {
            Route::get('/', [AdminCustomerController::class, 'index'])->name('index');
            Route::get('/create', [AdminCustomerController::class, 'create'])->name('create');
            Route::post('/', [AdminCustomerController::class, 'store'])->name('store');
            Route::get('/{customer}', [AdminCustomerController::class, 'show'])->name('show');
            Route::get('/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('edit');
            Route::put('/{customer}', [AdminCustomerController::class, 'update'])->name('update');
            Route::delete('/{customer}', [AdminCustomerController::class, 'destroy'])->name('destroy');
        });

        Route::get('sales/export', [AdminSaleController::class, 'export'])->name('sales.export');
        Route::get('sales/{sale}/receipt', [AdminSaleController::class, 'receipt'])->name('sales.receipt');

        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('/', [AdminSaleController::class, 'index'])->name('index');
            Route::get('/create', [AdminSaleController::class, 'create'])->name('create');
            Route::post('/', [AdminSaleController::class, 'store'])->name('store');
            Route::get('/{sale}', [AdminSaleController::class, 'show'])->name('show');
            Route::delete('/{sale}', [AdminSaleController::class, 'destroy'])->name('destroy');
        });

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{user}', [UserController::class, 'show'])->name('show');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        });
    });

    Route::prefix('staff')->name('staff.')->middleware('auth')->group(function () {
        Route::resource('products', StaffProductController::class)->only(['index', 'show']);

        Route::resource('customers', StaffCustomerController::class);

        Route::get('sales/export', [StaffSaleController::class, 'export'])->name('sales.export');
        Route::get('sales/{sale}/receipt', [StaffSaleController::class, 'receipt'])->name('sales.receipt');

        Route::prefix('sales')->name('sales.')->group(function () {
            Route::get('/', [StaffSaleController::class, 'index'])->name('index');
            Route::get('/create', [StaffSaleController::class, 'create'])->name('create');
            Route::post('/', [StaffSaleController::class, 'store'])->name('store');
            Route::get('/confirm/member', [StaffSaleController::class, 'confirm'])->name('confirm');
            Route::post('/process', [StaffSaleController::class, 'processSale'])->name('process');
            Route::get('/{sale}/receipt', [StaffSaleController::class, 'receipt'])->name('receipt');
            Route::get('/{sale}', [StaffSaleController::class, 'show'])->name('show');
        });
    });
});
