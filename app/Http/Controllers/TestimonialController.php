<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\Title;
use Illuminate\Support\Facades\DB;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonial = Testimonial::all();
        return view('admin.Testimonials.list', compact('testimonial'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $testimonial = Testimonial::all();
      return view('admin.Testimonials.create',compact('testimonial'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $testimonial = new Testimonial();
       $testimonial->fill($request->all());
       if($request->hasfile('image')){
        $file = $request->file('image');
        $filename = date('YmdHi').$file->getClientOriginalName();
        $file->move(public_path('/Backend/images/testimonial'),$filename);
        $testimonial->image = $filename;
       }
       $testimonial->save();
       return redirect()->route('testimonials.index')->with('success','Testimonial created successfully.');


    }

    /**
     * Display the specified resource.
     */
    public function show(Testimonial $testimonial)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       $testimonial = Testimonial::find($id);
       return view('admin.Testimonials.edit',compact('testimonial'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::find($id);
        $filename = "";
        $destination = public_path('Backend/images/testimonial');
        if($request->hasfile('image')){
            $file = $request->file('image');

            //Remove old image
            $userImage = public_path("Backend/images/testimonial/{$testimonial->image}");
            if(file_exists($userImage)){
                unlink($userImage);
            }

            //Upload Image
            $filename = "testimonial-".strtotime(date('d-m-Y h:i:s')).".".$file->getClientOriginalExtension();
            $file->move($destination,$filename);
            $testimonial->image = $filename;


        }

        $testimonial->update($request->except('image'));
        return redirect()->route('testimonials.index')->with('success','Testimonial updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('Testimonial.index',compact('testimonial'));
    }
    public function update4(Request $request)
    {
        $data = Title::find(4);
        $data->update($request->all());
        $data->save();
        return redirect()->route('testimonials.index')->with('success', 'Successfully Update.');
    } 
    public function show4()
    {
        $data = DB::table('titles')->select('*')->where('id', 4)->first();
        return view('admin.Testimonials.show', compact('data'));
    }
}
