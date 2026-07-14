<?php

namespace App\Http\Controllers;

use App\Models\Groups;
use Illuminate\Http\Request;

class PartsGroupController extends Controller
{
    // Show all parts groups
    public function index()
    {
        $groups = Groups::all();
        return view('groups', compact('groups'));
    }

    // Store a new parts group
    public function store(Request $request)
    {
        // Validate incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255',

        ]);

        $existingGroup = Groups::where('name', $request->name)->first();

        if ($existingGroup) {
            return redirect()->back()->withErrors(['error' => 'Group number already exists.'])->withInput();
        }

        // Create new parts group record
        Groups::create([
            'name' => $request->name,
            'number' => $request->number,
            'status' => 1,
        ]);

        return redirect()->route('groups.index')->with('success', 'Group added successfully!');
    }

    // Delete a parts group
    public function destroy($id)
    {
        $group = Groups::findOrFail($id);
        $group->delete();

        return redirect()->route('groups.index')->with('success', 'Group deleted successfully!');
    }

    public function update(Request $request, $id)
    {
        $group = Groups::findOrFail($id);
        $group->name = $request->input('name');
        $group->number = $request->input('number');
        $group->status = $request->input('status');
        $group->save();

        return redirect()->route('groups.index')->with('success', 'Group updated successfully!');
    }


    public function edit($id)
    {
        $group = Groups::find($id);

        if (!$group) {
            return response()->json(['error' => 'Group not found'], 404);
        }

        return response()->json($group);
    }
}
