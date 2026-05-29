<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Feature\FeatureStoreRequest;
use App\Http\Requests\Feature\FeatureUpdateRequest;

class FeatureController extends Controller
{
    // Display all features in descending order
    public function index()
    {
        $features = Feature::orderBy('id', 'desc')->get();
        return view('admin.feature.list', compact('features'));
    }

    // Show create form
    public function create()
    {
        return view('admin.feature.create');
    }

    // Store new feature
    public function store(FeatureStoreRequest $request)
    {
        $path = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Backend/images/features'), $filename);
            $path = 'Backend/images/features/' . $filename;
        }

        Feature::create([
            'title' => $request->title,
            'desc'  => $request->desc,
            'image' => $path,
        ]);

        return redirect()->route('features.index')->with('success', 'Feature created successfully!');
    }

    // Show edit form
    public function edit(Feature $feature)
    {
        return view('admin.feature.edit', compact('feature'));
    }

    // Update feature
    public function update(FeatureUpdateRequest $request, Feature $feature)
    {
        $path = $feature->image;

        if ($request->hasFile('image')) {
            if ($feature->image && file_exists(public_path($feature->image))) {
                unlink(public_path($feature->image));
            }
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Backend/images/features'), $filename);
            $path = 'Backend/images/features/' . $filename;
        }

        $feature->update([
            'title' => $request->title,
            'desc'  => $request->desc,
            'image' => $path,
        ]);

        return redirect()->route('features.index')->with('success', 'Feature updated successfully!');
    }

    // Delete feature
    public function destroy(Feature $feature)
    {
        if ($feature->image && file_exists(public_path($feature->image))) {
            unlink(public_path($feature->image));
        }

        $feature->delete();

        return redirect()->route('features.index')->with('success', 'Feature deleted successfully!');
    }
}
