<?php

namespace App\Http\Controllers;

use App\Models\MissionVision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MissionVisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = MissionVision::first();
        return view('admin.Mission_vision.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

      
    public function show(About $About)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {


        $data = MissionVision::find($id);
        return view('admin.Mission_vision.list', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */

   



    public function update(Request $request, $id)
    {
        $data = MissionVision::find($id);
        $filename = "";
        $destinationpath = public_path('/Backend/images/missionvission/');
        
        if ($request->hasFile('mission_image')) {
            $files = $request->file('mission_image');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/missionvission/$data->mission_image"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename = "missionvission-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->mission_image = $filename;
            $files->move($destinationpath, $filename);
        }
        
        $filename1 = "";
        $destinationpath1 = public_path('/Backend/images/missionvission/');
        if ($request->hasFile('vission_image')) {
            $files = $request->file('vission_image');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/missionvission/$data->vission_image"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename1 = "vission_image-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->vission_image = $filename1;
            $files->move($destinationpath1, $filename1);
        }
        
        $filename2 = "";
        $destinationpath2 = public_path('/Backend/images/missionvission/');
        if ($request->hasFile('core_image')) {
            $files = $request->file('core_image');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/missionvission/$data->core_image"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename2 = "core_image-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->core_image = $filename2;
            $files->move($destinationpath2, $filename2);
        }

        $data->save();

        $data->update($request->except('mission_image','vission_image','core_image')); // Exclude the 'image' field from the update

        return redirect()->route('MissionVision.index')->with('success', 'MissionVision updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MissionVision $data)
    {
        // $data->delete();
        // return redirect()->route('about.index', compact('data'));
    }
}
