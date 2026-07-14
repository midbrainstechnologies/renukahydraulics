<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BankDetailsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PartsGroupController;
use App\Http\Controllers\PartsModelController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CatalogGroupController;
use App\Http\Controllers\CommonPartsController;
use App\Http\Controllers\DashController;
use App\Http\Controllers\ProductListController;
use Illuminate\Http\Request;
use App\Http\Controllers\ModelCategoryController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\MultiStoreUserController;
use App\Http\Controllers\PartDetailsController;
use App\Http\Controllers\PaymentVoucherController;
use App\Http\Controllers\PartTransactionController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\InterStoreTransferController;
use App\Http\Controllers\OpeningStockController;

// Auth
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/', [AuthController::class, 'login'])->name('login');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::post('/forgot-password', [AuthController::class, 'forgot_password'])->name('forgot_password');
Route::get('reset/{token}', [AuthController::class, 'reset']);
Route::post('reset/{token}', [AuthController::class, 'post_reset']);
// forget password
Route::get('/forgot-password', function () {
    return view('auth.forget');
})->name('password.request');


// update profile
Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

// Show the passcode entry page
// 🔹 Passcode Entry Page
Route::get('/passcode', function () {
    return view('passcode'); // Create a Blade view for passcode entry
})->name('passcode');

// 🔹 Handle Passcode Verification
Route::post('/passcode-verify', function (Request $request) {
    if ($request->input('passcode') === '12345') {
        session(['passcode_verified' => true]);

        // Redirect to last intended page or default to /models
        return redirect(session('url.intended', '/models'));
    }

    return back()->with('error', 'Invalid passcode!');
})->name('passcode.verify');

// json edit
    Route::get('/ledgers/{ledger}/json', [LedgerController::class, 'showJson'])
    ->name('ledgers.json');
// Update an existing ledger
    Route::put('/ledgers/{ledger}', [LedgerController::class, 'update'])->name('ledgers.update');

Route::group(['middleware' => function ($request, $next) {
    if (!session('passcode_verified')) {
        session(['url.intended' => $request->url()]);
        return redirect()->route('passcode');
    }
    return $next($request);
}], function () {
    // Groups Routes
    Route::resource('groups', PartsGroupController::class)->except(['show']);

    // Models Routes
    Route::resource('models', PartsModelController::class)->except(['show']);

    // Common Parts
    Route::get('/common-parts', [CommonPartsController::class, 'showCommonParts'])->name('commonParts.showCommonParts');

    // Parts List
    Route::get('/parts-list', [PartController::class, 'index'])->name('parts.index');

    // Transport
    Route::get('/transport-details', [TransportController::class, 'index'])->name('transport.index');
    Route::post('/transport/store', [TransportController::class, 'store'])->name('transport.store');
    Route::post('/transport', [TransportController::class, 'store'])->name('transport.store');
    Route::get('/transport/{id}/edit', [TransportController::class, 'edit'])->name('transport.edit');
    Route::put('/transport/{id}', [TransportController::class, 'update'])->name('transport.update');
    Route::delete('/transport/{id}', [TransportController::class, 'destroy'])->name('transport.destroy');

    // Bank Details
    Route::get('/bank-details', [BankDetailsController::class, 'index'])->name('bank-details.index');
    Route::post('/bank/store', [BankDetailsController::class, 'store'])->name('bank-detail.store');
    Route::post('/bank', [BankDetailsController::class, 'store'])->name('bank-detail.store');
    Route::get('/bank-detail/{id}/edit', [BankDetailsController::class, 'edit'])->name('bank-detail.edit');
    Route::put('/bank-detail/{id}', [BankDetailsController::class, 'update'])->name('bank-detail.update');
    Route::delete('/bank/{id}', [BankDetailsController::class, 'destroy'])->name('bank-detail.destroy');

    // Ledger
    Route::get('/ledgers', [LedgerController::class, 'index'])->name('ledgers.index');
    Route::post('/ledgers', [LedgerController::class, 'store'])->name('ledgers.store');
    Route::post('/ledger-entry', [LedgerController::class, 'addEntry'])->name('ledger.entry.add');

    // Show edit form
    Route::get('/ledgers/{ledger}/edit', [LedgerController::class, 'edit'])->name('ledgers.edit');

    // Delete a ledger
    Route::delete('/ledgers/{ledger}', [LedgerController::class, 'destroy'])->name('ledgers.destroy');



    // Add Catalog Group
    Route::get('/catalog-groups', [CatalogGroupController::class, 'index'])->name('catalog-groups.index');

    // Excel Import
    Route::get('parts/import', [PartController::class, 'importExcel'])->name('parts.import');


});
Route::get('/sales/{id}/edit', [SalesController::class, 'edit'])
        ->name('sales.edit');

    Route::post('/sales/{sale}/update', [SalesController::class, 'update'])
        ->name('sales.update');

    Route::get('/sales/{sale}/preview', function (\App\Models\Sale $sale) {
        return view('sales.show', compact('sale'));
    });

    Route::delete('/sales/{id}', [SalesController::class, 'destroy'])
    ->name('sale.destroy');

    Route::get('/sales/latest/id', function () {
        return \App\Models\Sale::latest('id')->value('id');
    });



    Route::get('/purchase/{id}/edit', [PurchaseController::class, 'edit'])
        ->name('purchase.edit');

    Route::delete('/purchase/{id}', [PurchaseController::class, 'destroy'])
    ->name('purchase.destroy');


    Route::post('/purchase/{purchase}/update', [PurchaseController::class, 'update'])
        ->name('purchase.update');

    Route::get('/purchase/{purchase}/preview', function (\App\Models\Purchase $purchase) {
        return view('purchases.show', compact('purchase'));
    });

    Route::get('/purchase/latest/id', function () {
        return \App\Models\Purchase::latest('id')->value('id');
    });

