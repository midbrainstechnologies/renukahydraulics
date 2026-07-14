<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExcelExport;
use App\Exports\InventoryExport;
use App\Imports\ExcelImport;
use App\Exports\PartDetailsExport;
use App\Exports\StockReportExport;
use App\Exports\CommonPartsExport;
use App\Exports\ModelCategoryExport;
use App\Exports\BankDetailsExport;
use App\Exports\ModelsExport;
use App\Exports\TransportExport;
use App\Exports\BrandDetailsExport;
use App\Exports\PurchaseHistoryExport;
use App\Exports\SalesHistoryExport;
use App\Exports\LedgerExport;
use ZipArchive;

class ExcelController extends Controller
{
    public function exportParts()
    {
        return Excel::download(new ExcelExport(), 'Renuka-Hydraulics-Parts-List.xlsx');
    }
    public function exportPartsTable()
    {
        return Excel::download(new PartDetailsExport(), 'part-details-RH.xlsx');
    }
    public function exportInventory()
    {
        return Excel::download(new InventoryExport(), 'inventory-RH.xlsx');
    }
    public function exportStockReport()
    {
        return Excel::download(new StockReportExport(), 'stock-in-out-RH.xlsx');
    }
    public function exportCommonParts()
    {
        return Excel::download(new CommonPartsExport(), 'common-parts-RH.xlsx');
    }
    public function exportModelCategory(Request $request)
    {
        return Excel::download(new ModelCategoryExport($request->brands), 'model-category-RH.xlsx');
    }
    public function exportModels()
    {
        return Excel::download(new ModelsExport(), 'models-RH.xlsx');
    }
    public function exportLedger()
    {
        return Excel::download(new LedgerExport(), 'ledger-RH.xlsx');
    }
    public function exportTransport()
    {
        return Excel::download(new TransportExport(), 'transport-RH.xlsx');
    }
    public function exportBankDetails()
    {
        return Excel::download(new BankDetailsExport, 'bank-details-RH.xlsx');
    }
    public function exportBrandDetails()
    {
        return Excel::download(new BrandDetailsExport, 'brand-details-RH.xlsx');
    }
    public function exportSalesHistory()
    {
        return Excel::download(new SalesHistoryExport(), 'sales-history-RH.xlsx');
    }
    public function exportPurchaseHistory()
    {
        return Excel::download(new PurchaseHistoryExport(), 'purchase-history-RH.xlsx');
    }
    public function importParts(Request $request)
    {
        $file = $request -> file;
        if ($file) {

            try {
                Excel::import(new ExcelImport(), $file);
            } catch (\Exception $ex) {
                dd($ex);
            }
        }
    }

}
