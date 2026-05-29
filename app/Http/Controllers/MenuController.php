<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Requests\Menu\MenuStoreRequest;
use App\Http\Requests\Menu\MenuUpdateRequest;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Menu::all();
        return view('admin.Menu.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Menu::all();
        return view('admin.Menu.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MenuStoreRequest $request)
    {
        $validated = $request->validated();
    
        $data = new Menu();
        $data->fill($validated);
    
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('Backend/images/menu'), $filename);
            $data->banner_image = $filename;
        }
    
        $data->save();
    
        return redirect()->route('menu.index')->with('success', 'Menu created successfully.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(Menu $Service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = Menu::find($id);
        return view('admin.Menu.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MenuUpdateRequest $request, $id)
    {
        $data = Menu::findOrFail($id);
        $validated = $request->validated();
    
        $destinationpath = public_path('Backend/images/menu/');
    
        if ($request->hasFile('banner_image')) {
            // Delete old image if exists
            $oldImagePath = $destinationpath . $data->banner_image;
            if (\File::exists($oldImagePath)) {
                \File::delete($oldImagePath);
            }
    
            // Upload new image
            $file = $request->file('banner_image');
            $filename = date('YmdHi') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destinationpath, $filename);
            $data->banner_image = $filename;
        }
    
        $data->fill($validated);
        $data->save();
    
        return redirect()->route('menu.index')->with('success', 'Menu updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Menu::findOrFail($id);
        
        // Delete associated image
        $imagePath = public_path('Backend/images/menu/' . $data->banner_image);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }
        
        $data->delete();
        return redirect()->route('menu.index')->with('success', 'Menu deleted successfully');
    }
}