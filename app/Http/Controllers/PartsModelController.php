<?php

namespace App\Http\Controllers;

use App\Models\Models;
use Illuminate\Http\Request;

class PartsModelController extends Controller
{

    public function index()
    {
        $models = Models::all();
        return view('models', compact('models'));
    }
    public function modelsList()
    {
        $models = Models::all();
        return view('models-list', compact('models'));
    }
    public function create()
    {
        return view('models.create');
    }

    // Store new model
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'number' => 'required',
        ]);

        $existingModel = Models::where('name', $request->name)->first();

    if ($existingModel) {
        return redirect()->back()->withErrors(['error' => 'Model number already exists.'])->withInput();
    }

        Models::create($request->all());

        return redirect()->route('models.index')->with('success', 'Model added successfully');
    }

    // Show form to edit model
    public function edit($id)
    {
        $model = Models::findOrFail($id);
        return response()->json($model);
    }

    // Update model
    public function update(Request $request, $id)
    {
        $model = Models::findOrFail($id);
        $model->update($request->all());

        return redirect()->route('models.index')->with('success', 'Model updated successfully');
    }

    // Delete model
    public function destroy($id)
    {
        $model = Models::findOrFail($id);
        $model->delete();

        return redirect()->route('models.index')->with('success', 'Model deleted successfully');
    }
}
