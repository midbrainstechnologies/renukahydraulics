<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Part;
use App\Models\StockLedger;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Ledger;
use App\Models\LedgerEntry;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesHistoryExport;
use App\Models\StoreStock;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use App\Models\City;

class SalesController extends Controller
{
    // show create form
    public function index()
    {
        $user = auth()->user();

        if ($user->user_role !== 'admin') {
            session(['store_id' => $user->store_id]);
        }

        $stores = Store::all();
        $states = State::orderBy('name')->get();
        $cities = collect();
        $sales = Sale::orderByDesc('id')->get();

        return view('sales.tally_ui', compact('stores', 'states', 'sales', 'cities'));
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
            ->get(['id', 'name', 'number', 'selling_price', 'mrp', 'stock', 'hs_code', 'gst_details', 'min_quantity', 'type']);



        $res = $parts->map(function ($p) use ($storeId) {

            $stock = StoreStock::where('store_id', $storeId)
                ->where('item_id', $p->id)
                ->value('quantity');

            return [
                'id' => $p->id,
                'part_name' => $p->name,
                'part_no' => $p->number,
                'price' => (float)$p->selling_price,
                'mrp'  => (float) ($p->mrp ?? 0),

                'type' => match ((int)$p->type) {
                    1 => 'PCS',
                    2 => 'MTR',
                    3 => 'LTR',
                    default => null
                },

                'stock' => (float) ($stock ?? 0),
                'hs_code' => $p->hs_code,
                'gst_percent' => $p->gst_details,
                'min_quantity' => $p->min_quantity ?? 0,
            ];
        });

        return response()->json($res);
    }

