<?php

namespace App\Http\Controllers;

use App\Http\Requests\MissionVision\UpdateMissionVisionRequest;
use App\Models\MissionVision;
use Illuminate\Support\Facades\File;

class MissionVisionController extends Controller
{
    public function index()
    {
        $data = MissionVision::first();
        return view('admin.Mission_vision.list', compact('data'));
    }

    public function edit($id)
    {
        $data = MissionVision::findOrFail($id);
        return view('admin.Mission_vision.update', compact('data'));
    }

    public function update(UpdateMissionVisionRequest $request, $id)
    {
        $data = MissionVision::findOrFail($id);

        $sections = ['mission','vission','core'];

        foreach($sections as $section){
            // Update title & description
            $data->{$section.'_title'} = $request->{$section.'_title'};
            $data->{$section.'_description'} = $request->{$section.'_description'};
            $data->{$section.'_image_alt_tag'} = $request->{$section.'_image_alt_tag'};

            // Handle image upload
            if($request->hasFile($section.'_image')){
                $file = $request->file($section.'_image');

                // Delete old image if exists
                $oldImage = public_path('Backend/images/missionvission/'.$data->{$section.'_image'});
                if(File::exists($oldImage)) File::delete($oldImage);

                // Save new image
                $filename = $section.'-'.time().'.'.$file->getClientOriginalExtension();
                $file->move(public_path('Backend/images/missionvission/'), $filename);
                $data->{$section.'_image'} = $filename;
            }
        }

        $data->save();

        return redirect()->route('MissionVision.index')->with('success','Mission Vision updated successfully.');
    }
}
