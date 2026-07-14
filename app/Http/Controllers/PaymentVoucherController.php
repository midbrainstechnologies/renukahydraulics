<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentVoucher;
use App\Models\Ledger;
use App\Models\LedgerEntry;
use Illuminate\Support\Carbon;
use App\Models\Sale;
use App\Models\Purchase;
use App\Exports\VoucherHistoryExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Store;

class PaymentVoucherController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->user_role !== 'admin') {
            session(['store_id' => $user->store_id]);
        }

        if (!session()->has('store_id')) {
            abort(403, 'Store not selected');
        }

        $storeId = session('store_id');

        $stores = Store::all();
        $ledgers = Ledger::orderBy('id')->get();
        $entries = LedgerEntry::with('ledger')
            ->where('store_id', $storeId)
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $year = date('Y');

        $lastVoucher = LedgerEntry::where('store_id', $storeId)
            ->where('voucher_no', 'LIKE', "VN-$year-S$storeId-%")
            ->orderByDesc('id')
            ->value('voucher_no');

        if ($lastVoucher) {
            $nextNumber = (int) substr($lastVoucher, -5) + 1;
        } else {
            $nextNumber = 1;
        }

        $nextVoucherNo = "VN-$year-S$storeId-" . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        return view('payment-voucher', compact(
            'stores',
            'ledgers',
            'entries',
            'nextVoucherNo'
        ));
    }


    public function store(Request $request)
    {
        if (!session()->has('store_id')) {
            abort(403, 'Store context missing');
        }

        $storeId = session('store_id');

        $request->validate([
            'ledger_id'  => 'required|exists:ledgers,id',
            'cash_bank'  => 'required|string',
            'entry_type' => 'required|in:credit,debit',
            'amount'     => 'required|numeric|min:1',
            'narration'  => 'nullable|string',
            'date'       => 'required|date',
        ]);

        $ledger = Ledger::findOrFail($request->ledger_id);

        /* =============================
       STORE-WISE VOUCHER NUMBER
       ============================= */
        $year = date('Y');

        $lastVoucher = LedgerEntry::where('store_id', $storeId)
            ->where('voucher_no', 'LIKE', "VN-$year-S$storeId-%")
            ->orderByDesc('id')
            ->value('voucher_no');

        if ($lastVoucher) {
            $nextNumber = (int) substr($lastVoucher, -5) + 1;
        } else {
            $nextNumber = 1;
        }

        $voucherNo = "VN-$year-S$storeId-" . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        /* =============================
       BALANCE CALCULATION
       ============================= */
        $amount = $request->amount;
        $lastEntryBalance = LedgerEntry::where('ledger_id', $ledger->id)
            ->where('store_id', $storeId)
            ->orderByDesc('id')
            ->value('balance') ?? 0;

        if ($request->entry_type === 'credit') {
            $credit = $amount;
            $debit = 0;
            $newBalance = $lastEntryBalance + $amount;
        } else {
            $debit = $amount;
            $credit = 0;
            $newBalance = $lastEntryBalance - $amount;
        }


        LedgerEntry::create([
            'ledger_id'    => $ledger->id,
            'store_id'     => $storeId,
            'date'         => $request->date,
            'voucher_type' => 'Payment',
            'voucher_no'   => $voucherNo,
            'particular'   => $request->cash_bank,
            'debit'        => $debit,
            'credit'       => $credit,
            'balance'      => $newBalance,
            'narration'    => $request->narration,
        ]);

        $ledger->update([
            'balance' => $newBalance
        ]);

        return redirect()
            ->route('payment.voucher.index')
            ->with('success', 'Payment voucher saved successfully!');
    }


    public function list()
{
    $ledgers = Ledger::orderBy('created_at')->get();

    $entries = LedgerEntry::with('ledger')
        ->orderBy('ledger_id')
        ->orderBy('date')
        ->orderBy('id')
        ->get();

    $runningBalances = [];

    foreach ($entries as $entry) {
        $ledgerId = $entry->ledger_id;

        $runningBalances[$ledgerId] =
            ($runningBalances[$ledgerId] ?? 0)
            + ($entry->credit - $entry->debit);

        $entry->running_balance = $runningBalances[$ledgerId];
    }

    $entries = $entries->sortByDesc('date')
                       ->sortByDesc('id');

    return view('payments-list', compact('ledgers', 'entries'));
}


    public function show($id)
    {
        $entry = LedgerEntry::where('id', $id)
            ->where('voucher_type', 'Payment')
            ->firstOrFail();

        return view('payment-voucher-show', compact('entry'));
    }

    public function filter(Request $request)
    {
        $query = LedgerEntry::with('ledger');

        if ($request->from_date) {
            $query->whereDate('date', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        if ($request->customer_id) {
            $query->where('ledger_id', $request->customer_id);
        }

        if ($request->invoice_no) {
            $query->where('voucher_no', 'LIKE', '%' . $request->invoice_no . '%');
        }

        // 🔥 FETCH ENTRIES
        $entries = $query->orderByDesc('id')->get();

        // 🔥 TOTALS (ONLY IF CUSTOMER SELECTED)
        $totalDebit = null;
        $totalCredit = null;
        $closingBalance = null;

        if ($request->customer_id) {

            $totalDebit  = $entries->sum('debit');
            $totalCredit = $entries->sum('credit');

            $closingBalance = \DB::table('ledger_entries')
                ->where('ledger_id', $request->customer_id)
                ->selectRaw('SUM(credit) - SUM(debit) as balance')
                ->value('balance');
        }

        return response()->json([
            'entries'         => $entries,
            'total_debit'     => $totalDebit,
            'total_credit'    => $totalCredit,
            'closing_balance' => $closingBalance
        ]);
    }


    public function open($type, $no)
    {
        switch ($type) {

            case 'Sales':
                $sale = Sale::where('invoice_no', $no)->firstOrFail();
                return redirect()->route('sales.show', $sale->id);

            case 'Purchase':
                $purchase = Purchase::where('invoice_no', $no)->firstOrFail();
                return redirect()->route('purchases.show', $purchase->id);

            case 'Payment':
                $entry = LedgerEntry::where('voucher_no', $no)->firstOrFail();
                return redirect()->route('payment.voucher.show', $entry->id);

            default:
                abort(404);
        }
    }

    public function exportVoucherHistory(Request $request)
    {
        return Excel::download(
            new VoucherHistoryExport(
                $request->from_date,
                $request->to_date,
                $request->customer_id,
                $request->invoice_no
            ),
            'voucher-history.xlsx'
        );
    }
}