    // store invoice
    public function store(Request $req)
    {

        if (!session()->has('store_id')) {
            abort(403, 'Store context missing');
        }

        $storeId = session('store_id');

        $req->validate([
            'customer_id' => 'nullable|integer',
            'customer_name' => 'required|string',
            'sale_date' => 'required|string',
            'items' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {

            /* ---------- INVOICE NO ---------- */
            $year = date('Y');
            $storeId = session('store_id');

            $last = Sale::where('store_id', $storeId)
                ->whereYear('created_at', $year)
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->first();

            if ($last) {
                // 2026-1-00002 → explode safely
                $parts = explode('-', $last->invoice_no);
                $nextNo = intval(end($parts)) + 1;
            } else {
                $nextNo = 1;
            }

            $invoiceNo = sprintf('%s-%d-%05d', $year, $storeId, $nextNo);


            /* ---------- SUBTOTAL ---------- */
            $subtotal = 0;

            foreach ($req->items as $it) {
                $qty  = (float) ($it['qty'] ?? 0);
                $rate = (float) ($it['rate'] ?? 0);
                $disc = (float) ($it['disc_percent'] ?? 0);

                $line = $qty * $rate;
                if ($disc) {
                    $line -= ($line * $disc / 100);
                }

                $subtotal += $line;
            }

            $cashDiscount = (float) ($req->cash_discount ?? 0);
            $applyGst = (int) ($req->apply_gst ?? 0);

            /* ---------- CREATE SALE ---------- */
            $sale = Sale::create([
                'invoice_no' => $invoiceNo,
                'customer_id' => $req->customer_id,
                'store_id' => $storeId,
                'sale_date' => $req->sale_date,
                'cash_credit' => $req->cash_credit,
                'subtotal' => $subtotal,
                'cash_discount' => $cashDiscount,
                'total' => 0, // temp
                'narration' => $req->narration,
                'reference_no' => $req->reference_no,
                'apply_gst'     => $applyGst
            ]);

            /* ---------- GST + ITEMS ---------- */
            $totalCgst = 0;
            $totalSgst = 0;

            foreach ($req->items as $it) {

                $qty  = (float) ($it['qty'] ?? 0);
                $rate = (float) ($it['rate'] ?? 0);
                $disc = (float) ($it['disc_percent'] ?? 0);

                $part = !empty($it['part_id'])
                    ? Part::find($it['part_id'])
                    : null;

                $lineTotal = $qty * $rate;
                if ($disc) {
                    $lineTotal -= ($lineTotal * $disc / 100);
                }

                $cgst = 0;
                $sgst = 0;

                // GST ONCE PER ITEM
                if ($applyGst && $part) {
                    $rawGst = (float) ($part->gst_details ?? 0);
                    $gstPercent = $rawGst <= 1 ? $rawGst * 100 : $rawGst;

                    $gstAmount = ($rate * $gstPercent) / 100;
                    $cgst = $gstAmount / 2;
                    $sgst = $gstAmount / 2;

                    $totalCgst += $cgst;
                    $totalSgst += $sgst;
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'part_id' => $it['part_id'] ?? null,
                    'part_name' => $it['part_name'] ?? 'Custom Item',
                    'part_number' => $it['part_no'] ?? null,
                    'hs_code' => $it['hs_code'] ?? null,
                    'store_id' => $storeId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'type' => $it['type'] ?? null,
                    'discount_percent' => $disc,
                    'line_total' => $lineTotal,
                    'cgst_val' => $cgst,
                    'sgst_val' => $sgst,
                ]);

                /* ---------- STOCK OUT ---------- */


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

                    $stock->quantity -= $qty;
                    $stock->save();

                    // Create Stock Ledger (AUDIT)
                    StockLedger::create([
                        'part_id'       => $part->id,
                        'store_id'      => $storeId,
                        'source_type'   => 'sale',
                        'source_id'     => $sale->id,
                        'qty_in'        => $qty,
                        'qty_out'       => 0,
                        'closing_stock' => $stock->quantity
                    ]);
                }
            }

            /* ---------- GRAND TOTAL ---------- */
            if ($applyGst) {
                $grand = $subtotal + $totalCgst + $totalSgst - $cashDiscount;
            } else {
                $grand = $subtotal - $cashDiscount;
            }

            $rounded = round($grand, 0, PHP_ROUND_HALF_UP);
            $roundoff = $rounded - $grand;

            $sale->update([
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                'roundoff' => $roundoff,
                'rounded_total' => $rounded,
                'total' => $rounded   // ✅ SAVE ROUNDED VALUE
            ]);


            /* ---------- LEDGER ENTRY (CUSTOMER) ---------- */
            if ($req->customer_id) {

                $ledger = Ledger::lockForUpdate()->find($req->customer_id);

                $newBalance = $ledger->balance - $rounded;

                LedgerEntry::create([
                    'ledger_id'    => $ledger->id,
                    'store_id'     => session('store_id'),
                    'date'         => $req->sale_date,
                    'voucher_type' => 'Sales',
                    'voucher_no'   => $sale->invoice_no,
                    'particular'   => 'Sales Invoice',
                    'debit'        => $rounded,   // ✅ SALE = DEBIT
                    'credit'       => 0,
                    'balance'      => $newBalance,
                    'narration'    => $req->narration ?? 'Sales Invoice #' . $sale->invoice_no,
                    'created_at'   => now(),
                ]);

                $ledger->update([
                    'balance' => $newBalance
                ]);
            }




            /* ---------- AUTO PAYMENT VOUCHER FOR CASH SALES ---------- */
            if ($req->cash_credit === 'cash' && $rounded > 0) {

                $voucherNo = 'PV-' . $sale->invoice_no;

                $newBalanceAfterPayment = $newBalance + $rounded;

                LedgerEntry::create([
                    'ledger_id'    => $ledger->id,
                    'store_id'     => session('store_id'),
                    'date'         => $req->sale_date,
                    'voucher_type' => 'Payment',
                    'voucher_no'   => $voucherNo,
                    'particular'   => 'Cash Receipt against Sale',
                    'debit'        => 0,
                    'credit'       => $rounded,
                    'balance'      => $newBalanceAfterPayment,
                    'narration'    => 'Auto cash payment for Invoice #' . $sale->invoice_no,
                    'created_at'   => now(),
                ]);

                $ledger->update(['balance' => $newBalanceAfterPayment]);
            }


            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sale saved',
                'sale_id' => $sale->id,
                'invoice_no' => $sale->invoice_no
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function nextInvoiceNumber()
    {
        $storeId = session('store_id');

        if (!$storeId) {
            abort(403, 'Store context missing');
        }

        $year = date('Y');
        $storeId = session('store_id');

        $last = Sale::where('store_id', $storeId)
            ->whereYear('created_at', $year)
            ->lockForUpdate()
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $parts = explode('-', $last->invoice_no);
            $nextNo = intval(end($parts)) + 1;
        } else {
            $nextNo = 1;
        }

        $invoiceNo = sprintf('%s-%d-%05d', $year, $storeId, $nextNo);


        return response()->json([
            'invoice_no' => $invoiceNo
        ]);
    }

    public function list()
    {
        $customers = Ledger::select('ledgers.*')
            ->leftJoin('ledger_entries', 'ledger_entries.ledger_id', '=', 'ledgers.id')
            ->orderByDesc('ledger_entries.id')
            ->get();

        $stores = Store::all();

        return view('sales.list', compact('customers', 'stores'));
    }

    public function filter(Request $req)
    {
        $user = auth()->user();
        $storeId = session('store_id');

        $query = Sale::with('customer');

        // 🔐 STORE RESTRICTION
        if ($user->user_role !== 'admin') {
            $query->where('store_id', $storeId);
        }

        // 🏢 ADMIN STORE FILTER
        if ($user->user_role === 'admin' && $req->store_id) {
            $query->where('store_id', $req->store_id);
        }

        // 📅 DATE FILTERS
        if ($req->from_date) {
            $query->whereDate('sale_date', '>=', $req->from_date);
        }

        if ($req->to_date) {
            $query->whereDate('sale_date', '<=', $req->to_date);
        }

        // 👤 CUSTOMER FILTER
        if ($req->customer_id) {
            $query->where('customer_id', $req->customer_id);
        }

        // 🧾 INVOICE FILTER
        if ($req->invoice_no) {
            $query->where('invoice_no', 'LIKE', "%{$req->invoice_no}%");
        }

        $sales = $query
            ->orderBy('sale_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->get();

        $closingBalance = null;
        $totalSales = null;

        if ($req->customer_id) {

            // 🧾 TOTAL SALES
            $totalSales = $sales->sum('total');

            // 📒 CLOSING BALANCE FROM LEDGER
            $closingBalance = \DB::table('ledger_entries')
                ->where('ledger_id', $req->customer_id)
                ->selectRaw('SUM(credit) - SUM(debit) as balance')
                ->value('balance');
        }

        // ✅ RETURN
        return response()->json([
            'sales'           => $sales,
            'closing_balance' => $closingBalance,
            'total_sales'     => $totalSales
        ]);
    }




    // show sale
    public function show($id)
    {
        $sale = Sale::with([
            'items' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
            'customer'
        ])->findOrFail($id);

        // ---- ROUND OFF LOGIC ----
        $grand = $sale->total;
        $rounded = round($grand);
        $roundoff = $rounded - $grand;
        $sale->rounded_total = $rounded;
        $sale->roundoff = $roundoff;

        // helper function
        $sale->amount_words = convertNumberToWords($sale->rounded_total);


        return view('sales.show', compact('sale'));
    }


    protected function createStockLedgerOut($partId, $storeId, $saleId, $qtyOut)
    {
        $last = StockLedger::where('part_id', $partId)->where('store_id', $storeId)->orderBy('id', 'desc')->first();
        $closing = $last ? $last->closing_stock - $qtyOut : (0 - $qtyOut);

        StockLedger::create([
            'part_id' => $partId,
            'store_id' => $storeId,
            'source_type' => 'sale',
            'source_id' => $saleId,
            'qty_in' => 0,
            'qty_out' => $qtyOut,
            'closing_stock' => $closing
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
            'name'       => 'required|string|max:255',
            'mobile'     => 'nullable|string|max:255|unique:ledgers,mobile_no',
            'category'   => 'required|string',
            'group_name' => 'required|string',
        ]);

        $ledger = \App\Models\Ledger::create([
            'name'       => $request->name,
            'mobile_no'  => $request->mobile,
            'category'   => $request->category,
            'group_name' => $request->group_name,
        ]);

        return response()->json([
            'id'      => $ledger->id,
            'name'    => $ledger->name,
            'balance' => '0.00 Dr',
        ]);
    }



    public function checkLedgerMobile(Request $request)
    {
        $exists = \App\Models\Ledger::where('mobile_no', $request->mobile)->exists();

        return response()->json([
            'exists' => $exists
        ]);
    }


    // whatsapp
    public function whatsappUrl($id)
    {
        $sale = Sale::findOrFail($id);

        $msg = urlencode("RENUKA HYDRAULICS\nInvoice {$sale->invoice_no}\nTotal: ₹{$sale->total}\nThank you!");
        $number = $sale->customer->mobile_no ?? '';

        return response()->json([
            'url' => "https://wa.me/91{$number}?text={$msg}"
        ]);
    }

    public function viewPage()
    {
        $sales = Sale::with('customer')
            ->orderBy('id', 'desc')
            ->get();

        return view('sales.view', compact('sales'));
    }

    public function latest()
    {
        $latest = Sale::orderBy('id', 'DESC')->value('invoice_no');
        return response()->json($latest);
    }


    public function fetchInvoice($invoiceNo)
    {
        $invoice = Sale::with(['customer', 'items'])->where('invoice_no', $invoiceNo)->first();

        if (!$invoice) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $prev = Sale::where('id', '<', $invoice->id)
            ->orderBy('id', 'DESC')
            ->value('invoice_no');

        $next = Sale::where('id', '>', $invoice->id)
            ->orderBy('id', 'ASC')
            ->value('invoice_no');

        return response()->json([
            "invoice" => $invoice,
            "prev" => $prev,
            "next" => $next
        ]);
    }

    public function exportSalesHistory(Request $request)
    {
        return Excel::download(
            new SalesHistoryExport(
                $request->from_date,
                $request->to_date,
                $request->customer_id,
                $request->invoice_no
            ),
            'sales-history-RH.xlsx'
        );
    }

    public function getLastRate(Request $request)
{
    $customerId = $request->customer_id;
    $partId = $request->part_id;

    if (!$customerId || !$partId) {
        return response()->json([
            'rate' => null,
            'discount' => null
        ]);
    }

    $lastItem = \DB::table('sale_items')
        ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
        ->where('sales.customer_id', $customerId)
        ->where('sale_items.part_id', $partId)
        ->orderBy('sales.sale_date', 'desc')
        ->orderBy('sale_items.id', 'desc')
        ->select(
            'sale_items.rate',
            'sale_items.discount_percent'
        )
        ->first();

    return response()->json([
        'rate'     => $lastItem->rate ?? null,
        'discount' => $lastItem->discount_percent ?? null,
    ]);
}

    public function edit($id)
    {
        $sale = Sale::with(['store', 'items', 'customer'])
            ->where('id', $id)
            ->firstOrFail();

        $states = State::orderBy('name')->get();
        $sales  = Sale::orderByDesc('id')->get();

        return view('sales.tally_ui', [
            'editMode' => true,
            'sale'     => $sale,
            'states'   => $states,
            'stores'   => Store::all(),
            'sales'    => $sales,
        ]);
    }

   public function update(Request $request, Sale $sale)
{
    DB::beginTransaction();

    try {

        /* ---------- VALIDATION ---------- */
        $request->validate([
            'sale_date' => 'required|string',
            'items' => 'required|array|min:1',
        ]);

        /* ---------- ROLLBACK OLD STOCK ---------- */
        foreach ($sale->items as $old) {
            if ($old->part_id) {
                StoreStock::where('store_id', $sale->store_id)
                    ->where('item_id', $old->part_id)
                    ->increment('quantity', $old->qty);
            }
        }

        /* ---------- DELETE OLD ITEMS ---------- */
        $sale->items()->delete();

        $subtotal   = 0;
        $totalCgst  = 0;
        $totalSgst  = 0;

        /* ---------- RE-CREATE ITEMS ---------- */
        foreach ($request->items as $it) {

            $qty  = (float) ($it['qty'] ?? 0);
            $rate = (float) ($it['rate'] ?? 0);
            $disc = (float) ($it['disc_percent'] ?? 0);

            $lineTotal = $qty * $rate;
            if ($disc) {
                $lineTotal -= ($lineTotal * $disc / 100);
            }

            $subtotal += $lineTotal;

            $cgst = 0;
            $sgst = 0;

            if ($request->apply_gst && !empty($it['part_id'])) {

                $part = Part::find($it['part_id']);

                if ($part) {
                    $rawGst = (float) ($part->gst_details ?? 0);
                    $gstPercent = $rawGst <= 1 ? $rawGst * 100 : $rawGst;

                    $gstAmount = ($rate * $gstPercent) / 100;

                    $cgst = $gstAmount / 2;
                    $sgst = $gstAmount / 2;

                    $totalCgst += $cgst;
                    $totalSgst += $sgst;
                }
            }

            $sale->items()->create([
                'part_id'          => $it['part_id'] ?? null,
                'part_name'        => $it['part_name'] ?? 'Custom Item',
                'part_number'      => $it['part_no'] ?? null,
                'hs_code'          => $it['hs_code'] ?? null,
                'store_id'         => $sale->store_id,
                'qty'              => $qty,
                'rate'             => $rate,
                'type'             => $it['type'] ?? null,
                'discount_percent' => $disc,
                'line_total'       => $lineTotal,
                'cgst_val'         => $cgst,
                'sgst_val'         => $sgst,
            ]);

            if (!empty($it['part_id'])) {
                StoreStock::where('store_id', $sale->store_id)
                    ->where('item_id', $it['part_id'])
                    ->decrement('quantity', $qty);
            }
        }

        /* ---------- GRAND TOTAL ---------- */
        $cashDiscount = (float) ($request->cash_discount ?? 0);

        if ($request->apply_gst) {
            $grand = $subtotal + $totalCgst + $totalSgst - $cashDiscount;
        } else {
            $grand = $subtotal - $cashDiscount;
        }

        if ($grand < 0) {
            $grand = 0;
        }

        $rounded  = round($grand);
        $roundoff = $rounded - $grand;

/* ---------- CAPTURE OLD CUSTOMER BEFORE UPDATE ---------- */
$oldCustomerId = $sale->customer_id; 
$newCustomerId = $request->customer_id ?? $oldCustomerId;

/* ---------- UPDATE SALE ---------- */
$sale->update([
    'customer_id'    => $newCustomerId,
    'subtotal'       => $subtotal,
    'cgst'           => $totalCgst,
    'sgst'           => $totalSgst,
    'roundoff'       => $roundoff,
    'total'          => $grand,
    'rounded_total'  => $rounded,
    'cash_discount'  => $cashDiscount,
    'apply_gst'      => $request->apply_gst,
    'sale_date'      => $request->sale_date,
    'reference_no'   => $request->reference_no,
]);

/* ---------- HANDLE LEDGER ENTRIES ---------- */
if ($oldCustomerId && $oldCustomerId != $newCustomerId) {

    $oldLedger = Ledger::find($oldCustomerId);  // ← use $oldCustomerId

    if ($oldLedger) {
        $oldSalesEntry = LedgerEntry::where('ledger_id', $oldLedger->id)
            ->where('voucher_type', 'Sales')
            ->where('voucher_no', $sale->invoice_no)
            ->first();

        if ($oldSalesEntry) {
            $oldLedger->increment('balance', $oldSalesEntry->debit);
            $oldSalesEntry->delete();
        }

        $oldPaymentEntry = LedgerEntry::where('ledger_id', $oldLedger->id)
            ->where('voucher_type', 'Payment')
            ->where('voucher_no', 'PV-' . $sale->invoice_no)
            ->first();

        if ($oldPaymentEntry) {
            $oldLedger->decrement('balance', $oldPaymentEntry->credit);
            $oldPaymentEntry->delete();
        }
    }
}

if ($newCustomerId) {
    $ledger = Ledger::lockForUpdate()->find($newCustomerId);
    // ... rest of your ledger code unchanged
}
if ($newCustomerId) {
    $ledger = Ledger::lockForUpdate()->find($newCustomerId);

            /* ---- Sales entry ---- */
            $salesEntry = LedgerEntry::where('ledger_id', $ledger->id)
                ->where('voucher_type', 'Sales')
                ->where('voucher_no', $sale->invoice_no)
                ->first();

            $oldDebit = $salesEntry ? $salesEntry->debit : 0;
            $salesDiff = $rounded - $oldDebit;

            if ($salesEntry) {
                $salesEntry->update([
                    'debit'   => $rounded,
                    'balance' => $salesEntry->balance + $salesDiff,
                    'date'    => $request->sale_date,
                ]);
            } else {
                $newBal = $ledger->balance + $rounded;
                LedgerEntry::create([
                    'ledger_id'    => $ledger->id,
                    'store_id'     => $sale->store_id,
                    'date'         => $request->sale_date,
                    'voucher_type' => 'Sales',
                    'voucher_no'   => $sale->invoice_no,
                    'particular'   => 'Sales Invoice',
                    'debit'        => $rounded,
                    'credit'       => 0,
                    'balance'      => $newBal,
                    'narration'    => 'Sales Invoice #' . $sale->invoice_no,
                    'created_at'   => now(),
                ]);
                $salesDiff = $rounded;
            }

            // debit increases balance (customer owes more)
            $ledger->increment('balance', $salesDiff);
            $ledger->refresh();

            /* ---- Payment voucher entry ---- */
            $voucherNo = 'PV-' . $sale->invoice_no;

            $existingVoucher = LedgerEntry::where('ledger_id', $ledger->id)
                ->where('voucher_no', $voucherNo)
                ->where('voucher_type', 'Payment')
                ->first();

            $cashCredit = $request->cash_credit ?? $sale->cash_credit;

            if ($cashCredit === 'cash' && $rounded > 0) {

                if ($existingVoucher) {

                    $paymentDiff = $rounded - $existingVoucher->credit;

                    $existingVoucher->update([
                        'credit'  => $rounded,
                        'balance' => $existingVoucher->balance - $paymentDiff,
                        'date'    => $request->sale_date,
                    ]);

                    // credit increases → balance decreases (customer owes less)
                    $ledger->decrement('balance', $paymentDiff);

                } else {

                    $newBal = $ledger->balance - $rounded;

                    LedgerEntry::create([
                        'ledger_id'    => $ledger->id,
                        'store_id'     => $sale->store_id,
                        'date'         => $request->sale_date,
                        'voucher_type' => 'Payment',
                        'voucher_no'   => $voucherNo,
                        'particular'   => 'Cash Receipt against Sale',
                        'debit'        => 0,
                        'credit'       => $rounded,
                        'balance'      => $newBal,
                        'narration'    => 'Auto cash payment for Invoice #' . $sale->invoice_no,
                        'created_at'   => now(),
                    ]);

                    $ledger->update(['balance' => $newBal]);
                }

            } elseif ($existingVoucher) {
                // switched cash → credit: remove the auto voucher, restore balance
                $ledger->increment('balance', $existingVoucher->credit);
                $existingVoucher->delete();
            }

            $sale->update(['cash_credit' => $cashCredit]);
        }

        DB::commit();

        return response()->json([
            'success'    => true,
            'invoice_no' => $sale->invoice_no,
            'sale_id'    => $sale->id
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
        $sale = Sale::findOrFail($id);

        \DB::table('ledger_entries')
            ->where('voucher_type', 'Sales')
            ->where('voucher_no', $sale->invoice_no)
            ->delete();

        // 🔥 NEW: remove auto cash payment voucher and reverse balance
        $autoVoucher = \DB::table('ledger_entries')
            ->where('voucher_type', 'Payment')
            ->where('voucher_no', 'PV-' . $sale->invoice_no)
            ->first();

        if ($autoVoucher && $sale->customer_id) {
            $ledger = Ledger::find($sale->customer_id);
            if ($ledger) {
                $ledger->decrement('balance', $autoVoucher->credit);
            }
        }

        \DB::table('ledger_entries')
            ->where('voucher_type', 'Payment')
            ->where('voucher_no', 'PV-' . $sale->invoice_no)
            ->delete();

        $sale->delete();

        return redirect()->back()->with('success', 'Sale deleted successfully.');
    }

    public function printThermal($id)
    {
        $sale = Sale::with('items', 'customer')->findOrFail($id);
        $totalDiscount = 0;

        foreach ($sale->items as $it) {
            $lineAmount = $it->qty * $it->rate;
            $totalDiscount += ($lineAmount * $it->discount_percent) / 100;
        }

        $billAmount = $sale->subtotal - $totalDiscount - $sale->cash_discount;

        return view('sales.thermal', compact('sale', 'totalDiscount', 'billAmount'));
    }

    public function getCities(Request $request)
    {
        $stateName = $request->state;

        $state = State::where('name', $stateName)->first();

        if (!$state) {
            return response()->json([]);
        }

        $cities = City::where('state_id', $state->id)
            ->orderBy('name')
            ->get();

        return response()->json($cities);
    }
}
