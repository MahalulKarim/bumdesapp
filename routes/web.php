<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\PosController as AdminPos;
use App\Http\Controllers\Admin\MemberController as AdminMember;


Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Group Route khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    
    Route::resource('categories', AdminCategory::class);

    Route::post('products/import-excel', [ AdminProduct::class, 'importExcel'])->name('products.import');
    Route::get('products/export-excel', [AdminProduct::class, 'exportExcel'])->name('products.export');
    Route::resource('products', AdminProduct::class);

    Route::prefix('/pos')->name('pos.')->group(function () {
        Route::get('/', [AdminPos::class, 'index'])->name('index');
        Route::get('/search', [AdminPos::class, 'search'])->name('search');
        Route::get('/find-product/{sku}', [AdminPos::class, 'findProduct'])->name('find');
        Route::get('/get-products', [AdminPos::class, 'getProducts'])->name('get-products');
        Route::post('/store', [AdminPos::class, 'store'])->name('store');

        // Sesuaikan prefix URL '/admin/pos' dengan struktur web.php milikmu saat ini
            Route::get('/print/{id}', [AdminPos::class, 'print'])->name('admin.pos.print');


        // ROUTE BARU: Proses simpan member via AJAX dari halaman POS
        Route::post('/store-member', [AdminMember::class, 'storeFromPOS'])->name('member.storeFromPOS');

    });

    
    // Nanti route admin lainnya (produk, laporan, dll) masuk di sini
});

// Group Route khusus Kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/dashboard', function() {
        return "halaman kasir";
    })->name('kasir.dashboard');
});
