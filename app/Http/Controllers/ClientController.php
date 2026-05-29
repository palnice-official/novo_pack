<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Title;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Requests\Clients\StoreClientRequest;
use App\Http\Requests\Clients\UpdateClientRequest;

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
    public function store(StoreClientRequest $request)
    {
        $data = new Client();
        $data->fill($request->validated());
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . '_' . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/certificate'), $filename);
            $data->image = $filename;
        }
    
        $data->save();
    
        return redirect()->route('Clients.index')->with('success', 'Client created successfully.');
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
    public function update(UpdateClientRequest $request, $id)
    {
        $data = Client::findOrFail($id);
        $validated = $request->validated();
    
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($data->image && File::exists(public_path("/Backend/images/certificate/{$data->image}"))) {
                File::delete(public_path("/Backend/images/certificate/{$data->image}"));
            }
    
            // Upload new image
            $file = $request->file('image');
            $filename = "certificate-" . time() . "." . $file->getClientOriginalExtension();
            $file->move(public_path('/Backend/images/certificate/'), $filename);
            $validated['image'] = $filename;
        }
    
        $data->update($validated);
    
        return redirect()->route('Clients.index')->with('success', 'Client updated successfully.');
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
        $data = Title::find(6);
    
        if (!$data) {
            return redirect()->route('Clients.index')->with('error', 'Title not found.');
        }
    
        $data->update($request->all());
    
        return redirect()->route('Clients.index')->with('success', 'Title Successfully Updated.');
    }

    public function show13()
    {
        $data = Title::find(6);
    
        if (!$data) {
            return redirect()->route('Clients.index')->with('error', 'Title not found.');
        }
    
        return view('admin.Clients.show', compact('data'));
    }

}
