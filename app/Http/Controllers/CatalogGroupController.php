<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catalog;
use App\Models\Models;
use Illuminate\Support\Facades\Storage;
use App\Models\Part;

class CatalogGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = Catalog::with('parts');

        // Combined search for catalog name or parts number
        if ($request->has('table_search') && !empty($request->table_search)) {
            $search = $request->table_search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('number', 'LIKE', "%{$search}%")
                    ->orWhereHas('parts', function ($subQuery) use ($search) {
                        $subQuery->where('number', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Group number search
        if ($request->has('group_number_search') && !empty($request->group_number_search)) {
            $groupNumberSearch = $request->group_number_search;
            $query->where('number', 'LIKE', "%{$groupNumberSearch}%");
        }

        // Catalog groups query
        $catalogGroups = $query->get();

        // Filter parts based on part_search parameter for AJAX
        $partsQuery = Part::query();
        if ($request->has('part_search') && !empty($request->part_search)) {
            $partSearch = $request->part_search;
            $partsQuery->where('number', 'LIKE', "%{$partSearch}%");
        }

        // If the request is AJAX, return only parts as JSON
        if ($request->ajax()) {
            $parts = $partsQuery->get();
            return response()->json([
                'parts' => $parts
            ]);
        }

        // Get paginated parts for non-AJAX requests
        $parts = $partsQuery->paginate(100);

        $models = Models::all();

        return view('catalog-groups', compact('catalogGroups', 'parts', 'models'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255',
            'selected_parts' => 'array',
            'selected_parts.*.id' => 'required|exists:parts,id', // Ensures that the part ID exists
            'selected_parts.*.quantity' => 'required|integer|min:1', // Ensures a valid quantity
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        // Create the Catalog Group
        $catalogGroup = Catalog::create([
            'name' => $request->name,
            'number' => $request->number,
            'image' => null,
            'model_id' => $request->input('model_id'), // store selected model ID
        ]);


        // Upload the image if there is one
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image->isValid()) {
                    $image->move(public_path('images/catalog-groups'), $image->getClientOriginalName());
                    $catalogGroup->update([
                        'image' => 'images/catalog-groups/' . $image->getClientOriginalName(),
                    ]);
                    break;
                }
            }
        }

        // Attach selected parts
        if ($request->selected_parts) {
            $partData = [];
            foreach ($request->selected_parts as $partId => $partDetails) {
                // Use $partId directly as the part ID
                $partData[$partId] = ['quantity' => $partDetails['quantity']];
            }
            // Attach parts to the catalog group
            $catalogGroup->parts()->attach($partData);
        }

        return redirect()->route('catalog-groups.index')->with('success', 'Catalog Group created successfully!');
    }

    public function edit($id)
    {
        $catalogGroup = Catalog::findOrFail($id);
        $parts = Part::all();
        $catalogGroups = Catalog::with('parts')->get();
        $models = Models::all();

        return view('catalog-groups', compact('catalogGroup', 'parts', 'catalogGroups', 'models'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255',
            'selected_parts' => 'array',
            'selected_parts.*.id' => 'exists:parts,id',
            'selected_parts.*.quantity' => 'integer|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $catalogGroup = Catalog::findOrFail($id);

        $catalogGroup->update([
            'name' => $request->name,
            'number' => $request->number,
        ]);

        // Delete existing image
        if ($request->delete_image == 1 && $catalogGroup->image) {

            $oldImage = public_path($catalogGroup->image);

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }

            $catalogGroup->image = null;
        }

        // Upload new image
        if ($request->hasFile('images')) {

            // Remove old image first
            if ($catalogGroup->image) {

                $oldImage = public_path($catalogGroup->image);

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $request->file('images')[0];

            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(
                public_path('images/catalog-groups'),
                $filename
            );

            $catalogGroup->image = 'images/catalog-groups/' . $filename;
        }

        $catalogGroup->save();

        // Handle parts
        $partData = [];

        if (!empty($request->selected_parts)) {

            foreach ($request->selected_parts as $partId => $partDetails) {

                $partData[$partId] = [
                    'quantity' => $partDetails['quantity'] ?? 1
                ];
            }

            $catalogGroup->parts()->sync($partData);
        } else {

            $catalogGroup->parts()->detach();
        }

        return redirect()
            ->route('catalog-groups.index')
            ->with('success', 'Catalog Group updated successfully!');
    }


    public function destroy($id)
    {
        $catalogGroup = Catalog::findOrFail($id);
        $catalogGroup->parts()->detach();
        $catalogGroup->delete();

        return redirect()->route('catalog-groups.index')->with('success', 'Catalog Group deleted successfully!');
    }

    public function searchParts(Request $request)
    {
        $searchQuery = $request->input('part_search');

        // Query parts based on the search query (case-insensitive)
        $parts = Part::where('number', 'like', '%' . $searchQuery . '%')->get();

        // Return the parts in JSON format
        return response()->json(['parts' => $parts]);
    }
}
