<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use File;
use App\Models\Title;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('applications')->select('*')->get();
        return view('admin.application.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Application::all();
        return view('admin.application.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = new Application();
        $data->fill($request->all());
        $destinationPath = public_path('/Backend/images/application');
        if ($request->hasfile('image')) {
                $file = $request->file('image');
                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('/Backend/images/application'), $filename);
                $data->image = $filename;
        }
    
        $data->save();
       return redirect()->route('application.index')->with('success', 'application created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = DB::table('titles')->select('*')->where('id', 3)->first();
        return view('admin.application.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Application::find($id);
        return view('admin.application.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = \Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

            $data = Application::find($id);
            $filename = "";
            $destinationPath = public_path('Backend/images/application/');
            if ($request->hasFile('image')) {
                $files = $request->file('image');
                //Remove Old Image    
                $usersImage = public_path("Backend/images/application/$data->image"); // get previous image from folder
                if (File::exists($usersImage)) {
                File::delete($usersImage);
                }
                //Upload Image
                $filename="application-".strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
                $data->image = $filename;
                $files->move($destinationPath,$filename);
            }
            
        $data->save();

        $data->update($request->except('image')); // Exclude the 'image' field from the update

        return redirect()->route('application.index')->with('success', 'application updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data=Application::find($id);
        $data->delete();
        return redirect()->route('application.index',compact('data'));
    }
    public function update2(Request $request)
    {
        $data = Title::find(2);
        $data->update($request->all());
        $data->save();
        return redirect()->route('application.index')->with('success', 'Successfully Update.');
    } 
    public function show2()
    {
        $data = DB::table('titles')->select('*')->where('id', 2)->first();
        return view('admin.application.show', compact('data'));
    }
}
