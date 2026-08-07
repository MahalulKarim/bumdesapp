<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\PosController as AdminPos;
use App\Http\Controllers\Admin\MemberController as AdminMember;

use App\Http\Controllers\Admin\PurchaseController as AdminPurchase;
use App\Http\Controllers\Admin\HarvestController as AdminHarvest;


use App\Http\Controllers\Admin\StockMutationController as AdminStockMutation;

use App\Http\Controllers\Admin\ReceivableController as AdminReceivable;
use App\Http\Controllers\Admin\PayableController as AdminPayable;
use App\Http\Controllers\Admin\SaleReportController as AdminSalesReport;
use App\Http\Controllers\Admin\PurchaseReportController as AdminPurchaseReport;
use App\Http\Controllers\Admin\HarvestReportController as AdminHarvestReport;
use App\Http\Controllers\Admin\CapitalController as AdminCapital;
use App\Http\Controllers\Admin\PriveController as AdminPrive;
use App\Http\Controllers\Admin\EquityReportController as AdminEquityReport;
use App\Http\Controllers\Admin\OtherIncomeController as AdminOtherIncome;
use App\Http\Controllers\Admin\OtherExpenseController as AdminOtherExpense;
use App\Http\Controllers\Admin\FixedAssetController as AdminFixedAssetController;
use App\Http\Controllers\Admin\BiologicalAssetController as AdminBiologicalAssetController;
use App\Http\Controllers\Admin\BiologicalAssetMutationController as AdminBiologicalAssetMutationController;
use App\Http\Controllers\Admin\CurrentAssetController as AdminCurrentAssetController;
use App\Http\Controllers\Admin\ThirdPartyDebtController as AdminThirdPartyDebtController;
use App\Http\Controllers\Admin\DebtInstallmentController as AdminDebtInstallmentController;
use App\Http\Controllers\Admin\CashierController as AdminCashierController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\StockReturnController as AdminStockReturnController;
use App\Http\Controllers\Admin\LedgerController as AdminLedgerController;
use App\Http\Controllers\Admin\NeracaController as AdminNeracaController;
use App\Http\Controllers\Admin\LabaRugiController as AdminLabaRugiController;
use App\Http\Controllers\Admin\ArsipController as AdminArsipController;

// KAsir
use App\Http\Controllers\Kasir\DashboardController as KasirDashboard;
use App\Http\Controllers\Kasir\PosController as KasirPos;
use App\Http\Controllers\Kasir\CategoryController as KasirCategory;
use App\Http\Controllers\Kasir\ProductController as KasirProduct;
use App\Http\Controllers\Kasir\MemberController as KasirMember;
use App\Http\Controllers\Kasir\PurchaseController as KasirPurchase;
use App\Http\Controllers\Kasir\HarvestController as KasirHarvest;

use App\Http\Controllers\Kasir\StockMutationController as KasirStockMutation;

use App\Http\Controllers\Kasir\ReceivableController as KasirReceivable;
use App\Http\Controllers\Kasir\PayableController as KasirPayable;

use App\Http\Controllers\Kasir\ThirdPartyDebtController as KasirThirdPartyDebtController;

use App\Http\Controllers\Kasir\DebtInstallmentController as KasirDebtInstallmentController;
use App\Http\Controllers\Kasir\SaleReportController as KasirSalesReport;
use App\Http\Controllers\Kasir\PurchaseReportController as KasirPurchaseReport;
use App\Http\Controllers\Kasir\HarvestReportController as KasirHarvestReport;
use App\Http\Controllers\Kasir\EquityReportController as KasirEquityReport;

use App\Http\Controllers\Kasir\CapitalController as KasirCapital;
use App\Http\Controllers\Kasir\PriveController as KasirPrive;

use App\Http\Controllers\Kasir\OtherIncomeController as KasirOtherIncome;
use App\Http\Controllers\Kasir\OtherExpenseController as KasirOtherExpense;

use App\Http\Controllers\Kasir\FixedAssetController as KasirFixedAssetController;
use App\Http\Controllers\Kasir\CurrentAssetController as KasirCurrentAssetController;

