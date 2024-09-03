<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::all();
        return view('admin.categories.category', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Category::all();
        return view('admin.categories.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $data = new Category();
        $data->fill($request->all());
        if ($request->hasfile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/category'), $filename);
            $data->image = $filename;
        }  
        
        if ($request->hasfile('icon')) {
            $file = $request->file('icon');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/category'), $filename);
            $data->icon = $filename;
        }  
        $data->save();

        return redirect()->route('category.index')->with('success', 'Product created successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Category $About)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = Category::find($id);
        return view('admin.categories.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */

   

  public function update(Request $request, $id)
    {
        $data = Category::find($id);

        $filename = "";
        $destinationpath = public_path('/Backend/images/category/');
        if ($request->hasFile('image')) {
            $files = $request->file('image');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/category/$data"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename = "Blog-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->image = $filename;
            $files->move($destinationpath, $filename);
        }
        
        $filename1 = "";
        $destinationpath1 = public_path('/Backend/images/category/');
        if ($request->hasFile('icon')) {
            $files = $request->file('icon');
            //Remove Old Image
            $usersImage = public_path("/Backend/images/category/$data"); // get previous image from folder
            if (File::exists($usersImage)) {
                File::delete($usersImage);
            }
            //Upload Image
            $filename1 = "Blog-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
            $data->icon = $filename1;
            $files->move($destinationpath1, $filename1);
        }
        $data->save();

        $data->update($request->except('image','icon')); 
        
        return redirect()->route('category.index')->with('success', 'category updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data=Category::find($id);
        $data->delete();
        return redirect()->route('category.index',compact('data'));
    }
    public function update1(Request $request)
    {
        $data = Title::find(1);
        $data->update($request->all());
        $data->save();
        return redirect()->route('category.index')->with('success', 'Successfully Update.');
    } 
    public function show1()
    {
        $data = DB::table('titles')->select('*')->where('id', 1)->first();
        return view('admin.categories.show', compact('data'));
    }
}


