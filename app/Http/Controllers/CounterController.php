<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CounterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Counter::all();
        return view('admin.Counter.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Counter::all();
        return view('admin.Counter.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = new Counter();
          $data->fill($request->all());
        if ($request->hasfile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/banners'), $filename);
            $data->image = $filename;

            $data->save();

                return redirect()->route('counter.index')->with('success', 'counter created successfully.');
        }
       

    }

    /**
     * Display the specified resource.
     */
    public function show(counter $About)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {


        $data = Counter::find($id);
        return view('admin.Counter.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
        $data = Counter::find($id);
    $filename = "";
    $destination = public_path('Backend/images/banners');
    if ($request->hasfile('image')) {
        $file = $request->file('image');

        // Remove old image
        $userImage = public_path("Backend/images/banners/{$data->image}");
        if (file_exists($userImage)) {
            unlink($userImage);
        }

        // Upload Image
        $filename = "banner-" . strtotime(date('d-m-Y h:i:s')) . "." . $file->getClientOriginalExtension();
        $file->move($destination, $filename);
        $data->image = $filename;
    }

    $data->update($request->except('image'));
        $data->save();



        return redirect()->route('counter.index')->with('success', 'counter updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data=Counter::find($id);
        $data->delete();
        return redirect()->route('counter.index',compact('data'));
    }
}


