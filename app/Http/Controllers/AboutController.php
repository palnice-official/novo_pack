<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Title;
use App\Http\Requests\About\UpdateAboutRequest;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = About::first();
        return view('admin.About.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
   public function show1()
    {
        $data = DB::table('titles')->select('*')->where('id', 1 )->first();
        return view('admin.About.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = About::find($id);
        return view('admin.About.list', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */

    // public function update(Request $request, $id)
    // {
    //     $data = About::find($id);
    //     $filename = "";
        
    //     $destinationpath = public_path('/Backend/images/about/');
    //     if ($request->hasFile('image')) {
    //         $files = $request->file('image');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/about/$data->image"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename = "About-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $data->image = $filename;
    //         $files->move($destinationpath, $filename);
    //     }
        
    //     $filename1 = "";
    //     $destinationpath1 = public_path('/Backend/images/about/');
    //     if ($request->hasFile('image1')) {
    //         $files = $request->file('image1');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/about/$data->image1"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename1 = "About-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $data->image1 = $filename1;
    //         $files->move($destinationpath1, $filename1);
    //     }
        
    //     $filename2 = "";
    //     $destinationpath2 = public_path('/Backend/images/about/');
    //     if ($request->hasFile('signature')) {
    //         $files = $request->file('signature');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/about/$data->signature"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename2 = "About-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $data->signature = $filename2;
    //         $files->move($destinationpath2, $filename2);
    //     }
        
    //     $data->save();

    //     $data->update($request->except('image','image1','signature')); // Exclude the 'image' field from the update

    //     return redirect()->route('about.index')->with('success', 'About updated successfully');
    // }
    public function update(UpdateAboutRequest $request, $id)
    {
        $data = About::find($id);
    
        $destination = public_path('/Backend/images/about/');
    
        foreach (['image', 'image1', 'signature'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
    
                // Remove old file
                $oldFile = public_path("/Backend/images/about/{$data->$field}");
                if (File::exists($oldFile)) {
                    File::delete($oldFile);
                }
    
                // Save new file
                $filename = "About-" . strtotime(now()) . "." . $file->getClientOriginalExtension();
                $file->move($destination, $filename);
                $data->$field = $filename;
            }
        }
    
        $data->update($request->except('image','image1','signature'));
    
        return redirect()->route('about.index')->with('success', 'About updated successfully');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $data)
    {
        //
    }
     public function updatetitle1(Request $request)
    {
        $data = Title::find(1);
        $data->update($request->all());
        $data->save();
        return redirect()->route('about.index')->with('success', 'Successfully Update.');
    } 
}
