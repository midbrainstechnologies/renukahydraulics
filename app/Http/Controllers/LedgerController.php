<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ledger;
use App\Models\LedgerEntry;
use App\Models\State;

class LedgerController extends Controller
{
    public function index()
    {
        $ledgers = Ledger::latest()->where('is_active', 1)->get();
        $states = State::orderBy('name')->get();
        $cities = collect();
        return view('ledgers.index', compact('ledgers', 'states', 'cities'));
    }

    public function list()
    {
        $ledgers = Ledger::latest()->where('is_active', 1)->get();
        $states = State::orderBy('name')->get();
        $cities = collect();

        $entries = LedgerEntry::with('ledger')
            ->orderBy('ledger_id')
            ->orderBy('date')
            ->orderBy('id')
            ->get()
            ->groupBy('ledger_id');

        $finalEntries = [];

        foreach ($entries as $ledgerEntries) {
            $running = 0;

            foreach ($ledgerEntries as $entry) {
                $running += $entry->credit;
                $running -= $entry->debit;

                $entry->running_balance = $running;
                $finalEntries[] = $entry;
            }
        }

        return view('ledgers.list', [
            'ledgers' => $ledgers,
            'states'  => $states,
            'entries' => $finalEntries,
            'cities' => $cities
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'group_name' => 'nullable|string|max:255',
            'alias' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:15|unique:ledgers,mobile_no',
            'pan_it_no' => 'nullable|string|max:50',
            'gstin_uin' => 'nullable|string|max:50',
            'opening_balance' => 'nullable|numeric',
            'balance_type' => 'nullable|string|in:debit,credit',
        ], [
            'mobile_no.unique' => 'This phone number already exists.'
        ]);

        Ledger::create($request->all());

        return redirect()->back()->with('success', 'Ledger created successfully.');
    }

    public function checkUnique(Request $request)
    {
        $field = $request->field; // phone or vehicle_details
        $value = $request->value;
        $id = $request->id; // for editing

        $query = Ledger::where($field, $value);

        if ($id) {
            $query->where('id', '!=', $id);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }

    public function edit($id)
    {
        $ledger = Ledger::findOrFail($id);
        $ledgers = Ledger::latest()->get();
        $states = State::orderBy('name')->get();

        $cities = collect();

        if (!empty($ledger->state)) {

            $state = State::where('name', $ledger->state)->first();

            if ($state) {

                $cities = \App\Models\City::where('state_id', $state->id)
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('ledgers.index', compact('ledger', 'ledgers', 'states', 'cities'));
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'alias' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'group_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:20',
            'mobile_no' => 'nullable|string|max:15',
            'pan_it_no' => 'nullable|string|max:50',
            'gstin_uin' => 'nullable|string|max:50',
            'opening_balance' => 'nullable|numeric',
            'balance_type' => 'nullable|string|in:debit,credit',
        ]);

        $ledger = Ledger::findOrFail($id);

        $ledger->update($request->only([
            'name',
            'alias',
            'category',
            'group_name',
            'address',
            'state',
            'city',
            'pincode',
            'mobile_no',
            'pan_it_no',
            'gstin_uin',
            'opening_balance',
            'balance_type'
        ]));

        return redirect()->route('ledgers.index')->with('success', 'Ledger updated successfully!');
    }

    public function showJson(Ledger $ledger)
    {
        return response()->json([
            'id'         => $ledger->id,
            'name'       => $ledger->name,
            'mobile_no'  => $ledger->mobile_no,
            'category'   => $ledger->category,
            'group_name' => $ledger->group_name,
            'address'    => $ledger->address,
            'state'      => $ledger->state,
            'city'       => $ledger->city,
            'pincode'    => $ledger->pincode,
            'pan_it_no'  => $ledger->pan_it_no,
            'gstin_uin'  => $ledger->gstin_uin,
            'balance'    => $ledger->balance,
        ]);
    }


    public function destroy(Ledger $ledger)
{
    $ledger->update([
        'is_active' => 0
    ]);

    return redirect()->back()->with(
        'success',
        'Ledger hidden successfully.'
    );
}

}
