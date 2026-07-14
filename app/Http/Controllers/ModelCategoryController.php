<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Models;
use App\Models\Part;
use App\Models\Groups;
use App\Models\CommonParts;
use App\Models\Catalog;

class ModelCategoryController extends Controller
{
     public function index(Request $request)
{
    $groups = Groups::all();
    $models = Models::all();
    $catalogGroups = Catalog::all();
    $commonparts = CommonParts::all();

    $brands = Models::orderBy('id')->pluck('name');

    $query = Part::query();

    if ($request->has('search') && !empty($request->search)) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'LIKE', "%$searchTerm%")
              ->orWhere('number', 'LIKE', "%$searchTerm%");
        });
    }

    if ($request->ajax()) {
        $parts = $query->orderBy('id', 'desc')->get();

        foreach ($parts as $part) {
            $modelData = json_decode($part->model_id, true) ?? [];
            $catalogIds = json_decode($part->catalog_id, true) ?? [];

            $modelIds = array_keys($modelData);
            $part->model_names = !empty($modelIds)
                ? Models::whereIn('id', $modelIds)->pluck('name')->toArray()
                : [];
            $part->group_numbers = array_column($modelData, 'group_no');
            $part->group_names = array_column($modelData, 'group_name');
            $part->catalog_names = !empty($catalogIds)
                ? Catalog::whereIn('id', $catalogIds)->pluck('name')->toArray()
                : [];
        }

        return response()->json([
            'html' => view('partials.parts-list-table', compact('parts'))->render()
        ]);
    }

    // 🟢 No parts initially, but filters stay visible
    $parts = collect([]);


    return view('model-category', compact('parts', 'models', 'groups', 'catalogGroups', 'commonparts', 'brands'));
}


    public function getPartsBySizes(Request $request)
{
    $sizes = $request->input('sizes', []);
    if (empty($sizes)) {
        return response()->json([]);
    }

    $parts = Part::whereIn('size', $sizes)->orderBy('name')->get();

    $data = $parts->map(function ($part, $index) {
        $modelName = '';
        if ($part->model_catagory) {
            $model = \App\Models\Models::find($part->model_catagory);
            $modelName = $model ? $model->name : '';
        }

        return [
            'no' => $index + 1,
            'size' => $part->size,
            'number' => $part->number,
            'name' => $part->name,
            'model' => $modelName,
        ];
    });

    return response()->json($data);
}

public function filterParts(Request $request)
{
    $modelNumbers = $request->brands ?? [];

    if (empty($modelNumbers)) {
        return response()->json(['html' => '']);
    }

    // Convert model numbers to model IDs
    $modelIds = Models::whereIn('name', $modelNumbers)->pluck('id')->toArray();

    if (empty($modelIds)) {
        return response()->json(['html' => '']);
    }

    // Filter parts whose model_catagory contains any selected model ID
    $parts = Part::whereNotNull('model_catagory')  // avoid NULL
        ->where(function ($q) use ($modelIds) {
            foreach ($modelIds as $id) {
                // Match exact CSV values (avoid matching "1" inside "10")
                $q->orWhereRaw(
                    "FIND_IN_SET(?, model_catagory)",
                    [$id]
                );
            }
        })
        ->orderBy('name')
        ->paginate(500);

    $html = view('partials.parts_table_body', compact('parts'))->render();

    return response()->json(['html' => $html]);
}




}
