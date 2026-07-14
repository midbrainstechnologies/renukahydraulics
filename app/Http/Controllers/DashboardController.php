<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Models;
use App\Models\Groups;
use App\Models\CommonParts;
use App\Models\StoreStock;

class DashboardController extends Controller
{
    /* ===============================
       SHOW PARTS AVAILABLE
    =============================== */
    public function showPartsAvailable()
    {
        $groups = Groups::all();
        $models = Models::all();
        $parts  = Part::all();
        $commonParts = CommonParts::all();

        // store ids
        $stores = [
            'main'   => 1,
            'store2' => 5,
            'store3' => 7,
        ];

        /* ---------- LOAD ALL STOCKS ONCE ---------- */
        $allPartIds = $parts->pluck('id')->toArray();

        $allStocks = StoreStock::whereIn('item_id', $allPartIds)
            ->whereIn('store_id', array_values($stores))
            ->get()
            ->groupBy('item_id');

        foreach ($parts as $part) {

            /* ---------- STORE-WISE STOCK ---------- */
            $stocks = $allStocks[$part->id] ?? collect();

            $part->stock_main   = (int) $stocks->firstWhere('store_id', 1)?->quantity ?? 0;
            $part->stock_store2 = (int) $stocks->firstWhere('store_id', 5)?->quantity ?? 0;
            $part->stock_store3 = (int) $stocks->firstWhere('store_id', 7)?->quantity ?? 0;

            /* ---------- MODELS ---------- */
            $modelIds = array_keys(json_decode($part->model_id, true) ?? []);
            $groupIds = array_keys(json_decode($part->group_id, true) ?? []);

            $part->model_names = !empty($modelIds)
                ? Models::whereIn('id', $modelIds)->pluck('name')->toArray()
                : [];

            $part->group_names = !empty($groupIds)
                ? Groups::whereIn('id', $groupIds)->pluck('name')->toArray()
                : [];

            /* ---------- COMMON PART IDS ---------- */
           $part->common_parts = CommonParts::where(function ($q) use ($part) {
    $id = $part->id;

    $q->where('parts_id', 'LIKE', '%['.$id.',%')
      ->orWhere('parts_id', 'LIKE', '%,'.$id.',%')
      ->orWhere('parts_id', 'LIKE', '%,'.$id.']%')
      ->orWhere('parts_id', 'LIKE', '['.$id.']');
})->get();
        }

        return view('parts-available', compact('parts', 'models', 'groups', 'commonParts'));
    }

    /* ===============================
       SEARCH PART
    =============================== */
    public function searchPart(Request $request)
    {
        $request->validate([
            'part_name' => 'required|string',
        ]);

        $stores = [
            'main'   => 1,
            'store2' => 5,
            'store3' => 7,
        ];

        $parts = Part::all();

        $allPartIds = $parts->pluck('id')->toArray();

        $allStocks = StoreStock::whereIn('item_id', $allPartIds)
            ->whereIn('store_id', array_values($stores))
            ->get()
            ->groupBy('item_id');

        foreach ($parts as $p) {
            $stocks = $allStocks[$p->id] ?? collect();

            $p->stock_main   = (int) $stocks->firstWhere('store_id', 1)?->quantity ?? 0;
            $p->stock_store2 = (int) $stocks->firstWhere('store_id', 5)?->quantity ?? 0;
            $p->stock_store3 = (int) $stocks->firstWhere('store_id', 7)?->quantity ?? 0;
        }

        // Find searched part
        $part = $parts->firstWhere('number', $request->part_name);

        if (!$part) {
            return back()->with('error', 'Part not found!');
        }

        // ---------- MODELS ----------
        $modelIds = array_keys(json_decode($part->model_id, true) ?? []);
        $groupIds = array_keys(json_decode($part->group_id, true) ?? []);

        $part->model_names = !empty($modelIds)
            ? Models::whereIn('id', $modelIds)->pluck('name')->toArray()
            : [];

        $groups = !empty($groupIds)
            ? Groups::whereIn('id', $groupIds)->get(['id', 'name', 'number'])
            : collect();

        $part->group_names   = $groups->pluck('name')->toArray();
        $part->group_numbers = $groups->pluck('number')->toArray();

        // ---------- COMMON PARTS ----------
        // $commonParts = CommonParts::whereHas('parts', function ($q) use ($part) {
        //     $q->where('parts.id', $part->id);
        // })->with('parts')->get();
        
        $commonParts = CommonParts::where(function ($q) use ($part) {
    $id = $part->id;

    $q->where('parts_id', 'LIKE', '%['.$id.',%')
      ->orWhere('parts_id', 'LIKE', '%,'.$id.',%')
      ->orWhere('parts_id', 'LIKE', '%,'.$id.']%')
      ->orWhere('parts_id', 'LIKE', '['.$id.']');
})->get();
        
        return view('parts-available', compact('part', 'parts', 'commonParts'));
    }

}
