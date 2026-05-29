<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Http\Requests\Counter\CounterStoreRequest;
use App\Http\Requests\Counter\CounterUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CounterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Counter::all();
        return view('admin.Counter.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Counter::all();
        return view('admin.Counter.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CounterStoreRequest $request)
    {
        $data = new Counter();
        $data->fill($request->validated());
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'counter-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/Backend/images/banners'), $filename);
            $data->image = $filename;
        }

        $data->save();

        return redirect()->route('counter.index')->with('success', 'Counter created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Counter $counter)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = Counter::findOrFail($id);
        return view('admin.Counter.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CounterUpdateRequest $request, $id)
    {
        $data = Counter::findOrFail($id);
        $destination = public_path('Backend/images/banners');
        
        if ($request->hasFile('image')) {
            // Remove old image
            $oldImagePath = public_path("Backend/images/banners/{$data->image}");
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Upload new image
            $file = $request->file('image');
            $filename = 'counter-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);
            $data->image = $filename;
        }

        $data->update($request->except('image'));
        $data->save();

        return redirect()->route('counter.index')->with('success', 'Counter updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Counter::findOrFail($id);
        
        // Delete associated image
        $imagePath = public_path("Backend/images/banners/{$data->image}");
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $data->delete();
        
        return redirect()->route('counter.index')->with('success', 'Counter deleted successfully.');
    }
}