<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Capabilities;
class CapabilityController extends Controller
{
    public function index()
    {

        $cap = Capabilities::all();
      
        return view('admin.Capabilities.list', compact('cap'));
    }

    public function create()
    {
        $cap = Capabilities::all();
        return view('admin.Capabilities.create', compact('cap'));
    }

    public function store(Request $request)
    {
        $cap = new Capabilities();
        
        $cap->fill($request->all());
        if ($request->hasfile('cap_img')){
            $file = $request->file('cap_img');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/Capabilities'), $filename);
            $cap->cap_img = $filename;
        }
                  
        $cap->save();

        return redirect()->route('capability.index')->with('success', 'Capabilities created successfully.');
        
    }


    public function edit($id)
    {
        $cap = Capabilities::find($id);
        
        return view('admin.Capabilities.edit', compact('cap'));
    }

    public function update( Request $request,$id)
    {
       $cap = Capabilities::find($id);
       
       $filename = "";
       $destination = public_path('/Backend/images/Capabilities');
       if ($request->hasfile('cap_img')) {
           $file = $request->file('cap_img');
   
           // Remove old image
           $userImage = public_path("/Backend/images/Capabilities/{$cap->cap_img}");
           if (file_exists($userImage)) {
               unlink($userImage);
           }
   
           // Upload Image
           $filename = "cap-" . strtotime(date('d-m-Y h:i:s')) . "." . $file->getClientOriginalExtension();
           $file->move($destination, $filename);
           $cap->cap_img = $filename;
       }

       $cap->update($request->except('cap_img')); // Exclude the 'image' field from the update
   
       return redirect()->route('capability.index')->with('success', 'capability updated successfully');
   }

   public function destroy($id)
    {
        $cap=Capabilities::find($id);
        $cap->delete();
        return redirect()->route('capability.index',compact('cap'));
    }

}
