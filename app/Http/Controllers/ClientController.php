<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Title;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data =  Client::all();
        return view('admin.Clients.list', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data =  Client::all();
        return view('admin.Clients.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

            $data = new  Client();
             $data->fill($request->all());
            if ($request->hasfile('image')) {
                $file = $request->file('image');
                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('/Backend/images/certificate'), $filename);
                $data->image = $filename;
            }
            $data->save();
       return redirect()->route('Clients.index')->with('success', 'client created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show( Client $Client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {


        $data =  Client::find($id);
        return view('admin.Clients.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data =  Client::find($id);
        $filename = "";
        $destinationpath = public_path('/Backend/images/certificate/');
        if ($request->hasFile('image')) {
            $files = $request->file('image');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/certificate/$data"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename = "certificate-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->image = $filename;
            $files->move($destinationpath, $filename);
        }

        $data->save();

        $data->update($request->except('image')); // Exclude the 'image' field from the update

        return redirect()->route('Clients.index')->with('success', 'Client updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data= Client::find($id);
        $data->delete();
        return redirect()->route('Clients.index',compact('data'));
    }


    public function updatetitle8(Request $request)
    {
        $data = Title::find(13);
        $data->update($request->all());
        $data->save();
        return redirect()->route('Clients.index')->with('success', 'Successfully Update.');
    } 

    public function show13()
    {
        $data = DB::table('titles')->select('*')->where('id', 13)->first();
        return view('admin.Clients.show', compact('data'));
    }


}
