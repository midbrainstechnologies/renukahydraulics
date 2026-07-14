<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Ledger;
use App\Models\PartTransaction;
use App\Models\SaleItem;
use App\Models\State;
use App\Models\City;
use App\Models\StoreStock;
use App\Models\StockLedger;

class PartTransactionController extends Controller
{
    public function create()
    {
        $parts = Part::orderBy('name')->get();
        $states = State::orderBy('name')->get();
        return view('transactions.create', compact('parts', 'states'));
    }

    // AJAX: fetch ledgers by type
    public function getLedgersByType($type)
    {
        $group = $type === 'creditor' ? 'Sundry Creditors' : 'Sundry Debtors';
        $ledgers = Ledger::where('group_name', $group)->orderBy('name')->get();
        return response()->json($ledgers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ledger_id' => 'required|exists:ledgers,id',
            'ledger_type' => 'required|in:creditor,debtor',
            'parts' => 'required|array|min:1',
            'parts.*.part_id' => 'required|exists:parts,id',
            'parts.*.quantity' => 'required|numeric|min:1',
            'remarks' => 'nullable|string|max:255',
        ]);

        $ledger = Ledger::findOrFail($request->ledger_id);
        $type = $request->ledger_type === 'creditor' ? 'in' : 'out';

        foreach ($request->parts as $item) {
            $part = Part::findOrFail($item['part_id']);
            $qty = $item['quantity'];

            // Validate stock before "out" transaction
            if ($type === 'out' && $part->stock < $qty) {
                return back()->with('error', "Insufficient stock for part {$part->name}!");
            }

            // Record each transaction
            PartTransaction::create([
                'part_id' => $part->id,
                'ledger_id' => $ledger->id,
                'quantity' => $qty,
                'type' => $type,
                'remarks' => $request->remarks,
            ]);

            // Update stock
            if ($type === 'in') {
                $part->increment('stock', $qty);
            } else {
                $part->decrement('stock', $qty);
            }
        }