use App\Http\Controllers\Kasir\ProfileController as KasirProfileController;
use App\Http\Controllers\Kasir\PostController as KasirPostController;

use App\Http\Controllers\Kasir\BiologicalAssetController as KasirBiologicalAssetController;


use App\Http\Controllers\PagesController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Manifest Khusus Admin
Route::get('/manifest-admin.json', function () {
    $globalProfile = view()->shared('globalProfile') ?? \App\Models\Profile::first();
    $logoUrl = ($globalProfile && $globalProfile->logo) ? asset('logo/' . $globalProfile->logo) : asset('images/default-logo.png'); 

    $manifest = [
        "name" => "BUMDes App",
        "short_name" => "BUMDes App",
        "start_url" => "/admin/dashboard", 
        "scope" => "/", 
        "display" => "standalone",
        "background_color" => "#ffffff",
        "theme_color" => "#0d6efd",
        
        // Cukup biarkan bagian icon yang ukurannya sudah disesuaikan dengan logo asli Anda
        "icons" => [
            [
                "src" => $logoUrl, 
                "sizes" => "480x480", // Menyesuaikan ukuran asli Logo Kemendesa Anda
                "type" => "image/png", 
                "purpose" => "any"
            ],
            [
                "src" => $logoUrl, 
                "sizes" => "480x480", 
                "type" => "image/png", 
                "purpose" => "maskable"
            ]
        ]
        // Blok screenshots SUDAH DIHAPUS TOTAL agar tidak memicu GET 404
    ];
    
    return response()->json($manifest)->header('Content-Type', 'application/json');
});

