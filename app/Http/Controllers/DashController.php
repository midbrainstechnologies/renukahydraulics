<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\CommonParts;
use Illuminate\Http\Request;
use App\Models\Groups;
use App\Models\Models;
use App\Models\Part;
use App\Models\Ledger;
use App\Models\Store;

class DashController extends Controller
{
    public function index()
    {
        $totalGroups = Groups::count();
        $totalModels = Models::count();
        $totalParts = Part::count();
        $totalCommonParts = CommonParts::count();
        $totalCatalog = Catalog::count();
        $creditors = Ledger::where('group_name', 'Sundry Creditors')->count();
        $debtors = Ledger::where('group_name', 'Sundry Debtors')->count();
        $customers = Ledger::where('category', 'Customer')->count();
        $vendors = Ledger::where('category', 'Vendor')->count();
        $engineers = Ledger::where('category', 'Engineer')->count();

        return view('dashboard', compact('totalParts', 'totalModels', 'totalGroups', 'totalCommonParts', 'totalCatalog', 'creditors', 'debtors', 'customers', 'vendors', 'engineers'));
    }
}