        return back()->with('success', 'All part transactions recorded successfully!');
    }

    public function partUpdate(Request $request, $id)
{
    $request->validate([
        'brand_name'       => 'nullable|string|max:255',
        'part_number'      => 'required|string|max:255',
        'part_name'        => 'required|string|max:255',
        'part_unit'        => 'required|in:PCS,MTR,LTR',
        'selling_price'    => 'nullable|numeric',
        'hsn_code'         => 'nullable|string|max:50',
        'gst_details'      => 'nullable|string|max:50',
        'shelf_no'         => 'nullable|string|max:50',
        'opening_store_id' => 'nullable|integer|exists:stores,id',
        'opening_stock'    => 'nullable|numeric',
        'opening_stock_old' => 'nullable|numeric',
    ]);

    $unitMap = [
        'PCS' => 1,
        'MTR' => 2,
        'LTR' => 3,
    ];

    $unitValue = $unitMap[$request->part_unit];

    $part = Part::findOrFail($id);

    $part->update([
        'number'        => $request->part_number,
        'name'          => $request->part_name,
        'type'          => $unitValue,
        'size'          => $request->brand_name,
        'selling_price' => $request->selling_price ?? 0,
        'hs_code'       => $request->hsn_code,
        'gst_details'   => $request->gst_details,
        'shelf_number'  => $request->shelf_no,
        'stock'         => $request->stock,
    ]);

    //* ---------- OPENING STOCK (ADDITIVE) ---------- */
    $storeId = auth()->user()->user_role == 'admin'
        ? $request->opening_store_id
        : session('store_id');

    $addQty = $request->filled('opening_stock') ? (float) $request->opening_stock : 0;

    if ($storeId && $addQty != 0) {

        $stock = StoreStock::firstOrCreate(
            ['store_id' => $storeId, 'item_id' => $part->id],
            ['quantity' => 0]
        );

        $stock->quantity += $addQty;
        $stock->save();

        StockLedger::create([
            'part_id'       => $part->id,
            'store_id'      => $storeId,
            'source_type'   => 'opening_stock',
            'source_id'     => 0,
            'qty_in'        => $addQty > 0 ? $addQty : 0,
            'qty_out'       => $addQty < 0 ? abs($addQty) : 0,
            'closing_stock' => $stock->quantity,
        ]);
    }

    return response()->json([
        'id'            => $part->id,
        'part_no'       => $part->number,
        'part_name'     => $part->name,
        'selling_price' => $part->selling_price,
        'mrp'           => $part->mrp ?? 0,
        'hs_code'       => $part->hs_code,
        'gst_percent'   => $part->gst_details,
        'type'          => $part->type,
    ]);
}


    public function stockOverview()
    {
        $totalParts = \App\Models\Part::count();

        $totalIn = \App\Models\PartTransaction::where('type', 'in')->sum('quantity');
        $totalOut = \App\Models\PartTransaction::where('type', 'out')->sum('quantity');

        $currentStock = \App\Models\Part::sum('stock');

        return view('transactions.stock_overview', compact('totalParts', 'totalIn', 'totalOut', 'currentStock'));
    }

    public function stockReport(Request $request)
    {
        $query = \App\Models\SaleItem::with(['ledger', 'part']);

        if ($request->ledger_id) {
            $query->where('ledger_id', $request->ledger_id);
        }

        if ($request->group_name) {
            $query->whereHas('ledger', function ($q) use ($request) {
                $q->where('group_name', $request->group_name);
            });
        }

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }

        // ✅ Order transactions by created_at DESC (latest first)
        $transactions = $query->orderBy('created_at', 'desc')->get()->groupBy(function ($t) {
            return $t->created_at->format('Y-m-d') . '-' . ($t->ledger->id ?? 0);
        });

        $ledgers = \App\Models\Ledger::orderBy('name')->get();

        return view('transactions.stock_report', compact('transactions', 'ledgers'));
    }


    protected function getStates()
    {
        return [
            'Andhra Pradesh',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jharkhand',
            'Karnataka',
            'Kerala',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tamil Nadu',
            'Telangana',
            'Tripura',
            'Uttar Pradesh',
            'Uttarakhand',
            'West Bengal',
            'Delhi',
            'Jammu & Kashmir',
            'Ladakh',
            'Puducherry',
            'Chandigarh',
            'Daman and Diu',
            'Dadra and Nagar Haveli',
            'Lakshadweep',
            'Andaman and Nicobar Islands'
        ];
    }

    public function partStore(Request $request)
{
    $request->validate([
        'brand_name'       => 'nullable|string|max:255',
        'part_number'      => 'required|string|max:255',
        'part_name'        => 'required|string|max:255',
        'part_unit'        => 'nullable|in:PCS,MTR,LTR',
        'selling_price'    => 'nullable|numeric',
        'hsn_code'         => 'nullable|string|max:50',
        'gst_details'      => 'nullable|string|max:50',
        'shelf_no'         => 'nullable|string|max:50',
        'opening_store_id' => 'nullable|integer|exists:stores,id',
        'opening_stock'    => 'nullable|numeric',
    ]);

    // ✅ normalize values
    $sellingPrice = $request->selling_price ?? 0;

    $gst = trim($request->gst_details);
    if (!str_contains($gst, '%')) {
        $gst .= '%';
    }

    $unitMap = [
        'PCS' => 1,
        'MTR' => 2,
        'LTR' => 3,
    ];

    $unitValue = $unitMap[$request->part_unit] ?? null;

    if (!$unitValue) {
        return response()->json(['message' => 'Invalid unit'], 422);
    }

    $part = \App\Models\Part::create([
        'number'        => $request->part_number,
        'name'          => $request->part_name,
        'type'          => $unitValue,
        'size'          => $request->brand_name,
        'selling_price' => $sellingPrice,
        'hs_code'       => $request->hsn_code,
        'gst_details'   => $gst,
        'shelf_number'  => $request->shelf_no,
        'stock'         => $request->stock,
    ]);

    /* ---------- OPENING STOCK ---------- */
    $storeId = auth()->user()->user_role == 'admin'
        ? $request->opening_store_id
        : session('store_id');

    $openingQty = $request->filled('opening_stock') ? (float) $request->opening_stock : 0;

    if ($storeId && $openingQty != 0) {

        $stock = StoreStock::firstOrCreate(
            ['store_id' => $storeId, 'item_id' => $part->id],
            ['quantity' => 0]
        );

        $stock->quantity += $openingQty;
        $stock->save();

        StockLedger::create([
            'part_id'       => $part->id,
            'store_id'      => $storeId,
            'source_type'   => 'opening_stock',
            'source_id'     => 0,
            'qty_in'        => $openingQty > 0 ? $openingQty : 0,
            'qty_out'       => $openingQty < 0 ? abs($openingQty) : 0,
            'closing_stock' => $stock->quantity,
        ]);
    }

    return response()->json([
        'id'          => $part->id,
        'part_name'   => $part->name,
        'part_no'     => $part->number,
        'unit_id'     => $part->type,
        'unit_text'   => [1 => 'PCS', 2 => 'MTR', 3 => 'LTR'][$part->type],
        'price'       => $part->selling_price,
        'hs_code'     => $part->hs_code,
        'gst_percent' => rtrim($gst, '%'),
        'shelf_number'  => $part->shelf_no,
        'stock'         => $part->stock,
    ]);
}

    public function checkPartNumber(Request $request)
    {
        $exists = \App\Models\Part::where('number', $request->part_number)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }


    public function ledgerStore(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'mobile_no'   => 'required|string|max:20',
        'category'    => 'nullable|string',
        'group_name'  => 'nullable|string',
        'state'       => 'nullable|string',
        'city'        => 'nullable|string',
    ]);

    $ledger = \App\Models\Ledger::create([
        'name'          => $request->name,
        'mobile_no'     => $request->mobile_no,
        'category'      => $request->category,
        'group_name'    => $request->group_name,
        'address'       => $request->address,
        'state'         => $request->state,
        'city'          => $request->city,
        'pincode'       => $request->pincode,
        'pan_it_no'     => $request->pan_it_no,
        'gstin_uin'     => $request->gstin_uin,
        'opening_balance' => 0,
        'balance_type'    => 'debit',
    ]);

    return response()->json([
        'id'   => $ledger->id,
        'name' => $ledger->name,
    ]);
}

// important method for all state cities !! Do not remove
public function getCities($stateName)
{
    $state = State::where('name', $stateName)->first();

    if (!$state) {
        return response()->json([]);
    }

    return City::where('state_id', $state->id)
        ->orderBy('name')
        ->get();
}

public function getStock($partId, $storeId)
    {
        $quantity = StoreStock::where('store_id', $storeId)
            ->where('item_id', $partId)
            ->value('quantity');

        return response()->json([
            'quantity' => $quantity ?? 0
        ]);
    }

   public function checkLedgerMobile(Request $request)
{
    $query = \App\Models\Ledger::where('mobile_no', $request->mobile);

    // 🔥 Ignore current ledger in edit mode
    if ($request->id) {
        $query->where('id', '!=', $request->id);
    }

    $exists = $query->exists();

    return response()->json([
        'exists' => $exists
    ]);
}
}
