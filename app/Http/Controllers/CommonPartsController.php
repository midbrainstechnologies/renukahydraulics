<?php

namespace App\Http\Controllers;

use App\Models\CommonParts;
use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Models;
use App\Models\Groups;
use App\Models\Catalog;

class CommonPartsController extends Controller
{
    public function showCommonParts(Request $request)
{
    $groups = Groups::all();
    $models = Models::all();
    $parts  = Part::all();

    $partSearch  = $request->part;
    $modelSearch = $request->model;

    $query = CommonParts::query();

    if ($partSearch) {

        $partIds = Part::where(function ($q) use ($partSearch) {
            $q->where('number', 'like', "%{$partSearch}%")
              ->orWhere('name', 'like', "%{$partSearch}%");
        })->pluck('id')->toArray();

        $query->where(function ($q) use ($partIds) {

            foreach ($partIds as $id) {
                $q->orWhereJsonContains('parts_id', (int)$id);
            }

        });

    }

    if ($modelSearch) {

        $query->where('model_id', 'like', "%{$modelSearch}%");

    }

    $commonParts = $query
        ->orderByDesc('id')
        ->paginate(10);

    if ($request->ajax()) {

        return view('common-parts-table', compact('commonParts'))->render();

    }

    foreach ($parts as $part) {

        $modelData = json_decode($part->model_id, true) ?? [];
        $catalogIds = json_decode($part->catalog_id, true) ?? [];

        $modelIds = array_keys($modelData);

        $part->model_names = !empty($modelIds)
            ? Models::whereIn('id', $modelIds)->pluck('name')->toArray()
            : [];

        $part->group_numbers = array_column($modelData,'group_no');
        $part->group_names = array_column($modelData,'group_name');

        $part->catalog_names = !empty($catalogIds)
            ? Catalog::whereIn('id',$catalogIds)->pluck('name')->toArray()
            : [];
    }

    return view('common-parts', compact(
        'commonParts',
        'parts',
        'models',
        'groups'
    ));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:255',
            'selected_parts' => 'nullable|array',
            'model_id' => 'nullable|array',
            'group_no' => 'nullable|array',
            'group_name' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Process related model/group data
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

        $partsId = $request->selected_parts ? array_map('intval', $request->selected_parts) : [];

        // Handle image upload
        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $fileName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/commonparts'), $fileName);
                $uploadedImages[] = 'images/commonparts/' . $fileName;
            }
        }

        // Save record
        $commonPart = CommonParts::create([
            'name' => $request->name,
            'number' => $request->number,
            // store multiple image paths as JSON if more than one
            'image_path' => !empty($uploadedImages) ? json_encode($uploadedImages) : null,
            'parts_id' => $partsId,
            'model_id' => $modelGroupData,
        ]);

        return redirect()->route('commonParts.showCommonParts')
            ->with('success', 'Common Part Group added successfully!');
    }




    public function edit($id)
    {
        $commonPart = CommonParts::findOrFail($id);
        $parts = Part::all();
        $groups = Groups::all();
        $models = Models::all();
        $commonParts = CommonParts::all();

        $modelData = $commonPart->model_id;

        // Decode only if it's a string
        $selectedModels = is_string($modelData) ? json_decode($modelData, true) : ($modelData ?? []);

        return view('common-parts', compact('commonPart', 'parts', 'commonParts', 'selectedModels', 'models', 'groups'));
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'number' => 'nullable|string|max:255',
            'selected_parts' => 'nullable|array',
            'model_id' => 'nullable|array',
            'group_no' => 'nullable|array',
            'group_name' => 'nullable|array',
        ]);

        $commonPart = CommonParts::findOrFail($id);
        $partsId = $request->selected_parts ? array_map('intval', $request->selected_parts) : [];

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

        $commonPart->update([
            'name' => $request->name,
            'number' => $request->number,
            'parts_id' => $partsId,
            'model_id' => $modelGroupData,
        ]);

        $commonPart->parts()->sync($partsId);

        return redirect()->route('commonParts.showCommonParts')->with('success', 'Common Part Group updated successfully!');
    }



    public function destroy($id)
    {
        $commonPart = CommonParts::findOrFail($id);
        $commonPart->delete();

        return redirect()->route('commonParts.showCommonParts')->with('success', 'Common Part Group deleted successfully!');
    }

    // public function assignPartsToGroup(Request $request)
    // {
    //     $request->validate([
    //         'common_part_id' => 'required|exists:common_parts,id',
    //         'selected_parts' => 'required|array',
    //         'selected_parts.*' => 'exists:parts,id',
    //     ]);

    //     $commonPart = CommonParts::findOrFail($request->common_part_id);

    //     $existingParts = is_array($commonPart->parts_id)
    //         ? $commonPart->parts_id
    //         : json_decode($commonPart->parts_id, true) ?? [];

    //         $updatedParts = array_unique(array_merge($existingParts, $request->selected_parts));


    //     $commonPart->update([
    //         'parts_id' => json_encode($updatedParts),
    //     ]);

    //     return redirect()->route('commonParts.showCommonParts')->with('success', 'Parts assigned to Common Part Group successfully!');
    // }



}
