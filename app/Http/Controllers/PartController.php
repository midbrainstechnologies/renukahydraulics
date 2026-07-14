<?php

namespace App\Http\Controllers;

use App\Imports\PartsImport;
use App\Models\Part;
use Illuminate\Http\Request;
use App\Models\Models;
use App\Models\Groups;
use App\Models\PartImage;
use App\Models\Catalog;
use App\Models\CommonParts;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class PartController extends Controller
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
                ->orWhere('number', 'LIKE', "%$searchTerm%")->orderBy('id', 'desc');
        }

        // Paginate results after filtering
        // $parts = $query->paginate(30);
        $parts = $query->orderBy('id', 'desc')->paginate(30);
        $allParts = Part::all();


        // Process parts data
        foreach ($parts as $part) {
            $modelData = json_decode($part->model_id, true) ?? [];
            $catalogIds = json_decode($part->catalog_id, true) ?? [];

            $modelIds = array_keys($modelData);
            $part->model_names = !empty($modelIds) ? Models::whereIn('id', $modelIds)->pluck('name')->toArray() : [];
            $part->group_numbers = array_column($modelData, 'group_no');
            $part->group_names = array_column($modelData, 'group_name');
            $part->catalog_names = !empty($catalogIds) ? Catalog::whereIn('id', $catalogIds)->pluck('name')->toArray() : [];
        }

        // If AJAX request, return only table rows
        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.parts-list-table', compact('parts'))->render()
            ]);
        }

        return view('parts-list', compact('parts', 'allParts', 'models', 'groups', 'catalogGroups', 'commonparts'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255|unique:parts,number',
            'type'   => 'nullable|string|max:255',
            'model_catagory' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'base_price' => 'nullable|string|max:255',
            'cost_price' => 'nullable|string|max:255',
            'selling_price' => 'nullable|string|max:255',
            'mrp' => 'nullable|string|max:255',
            'availability' => 'nullable|string|max:255',
            'supplied' => 'nullable|string|max:255',
            'hs_code' => 'nullable|string|max:255',
            'gst_details' => 'nullable|string|max:255',
            'shelf_number' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'measurments' => 'nullable|string|max:500',
            'remarks' => 'nullable|string|max:255',
            'min_quantity' => 'nullable|integer|min:0',
            'catalog_id' => 'nullable|array',
            'common_parts_id' => 'nullable|array',
            'model_id' => 'nullable|array',
            'group_no' => 'nullable|array',
            'group_name' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'number.unique' => 'Part number already exists!',
        ]);

        $selectedModels = $request->input('model_id', []);
        $groupNumbers = $request->input('group_no', []);
        $groupNames = $request->input('group_name', []);

        $modelGroupData = [];
        foreach ($selectedModels as $modelId) {
            $modelGroupData[$modelId] = [
                'group_no' => $groupNumbers[$modelId] ?? '',
                'group_name' => $groupNames[$modelId] ?? ''
            ];
        }


        $part = Part::create([
            'name' => $request->name,
            'number' => $request->number,
            'type'   => $request->type,
            'model_catagory' => $request->model_cat,
            'size' => $request->size,
            'base_price' => $request->base_price,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'mrp' => $request->mrp,
            'availability' => $request->availability,
            'supplied' => $request->supplied,
            'hs_code' => $request->hs_code,
            'gst_details' => $request->gst_details,
            'shelf_number' => $request->shelf_number,
            'stock' => $request->stock,
            'measurments' => $request->measurments,
            'remarks' => $request->remarks,
            'min_quantity' => $request->min_quantity,
            'catalog_id' => json_encode((array) $request->input('catalog_id', [])),
            'model_id' => json_encode($modelGroupData),
        ]);

        if ($request->has('common_parts_id')) {
            $part->commonParts()->sync($request->input('common_parts_id'));
        }

        if ($request->has('images')) {
            foreach ($request->file('images') as $image) {
                $imagePath = $image->move(public_path('images/parts'), $image->getClientOriginalName());

                PartImage::create([
                    'part_id' => $part->id,
                    'image_path' => 'images/parts/' . $image->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('parts.index')->with('success', 'Part added successfully!');
    }


    public function edit($id)
    {
        $groups = Groups::all();
        $models = Models::all();
        $catalogGroups = Catalog::all();
        $commonparts = CommonParts::all();
        $part = Part::with('images')->findOrFail($id);
        $parts = Part::paginate(10);

        $selectedModelCategories = $part->model_catagory
            ? array_values(array_filter(array_map('trim', explode(',', $part->model_catagory))))
            : [];
        $selectedModelCategories = array_map('strval', $selectedModelCategories);



        // previously selected model name
        $selectedModelName = '';
        if ($part->model_catagory) {
            $model = Models::find($part->model_catagory);
            $selectedModelName = $model ? $model->name : '';
        }

        return view('parts-list', compact(
            'part',
            'parts',
            'models',
            'groups',
            'catalogGroups',
            'commonparts',
            'selectedModelName',
            'selectedModelCategories'
        ));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|string|max:255|unique:parts,number,' . $id,
            'type'   => 'nullable|string|max:255',
            'model_catagory' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'base_price' => 'nullable|string|max:255',
            'cost_price' => 'nullable|string|max:255',
            'selling_price' => 'nullable|string|max:255',
            'mrp' => 'nullable|string|max:255',
            'availability' => 'nullable|string|max:255',
            'supplied' => 'nullable|string|max:255',
            'hs_code' => 'nullable|string|max:255',
            'gst_details' => 'nullable|string|max:255',
            'shelf_number' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'measurments' => 'nullable|string|max:500',
            'remarks' => 'nullable|string|max:255',
            'min_quantity' => 'nullable|integer|min:0',
            'catalog_id' => 'nullable|array',
            'common_parts_id' => 'nullable|array',
            'model_id' => 'nullable|array',
            'group_no' => 'nullable|array',
            'group_name' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'number.unique' => 'Part number already exists!',
        ]);

        $part = Part::findOrFail($id);

        $selectedModels = $request->input('model_id', []);
        $groupNumbers = $request->input('group_no', []);
        $groupNames = $request->input('group_name', []);

        $modelGroupData = [];
        foreach ($selectedModels as $modelId) {
            $modelGroupData[$modelId] = [
                'group_no' => $groupNumbers[$modelId] ?? '',
                'group_name' => $groupNames[$modelId] ?? '',
            ];
        }


        $modelCat = rtrim($request->model_cat, ',');

        $part->update([
            'name' => $request->name,
            'type' => $request->type,
            'model_catagory' => $modelCat,
            'number' => $request->number,
            'size' => $request->size,
            'base_price' => $request->base_price,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'mrp' => $request->mrp,
            'availability' => $request->availability,
            'supplied' => $request->supplied,
            'hs_code' => $request->hs_code,
            'gst_details' => $request->gst_details,
            'shelf_number' => $request->shelf_number,
            'stock' => $request->stock,
            'measurments' => $request->measurments,
            'remarks' => $request->remarks,
            'min_quantity' => $request->min_quantity,
            'model_id' => json_encode($modelGroupData),
            'catalog_id' => json_encode((array) $request->input('catalog_id', [])),
        ]);


        if ($request->has('common_parts_id')) {
            $part->commonParts()->sync($request->input('common_parts_id'));
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->move(public_path('images/parts'), $fileName);

                PartImage::create([
                    'part_id' => $part->id,
                    'image_path' => 'images/parts/' . $fileName,
                ]);
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'id'            => $part->id,
                'part_name'     => $part->name,
                'part_no'       => $part->number,
                'selling_price' => $part->selling_price,
                'mrp'           => $part->mrp,
                'hs_code'       => $part->hs_code,
                'gst_percent'   => $part->gst_details,
            ]);
        }

        return redirect()->route('parts.index')->with('success', 'Part updated successfully!');
    }

    public function deleteImage($id)
{
    $image = PartImage::findOrFail($id);

    $path = public_path($image->image_path);

    if (file_exists($path)) {
        unlink($path);
    }

    $image->delete();

    return response()->json([
        'success' => true
    ]);
}


    public function destroy($id)
    {
        $model = Part::findOrFail($id);
        $model->delete();

        return redirect()->route('parts.index')->with('success', 'Part deleted successfully');
    }


    public function autocomplete(Request $request)
    {
        $query = $request->get('query');

        $parts = Part::where(function ($queryBuilder) use ($query) {
            $queryBuilder->orWhere('name', 'LIKE', '%' . $query . '%')
                ->orWhere('number', 'LIKE', '%' . $query . '%');
        })->get();


        $suggestions = $parts->map(function ($part) {
            return [
                'id' => $part->id,
                'name' => $part->name,
                'number' => $part->number,
            ];
        });

        return response()->json(['suggestions' => $suggestions]);
    }

    public function importExcel()
    {
        return view('import-excel');
    }

    public function importExcelData(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,csv,xls|max:2048',
        ]);

        try {
            Excel::import(new PartsImport(), $request->file('import_file'));

            return redirect()->back()->with('success', 'Imported successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['import_file' => 'Import failed: ' . $e->getMessage()]);
        }
    }

    public function checkPartNumber(Request $request)
    {
        $query = Part::where('number', $request->number);

        if ($request->has('id') && $request->id) {
            $query->where('id', '!=', $request->id);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }

    public function suggest(Request $request)
    {
        $query = $request->get('query');

        $suggestions = \App\Models\Part::where('number', 'LIKE', "%{$query}%")
            ->select('number')
            ->limit(10)
            ->get();

        return response()->json($suggestions);
    }

   public function search(Request $request)
{
    $q = $request->input('q');

    $parts = Part::with('images')
        ->where(function ($query) use ($q) {
            $query->where('name', 'like', "%{$q}%")
                ->orWhere('number', 'like', "%{$q}%");
        })
        ->orderBy('id', 'desc')
        ->get();

    $stocks = DB::table('store_stocks')
        ->select('item_id', DB::raw('SUM(quantity) as total_stock'))
        ->groupBy('item_id')
        ->pluck('total_stock', 'item_id');

    $total = Part::count();
$allIds = Part::orderBy('id', 'desc')->pluck('id')->values()->toArray();
$positionMap = array_flip($allIds);

$results = $parts->map(function ($part) use ($stocks, $positionMap, $total) {

    // Match blade formula: total - (firstItem + index) + 1
    // firstItem=1, so: total - index = total - positionMap[id]
    $index = $positionMap[$part->id] ?? 0;
    $position = $total - $index;   // ← this matches the blade formula

        return [
            'id'             => $part->id,
            'sr_no'          => $position,
            'name'           => $part->name,
            'number'         => $part->number,
            'cost_price'     => $part->cost_price,
            'selling_price'  => $part->selling_price,
            'base_price'     => $part->base_price,
            'mrp'            => $part->mrp,
            'gst_details'    => $part->gst_details,
            'size'           => $part->size,
            'hs_code'        => $part->hs_code,
            'shelf_number'   => $part->shelf_number,
            'remarks'        => $part->remarks,
            'measurments'    => $part->measurments,
            'images'         => $part->images->pluck('image_path')->map(fn($img) => url($img)),
            'available_stock' => $stocks[$part->id] ?? 0,
        ];
    });

    return response()->json($results);
}

    public function getBrandSuggestions(Request $request)
    {
        $query = $request->get('query');

        $brands = \App\Models\Part::where('size', 'LIKE', "%{$query}%")
            ->distinct()
            ->pluck('size');

        return response()->json($brands);
    }

    public function brandList()
    {
        $brands = \App\Models\Part::select('size')
            ->whereNotNull('size')
            ->distinct()
            ->pluck('size');

        return view('brands/brand-list', compact('brands'));
    }

    public function json($id)
    {
        $part = Part::findOrFail($id);

        return response()->json([
            'id'            => $part->id,
            'brand_name'    => $part->size,
            'part_number'   => $part->number,
            'part_name'     => $part->name,
            'part_unit'     => $part->type,
            'base_price'    => $part->base_price,
            'cost_price'    => $part->cost_price,
            'selling_price' => $part->selling_price,
            'mrp'           => $part->mrp,
            'hsn_code'      => $part->hs_code,
            'gst_percent'   => $part->gst_details,
            'shelf_no'      => $part->shelf_number,
            'min_stock'     => $part->min_stock,
        ]);
    }
}
