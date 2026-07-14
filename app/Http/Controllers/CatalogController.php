<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Part;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $searchTerm = $request->input('catalog');

        $catalogGroup = Catalog::where('name', $searchTerm)->first();


        if ($catalogGroup) {
            $catalogId = $catalogGroup->id;
            $imagePath = $catalogGroup->image;

            $parts = Part::whereJsonContains('catalog_id', (string) $catalogId)->get();
        } else {
            $parts = collect();
            $imagePath = null;
        }

        return view('catalog', compact('parts', 'catalogGroup', 'imagePath'));
    }

    public function show($catalogId)
    {

        $catalog = Catalog::findOrFail($catalogId);

        $parts = Part::whereJsonContains('catalog_id', strval($catalogId))->get();

        return view('catalog', compact('catalog', 'parts'));
    }

    public function suggestions(Request $request)
    {
        $search = $request->q;

       $results = Catalog::where('name', 'LIKE', "%{$search}%")
    ->orWhere('number', 'LIKE', "%{$search}%")
    ->take(10)
    ->get(['id', 'name', 'number']);

        return response()->json($results);
    }
}
