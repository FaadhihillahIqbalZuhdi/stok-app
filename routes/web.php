<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EOQController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\StockHistoryController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UsageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Login
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register');
// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('profile')->middleware('auth')->controller(UserController::class)->group(function(){
    Route::get('/', 'show')->name('profile.show');
    Route::put('/', 'update')->name('profile.update');
    Route::get('/password', 'passwordForm')->name('profile.password.form');
    Route::put('/password', 'changePassword')->name('profile.password');

});

Route::middleware(['auth','role:admin'])->prefix('users')->controller(UserController::class)->group(function () {
    Route::get('/', 'index')->name('user.index');
    Route::get('/create', 'create')->name('user.create');
    Route::post('/', 'store')->name('user.store');
    Route::delete('/{id}', 'destroy')->name('user.destroy');
});

Route::middleware(['auth', 'role:admin,employee'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/chart', [DashboardController::class, 'chart'])->name('dashboard.chart');
});

Route::middleware(['auth', 'role:admin'])->prefix('master')->group(function () {
    Route::get('/', function () {
        return redirect()->route('master.menu', 'category');
    })->name('master');
    
    Route::get('/{menu}', [MainController::class, 'master'])->name('master.menu');

    // Category
    Route::prefix('category')->controller(CategoryController::class)->group(function () {
        Route::get('/create', 'create')->name('category.create');
        Route::post('/store', 'store')->name('category.store');
        Route::get('/{id}', 'show')->name('category.show');
        Route::get('/{id}/edit', 'edit')->name('category.edit');
        Route::put('/{id}', 'update')->name('category.update');
        Route::delete('/{id}', 'destroy')->name('category.destroy');
    });

    // Unit
    Route::prefix('unit')->controller(UnitController::class)->group(function () {
        Route::get('/create', 'create')->name('unit.create');
        Route::post('/store', 'store')->name('unit.store');
        Route::get('/{id}', 'show')->name('unit.show');
        Route::get('/{id}/edit', 'edit')->name('unit.edit');
        Route::put('/{id}', 'update')->name('unit.update');
        Route::delete('/{id}', 'destroy')->name('unit.destroy');
    });

    // Material
    Route::prefix('material')->controller(MaterialController::class)->group(function () {
        Route::get('/create', 'create')->name('material.create');
        Route::post('/store', 'store')->name('material.store');
        Route::get('/{id}', 'show')->name('material.show');
        Route::get('/{id}/edit', 'edit')->name('material.edit');
        Route::put('/{id}', 'update')->name('material.update');
        Route::delete('/{id}', 'destroy')->name('material.destroy');
    });

    // Menu
    Route::prefix('menu')->controller(RecipeController::class)->group(function () {
        Route::get('/create', 'create')->name('menu.create');
        Route::post('/store', 'store')->name('menu.store');

        Route::get('/{id}', 'show')->name('recipe.show');
        Route::get('/{id}/create', 'createRecipe')->name('recipe.create');
        Route::post('/{id}/store', 'storeRecipe')->name('recipe.store');
        Route::put('/{id}/update', 'update')->name('menu.update');
        Route::delete('/{id}/delete', 'destroyRecipe')->name('recipe.destroy');
        
        Route::delete('/{id}', 'destroy')->name('menu.destroy');
    });
});

Route::middleware(['auth', 'role:admin,employee'])->prefix('stock')->group(function () {
    Route::get('/', function () {
        return redirect()->route('stock.menu', 'in');
    })->name('stock');

    Route::get('/{menu}', [MainController::class, 'stock'])->name('stock.menu');

    // Stock Out
    Route::prefix('out')->controller(StockOutController::class)->group(function () {
        Route::get('/create', 'create')->name('out.create');
        Route::post('/store', 'store')->name('out.store');
        Route::get('/{id}', 'show')->name('out.show');
        Route::get('/{id}/edit', 'edit')->name('out.edit');
        Route::put('/{id}', 'update')->name('out.update');
        Route::delete('/{id}', 'destroy')->name('out.destroy');
    });

    // Stock In
    Route::prefix('in')->controller(StockInController::class)->group(function () {
        Route::get('/create', 'create')->name('in.create');
        Route::post('/store', 'store')->name('in.store');
        Route::get('/{id}', 'show')->name('in.show');
        Route::get('/{id}/edit', 'edit')->name('in.edit');
        Route::put('/{id}', 'update')->name('in.update');
        Route::delete('/{id}', 'destroy')->name('in.destroy');
    });

    // Opname
    Route::prefix('opname')->controller(StockOpnameController::class)->group(function () {
        Route::get('/create', 'create')->name('opname.create');
        Route::post('/store', 'store')->name('opname.store');
        Route::get('/{id}', 'show')->name('opname.show');
        Route::get('/{id}/edit', 'edit')->name('opname.edit');
        Route::put('/{id}', 'update')->name('opname.update');
        Route::delete('/{id}', 'destroy')->name('opname.destroy');
    });
});

Route::middleware(['auth', 'role:admin'])->prefix('analisis')->group(function () {
    Route::get('/', function () {
        return redirect()->route('analisis.menu', 'eoq');
    })->name('analisis');

    Route::get('/{menu}', [MainController::class, 'analisis'])->name('analisis.menu');

    Route::prefix('eoq')->controller(EOQController::class)->group(function () {
        Route::post('/calculate', 'calculate')->name('eoq.calculate');
    });
});

Route::middleware(['auth', 'role:admin,employee'])->prefix('laporan')->group(function () {
    Route::get('/', function () {
        return redirect()->route('laporan.menu', 'persediaan');
    })->name('laporan');

    Route::get('/{menu}', [MainController::class, 'laporan'])->name('laporan.menu');

    Route::get('/{menu}/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/{menu}/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    Route::get('/{menu}/preview-excel', [LaporanController::class, 'previewExcel'])->name('laporan.preview.excel');
    Route::get('/{menu}/preview-pdf', [LaporanController::class, 'previewPdf'])->name('laporan.preview.pdf');

    Route::prefix('pembelian')->controller(LaporanController::class)->group(function () {
        Route::get('/{id}', 'pembelianShow')->name('pembelian.show');
    });

    Route::prefix('pemakaian')->controller(LaporanController::class)->group(function () {
        Route::get('/{id}', 'pemakaianShow')->name('pemakaian.show');
    });
});