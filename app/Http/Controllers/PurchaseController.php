<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockLedger;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Ledger;
use App\Models\LedgerEntry;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PurchaseHistoryExport;
use App\Models\StoreStock;
use App\Models\State;

class PurchaseController extends Controller
{
    public function index()
    {
        $stores = Store::all();
        $states = State::orderBy('name')->get();
        $purchase = Purchase::orderByDesc('id')->get();
        return view('purchases.tally_ui', compact('stores', 'states', 'purchase'));
    }

    public function store(Request $req)
    {
        if (!session()->has('store_id')) {
            abort(403, 'Store context missing');
        }

        $storeId = session('store_id');

        $req->validate([
            'supplier_id' => 'nullable|integer',
            'supplier_name' => 'required|string',
            'purchase_date' => 'required|string',
            'items' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {

            /* ---------------- INVOICE NO (STORE-WISE) ---------------- */
            $year    = date('Y');
            $storeId = session('store_id');

            $last = Purchase::where('store_id', $storeId)
                ->whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();

            $nextNo = $last
                ? intval(Str::afterLast($last->invoice_no, '-')) + 1
                : 1;

            $invoiceNo = $year . '-' . $storeId . '-' . str_pad($nextNo, 5, '0', STR_PAD_LEFT);


            /* ---------------- SUBTOTAL ---------------- */
            $subtotal = 0;

            foreach ($req->items as $it) {
                $line = $it['qty'] * $it['rate'];
                if (!empty($it['disc_percent'])) {
                    $line -= ($line * $it['disc_percent'] / 100);
                }
                $subtotal += $line;
            }

            $cashDiscount = (float) $req->cash_discount;
            $applyGst = (int) ($req->apply_gst ?? 0);

            /* ---------------- CREATE PURCHASE ---------------- */
            $purchase = Purchase::create([
                'invoice_no' => $invoiceNo,
                'supplier_id' => $req->supplier_id,
                'store_id' => $storeId,
                'purchase_date' => $req->purchase_date,
                'cash_credit' => $req->cash_credit,
                'subtotal' => $subtotal,
                'cash_discount' => $cashDiscount,
                'total' => 0,
                'narration' => $req->narration,
                'reference_no' => $req->reference_no,
                'apply_gst'     => $applyGst
            ]);

            /* ---------------- GST CALCULATION ---------------- */
            $totalCgst = 0;
            $totalSgst = 0;

            foreach ($req->items as $it) {

                $qty  = (float) $it['qty'];
                $rate = (float) $it['rate'];

                $part = !empty($it['part_id'])
                    ? Part::find($it['part_id'])
                    : null;


                $lineTotal = $qty * $rate;
                if (!empty($it['disc_percent'])) {
                    $lineTotal -= ($lineTotal * $it['disc_percent'] / 100);
                }

                $cgst = 0;
                $sgst = 0;

                // ---------- GST (independent of stock) ----------
                if ($applyGst && $part) {

                    $rawGst = (float) ($part->gst_details ?? 0);

                    $gstPercent = $rawGst <= 1 ? $rawGst * 100 : $rawGst;

                    // GST ONCE PER ITEM
                    $gstAmount = ($rate * $gstPercent) / 100;

                    $cgst = $gstAmount / 2;
                    $sgst = $gstAmount / 2;

                    $totalCgst += $cgst;
                    $totalSgst += $sgst;
                }

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'part_id' => $it['part_id'] ?? null,
                    'part_name' => $it['part_name'],
                    'part_number' => $it['part_no'],
                    'hs_code' => $it['hs_code'],
                    'store_id' => $storeId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'type' => $it['type'] ?? null,
                    'discount_percent' => $it['disc_percent'],
                    'line_total' => $lineTotal,
                    'cgst_val' => $cgst,
                    'sgst_val' => $sgst
                ]);

                // ---------- STOCK IN ----------
                if ($part) {

                    $storeId = session('store_id');

                    // Update Store Stock (
                    $stock = StoreStock::firstOrCreate(
                        [
                            'store_id' => $storeId,
                            'item_id'  => $part->id
                        ],
                        [
                            'quantity' => 0
                        ]
                    );

                    $stock->quantity += $qty;
                    $stock->save();

                    // Create Stock Ledger (AUDIT)
                    StockLedger::create([
                        'part_id'       => $part->id,
                        'store_id'      => $storeId,
                        'source_type'   => 'purchase',
                        'source_id'     => $purchase->id,
                        'qty_in'        => $qty,
                        'qty_out'       => 0,
                        'closing_stock' => $stock->quantity
                    ]);
                }
            }


            /* ---------------- GRAND TOTAL ---------------- */
            if ($applyGst) {
                $grand = $subtotal + $totalCgst + $totalSgst - $cashDiscount;
            } else {
                $grand = $subtotal - $cashDiscount;
            }

            $rounded = round($grand, 0, PHP_ROUND_HALF_UP);
            $roundoff = $rounded - $grand;

            $purchase->update([
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                'roundoff' => $roundoff,
                'rounded_total' => $rounded,
                'total' => $rounded
            ]);

        
            /* ---------------- LEDGER ENTRY (SUPPLIER) ---------------- */
            if ($req->supplier_id) {

                $ledger = Ledger::lockForUpdate()->find($req->supplier_id);

                // Purchase = CREDIT (you owe supplier more)
                $newBalance = $ledger->balance - $rounded;

                LedgerEntry::create([
                    'ledger_id'    => $ledger->id,
                    'store_id'     => session('store_id'),
                    'date'         => $req->purchase_date,
                    'voucher_type' => 'Purchase',
                    'voucher_no'   => $purchase->invoice_no,
                    'particular'   => 'Purchase Invoice',
                    'debit'        => 0,
                    'credit'       => $rounded,
                    'balance'      => $newBalance,
                    'narration'    => $req->narration ?? 'Purchase Invoice #' . $purchase->invoice_no,
                    'created_at'   => now(),
                ]);

                $ledger->update(['balance' => $newBalance]);

                /* ---------------- AUTO PAYMENT VOUCHER FOR CASH PURCHASES ---------------- */
                if ($req->cash_credit === 'cash' && $rounded > 0) {

                    $voucherNo = 'PV-' . $purchase->invoice_no;

                    // Paying supplier = DEBIT (reduces what you owe them)
                    $newBalanceAfterPayment = $newBalance + $rounded;

                    LedgerEntry::create([
                        'ledger_id'    => $ledger->id,
                        'store_id'     => session('store_id'),
                        'date'         => $req->purchase_date,
                        'voucher_type' => 'Payment',
                        'voucher_no'   => $voucherNo,
                        'particular'   => 'Cash Payment against Purchase',
                        'debit'        => $rounded,
                        'credit'       => 0,
                        'balance'      => $newBalanceAfterPayment,
                        'narration'    => 'Auto cash payment for Purchase #' . $purchase->invoice_no,
                        'created_at'   => now(),
                    ]);

                    $ledger->update(['balance' => $newBalanceAfterPayment]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase saved',
                'purchase_id' => $purchase->id,
                'invoice_no' => $invoiceNo
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function searchLedger(Request $request)
    {
        $q = $request->q;

        if (!$q) {
            return response()->json([]);
        }

        $results = \App\Models\Ledger::where('name', 'LIKE', "%{$q}%")
            ->orWhere('mobile_no', 'LIKE', "%{$q}%")
            ->limit(20)
            ->get(['id', 'name', 'mobile_no', 'balance']);

        return response()->json($results);
    }

    public function searchPart(Request $req)
    {
        $storeId = session('store_id');

        if (!$storeId) {
            abort(403, 'Store context missing');
        }

        $q = $req->input('q');

        $parts = Part::where('name', 'like', "%$q%")
            ->orWhere('number', 'like', "%$q%")
            ->limit(25)
            ->get();

        $res = $parts->map(function ($p) use ($storeId) {

            $stock = StoreStock::where('store_id', $storeId)
                ->where('item_id', $p->id)
                ->value('quantity');

            return [
                'id'          => $p->id,
                'part_name'   => $p->name,
                'part_no'     => $p->number,
                'price'       => (float) $p->selling_price,
                'mrp'         => (float) ($p->mrp ?? 0),

                'type' => match ((int)$p->type) {
                    1 => 'PCS',
                    2 => 'MTR',
                    3 => 'LTR',
                    default => null
                },
                'stock'       => (float) ($stock ?? 0),
                'hs_code'     => $p->hs_code,
                'gst_percent' => $p->gst_details,
                'min_quantity' => $p->min_quantity ?? 0,
            ];
        });

        return response()->json($res);
    }



    public function nextInvoiceNumber()
    {
        $storeId = session('store_id');

        if (!$storeId) {
            abort(403, 'Store context missing');
        }

        $year = date('Y');

        $last = Purchase::where('store_id', $storeId)
            ->whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $nextNo = $last
            ? intval(Str::afterLast($last->invoice_no, '-')) + 1
            : 1;

        $invoiceNo = $year . '-' . $storeId . '-' . str_pad($nextNo, 5, '0', STR_PAD_LEFT);

        return response()->json([
            'invoice_no' => $invoiceNo
        ]);
    }


    public function checkPartNumber(Request $request)
    {
        $exists = \App\Models\Part::where('number', $request->part_number)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    public function checkLedgerMobile(Request $request)
    {
        $exists = \App\Models\Ledger::where('mobile_no', $request->mobile)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }

    public function whatsappUrl($id)
    {
        $purchase = Purchase::findOrFail($id);

        $msg = urlencode("RENUKA HYDRAULICS\nInvoice {$purchase->invoice_no}\nTotal: â‚¹{$purchase->total}\nThank you!");
        $number = $purchase->customer->mobile_no ?? '';

        return response()->json([
            'url' => "https://wa.me/91{$number}?text={$msg}"
        ]);
    }

    public function latest()
    {
        $latest = Purchase::orderBy('id', 'DESC')->value('invoice_no');
        return response()->json($latest);
    }

    public function fetchInvoice($invoiceNo)
    {
        $invoice = Purchase::with(['supplier', 'items'])->where('invoice_no', $invoiceNo)->first();

        if (!$invoice) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $prev = Purchase::where('id', '<', $invoice->id)
            ->orderBy('id', 'DESC')
            ->value('invoice_no');

        $next = Purchase::where('id', '>', $invoice->id)
            ->orderBy('id', 'ASC')
            ->value('invoice_no');

        return response()->json([
            "invoice" => $invoice,
            "prev" => $prev,
            "next" => $next
        ]);
    }

    protected function createStockLedgerIn($partId, $purchaseId, $qty)
    {
        $storeId = session('store_id');

        // get stock from store_stocks (source of truth)
        $stock = StoreStock::where('store_id', $storeId)
            ->where('item_id', $partId)
            ->first();

        $closing = $stock ? $stock->quantity + $qty : $qty;

        StockLedger::create([
            'item_id'        => $partId,
            'store_id'       => $storeId,
            'source_type'    => 'purchase',
            'source_id'      => $purchaseId,
            'qty_in'         => $qty,
            'qty_out'        => 0,
            'closing_stock'  => $closing
        ]);
    }


    public function list()
    {
        $customers = Ledger::orderBy('name')->get();
        $stores = Store::all();
        return view('purchases.list', compact('customers', 'stores'));
    }

    public function filter(Request $req)
    {
        $user = auth()->user();
        $storeId = session('store_id');

        $query = Purchase::with('supplier');

        if ($user->user_role !== 'admin') {
            $query->where('store_id', $storeId);
        }

        if ($user->user_role === 'admin' && $req->store_id) {
            $query->where('store_id', $req->store_id);
        }

        if ($req->from_date) {
            $query->whereDate('purchase_date', '>=', $req->from_date);
        }

        if ($req->to_date) {
            $query->whereDate('purchase_date', '<=', $req->to_date);
        }

        // âœ… SUPPLIER FILTER (FIXED)
        if ($req->customer_id) {
            $query->where('supplier_id', $req->customer_id);
        }

        if ($req->invoice_no) {
            $query->where('invoice_no', 'LIKE', "%{$req->invoice_no}%");
        }

        $purchases = $query->orderBy('purchase_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        $totalPurchase  = null;
        $closingBalance = null;

        if ($req->customer_id) {

            $totalPurchase = $purchases->sum('total');

            $closingBalance = \DB::table('ledger_entries')
                ->where('ledger_id', $req->customer_id)
                ->selectRaw('SUM(credit) - SUM(debit) as balance')
                ->value('balance');
        }

        return response()->json([
            'purchases'       => $purchases,
            'total_purchase'  => $totalPurchase,
            'closing_balance' => $closingBalance
        ]);
    }





    public function show($id)
    {
        $purchase = Purchase::with([
            'items' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
            'supplier'
        ])->findOrFail($id);

        $grand = $purchase->total;
        $rounded = round($grand);

        $purchase->rounded_total = $rounded;
        $purchase->roundoff = $rounded - $grand;
        $purchase->amount_words = convertNumberToWords($rounded);

        return view('purchases.show', compact('purchase'));
    }

    public function viewPage()
    {
        $purchases = Purchase::with('supplier')
            ->orderBy('id', 'desc')
            ->get();

        return view('purchases.view', compact('purchases'));
    }

    public function edit($id)
    {
        $purchase = Purchase::with([
            'items',
            'supplier',
            'store'
        ])->findOrFail($id);

        return view('purchases.tally_ui', [
            'editMode' => true,
            'purchase' => $purchase,
            'states' => State::orderBy('name')->get(),
            'stores' => Store::all(),
        ]);
    }

    public function update(Request $req, $id)
    {
        if (!session()->has('store_id')) {
            abort(403, 'Store context missing');
        }

        $storeId = session('store_id');

        $req->validate([
            'supplier_id'   => 'nullable|integer',
            'supplier_name' => 'required|string',
            'purchase_date' => 'required|string',
            'items'         => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {

            /* ---------------- FETCH PURCHASE ---------------- */
            $purchase = Purchase::with('items')
                ->lockForUpdate()
                ->where('id', $id)
                ->where('store_id', $storeId)
                ->firstOrFail();
                
    $oldSupplierId = $purchase->supplier_id; // ← CAPTURE BEFORE ANY UPDATE
    $newSupplierId = $req->supplier_id ?? $oldSupplierId;

            /* ---------------- REVERSE OLD STOCK ---------------- */
            foreach ($purchase->items as $oldItem) {

                if ($oldItem->part_id) {

                    $stock = StoreStock::where([
                        'store_id' => $storeId,
                        'item_id'  => $oldItem->part_id
                    ])->lockForUpdate()->first();

                    if ($stock) {
                        $stock->quantity -= $oldItem->qty;
                        $stock->save();
                    }

                    StockLedger::create([
                        'part_id'       => $oldItem->part_id,
                        'store_id'      => $storeId,
                        'source_type'   => 'purchase_edit_reverse',
                        'source_id'     => $purchase->id,
                        'qty_in'        => 0,
                        'qty_out'       => $oldItem->qty,
                        'closing_stock' => $stock->quantity ?? 0
                    ]);
                }
            }

             if ($oldSupplierId) {

        $oldLedger = Ledger::lockForUpdate()->find($oldSupplierId);

        if ($oldLedger) {

            // Reverse purchase credit
            $oldPurchaseEntry = LedgerEntry::where('ledger_id', $oldLedger->id)
                ->where('voucher_type', 'Purchase')
                ->where('voucher_no', $purchase->invoice_no)
                ->first();

            if ($oldPurchaseEntry) {
                $oldLedger->increment('balance', $oldPurchaseEntry->credit);
                $oldPurchaseEntry->delete();
            }

            // Reverse auto payment debit
            $oldPaymentEntry = LedgerEntry::where('ledger_id', $oldLedger->id)
                ->where('voucher_type', 'Payment')
                ->where('voucher_no', 'PV-' . $purchase->invoice_no)
                ->first();

            if ($oldPaymentEntry) {
                $oldLedger->decrement('balance', $oldPaymentEntry->debit);
                $oldPaymentEntry->delete();
            }
        }
    }

    /* ---------------- DELETE OLD ITEMS ---------------- */
    PurchaseItem::where('purchase_id', $purchase->id)->delete();



            /* ---------------- SUBTOTAL ---------------- */
            $subtotal = 0;

            foreach ($req->items as $it) {
                $line = $it['qty'] * $it['rate'];
                if (!empty($it['disc_percent'])) {
                    $line -= ($line * $it['disc_percent'] / 100);
                }
                $subtotal += $line;
            }

            $cashDiscount = (float) ($req->cash_discount ?? 0);
            $applyGst     = (int) ($req->apply_gst ?? 0);

            /* ---------------- UPDATE PURCHASE HEADER ---------------- */
            $purchase->update([
                'supplier_id'   => $newSupplierId,
                'purchase_date' => $req->purchase_date,
                'subtotal'      => $subtotal,
                'cash_discount' => $cashDiscount,
                'narration'     => $req->narration,
                'reference_no'  => $req->reference_no,
            ]);

            /* ---------------- GST + ITEMS ---------------- */
            $totalCgst = 0;
            $totalSgst = 0;

            foreach ($req->items as $it) {

                $qty  = (float) $it['qty'];
                $rate = (float) $it['rate'];

                $part = !empty($it['part_id'])
                    ? Part::find($it['part_id'])
                    : null;

                $lineTotal = $qty * $rate;
                if (!empty($it['disc_percent'])) {
                    $lineTotal -= ($lineTotal * $it['disc_percent'] / 100);
                }

                $cgst = 0;
                $sgst = 0;

                if ($applyGst && $part) {
                    $rawGst = (float) ($part->gst_details ?? 0);
                    $gstPercent = $rawGst <= 1 ? $rawGst * 100 : $rawGst;

                    $gstAmount = ($rate * $gstPercent) / 100;
                    $cgst = $gstAmount / 2;
                    $sgst = $gstAmount / 2;

                    $totalCgst += $cgst;
                    $totalSgst += $sgst;
                }

                PurchaseItem::create([
                    'purchase_id'      => $purchase->id,
                    'part_id'          => $it['part_id'] ?? null,
                    'part_name'        => $it['part_name'],
                    'part_number'      => $it['part_no'],
                    'hs_code'          => $it['hs_code'],
                    'store_id'         => $storeId,
                    'qty'              => $qty,
                    'rate'             => $rate,
                    'discount_percent' => $it['disc_percent'],
                    'line_total'       => $lineTotal,
                    'cgst_val'         => $cgst,
                    'sgst_val'         => $sgst
                ]);

                /* ---------------- STOCK IN ---------------- */
                if ($part) {

                    $stock = StoreStock::firstOrCreate(
                        [
                            'store_id' => $storeId,
                            'item_id'  => $part->id
                        ],
                        ['quantity' => 0]
                    );

                    $stock->quantity += $qty;
                    $stock->save();

                    StockLedger::create([
                        'part_id'       => $part->id,
                        'store_id'      => $storeId,
                        'source_type'   => 'purchase_edit',
                        'source_id'     => $purchase->id,
                        'qty_in'        => $qty,
                        'qty_out'       => 0,
                        'closing_stock' => $stock->quantity
                    ]);
                }
            }

            /* ---------------- GRAND TOTAL ---------------- */
            $grand = $applyGst
                ? $subtotal + $totalCgst + $totalSgst - $cashDiscount
                : $subtotal - $cashDiscount;

            $rounded  = round($grand);
            $roundoff = $rounded - $grand;

            $purchase->update([
                'cgst'          => $totalCgst,
                'sgst'          => $totalSgst,
                'roundoff'      => $roundoff,
                'rounded_total' => $rounded,
                'total'         => $grand
            ]);

            /* ---------------- LEDGER ENTRY (SUPPLIER) ---------------- */
            if ($newSupplierId) {
                $ledger = Ledger::lockForUpdate()->find($newSupplierId);

                $newBalance = $ledger->balance - $rounded;

                LedgerEntry::create([
                    'ledger_id'    => $ledger->id,
                    'store_id'     => $storeId,
                    'date'         => $req->purchase_date,
                    'voucher_type' => 'Purchase',
                    'voucher_no'   => $purchase->invoice_no,
                    'particular'   => 'Purchase Invoice (Edit)',
                    'debit'        => 0,
                    'credit'       => $rounded,
                    'balance'      => $newBalance,
                    'narration'    => $req->narration ?? 'Purchase Invoice #' . $purchase->invoice_no,
                    'created_at'   => now(),
                ]);

                $ledger->update(['balance' => $newBalance]);

                /* ---------------- AUTO PAYMENT VOUCHER (RE-CREATE) ---------------- */
                $cashCredit = $req->cash_credit ?? $purchase->cash_credit;

                if ($cashCredit === 'cash' && $rounded > 0) {

                    $voucherNo = 'PV-' . $purchase->invoice_no;
                    $newBalanceAfterPayment = $newBalance + $rounded;

                    LedgerEntry::create([
                        'ledger_id'    => $ledger->id,
                        'store_id'     => $storeId,
                        'date'         => $req->purchase_date,
                        'voucher_type' => 'Payment',
                        'voucher_no'   => $voucherNo,
                        'particular'   => 'Cash Payment against Purchase',
                        'debit'        => $rounded,
                        'credit'       => 0,
                        'balance'      => $newBalanceAfterPayment,
                        'narration'    => 'Auto cash payment for Purchase #' . $purchase->invoice_no,
                        'created_at'   => now(),
                    ]);

                    $ledger->update(['balance' => $newBalanceAfterPayment]);
                }

                $purchase->update(['cash_credit' => $cashCredit]);
            }

            DB::commit();

            return response()->json([
                'success'      => true,
                'message'      => 'Purchase updated',
                'purchase_id'  => $purchase->id,
                'invoice_no'   => $purchase->invoice_no
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);

        $ledger = Ledger::lockForUpdate()->find($purchase->supplier_id);

        if ($ledger) {
            // Reverse purchase credit
            $ledger->balance += $purchase->rounded_total;

            // Reverse auto payment debit (if any)
            $voucherNo = 'PV-' . $purchase->invoice_no;
            $paymentEntry = LedgerEntry::where([
                'ledger_id'    => $ledger->id,
                'voucher_type' => 'Payment',
                'voucher_no'   => $voucherNo
            ])->first();

            if ($paymentEntry) {
                $ledger->balance -= $paymentEntry->debit;
                $paymentEntry->delete();
            }

            $ledger->save();
        }

        \DB::table('ledger_entries')
            ->where('voucher_type', 'Purchase')   // fixed casing
            ->where('voucher_no', $purchase->invoice_no)
            ->delete();

        $purchase->delete();

        return redirect()->back()->with('success', 'Purchase deleted successfully.');
    }

    public function exportPurchaseHistory(Request $request)
    {
        return Excel::download(
            new PurchaseHistoryExport(
                $request->from_date,
                $request->to_date,
                $request->customer_id,
                $request->invoice_no
            ),
            'purchase-history-RH.xlsx'
        );
    }

    public function getLastRate(Request $request)
    {
        $supplierId = $request->supplier_id;
        $partId     = $request->part_id;

        if (!$supplierId || !$partId) {
            return response()->json([
                'rate' => null,
                'discount' => null
            ]);
        }

        $lastItem = \DB::table('purchase_items')
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->where('purchases.supplier_id', $supplierId)
            ->where('purchase_items.part_id', $partId)
            ->orderBy('purchases.purchase_date', 'desc')
            ->orderBy('purchase_items.id', 'desc')
            ->select(
                    'purchase_items.rate',
                    'purchase_items.discount_percent'
                )
            ->first();

        return response()->json([
            'rate'     => $lastItem->rate ?? null,
            'discount' => $lastItem->discount_percent ?? null
        ]);
    }

    public function printThermal($id)
    {
        $purchase = Purchase::with('items', 'supplier')->findOrFail($id);
        $totalDiscount = 0;

        foreach ($purchase->items as $it) {
            $lineAmount = $it->qty * $it->rate;
            $totalDiscount += ($lineAmount * $it->discount_percent) / 100;
        }

        $billAmount = $purchase->subtotal - $totalDiscount - $purchase->cash_discount;

        return view('purchases.thermal', compact('purchase', 'totalDiscount', 'billAmount'));
    }

    public function storeStockReport()
    {
        $storeId = session('store_id');

        $stocks = StoreStock::with('part')
            ->where('store_id', $storeId)
            ->orderBy('item_id')
            ->get();

        return view('stock.store_report', compact('stocks'));
    }
}
