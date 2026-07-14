<?php

namespace App\Http\Controllers;

use App\Models\Transport;
use Illuminate\Http\Request;
use App\Models\State;

class TransportController extends Controller
{
    public function index()
    {
        $transports = Transport::all();
        $states = State::orderBy('name')->get();
        $cities = collect();

        return view('transport-details', compact('transports', 'states', 'cities'));
    }

    public function list()
    {
        $transports = Transport::all();
        $states = State::orderBy('name')->get();
        $cities = collect();
        return view('transport-list', compact('transports', 'states', 'cities'));
    }

    // Store new transport
    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:15|unique:transport,phone',

            'vehicle_details' => 'nullable|string|max:255',
            'transport_name' => 'nullable|string|max:255',
            'party_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'from_to' => 'nullable|string|max:255',
        ], [
            'phone.unique' => 'This phone number already exists.'
        ]);

        Transport::create($request->only([
            'vehicle_details',
            'transport_name',
            'party_name',
            'phone',
            'address',
            'state',
            'city',
            'pincode',
            'from_to'
        ]));

        return redirect()->route('transport.index')->with('success', 'Transport added successfully!');
    }


    // TransportController.php

    public function edit($id)
    {
        $transport = Transport::findOrFail($id);
        $transports = Transport::latest()->get();
        $states = State::orderBy('name')->get();

        $cities = collect();

        if (!empty($transport->state)) {

            $state = State::where('name', $transport->state)->first();

            if ($state) {

                $cities = \App\Models\City::where('state_id', $state->id)
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('transport-details', compact('transport', 'transports', 'states', 'cities'));
    }



    // Update transport
    public function update(Request $request, $id)
    {
        $request->validate([
            'phone' => 'required|string|max:15',

            'vehicle_details' => 'nullable|string|max:255',
            'transport_name' => 'nullable|string|max:255',
            'party_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'from_to' => 'nullable|string|max:255',
        ], [
            'phone.unique' => 'This phone number already exists.'
        ]);

        $transport = Transport::findOrFail($id);
        $transport->update($request->only([
            'vehicle_details',
            'transport_name',
            'party_name',
            'phone',
            'address',
            'state',
            'city',
            'pincode',
            'from_to'
        ]));

        return redirect()->route('transport.index')->with('success', 'Transport updated successfully!');
    }

    public function checkUnique(Request $request)
{
    $field = $request->field;
    $value = trim($request->value);
    $id    = $request->id;

    // Skip check if empty
    if ($value === '') {
        return response()->json([
            'exists' => false
        ]);
    }

    $query = Transport::where($field, $value);

    if ($id) {
        $query->where('id', '!=', $id);
    }

    return response()->json([
        'exists' => $query->exists()
    ]);
}


    // Validation
    protected function validateTransport(Request $request)
    {
        $request->validate([
            'vehicle_details' => 'required|string|max:255',
            'transport_name' => 'required|string|max:255',
            'party_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'state' => 'required|string',
            'pincode' => 'required|string|max:10',
            'from_to' => 'required|string|max:255',
        ]);
    }


    public function destroy($id)
    {
        $transport = Transport::findOrFail($id);
        $transport->delete();

        return redirect()->route('transport.index')->with('success', 'Transport deleted successfully!');
    }
}
