<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use File;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
   public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($user)
    {
        $data = User::find($user);
        return view('admin.user', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $user)
    {
      
        $data = User::find($user);
        $filename = "";
        $destinationpath = public_path('/Backend/images/user/');
        if ($request->hasFile('image')) {
            $files = $request->file('image');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/user/$data->image"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename = "user-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->image = $filename;
            $files->move($destinationpath, $filename);
        }
        $data->save();

        $data->update($request->except('image')); // Exclude the 'image' field from the update

        return back()->with('success', 'About updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $data)
    {
        //
    }
}
