<?php

namespace App\Http\Controllers;

use App\Http\Requests\WhyChoose\WhyChooseStoreRequest;
use App\Http\Requests\WhyChoose\WhyChooseUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\why_choose_us;
use App\Models\Title;
use File;

class Why_choose_usController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('why_choose_uses')->select('*')->get();
        return view('admin.wcs.list',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = why_choose_us::all();
        return view('admin.wcs.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $data = new why_choose_us();
    //     $data->fill($request->all());
    //     $destinationPath = public_path('/Backend/images/whychooseus');
    //     if ($request->hasfile('image')) {
    //             $file = $request->file('image');
    //             $filename = date('YmdHi') . $file->getClientOriginalName();
    //             $file->move(public_path('/Backend/images/whychooseus'), $filename);
    //             $data->image = $filename;
    //     }
    
    //     $data->save();
    //   return redirect()->route('wcs.index')->with('success', 'USP created successfully.');
    // }
    
    // Store
    public function store(WhyChooseStoreRequest $request)
    {
        $data = new why_choose_us();
        $data->fill($request->all());
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/whychooseus'), $filename);
            $data->image = $filename;
        }
    
        $data->save();
    
        return redirect()->route('wcs.index')->with('success', 'USP created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show2()
    {
        $data = DB::table('titles')->select('*')->where('id', 2)->first();
        return view('admin.wcs.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = why_choose_us::find($id);
        return view('admin.wcs.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, string $id)
    // {
    //     $validator = \Validator::make($request->all(), [
    //         'title' => 'required',
    //         'description' => 'required',
    //         'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //     ]);

    //         $data = why_choose_us::find($id);
    //         $filename = "";
    //         $destinationPath = public_path('Backend/images/whychooseus/');
    //         if ($request->hasFile('image')) {
    //             $files = $request->file('image');
    //             //Remove Old Image    
    //             $usersImage = public_path("Backend/images/whychooseus/$data->image"); // get previous image from folder
    //             if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //             }
    //             //Upload Image
    //             $filename="whychooseus-".strtotime(date('d-m-Y h:i:s')).".".$files->getClientOriginalExtension();
    //             $data->image = $filename;
    //             $files->move($destinationPath,$filename);
    //         }
            
    //     $data->save();

    //     $data->update($request->except('image')); // Exclude the 'image' field from the update

    //     return redirect()->route('wcs.index')->with('success', 'wcs updated successfully');
    // }
    
    // Update
    public function update(WhyChooseUpdateRequest $request, $id)
    {
        $data = why_choose_us::find($id);
    
        if ($request->hasFile('image')) {
            // Remove old image
            $oldImage = public_path("Backend/images/whychooseus/{$data->image}");
            if (\File::exists($oldImage)) {
                \File::delete($oldImage);
            }
    
            $file = $request->file('image');
            $filename = "whychooseus-" . time() . "." . $file->getClientOriginalExtension();
            $file->move(public_path('Backend/images/whychooseus'), $filename);
            $data->image = $filename;
        }
    
        $data->update($request->except('image'));
    
        return redirect()->route('wcs.index')->with('success', 'USP updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data=why_choose_us::find($id);
        $data->delete();
        return redirect()->route('wcs.index',compact('data'));
    }
    public function updatetitle2(Request $request)
    {
        $data = Title::find(2);
        $data->update($request->all());
        $data->save();
        return redirect()->route('wcs.index')->with('success', 'Successfully Update.');
    }
    // public function update3(Request $request)
    // {
    //     $data = Title::find(3);
    //     $data->update($request->all());
    //     $data->save();
    //     return redirect()->route('wcs.index')->with('success', 'Successfully Update.');
    // } 
    
    public function update3(Request $request)
    {
        // Validate the request
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
        ]);
    
        $data = Title::find(3);
        
        if (!$data) {
            return redirect()->route('wcs.index')->with('error', 'Title not found.');
        }
    
        // Update with correct column names
        $data->title = $request->title;
        $data->sub_title = $request->subtitle; // Fixed: map subtitle to sub_title
        $data->save();
    
        // Clear cache if you're using query caching
        \Cache::forget('title_3');
        
        return redirect()->route('wcs.index')->with('success', 'Title updated successfully.');
    }
    // public function show3()
    // {
    //     $data = DB::table('titles')->select('*')->where('id', 3)->first();
    //     return view('admin.wcs.show', compact('data'));
    // }
    
    public function show3()
    {
        $data = Title::find(3); // Use Eloquent instead of DB query
        
        if (!$data) {
            return redirect()->route('wcs.index')->with('error', 'Title not found.');
        }
        
        return view('admin.wcs.show', compact('data'));
    }
}