// transaction modal part store
Route::post('/transaction-parts/store', [PartTransactionController::class, 'partStore'])->name('transaction.parts.store');
// ledger
Route::post('/transaction-ledgers/store', [PartTransactionController::class, 'ledgerStore'])->name('transaction.ledgers.store');

Route::get('/transaction/parts/{part}/stock/{store}', [PartTransactionController::class, 'getStock']);

// parts
Route::post('/parts-list', [PartController::class, 'store'])->name('parts.store');
// Route::get('/parts-list', [PartController::class, 'index'])->name('parts.index');
Route::put('/parts-list/{id}', [PartController::class, 'update'])->name('parts.update');
Route::get('/parts-list/{id}/json', [PartController::class, 'json']);
Route::get('/parts-list/{id}/edit', [PartController::class, 'edit'])->name('parts.edit');
Route::delete('/parts-list/{id}', [PartController::class, 'destroy'])->name('parts.destroy');
// check part number ajax
Route::post('/check-part-number', [PartController::class, 'checkPartNumber'])->name('parts.checkNumber');
Route::delete('/part-image/{id}', [PartController::class, 'deleteImage'])->name('part.image.delete');



// common parts groups
Route::prefix('common-parts')->name('commonParts.')->group(function () {
    // Route::get('/', [CommonPartsController::class, 'showCommonParts'])->name('showCommonParts');
    Route::get('/create', [CommonPartsController::class, 'create'])->name('create');
    Route::post('/store', [CommonPartsController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [CommonPartsController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [CommonPartsController::class, 'update'])->name('update');
    Route::delete('/destroy/{id}', [CommonPartsController::class, 'destroy'])->name('destroy');
    Route::post('/assign', [CommonPartsController::class, 'assignPartsToGroup'])->name('assignParts');
});

// dashboard
Route::get('/parts-available', [DashboardController::class, 'showPartsAvailable'])->name('parts.available');
Route::match(['get', 'post'], '/search-part', [DashboardController::class, 'searchPart'])->name('searchPart');

// dash
Route::get('/dashboard', [DashController::class, 'index'])
    ->name('dashboard')
    ->middleware('auth');


// AutoComplete Parts
Route::get('/autocomplete-part', [PartController::class, 'autocomplete'])->name('autocompletePart');

// Reset Part
Route::post('/reset-part', function () {
    session()->forget('part');
    return response()->json(['status' => 'success']);
});


// Excel
Route::get('/excel', function () {
    return view('excel');
})->name('excel');
Route::get('export-parts', [ExcelController::class, 'exportParts'])->name('export-parts');
Route::post('import-parts', [ExcelController::class, 'importParts'])->name('import-parts');
// part-details
Route::get('export-parts-table', [ExcelController::class, 'exportPartsTable'])->name('export-parts-table');
// inventory
Route::get('/export-inventory', [ExcelController::class, 'exportInventory'])->name('export.inventory');
// stock-in-out
Route::get('export-stock-report', [ExcelController::class, 'exportStockReport'])->name('export-stock-report');
// product-search
Route::get('export-common-parts', [ExcelController::class, 'exportCommonParts'])->name('export-common-parts');
// model category
Route::get('export-model-category', [ExcelController::class, 'exportModelCategory'])->name('export.model.category');
// ledgers list
Route::get('/export-ledger', [ExcelController::class, 'exportLedger'])->name('export-ledger');
// bank-details
Route::get('export-bank-details', [ExcelController::class, 'exportBankDetails'])->name('export-bank-details');
// Models
Route::get('export-models', [ExcelController::class, 'exportModels'])->name('export-models');
// Transport
Route::get('export-transport', [ExcelController::class, 'exportTransport'])->name('export-transport');
// Bank
Route::get('export-bank-details', [ExcelController::class, 'exportBankDetails'])->name('export-bank-details');
// Brand
Route::get('export-brand-details', [ExcelController::class, 'exportBrandDetails'])->name('export-brand-details');
// Sales History
Route::get('/sales/export', [SalesController::class, 'exportSalesHistory']);
// Purchase History
Route::get('/purchase/export', [PurchaseController::class, 'exportPurchaseHistory']);
// Voucher History
Route::get('/payments/export', [PaymentVoucherController::class, 'exportVoucherHistory'])
    ->name('payments.export');



// Catalog
Route::post('/catalog-groups', [CatalogGroupController::class, 'store'])->name('catalog-groups.store');
Route::delete('/catalog-groups/{id}', [CatalogGroupController::class, 'destroy'])->name('catalog-groups.destroy');
Route::put('/catalog-groups/{id}', [CatalogGroupController::class, 'update'])->name('catalog-groups.update');
Route::get('/catalog-groups/{id}/edit', [CatalogGroupController::class, 'edit'])->name('catalog-groups.edit');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalog/suggestions', [CatalogController::class, 'suggestions'])
    ->name('catalog.suggestions');

// excel import
Route::post('parts/import', [PartController::class, 'importExcelData'])->name('parts.import.data');

// products list
Route::get('part-search', [ProductListController::class, 'index'])->name('part-search.index');
Route::get('product-search', [ProductListController::class, 'prodSearch'])->name('product-search.index');


Route::get('/test-too-many-connections', function () {
    $connections = [];

    try {
        // Open multiple database connections
        for ($i = 0; $i < 5002; $i++) { // Adjust this number based on your MySQL `max_connections` limit
            $connections[] = DB::connection()->getPdo();
        }
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }

    return "All connections opened successfully!";
});

Route::get('/catalog/search-parts', [CatalogController::class, 'searchParts'])->name('catalog.searchParts');


Route::get('/parts/suggest', [PartController::class, 'suggest'])->name('parts.suggest');
Route::get('/parts/search', [PartController::class, 'search']);

Route::get('/catalog-groups/search-parts', [CatalogGroupController::class, 'searchParts']);

// Models Catagory List
Route::get('/model-category', [ModelCategoryController::class, 'index'])->name('modelcat.index');
// transport
Route::get('/transport-list', [TransportController::class, 'list'])->name('transport.list');
// bank details
Route::get('/bankdetails-list', [BankDetailsController::class, 'list'])->name('bank-details.list');
// ledger details
Route::get('/ledgers-list', [LedgerController::class, 'list'])->name('ledgers.list');
// part details
Route::get('/part-details', [PartDetailsController::class, 'index'])->name('partdetails.index');
// brand list
Route::get('/brand-list', [PartController::class, 'brandList'])->name('brand.list');
// models list
Route::get('/models-list', [PartsModelController::class, 'modelsList'])->name('models.list');

Route::get('/get-brand-suggestions', [PartController::class, 'getBrandSuggestions'])
    ->name('get.brand.suggestions');
Route::post('/parts/by-brands', [ModelCategoryController::class, 'getPartsByBrands']);
Route::get('/filter-parts', [ModelCategoryController::class, 'filterParts'])->name('parts.filter');
Route::get('/get-cities', [TransportController::class, 'getCities'])->name('getCities');
Route::get('/check-part-number', [PartTransactionController::class, 'checkPartNumber'])
    ->name('check.part.number');
Route::get('/check-ledger-mobile', [PartTransactionController::class, 'checkLedgerMobile'])
    ->name('check.ledger.mobile');

// routes/web.php
Route::post('/transport/check-unique', [TransportController::class, 'checkUnique'])->name('transport.checkUnique');
Route::post('/ledger/check-unique', [LedgerController::class, 'checkUnique'])->name('ledger.checkUnique');
// Route::get('/stock-transfer/{id}/edit', [InterStoreTransferController::class, 'edit'])
//     ->name('stock.transfer.edit');

// Route::put('/stock-transfer/{id}', [InterStoreTransferController::class, 'update'])
//     ->name('stock.transfer.update');





Route::middleware(['web', 'auth'])->group(function () {

    Route::get(
        '/stock-transfer',
        [InterStoreTransferController::class, 'create']
    )
        ->name('stock.transfer');

    Route::post(
        '/stock-transfer',
        [InterStoreTransferController::class, 'store']
    )
        ->name('stock.transfer.store');


    Route::get(
        '/stock-transfer-history',
        [InterStoreTransferController::class, 'history']
    )
        ->name('stock.transfer.history');
    // routes/web.php
    Route::get('/store-part-stock', [InterStoreTransferController::class, 'storePartStock'])
        ->name('store.part.stock');
    Route::get('/stock-transfer/parts', [InterStoreTransferController::class, 'getPartsByStore']);



    // Multi Store
    Route::get('/create-user', [MultiStoreUserController::class, 'index'])
          ->name('create.user');

    Route::get('/create-user/{id}/edit', [MultiStoreUserController::class, 'edit'])
        ->name('edit.user');

    Route::post('/create-user', [MultiStoreUserController::class, 'store'])
        ->name('store.user');

    Route::put('/create-user/{id}', [MultiStoreUserController::class, 'update'])
        ->name('update.user');

    Route::delete('/create-user/{id}', [MultiStoreUserController::class, 'destroy'])
        ->name('delete.user');

    // Stores
    // Store Edit Only (NO CREATE)
    Route::get('/edit-store', [MultiStoreUserController::class, 'indexStore'])->name('editstore');
    Route::get('/edit-store/{id}', [MultiStoreUserController::class, 'editStore'])->name('editstore.open');
    Route::put('/edit-store/{id}', [MultiStoreUserController::class, 'updateStore'])->name('updatestore');


    // PaymentVoucher
    Route::get('/payment-voucher', [PaymentVoucherController::class, 'index'])->name('payment.voucher.index');
    Route::post('/payment-voucher/store', [PaymentVoucherController::class, 'store'])->name('payment.voucher.store');
    Route::get('/payment-list', [PaymentVoucherController::class, 'list'])
        ->name('payment.list');
    Route::post('/payment/filter', [PaymentVoucherController::class, 'filter'])
        ->name('payment.filter');
    Route::get('/payment-voucher/{id}', [PaymentVoucherController::class, 'show'])
        ->name('payment.voucher.show');


    // stocks
    Route::get('/transactions/create', [PartTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions/store', [PartTransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/get-ledgers/{type}', [PartTransactionController::class, 'getLedgersByType'])->name('transactions.getLedgers');
    Route::get('/stock-overview', [PartTransactionController::class, 'stockOverview'])->name('stock.overview');

    Route::get('/stock-report', [PartTransactionController::class, 'stockReport'])->name('stock.report');

    // sales
    Route::get('/sales/create', [SalesController::class, 'index'])->name('sales.create');
    Route::post('/sales/ledger-search', [SalesController::class, 'searchLedger'])
        ->name('sales.ledger.search');
    Route::post('/sales/part-search', [SalesController::class, 'searchPart'])->name('sales.part.search');
    Route::post('/sales/save', [SalesController::class, 'store'])->name('sales.save');
    Route::get('/sales/next-invoice', [SalesController::class, 'nextInvoiceNumber'])
        ->name('sales.next.invoice');
    Route::get('/sales', [SalesController::class, 'list'])->name('sales.list');
    Route::post('/sales/filter', [SalesController::class, 'filter'])->name('sales.filter');
    Route::get('/sales/view', [SalesController::class, 'viewPage'])->name('sales.view');
    Route::get('/sales/fetch/{invoiceNo}', [SalesController::class, 'fetchInvoice'])->name('sales.fetch');
    Route::get('/sales/latest', [SalesController::class, 'latest']);
    Route::get('/sales/{id}', [SalesController::class, 'show'])->name('sales.show');
    Route::get('/sales/{id}/whatsapp-url', [SalesController::class, 'whatsappUrl']);

    // purchase

    Route::get('/purchases/create', [PurchaseController::class, 'index'])->name('purchases.create');
    Route::post('/purchases/save', [PurchaseController::class, 'store'])->name('purchases.save');
    Route::post('/purchases/ledger-search', [PurchaseController::class, 'searchLedger'])
        ->name('purchases.ledger.search');
    Route::post('/purchases/part-search', [PurchaseController::class, 'searchPart'])
        ->name('purchases.part.search');
    Route::get('/purchases', [PurchaseController::class, 'list'])
        ->name('purchases.list');
    Route::post('/purchases/filter', [PurchaseController::class, 'filter'])
        ->name('purchases.filter');
    Route::get('/purchases/view', [PurchaseController::class, 'viewPage'])->name('purchases.view');
    Route::get('/purchases/latest', [PurchaseController::class, 'latest']);
    Route::get('/purchases/fetch/{invoiceNo}', [PurchaseController::class, 'fetchInvoice'])
        ->name('purchases.fetch');
    Route::get('/purchases/next-invoice', [PurchaseController::class, 'nextInvoiceNumber'])
        ->name('purchases.next.invoice');
    Route::get('/purchases/{id}', [PurchaseController::class, 'show'])
        ->name('purchases.show');

    // Vouchers
    Route::get('/voucher/open/{type}/{no}', [PaymentVoucherController::class, 'open'])
        ->name('voucher.open');
});


Route::post('/admin/set-store', function (Request $request) {

    if (auth()->user()->user_role !== 'admin') {
        abort(403);
    }

    session(['store_id' => (int) $request->store_id]);

    return response()->json(['success' => true]);

})->name('admin.set.store');

Route::get('/stock-transfer/parts', [InterStoreTransferController::class, 'getIPartsByStore']);

Route::post('/sales/last-rate', [SalesController::class, 'getLastRate'])
    ->name('sales.last.rate');

Route::post('/purchases/last-rate', [PurchaseController::class, 'getLastRate'])
->name('purchases.last.rate');

Route::post('/transaction/parts/update/{id}',
    [PartTransactionController::class, 'partUpdate']
)->name('transaction.parts.update');

Route::get('/invoice/{id}/thermal', [SalesController::class,'printThermal'])
      ->name('invoice.thermal');
Route::get('/purchase-invoice/{id}/thermal', [PurchaseController::class,'printThermal'])
      ->name('purchaseinvoice.thermal');

Route::get('/download-import-format', function () {
    $path = public_path('assets/excel/import-try.xlsx');

    return response()->download($path, 'Parts_Import_Format.xlsx');
})->name('download.import.format');

// state city
Route::get('/get-cities/{state}', [PartTransactionController::class, 'getCities']);
// fpr sales
Route::get('/get-cities', [SalesController::class, 'getCities']);


Route::get('/opening-stock', [OpeningStockController::class, 'index'])
    ->name('opening.stock');

Route::post('/opening-stock/store', [OpeningStockController::class, 'store'])
    ->name('opening.stock.store');

    Route::get('/opening-stock/history', [OpeningStockController::class, 'history'])
    ->name('opening.stock.history');

Route::post('/opening-stock/update/{id}', [OpeningStockController::class, 'update'])
    ->name('opening.stock.update');

Route::delete('/opening-stock/delete/{id}', [OpeningStockController::class, 'destroy'])
    ->name('opening.stock.delete');

    Route::get(
    '/opening-stock/part-suggestions',
    [OpeningStockController::class,'partSuggestions']
);
