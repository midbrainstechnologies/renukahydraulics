<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Catalog;
use App\Models\Models;

class CatalogPartsController extends Controller
{
    public function showCatalogParts()
    {
        $catalogParts = Catalog::all();
        $parts = Part::all();
        return view('catalog-parts', compact('catalogParts', 'parts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:255',
            'selected_parts' => 'nullable|array',
        ]);

        $partsId = $request->selected_parts ? array_map('intval', $request->selected_parts) : [];

        $catalogPart = Catalog::create([
            'name' => $request->name,
            'number' => $request->number,
            'parts_id' => json_encode($partsId),
        ]);

        if (!empty($partsId)) {
            $catalogPart->parts()->sync($partsId);
        }

        return redirect()->route('catalogParts.showCatalogParts')->with('success', 'Catalog Part Group added successfully!');
    }

    public function edit($id)
    {
        $catalogPart = Catalog::findOrFail($id);
        $parts = Part::all();
        $catalogParts = Catalog::all();
        $models = Models::all();

        return view('catalog-parts', compact('catalogPart', 'parts', 'catalogParts', 'models'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:255',
            'selected_parts' => 'nullable|array',
        ]);

        $catalogPart = Catalog::findOrFail($id);
        $partsId = $request->selected_parts ? array_map('intval', $request->selected_parts) : [];

        $catalogPart->update([
            'name' => $request->name,
            'number' => $request->number,
            'parts_id' => json_encode($partsId),
        ]);

        $catalogPart->parts()->sync($partsId);

        return redirect()->route('catalogParts.showCatalogParts')->with('success', 'Catalog Part Group updated successfully!');
    }

    public function destroy($id)
    {
        $catalogPart = Catalog::findOrFail($id);
        $catalogPart->delete();

        return redirect()->route('catalogParts.showCatalogParts')->with('success', 'Catalog Part Group deleted successfully!');
    }
}
