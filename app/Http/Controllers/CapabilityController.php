<?php

namespace App\Http\Controllers;

use App\Models\Capabilities;
use Illuminate\Http\Request;
use App\Http\Requests\Capabilities\StoreCapabilityRequest;
use App\Http\Requests\Capabilities\UpdateCapabilityRequest;

class CapabilityController extends Controller
{
    /**
     * Display a listing of the capabilities.
     */
    public function index()
    {
        $cap = Capabilities::all();
        return view('admin.Capabilities.list', compact('cap'));
    }

    /**
     * Show the form for creating a new capability.
     */
    public function create()
    {
        return view('admin.Capabilities.create');
    }

    /**
     * Store a newly created capability in storage.
     */
    public function store(StoreCapabilityRequest $request)
    {
        $cap = new Capabilities($request->validated());

        if ($request->hasFile('cap_img')) {
            $file = $request->file('cap_img');
            $filename = 'cap-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Backend/images/Capabilities'), $filename);
            $cap->cap_img = $filename;
        }

        $cap->save();

        return redirect()->route('capability.index')->with('success', 'Capability created successfully.');
    }

    /**
     * Show the form for editing the specified capability.
     */
    public function edit($id)
    {
        $cap = Capabilities::findOrFail($id);
        return view('admin.Capabilities.edit', compact('cap'));
    }

    /**
     * Update the specified capability in storage.
     */
    public function update(UpdateCapabilityRequest $request, $id)
    {
        $cap = Capabilities::findOrFail($id);

        // Handle image upload if new image is provided
        if ($request->hasFile('cap_img')) {
            // Delete old image if it exists
            $oldImagePath = public_path("Backend/images/Capabilities/{$cap->cap_img}");
            if ($cap->cap_img && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Upload new image
            $file = $request->file('cap_img');
            $filename = 'cap-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Backend/images/Capabilities'), $filename);
            $cap->cap_img = $filename;
        }

        // Update other fields
        $cap->update($request->except('cap_img'));

        return redirect()->route('capability.index')->with('success', 'Capability updated successfully.');
    }

    /**
     * Remove the specified capability from storage.
     */
    public function destroy($id)
    {
        $cap = Capabilities::findOrFail($id);

        // Delete associated image
        $imagePath = public_path("Backend/images/Capabilities/{$cap->cap_img}");
        if ($cap->cap_img && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $cap->delete();

        return redirect()->route('capability.index')->with('success', 'Capability deleted successfully.');
    }
}
