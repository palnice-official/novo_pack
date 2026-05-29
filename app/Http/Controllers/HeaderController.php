<?php

namespace App\Http\Controllers;

use App\Models\Header;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Requests\Header\UpdateHeaderRequest;

class HeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $header = Header::first();
        return view('admin.header.list', compact('header'));
    }


   
    public function edit($id)
    {


        $header =  Header::find($id);
        return view('admin.header.list', compact('header'));
    }

    /**
     * Update the specified resource in storage.
     */

    // public function update(Request $request, $id)
    // {
    //     $header = header::find($id);
    //     $filename = "";
    //     $destinationpath = public_path('/Backend/images/headers/');
    //     $destinationPath = public_path('/Backend/images/headers/');
    //     if ($request->hasFile('image')) {
    //         $files = $request->file('image');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/headers/$header->image"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename = "header-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $header->image = $filename;
    //         $files->move($destinationpath, $filename);
    //     }

    //     if ($request->hasFile('icon')) {
    //         $files = $request->file('icon');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/headers/$header->icon"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename = "header-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $header->icon = $filename;
    //         $files->move($destinationPath, $filename);
    //     }
    //     $header->save();

    //     $header->update($request->except('image','icon')); // Exclude the 'image' field from the update

    //     return redirect()->route('header.index')->with('success', 'Header updated successfully');
    // }
    
    public function update(UpdateHeaderRequest $request, $id)
    {
        $header = Header::findOrFail($id);
    
        $destinationPath = public_path('/Backend/images/headers/');
    
        // Handle logo upload
        if ($request->hasFile('image')) {
            $usersImage = public_path("/Backend/images/headers/$header->image");
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            $filename = "header-" . time() . "." . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($destinationPath, $filename);
            $header->image = $filename;
        }
    
        // Handle icon upload
        if ($request->hasFile('icon')) {
            $usersImage = public_path("/Backend/images/headers/$header->icon");
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            $filename = "header-" . time() . "." . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move($destinationPath, $filename);
            $header->icon = $filename;
        }
    
        // Update other fields
        $header->update($request->except('image', 'icon'));
    
        return redirect()->route('header.index')->with('success', 'Header updated successfully');
    }
}
