<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use App\Models\StoreStockTransfer;
use App\Models\StoreStockTransferItem;
use App\Models\StoreStock;
use App\Models\StockLedger;
use App\Models\Part;
use Illuminate\Support\Str;

class InterStoreTransferController extends Controller
{
    /* ===============================
        TRANSFER FORM
    =============================== */
    public function create()
    {
        $stores = Store::orderBy('name')->get();
        $parts  = Part::orderBy('name')->get();

        $user = auth()->user();

        return view('stock.transfer', [
            'stores'         => $stores,
            'parts'          => $parts,
            'isAdmin'        => $user->role === 'admin',
            'currentStoreId' => session('store_id'),
        ]);
    }


    /* ===============================
        SAVE TRANSFER
    =============================== */
    public function store(Request $request)
    {
        $request->validate([
            'from_store_id' => 'required|different:to_store_id',
            'to_store_id'   => 'required',
            'transfer_date' => 'required|date',
            'items'         => 'required|array|min:1'
        ]);

        $user = auth()->user();

        if ($user->role !== 'admin') {
            if ((int)$request->from_store_id !== (int)session('store_id')) {
                abort(403, 'Invalid store transfer attempt');
            }
        }


        DB::beginTransaction();

        try {
            // 🔢 Transfer No
            $year = date('Y');
            $last = StoreStockTransfer::whereYear('created_at', $year)
    ->where('from_store_id', $request->from_store_id)
    ->lockForUpdate()
    ->orderByDesc('id')
    ->first();

            if ($last) {
                $parts = explode('-', $last->transfer_no);
                $next  = intval(end($parts)) + 1;
            } else {
                $next = 1;
            }

            $transferNo = sprintf(
                '%s-%d-%05d',
                $year,
                $request->from_store_id,
                $next
            );


            $next = $last
                ? (int)Str::after($last->transfer_no, "$year-{$request->from_store_id}-") + 1
                : 1;

            $transferNo = "{$year}-{$request->from_store_id}-" . str_pad($next, 5, '0', STR_PAD_LEFT);

            $hasQty = false;

            foreach ($request->items as $row) {
                if (!empty($row['qty']) && $row['qty'] > 0) {
                    $hasQty = true;
                    break;
                }
            }

            if (!$hasQty) {
                return back()->with('error', 'Please enter quantity for at least one part.');
            }

            if ($request->from_store_id == $request->to_store_id) {
                return back()->with('error', 'From Store and To Store cannot be same');
            }



            $transfer = StoreStockTransfer::create([
                'from_store_id' => $request->from_store_id,
                'to_store_id'   => $request->to_store_id,
                'transfer_no'   => $transferNo,
                'transfer_date' => $request->transfer_date,
                'narration'       => $request->narration
            ]);

            foreach ($request->items as $partId => $it) {
                $qty = (float) ($it['qty'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                // 🔹 Get part details (once)
                $part = \App\Models\Part::find($partId);

                $partLabel = $part
                    ? "{$part->number} - {$part->name}"
                    : "Unknown Part (ID: {$partId})";

                $fromStock = StoreStock::where([
                        'store_id' => $request->from_store_id,
                        'item_id'  => $partId
                    ])
                    ->lockForUpdate()
                    ->first();

                if (!$fromStock || $fromStock->quantity < $qty) {
                    throw new \Exception(
                        "Insufficient stock for {$partLabel}. Available: " .
                        ($fromStock->quantity ?? 0)
                    );
                }


                $fromStock->decrement('quantity', $qty);

                StockLedger::create([
                    'part_id'       => $partId,
                    'store_id'      => $request->from_store_id,
                    'source_type'   => 'transfer',
                    'source_id'     => $transfer->id,
                    'qty_in'        => 0,
                    'qty_out'       => $qty,
                    'closing_stock' => $fromStock->quantity
                ]);

                // 🟩 TO STORE (IN)
                $toStock = StoreStock::firstOrCreate(
                    ['store_id' => $request->to_store_id, 'item_id' => $partId],
                    ['quantity' => 0]
                );

                $toStock->increment('quantity', $qty);

                StockLedger::create([
                    'part_id'       => $partId,
                    'store_id'      => $request->to_store_id,
                    'source_type'   => 'transfer',
                    'source_id'     => $transfer->id,
                    'qty_in'        => $qty,
                    'qty_out'       => 0,
                    'closing_stock' => $toStock->quantity
                ]);

                StoreStockTransferItem::create([
                    'transfer_id' => $transfer->id,
                    'part_id'     => $partId,
                    'qty'         => $qty
                ]);
            }

            DB::commit();

            return redirect()
                ->route('stock.transfer.history')
                ->with('success', 'Stock transferred successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /* ===============================
        TRANSFER HISTORY
    =============================== */
    public function history(Request $request)
    {
        $user = auth()->user();

        $query = StoreStockTransfer::with([
            'fromStore',
            'toStore',
            'items.part'
        ])->orderByDesc('id');

        /* ===============================
           STORE USER VISIBILITY
        =============================== */
        if ($user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('from_store_id', $user->store_id)
                  ->orWhere('to_store_id', $user->store_id);
            });
        }

        /* ===============================
           DATE FILTER
        =============================== */
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('transfer_date', [
                $request->from_date,
                $request->to_date
            ]);
        }

        /* ===============================
           PART NUMBER FILTER
        =============================== */
        if ($request->filled('part_no')) {
            $query->whereHas('items.part', function ($q) use ($request) {
                $q->where('number', 'like', '%' . $request->part_no . '%');
            });
        }

        /* ===============================
           ADMIN STORE FILTERS
        =============================== */
        if ($user->role === 'admin') {

            if ($request->filled('from_store_id')) {
                $query->where('from_store_id', $request->from_store_id);
            }

            if ($request->filled('to_store_id')) {
                $query->where('to_store_id', $request->to_store_id);
            }
        }

        $transfers = $query->get();

        $stores = $user->role === 'admin'
            ? Store::orderBy('name')->get()
            : collect();

        return view('stock.transfer-history', compact('transfers', 'stores'));
    }


    public function storePartsStock(Request $request)
    {
        $storeId = $request->store_id;
        $q = $request->q;

        $parts = Part::where(function ($query) use ($q) {
            $query->where('name', 'like', "%$q%")
                  ->orWhere('number', 'like', "%$q%");
        })
            ->limit(30)
            ->get();

        $results = [];

        foreach ($parts as $p) {
            $qty = StoreStock::where('store_id', $storeId)
                ->where('item_id', $p->id)
                ->value('quantity') ?? 0;

            $results[] = [
                'id' => $p->id,
                'text' => "{$p->number} - {$p->name}",
                'stock' => $qty
            ];
        }

        return response()->json($results);
    }

    public function getPartsByStore(Request $request)
    {
        $storeId = $request->from_store_id;

        $parts = Part::leftJoin('store_stocks', function ($join) use ($storeId) {
            $join->on('parts.id', '=', 'store_stocks.item_id')
                 ->where('store_stocks.store_id', $storeId);
        })
            ->select(
                'parts.id',
                'parts.name',
                'parts.number',
                DB::raw('COALESCE(store_stocks.quantity, 0) as stock')
            )
            ->orderBy('parts.number')
            ->get();

        return response()->json($parts);
    }

    public function getIPartsByStore(Request $request)
{
    $storeId = $request->from_store_id;

    $parts = \DB::table('parts')
        ->leftJoin('store_stocks', function ($join) use ($storeId) {
            $join->on('store_stocks.item_id', '=', 'parts.id')
                 ->where('store_stocks.store_id', '=', $storeId);
        })
        ->select(
            'parts.id',
            'parts.number',
            'parts.name',
            \DB::raw('COALESCE(SUM(store_stocks.quantity), 0) as stock')
        )
        ->groupBy('parts.id', 'parts.number', 'parts.name')
        ->orderBy('parts.number')
        ->get();

    return response()->json($parts);
}

// public function edit($id)
// {
//     $transfer = StoreStockTransfer::with('items')->findOrFail($id);
//     $stores = Store::all();

//     return view('admin.stock-transfer.edit', compact('transfer','stores'));
// }

// public function update(Request $request, $id)
// {
//     $transfer = StoreStockTransfer::findOrFail($id);

//     $transfer->update([
//         'from_store_id' => $request->from_store_id,
//         'to_store_id' => $request->to_store_id,
//         'transfer_date' => $request->transfer_date,
//         'narration' => $request->narration
//     ]);

//     StockTransferItem::where('transfer_id',$id)->delete();

//     foreach($request->items as $partId => $item){

//         if(!empty($item['qty'])){

//             StockTransferItem::create([
//                 'transfer_id' => $id,
//                 'part_id' => $partId,
//                 'qty' => $item['qty']
//             ]);

//         }
//     }

//     return redirect()->route('stock.transfer.history')
//             ->with('success','Transfer updated successfully');
// }



}
