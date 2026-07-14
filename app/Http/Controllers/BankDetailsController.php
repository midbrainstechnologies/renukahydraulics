<?php

namespace App\Http\Controllers;

use App\Models\BankDetails;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;

class BankDetailsController extends Controller
{
    public function index()
    {
        $bank_details = BankDetails::all();
        $states = State::orderBy('name')->get();
        $cities = collect();
        return view('bank-details', compact('bank_details', 'states', 'cities'));
    }

    public function list()
    {
        $bank_details = BankDetails::all();
        $states = State::orderBy('name')->get();
        $cities = collect();
        return view('bank-list', compact('bank_details', 'states', 'cities'));
    }

    // Store bank details
    public function store(Request $request)
    {
        $request->validate([
            'acc_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'pan_it_no' => 'nullable|string|max:255',
            'gstin_uin' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_no' => 'nullable|string|max:255',
            'ifsc' => 'nullable|string|max:255',
            'bank_city' => 'nullable|string|max:255',
            'bank_state' => 'nullable|string|max:255',
            'bank_pincode' => 'nullable|string|max:255',
        ]);

        BankDetails::create($request->only([
            'acc_name',
            'phone',
            'email',
            'city',
            'state',
            'pincode',
            'address',
            'pan_it_no',
            'gstin_uin',
            'bank_name',
            'account_no',
            'ifsc',
            'bank_city',
            'bank_state',
            'bank_pincode'
        ]));

        return redirect()->route('bank-details.index')->with('success', 'Bank details added successfully!');
    }

    public function edit($id)
    {
        $bank_detail = BankDetails::findOrFail($id);

        // list for the table below the form
        $bank_details = BankDetails::latest()->get();

        $states = State::orderBy('name')->get();

        $cities = collect();

        if (!empty($bank_detail->state)) {

            $state = State::where('name', $bank_detail->state)->first();

            if ($state) {

                $cities = \App\Models\City::where('state_id', $state->id)
                    ->orderBy('name')
                    ->get();
            }
        }
        $bank_cities = collect();

        if (!empty($bank_detail->bank_state)) {

            $state = State::where('name', $bank_detail->bank_state)->first();

            if ($state) {

                $bank_cities = \App\Models\City::where('state_id', $state->id)
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('bank-details', compact('bank_detail', 'bank_details', 'states', 'cities', 'bank_cities'));
    }


    // Update transport
    public function update(Request $request, $id)
    {
        $request->validate([
            'acc_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'pan_it_no' => 'nullable|string|max:255',
            'gstin_uin' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_no' => 'nullable|string|max:255',
            'ifsc' => 'nullable|string|max:255',
            'bank_city' => 'nullable|string|max:255',
            'bank_state' => 'nullable|string|max:255',
            'bank_pincode' => 'nullable|string|max:255',
        ]);

        $bank_detail = BankDetails::findOrFail($id);
        $bank_detail->update($request->only([
            'acc_name',
            'phone',
            'email',
            'city',
            'state',
            'pincode',
            'address',
            'pan_it_no',
            'gstin_uin',
            'bank_name',
            'account_no',
            'ifsc',
            'bank_city',
            'bank_state',
            'bank_pincode'
        ]));

        return redirect()->route('bank-details.index')->with('success', 'Bank detail updated successfully!');
    }

    // Validation
    protected function validateBankDetail(Request $request)
    {
        $request->validate([
            'acc_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'pan_it_no' => 'nullable|string|max:255',
            'gstin_uin' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_no' => 'nullable|string|max:255',
            'ifsc' => 'nullable|string|max:255',
            'bank_city' => 'nullable|string|max:255',
            'bank_state' => 'nullable|string|max:255',
            'bank_pincode' => 'nullable|string|max:255',
        ]);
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

    public function destroy($id)
    {
        $bank_detail = BankDetails::findOrFail($id);
        $bank_detail->delete();

        return redirect()->route('bank-details.index')->with('success', 'Bank details deleted successfully!');
    }
}
