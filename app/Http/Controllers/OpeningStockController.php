<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Store;
use App\Models\StoreStock;
use App\Models\StockLedger;
use Illuminate\Http\Request;

class OpeningStockController extends Controller
{
    public function index()
    {
        $parts = Part::orderBy('name')->get();
        $stores = Store::orderBy('name')->get();

        return view('stock/opening-stock', compact('parts', 'stores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'part_id' => 'required',
            'qty'     => 'required|numeric',
        ]);

        $storeId = auth()->user()->user_role == 'admin'
            ? $request->store_id
            : session('store_id');

        $stock = StoreStock::firstOrCreate(
            [
                'store_id' => $storeId,
                'item_id'  => $request->part_id
            ],
            [
                'quantity' => 0
            ]
        );

        $stock->quantity += $request->qty;
        $stock->save();

        StockLedger::create([
            'part_id'       => $request->part_id,
            'store_id'      => $storeId,
            'source_type'   => 'opening_stock',
            'source_id'     => 0,
            'qty_in'        => $request->qty > 0 ? $request->qty : 0,
            'qty_out'       => $request->qty < 0 ? abs($request->qty) : 0,
            'closing_stock' => $stock->quantity,
        ]);

        return back()->with('success', 'Opening stock updated');
    }

    public function history()
    {
        $history = StockLedger::with(['part', 'store'])
            ->where('source_type', 'opening_stock')
            ->latest()
            ->get();

        return view(
            'stock.opening-stock-history',
            compact('history')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|numeric'
        ]);

        $ledger = StockLedger::findOrFail($id);

        $oldQty =
            $ledger->qty_in > 0
            ? $ledger->qty_in
            : -$ledger->qty_out;

        $newQty = $request->qty;

        $difference = $newQty - $oldQty;

        $stock = StoreStock::where(
            'store_id',
            $ledger->store_id
        )
            ->where(
                'item_id',
                $ledger->part_id
            )
            ->firstOrFail();

        $stock->quantity += $difference;

        $stock->save();

        $ledger->qty_in =
            $newQty > 0 ? $newQty : 0;

        $ledger->qty_out =
            $newQty < 0 ? abs($newQty) : 0;

        $ledger->closing_stock =
            $stock->quantity;

        $ledger->save();

        return back()->with(
            'success',
            'Opening stock updated successfully'
        );
    }

    public function destroy($id)
    {

        $ledger = StockLedger::findOrFail($id);

        $qty =
            $ledger->qty_in > 0
            ? $ledger->qty_in
            : -$ledger->qty_out;

        $stock = StoreStock::where(
            'store_id',
            $ledger->store_id
        )
            ->where(
                'item_id',
                $ledger->part_id
            )
            ->first();

        if ($stock) {

            $stock->quantity -= $qty;

            $stock->save();
        }

        $ledger->delete();

        return back()->with(
            'success',
            'Opening stock deleted successfully'
        );
    }

    public function partSuggestions(Request $request)
    {
        $search = $request->q;

        $parts = Part::where('name', 'like', "%{$search}%")
            ->orWhere('number', 'like', "%{$search}%")
            ->limit(20)
            ->get();

        return response()->json($parts);
    }
}
