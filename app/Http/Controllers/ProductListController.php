<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Models;
use App\Models\Groups;
use App\Models\PartImage;
use App\Models\Catalog;
use App\Models\CommonParts;

class ProductListController extends Controller
{
    public function index(Request $request)
{
    $groups = Groups::all();
    $models = Models::all();
    $catalogGroups = Catalog::all();
    $commonparts = CommonParts::all();

    // Get all parts
    $query = Part::query();

    // Apply search filter
    if ($request->has('search') && !empty($request->search)) {
        $searchTerm = $request->search;
        $query->where('name', 'LIKE', "%$searchTerm%")
              ->orWhere('number', 'LIKE', "%$searchTerm%");
    }

    // Paginate results after filtering
    $parts = $query->orderBy('id', 'desc')->paginate(80);

     if ($request->ajax()) {
        return response()->json([
            'html' => view('partials.parts-table', compact('parts'))->render()
        ]);
    }

    foreach ($parts as $part) {
        $modelData = json_decode($part->model_id, true) ?? [];
        $catalogIds = json_decode($part->catalog_id, true) ?? [];

        $modelIds = array_keys($modelData);
        $part->model_names = !empty($modelIds) ? Models::whereIn('id', $modelIds)->pluck('name')->toArray() : [];
        $part->group_numbers = array_column($modelData, 'group_no');
        $part->group_names = array_column($modelData, 'group_name');
        $part->catalog_names = !empty($catalogIds) ? Catalog::whereIn('id', $catalogIds)->pluck('name')->toArray() : [];
    }

    return view('part-search', compact('parts', 'models', 'groups', 'catalogGroups', 'commonparts'));
}


    public function prodSearch(Request $request)
{
    $groups = Groups::all();
    $models = Models::all();
    $catalogGroups = Catalog::all();
    $commonParts = CommonParts::orderby('id', 'desc')->get(); // Fetch all common parts
    $parts = Part::all(); // Fetch all parts

    return view('product-search', compact('parts', 'models', 'groups', 'catalogGroups', 'commonParts'));
}


}
