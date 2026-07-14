<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;

class PartDetailsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $offset = (int) $request->input('offset', 0);
        $limit = 50;


        $query = Part::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%")
                    ->orWhere('hs_code', 'like', "%{$search}%")
                    ->orWhere('gst_details', 'like', "%{$search}%")
                    ->orWhere('stock', 'like', "%{$search}%")
                    ->orWhere('selling_price', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        $parts = $query->orderBy('id', 'desc')
            ->skip($offset)
            ->take($limit)
            ->get();

        if ($request->ajax()) {
            return response()->json($parts->toArray());
        }

        return view('partdetails.index');
    }
}
