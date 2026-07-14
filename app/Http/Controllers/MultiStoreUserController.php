<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MultiStoreUserController extends Controller
{
    public function index()
{
    $users  = User::all();
    $stores = Store::orderBy('name')->get();

    return view('multistore.create-user', compact('users', 'stores'));
}


    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'mobile' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'address1' => 'required|string|max:255',
            'address2' => 'required|string|max:255',
            'status' => 'required|numeric'
        ]);

        User::create([
             'name'      => $request->name,
        'email'     => $request->email,
        'mobile'    => $request->mobile,
        'password'  => Hash::make($request->password),
        'address1'  => $request->address1,
        'address2'  => $request->address2,
        'status'    => $request->status,
        'role'      => 'store',
        'store_id'  => $request->store_id,
        ]);

        return redirect()->route('create.user')->with('success', 'New User added successfully!');
    }

    public function edit($id)
{
    $editUser = User::findOrFail($id);
    $users    = User::all();
    $stores   = Store::orderBy('name')->get();

    return view('multistore.create-user', compact('editUser', 'users', 'stores'));
}



    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'mobile' => 'required',
        'status' => 'required',
        'store_id' => 'required'
    ]);

    $user->update([
        'name'      => $request->name,
        'email'     => $request->email,
        'mobile'    => $request->mobile,
        'address1'  => $request->address1,
        'address2'  => $request->address2,
        'status'    => $request->status,
        'store_id'  => $request->store_id,
    ]);

    // update password ONLY if entered
    if ($request->filled('password')) {
        $user->update([
            'password' => Hash::make($request->password)
        ]);
    }

    return redirect()->route('create.user')->with('success', 'User updated successfully');
}

public function indexStore()
    {
        $stores = Store::orderBy('name')->get();
        return view('multistore.create-store', compact('stores'));
    }

    public function editStore($id)
    {
        $editStore = Store::findOrFail($id);
        $stores = Store::orderBy('name')->get();

        return view('multistore.create-store', compact('editStore', 'stores'));
    }

    public function updateStore(Request $request, $id)
    {
        $store = Store::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'status'   => 'required|in:1,0',
        ]);

        $store->update([
            'name'     => $request->name,
            'location' => $request->location,
            'status'   => $request->status,
        ]);

        return redirect()
            ->route('editstore')
            ->with('success', 'Store updated successfully');
    }

}