// Manifest Khusus Member
Route::get('/manifest-member.json', function () {
    $globalProfile = view()->shared('globalProfile') ?? \App\Models\Profile::first();
    $logoUrl = ($globalProfile && $globalProfile->logo) ? asset('logo/' . $globalProfile->logo) : asset('images/default-logo.png'); 

    $manifest = [
        "name" => "Moku Enterprise App",
        "short_name" => "Moku App",
        "start_url" => "/login", // Arahkan ke pintu masuk utama
        "scope" => "/",          // Cakupan global agar bisa diakses Admin & Member
        "display" => "standalone",
        "background_color" => "#ffffff",
        "theme_color" => "#0d6efd",
        "icons" => [
            ["src" => $logoUrl, "sizes" => "192x192", "type" => "image/png", "purpose" => "any"],
            ["src" => $logoUrl, "sizes" => "512x512", "type" => "image/png", "purpose" => "any"]
        ]
    ];
    return response()->json($manifest)->header('Content-Type', 'application/json');
});
// Tambahkan ini di web.php agar URL /offline bisa diakses oleh Service Worker
Route::get('/offline', function () {
    return response('Koneksi internet terputus. Silakan periksa jaringan Anda.', 200)
        ->header('Content-Type', 'text/plain');
});

        Route::get('/', [PagesController::class, 'index'])->name('guest.index');
        Route::get('/product/index', [PagesController::class, 'product'])->name('guest.product.index');
        Route::get('/product/{id}', [PagesController::class, 'productDetail'])->name('guest.product.detail');
        Route::get('/post/index', [PagesController::class, 'postIndex'])->name('guest.post.index');
        Route::get('/post/{slug}', [PagesController::class, 'postShow'])->name('guest.post.show');
        Route::get('/about/index', [PagesController::class, 'about'])->name('guest.about.index');


  
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Group Route khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    
    Route::resource('categories', AdminCategory::class);

    Route::post('products/import-excel', [ AdminProduct::class, 'importExcel'])->name('products.import');
    Route::get('products/export-excel', [AdminProduct::class, 'exportExcel'])->name('products.export');
    Route::post('products/print-barcode', [AdminProduct::class, 'printBarcode'])->name('products.print_barcode');
    Route::resource('products', AdminProduct::class);

    Route::prefix('/neraca')->name('neraca.')->group(function () {
        Route::get('/', [AdminNeracaController::class, 'index'])->name('index');
 
    });
    Route::prefix('/labarugi')->name('labarugi.')->group(function () {
        Route::get('/', [AdminLabaRugiController::class, 'index'])->name('index');
        Route::get('/export-pdf', [AdminLabaRugiController::class, 'exportPdf'])->name('pdf');
    Route::get('/export-excel', [AdminLabaRugiController::class, 'exportExcel'])->name('excel');
 
    });
 
 
    Route::prefix('/pos')->name('pos.')->group(function () {
        Route::get('/', [AdminPos::class, 'index'])->name('index');
        Route::get('/search', [AdminPos::class, 'search'])->name('search');
        Route::get('/find-product/{sku}', [AdminPos::class, 'findProduct'])->name('find');
        Route::get('/get-products', [AdminPos::class, 'getProducts'])->name('get-products');
        
        Route::get('/penjualan', [AdminPos::class, 'penjualan'])->name('penjualan');

        Route::post('/store', [AdminPos::class, 'store'])->name('store');
        Route::post('/store/penjualan', [AdminPos::class, 'penjualanStore'])->name('store.penjualan');


        // Sesuaikan prefix URL '/admin/pos' dengan struktur web.php milikmu saat ini
            Route::get('/print/{id}', [AdminPos::class, 'print'])->name('admin.pos.print');


        // ROUTE BARU: Proses simpan member via AJAX dari halaman POS
        Route::post('/store-member', [AdminMember::class, 'storeFromPOS'])->name('member.storeFromPOS');

    });

    // --- Halaman Input Kulakan Barang Jadi (Supplier) ---
    Route::prefix('/purchase')->name('purchase.')->group(function () {
        Route::get('/', [AdminPurchase::class, 'index'])->name('index');
        Route::post('/store', [AdminPurchase::class, 'storePurchase'])->name('store');
        Route::get('/search-product', [AdminPurchase::class, 'searchProduct'])->name('search');
    });


    // --- Halaman Input Setor Hasil Panen (Peternakan Internal) ---
    Route::prefix('/harvest')->name('harvest.')->group(function () {
        Route::get('/', [AdminHarvest::class, 'index'])->name('index');
        Route::post('/harvest/store', [AdminHarvest::class, 'recordPanen'])->name('store');
        Route::get('/harvest/search-product', [AdminHarvest::class, 'searchProduct'])->name('search');
        Route::get('/harvest/search-bahan', [AdminHarvest::class, 'searchBahanBaku'])->name('search_bahan');
        Route::get('/harvest/pemakaian', [AdminHarvest::class, 'pemakaianIndex'])->name('pemakaian');
        Route::post('/harvest/pemakaian/store', [AdminHarvest::class, 'storePemakaian'])->name('pemakaian.store');
    });


    
    
    // Ruang Lingkup Manajemen Piutang
    Route::prefix('/receivables')->name('receivables.')->group(function () {
        Route::get('/', [AdminReceivable::class, 'index'])->name('index');
        Route::post('/{id}/pay', [AdminReceivable::class, 'pay'])->name('pay');
        Route::get('/{id}', [AdminReceivable::class, 'show'])->name('show');
        Route::get('/{id}/print-pdf', [AdminReceivable::class, 'printPDF'])->name('print_pdf');
    });
    // Ruang Lingkup Manajemen Hutang
    Route::prefix('/payables')->name('payables.')->group(function () {
        Route::get('/', [AdminPayable::class, 'index'])->name('index');
        Route::post('/{id}/pay', [AdminPayable::class, 'pay'])->name('pay');
        Route::get('/{id}', [AdminPayable::class, 'show'])->name('show');
        Route::get('/{id}/print-pdf', [AdminPayable::class, 'printPDF'])->name('print_pdf');
    });


    Route::prefix('/returnstock')->name('returnstock.')->group(function () {
        Route::get('/', [AdminStockReturnController::class, 'index'])->name('index');
        Route::post('/store', [AdminStockReturnController::class, 'store'])->name('store');
        Route::delete('/{stockReturn}', [AdminStockReturnController::class, 'destroy'])->name('destroy');

        Route::get('/find-reference', [AdminStockReturnController::class, 'findReference'])->name('returns.find');


        // Route::post('/{id}/pay', [AdminStockReturnController::class, 'pay'])->name('pay');
        // Route::get('/{id}', [AdminStockReturnController::class, 'show'])->name('show');
        // Route::get('/{id}/print-pdf', [AdminStockReturnController::class, 'printPDF'])->name('print_pdf');
    });



    // Ruang Lingkup Manajemen laporan penjualan
    Route::prefix('/reports')->name('reports.')->group(function () {
        // Kelompok Menu Laporan Utama
            
        Route::get('/stock-mutations', [AdminStockMutation::class, 'index'])->name('stock_mutations');
        Route::get('/stock-mutations/excel', [AdminStockMutation::class, 'exportExcel'])->name('stock_mutations.excel');


    // posisi modal

        Route::get('/equity', [AdminEquityReport::class, 'index'])->name('equity.index');
        Route::get('/equity/export/excel', [AdminEquityReport::class, 'exportExcel'])->name('equity.exportExcel');
        Route::get('/equity/export/pdf', [AdminEquityReport::class, 'exportPdf'])->name('equity.exportPdf');
        
        
            Route::get('/sales', [AdminSalesReport::class, 'index'])->name('sales.index');
            
            Route::get('/sales/{id}', [AdminSalesReport::class, 'show'])->name('sales.show');
            Route::delete('/sales/{id}', [AdminSalesReport::class, 'destroy'])->name('sales.destroy');

            Route::get('/sales/{id}/invoice', [AdminSalesReport::class, 'printInvoice'])->name('sales.invoice');
            Route::get('/sales-export/pdf', [AdminSalesReport::class, 'exportPDF'])->name('sales.pdf');
            Route::get('/sales-export/excel', [AdminSalesReport::class, 'exportExcel'])->name('sales.excel');

            // Route Laporan Pembelian (Restok)
            Route::get('/purchases', [AdminPurchaseReport::class, 'index'])->name('purchases.index');
            
            Route::delete('/purchases/{purchase}', [AdminPurchaseReport::class, 'destroy'])->name('purchases.destroy');

            Route::get('/purchases/excel', [AdminPurchaseReport::class, 'exportExcel'])->name('purchases.excel');


            Route::get('/purchases/pdf', [AdminPurchaseReport::class, 'exportPdf'])->name('purchases.pdf');
            Route::get('/purchases/{id}', [AdminPurchaseReport::class, 'show'])->name('purchases.show');
            Route::get('/purchases/invoice/{id}', [AdminPurchaseReport::class, 'printInvoice'])->name('purchases.invoice');
           
           
            Route::get('/harvest', [AdminHarvestReport::class, 'index'])->name('harvest.index');
            Route::delete('/harvest/{id}', [AdminHarvestReport::class, 'destroy'])->name('harvest.destroy');

           
            // Route::get('/harvest/{id}', [AdminHarvestReport::class, 'show'])->name('harvest.show');
            // Route::get('/harvest/{id}/invoice', [AdminHarvestReport::class, 'printInvoice'])->name('harvest.invoice');
            Route::get('/harvest-export/pdf', [AdminHarvestReport::class, 'exportPDF'])->name('harvest.pdf');
            Route::get('/harvest-export/excel', [AdminHarvestReport::class, 'exportExcel'])->name('harvest.excel');


            Route::get('/harvest/pemakaian', [AdminHarvestReport::class, 'pemakaianIndex'])->name('harvestPemakaian.index');


            // Route::get('/harvest/{id}/pemakaian', [AdminHarvestReport::class, 'pemakaianShow'])->name('harvestPemakaian.show');
            // Route::get('/harvest/{id}/invoice', [AdminHarvestReport::class, 'printInvoice'])->name('harvestPemakaian.invoice');

           
            Route::get('/harvest/pemakaian/export-excel', [AdminHarvestReport::class, 'pemakaianExportExcel'])->name('harvestPemakaian.excel');

            Route::delete('/harvest/pemakaian/{id}', [AdminHarvestReport::class, 'destroyPemakaian'])->name('harvest.destroyPemakaian');


        });

        Route::get('/ledger/cash', [AdminLedgerController::class, 'cashLedger'])->name('ledger.cash');
 

    // Ruang Modal awal
       
    Route::prefix('/capitals')->name('capitals.')->group(function () {
        Route::resource('', AdminCapital::class)->parameters(['' => 'capital']);

        Route::get('/action/export-excel', [AdminCapital::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [AdminCapital::class, 'exportPdf'])->name('exportPdf');
    });
    // Ruang Pnearikan Modal (Prive)
       
    Route::prefix('/prives')->name('prives.')->group(function () {
       Route::resource('', AdminPrive::class)->parameters(['' => 'prive']);
        Route::get('/action/export-excel', [AdminPrive::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [AdminPrive::class, 'exportPdf'])->name('exportPdf');

        
    });
    Route::prefix('/other-incomes')->name('other-incomes.')->group(function () {
       Route::resource('', AdminOtherIncome::class)->parameters(['' => 'other_income']);
        Route::get('/action/export-excel', [AdminOtherIncome::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [AdminOtherIncome::class, 'exportPdf'])->name('exportPdf');

        
    });
    Route::prefix('/other-expenses')->name('other-expenses.')->group(function () {
       Route::resource('', AdminOtherExpense::class)->parameters(['' => 'other_expense']);
        Route::get('/action/export-excel', [AdminOtherExpense::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [AdminOtherExpense::class, 'exportPdf'])->name('exportPdf');

        
    });

        Route::prefix('/fixed-assets')->name('fixed-assets.')->group(function () {
        Route::resource('', AdminFixedAssetController::class)->parameters(['' => 'fixed_asset']);
            Route::get('/action/export-excel', [AdminFixedAssetController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [AdminFixedAssetController::class, 'exportPdf'])->name('exportPdf');
    
            
        });
    
        Route::prefix('/current-assets')->name('current-assets.')->group(function () {
        Route::resource('', AdminCurrentAssetController::class)->parameters(['' => 'current_asset']);
            Route::get('/action/export-excel', [AdminCurrentAssetController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [AdminCurrentAssetController::class, 'exportPdf'])->name('exportPdf');
    
            
        });
        Route::prefix('/biological-assets')->name('biological-assets.')->group(function () {
        Route::resource('', AdminBiologicalAssetController::class)->parameters(['' => 'biological_asset']);
        Route::post('/mortalitas/{id}', [AdminBiologicalAssetController::class, 'catatMortalitas'])->name('mortalitas');


        Route::get('/action/export-excel', [AdminBiologicalAssetController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-excels/{id}', [AdminBiologicalAssetController::class, 'exportExcels'])->name('exportExcels');
        Route::get('/action/export-pdf', [AdminBiologicalAssetController::class, 'exportPdf'])->name('exportPdf');
        
            
        });

        Route::prefix('/biological-assets-mutations')->name('biological-assets-mutations.')->group(function () {
        Route::resource('', AdminBiologicalAssetMutationController::class)->parameters(['' => 'biological_asset_mutation']);
        Route::get('/action/export-excel', [AdminBiologicalAssetMutationController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [AdminBiologicalAssetMutationController::class, 'exportPdf'])->name('exportPdf');
        
            
        });
        Route::resource('arsips', AdminArsipController::class);
       


        Route::prefix('/third-party-debts')->name('third-party-debts.')->group(function () {
            Route::resource('', AdminThirdPartyDebtController::class)->parameters(['' => 'third_party_debt']);
            Route::get('/action/export-excel', [AdminThirdPartyDebtController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [AdminThirdPartyDebtController::class, 'exportPdf'])->name('exportPdf');
        });
    
        Route::prefix('/debt-installments')->name('debt-installments.')->group(function () {
            Route::post('/store', [AdminDebtInstallmentController::class, 'store'])->name('store');
            Route::get('/action/export-excel', [AdminDebtInstallmentController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [AdminDebtInstallmentController::class, 'exportPdf'])->name('exportPdf');
        });
        Route::resource('cashiers', AdminCashierController::class);
        Route::resource('members', AdminMember::class);
        Route::get('members/{member}/print', [AdminMember::class, 'printCard'])->name('members.printCard');
        Route::resource('profiles', AdminProfileController::class);
        Route::put('/password/update', [AdminProfileController::class, 'updateAccount'])->name('password.update');
        Route::put('/pos-setting/update', [AdminProfileController::class, 'posSetting'])->name('pos-setting.update');
        
        Route::resource('posts', AdminPostController::class);
        

    
    // Nanti route admin lainnya (produk, laporan, dll) masuk di sini
});


// Group Route khusus Kasir
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirDashboard::class, 'index'])->name('dashboard');
    Route::resource('categories', KasirCategory::class);

    Route::prefix('/pos')->name('pos.')->group(function () {
        Route::get('/', [KasirPos::class, 'index'])->name('index');
        Route::get('/search', [KasirPos::class, 'search'])->name('search');
        Route::get('/find-product/{sku}', [KasirPos::class, 'findProduct'])->name('find');
        Route::get('/get-products', [KasirPos::class, 'getProducts'])->name('get-products');
        Route::post('/store', [KasirPos::class, 'store'])->name('store');

        // Sesuaikan prefix URL '/admin/pos' dengan struktur web.php milikmu saat ini
            Route::get('/print/{id}', [KasirPos::class, 'print'])->name('print');


        // ROUTE BARU: Proses simpan member via AJAX dari halaman POS
        Route::post('/store-member', [KasirMember::class, 'storeFromPOS'])->name('member.storeFromPOS');



    });
       Route::get('members/{member}/print', [KasirMember::class, 'printCard'])->name('members.printCard');

     Route::resource('members', KasirMember::class);   
     Route::resource('posts', KasirPostController::class);
     Route::resource('profiles', KasirProfileController::class);
 Route::put('/password/update', [KasirProfileController::class, 'updateAccount'])->name('password.update');

//  Route::put('/pos-setting/update', [KasirProfileController::class, 'posSetting'])->name('pos-setting.update');

        Route::post('products/import-excel', [ KasirProduct::class, 'importExcel'])->name('products.import');
        Route::get('products/export-excel', [KasirProduct::class, 'exportExcel'])->name('products.export');
        Route::post('products/print-barcode', [KasirProduct::class, 'printBarcode'])->name('products.print_barcode');
        Route::resource('products', KasirProduct::class);



    // --- Halaman Input Kulakan Barang Jadi (Supplier) ---
    Route::prefix('/purchase')->name('purchase.')->group(function () {
        Route::get('/', [KasirPurchase::class, 'index'])->name('index');
        Route::post('/store', [KasirPurchase::class, 'storePurchase'])->name('store');
        Route::get('/search-product', [KasirPurchase::class, 'searchProduct'])->name('search');
    });

    // --- Halaman Input Setor Hasil Panen (Peternakan Internal) ---
    Route::prefix('/harvest')->name('harvest.')->group(function () {
        Route::get('/', [KasirHarvest::class, 'index'])->name('index');
        Route::post('/harvest/store', [KasirHarvest::class, 'recordPanen'])->name('store');
        Route::get('/harvest/search-product', [KasirHarvest::class, 'searchProduct'])->name('search');
        Route::get('/harvest/search-bahan', [KasirHarvest::class, 'searchBahanBaku'])->name('search_bahan');
        Route::get('/harvest/pemakaian', [KasirHarvest::class, 'pemakaianIndex'])->name('pemakaian');
        Route::post('/harvest/pemakaian/store', [KasirHarvest::class, 'storePemakaian'])->name('pemakaian.store');
    });

    Route::prefix('/reports')->name('reports.')->group(function () {
        // Kelompok Menu Laporan Utama
            
        Route::get('/stock-mutations', [KasirStockMutation::class, 'index'])->name('stock_mutations');
        Route::get('/stock-mutations/excel', [KasirStockMutation::class, 'exportExcel'])->name('stock_mutations.excel');

        Route::get('/equity', [KasirEquityReport::class, 'index'])->name('equity.index');
        Route::get('/equity/export/excel', [KasirEquityReport::class, 'exportExcel'])->name('equity.exportExcel');
        Route::get('/equity/export/pdf', [KasirEquityReport::class, 'exportPdf'])->name('equity.exportPdf');
        

       

        
            Route::get('/sales', [KasirSalesReport::class, 'index'])->name('sales.index');
            
            Route::get('/sales/{id}', [KasirSalesReport::class, 'show'])->name('sales.show');
            Route::delete('/sales/{id}', [KasirSalesReport::class, 'destroy'])->name('sales.destroy');

            Route::get('/sales/{id}/invoice', [KasirSalesReport::class, 'printInvoice'])->name('sales.invoice');
            Route::get('/sales-export/pdf', [KasirSalesReport::class, 'exportPDF'])->name('sales.pdf');
            Route::get('/sales-export/excel', [KasirSalesReport::class, 'exportExcel'])->name('sales.excel');

            // Route Laporan Pembelian (Restok)
            Route::get('/purchases', [KasirPurchaseReport::class, 'index'])->name('purchases.index');
            
            Route::delete('/purchases/{purchase}', [KasirPurchaseReport::class, 'destroy'])->name('purchases.destroy');

            Route::get('/purchases/excel', [KasirPurchaseReport::class, 'exportExcel'])->name('purchases.excel');


            Route::get('/purchases/pdf', [KasirPurchaseReport::class, 'exportPdf'])->name('purchases.pdf');
            Route::get('/purchases/{id}', [KasirPurchaseReport::class, 'show'])->name('purchases.show');
            Route::get('/purchases/invoice/{id}', [KasirPurchaseReport::class, 'printInvoice'])->name('purchases.invoice');
           
           
            Route::get('/harvest', [KasirHarvestReport::class, 'index'])->name('harvest.index');
            Route::delete('/harvest/{id}', [KasirHarvestReport::class, 'destroy'])->name('harvest.destroy');

           
            // Route::get('/harvest/{id}', [KasirHarvestReport::class, 'show'])->name('harvest.show');
            // Route::get('/harvest/{id}/invoice', [KasirHarvestReport::class, 'printInvoice'])->name('harvest.invoice');
            Route::get('/harvest-export/pdf', [KasirHarvestReport::class, 'exportPDF'])->name('harvest.pdf');
            Route::get('/harvest-export/excel', [KasirHarvestReport::class, 'exportExcel'])->name('harvest.excel');


            Route::get('/harvest/pemakaian', [KasirHarvestReport::class, 'pemakaianIndex'])->name('harvestPemakaian.index');


            // Route::get('/harvest/{id}/pemakaian', [KasirHarvestReport::class, 'pemakaianShow'])->name('harvestPemakaian.show');
            // Route::get('/harvest/{id}/invoice', [KasirHarvestReport::class, 'printInvoice'])->name('harvestPemakaian.invoice');

           
            Route::get('/harvest/pemakaian/export-excel', [KasirHarvestReport::class, 'pemakaianExportExcel'])->name('harvestPemakaian.excel');

            Route::delete('/harvest/pemakaian/{id}', [KasirHarvestReport::class, 'destroyPemakaian'])->name('harvest.destroyPemakaian');

    });

      // Ruang Lingkup Manajemen Piutang
    Route::prefix('/receivables')->name('receivables.')->group(function () {
        Route::get('/', [KasirReceivable::class, 'index'])->name('index');
        Route::post('/{id}/pay', [KasirReceivable::class, 'pay'])->name('pay');
        Route::get('/{id}', [KasirReceivable::class, 'show'])->name('show');
        Route::get('/{id}/print-pdf', [KasirReceivable::class, 'printPDF'])->name('print_pdf');
    });
    // Ruang Lingkup Manajemen Hutang
    Route::prefix('/payables')->name('payables.')->group(function () {
        Route::get('/', [KasirPayable::class, 'index'])->name('index');
        Route::post('/{id}/pay', [KasirPayable::class, 'pay'])->name('pay');
        Route::get('/{id}', [KasirPayable::class, 'show'])->name('show');
        Route::get('/{id}/print-pdf', [KasirPayable::class, 'printPDF'])->name('print_pdf');
    });

    Route::prefix('/third-party-debts')->name('third-party-debts.')->group(function () {
            Route::resource('', KasirThirdPartyDebtController::class)->parameters(['' => 'third_party_debt']);
            Route::get('/action/export-excel', [KasirThirdPartyDebtController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [KasirThirdPartyDebtController::class, 'exportPdf'])->name('exportPdf');
        });

        Route::prefix('/debt-installments')->name('debt-installments.')->group(function () {
            Route::post('/store', [KasirDebtInstallmentController::class, 'store'])->name('store');
            Route::get('/action/export-excel', [KasirDebtInstallmentController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [KasirDebtInstallmentController::class, 'exportPdf'])->name('exportPdf');
        });

         Route::prefix('/capitals')->name('capitals.')->group(function () {
        Route::resource('', KasirCapital::class)->parameters(['' => 'capital']);

        Route::get('/action/export-excel', [KasirCapital::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [KasirCapital::class, 'exportPdf'])->name('exportPdf');
    });
    // Ruang Pnearikan Modal (Prive)
       
    Route::prefix('/prives')->name('prives.')->group(function () {
       Route::resource('', KasirPrive::class)->parameters(['' => 'prive']);
        Route::get('/action/export-excel', [KasirPrive::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [KasirPrive::class, 'exportPdf'])->name('exportPdf');

        
    });

      Route::prefix('/other-incomes')->name('other-incomes.')->group(function () {
       Route::resource('', KasirOtherIncome::class)->parameters(['' => 'other_income']);
        Route::get('/action/export-excel', [KasirOtherIncome::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [KasirOtherIncome::class, 'exportPdf'])->name('exportPdf');

        
    });

     Route::prefix('/fixed-assets')->name('fixed-assets.')->group(function () {
        Route::resource('', KasirFixedAssetController::class)->parameters(['' => 'fixed_asset']);
            Route::get('/action/export-excel', [KasirFixedAssetController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [KasirFixedAssetController::class, 'exportPdf'])->name('exportPdf');
    
            
        });

        Route::prefix('/biological-assets')->name('biological-assets.')->group(function () {
        Route::resource('', KasirBiologicalAssetController::class)->parameters(['' => 'biological_asset']);
        Route::post('/mortalitas/{id}', [KasirBiologicalAssetController::class, 'catatMortalitas'])->name('mortalitas');

        Route::get('/action/export-excel', [KasirBiologicalAssetController::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-excels/{id}', [KasirBiologicalAssetController::class, 'exportExcels'])->name('exportExcels');
        Route::get('/action/export-pdf', [KasirBiologicalAssetController::class, 'exportPdf'])->name('exportPdf');
        });

        
        
            
    
        Route::prefix('/current-assets')->name('current-assets.')->group(function () {
        Route::resource('', KasirCurrentAssetController::class)->parameters(['' => 'current_asset']);
            Route::get('/action/export-excel', [KasirCurrentAssetController::class, 'exportExcel'])->name('exportExcel');
            Route::get('/action/export-pdf', [KasirCurrentAssetController::class, 'exportPdf'])->name('exportPdf');
    
            
        });


    Route::prefix('/other-expenses')->name('other-expenses.')->group(function () {
       Route::resource('', KasirOtherExpense::class)->parameters(['' => 'other_expense']);
        Route::get('/action/export-excel', [KasirOtherExpense::class, 'exportExcel'])->name('exportExcel');
        Route::get('/action/export-pdf', [KasirOtherExpense::class, 'exportPdf'])->name('exportPdf');

        
    });



});