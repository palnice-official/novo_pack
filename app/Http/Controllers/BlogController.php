<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Title;
use App\Models\Blog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Requests\Blog\UpdateBlogRequest;
use App\Http\Requests\Blog\StoreBlogRequest;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Blog::all();
        return view('admin.Blog.list', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Blog::all();

        return view('admin.Blog.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $data = new Blog();
    //     $data->fill($request->all());
    //     if ($request->hasfile('image')) {
    //         $file = $request->file('image');
    //         $filename = date('YmdHi') . $file->getClientOriginalName();
    //         $file->move(public_path('/Backend/images/blogs'), $filename);
    //         $data->image = $filename;
    //     }
    //     if ($request->hasfile('banner_image')) {
    //         $file = $request->file('banner_image');
    //         $filename = date('YmdHi') . $file->getClientOriginalName();
    //         $file->move(public_path('/Backend/images/blogs'), $filename);
    //         $data->banner_image = $filename;
    //     }
       
    //     $data->save();
    //     return redirect()->route('Blog.index')->with('success', 'Blog created successfully.');
    // }
    public function store(StoreBlogRequest $request)
    {
        $data = new Blog();
        $data->fill($request->validated());
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            // Validate dimensions (710x300px)
            list($width, $height) = getimagesize($file);
            if ($width < 710 || $height < 300) {
                return back()->withErrors(['image' => 'Image dimensions must be at least 710x300 pixels.'])->withInput();
            }
            $file->move(public_path('/Backend/images/blogs'), $filename);
            $data->image = $filename;
        }
    
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            list($width, $height) = getimagesize($file);
            if ($width < 710 || $height < 300) {
                return back()->withErrors(['banner_image' => 'Banner image dimensions must be at least 710x300 pixels.'])->withInput();
            }
            $file->move(public_path('/Backend/images/blogs'), $filename);
            $data->banner_image = $filename;
        }
    
        $data->save();
        return redirect()->route('Blog.index')->with('success', 'Blog created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show11()
    {
        $data = DB::table('titles')->select('*')->where('id', 11)->first();
        return view('admin.Blog.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = Blog::find($id);
        return view('admin.Blog.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, $id)
    // {
    //     $data = Blog::find($id);
    //     $filename = "";
    //     $destinationpath = public_path('/Backend/images/blogs/');
    //     if ($request->hasFile('image')) {
    //         $files = $request->file('image');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/blogs/$data"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename = "Blog-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $data->image = $filename;
    //         $files->move($destinationpath, $filename);
    //     }

    //     if ($request->hasFile('banner_image')) {
    //         $files = $request->file('banner_image');
    //         //Remove Old Image
    //         $usersImage = public_path("/Backend/images/blogs/$data"); // get previous image from folder
    //         if (File::exists($usersImage)) {
    //             File::delete($usersImage);
    //         }
    //         //Upload Image
    //         $filename = "Blog-" . strtotime(date('d-m-Y h:i:s')) . "." . $files->getClientOriginalExtension();
    //         $data->banner_image = $filename;
    //         $files->move($destinationpath, $filename);
    //     }

    //     $data->save();

    //     $data->update($request->except('image', 'banner_image')); // Exclude the 'image' field from the update

    //     return redirect()->route('Blog.index')->with('success', 'Blog updated successfully');
    // }
    public function update(UpdateBlogRequest $request, $id)
    {
        $data = Blog::findOrFail($id);
        $validated = $request->validated();
    
        $destinationPath = public_path('/Backend/images/blogs/');
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Remove old image
            if ($data->image && File::exists($destinationPath . $data->image)) {
                File::delete($destinationPath . $data->image);
            }
            $filename = "Blog-" . strtotime(date('d-m-Y h:i:s')) . "." . $file->getClientOriginalExtension();
            list($width, $height) = getimagesize($file);
            if ($width < 710 || $height < 300) {
                return back()->withErrors(['image' => 'Image dimensions must be at least 710x300 pixels.'])->withInput();
            }
            $file->move($destinationPath, $filename);
            $validated['image'] = $filename;
        }
    
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            if ($data->banner_image && File::exists($destinationPath . $data->banner_image)) {
                File::delete($destinationPath . $data->banner_image);
            }
            $filename = "Blog-" . strtotime(date('d-m-Y h:i:s')) . "." . $file->getClientOriginalExtension();
            list($width, $height) = getimagesize($file);
            if ($width < 710 || $height < 300) {
                return back()->withErrors(['banner_image' => 'Banner image dimensions must be at least 710x300 pixels.'])->withInput();
            }
            $file->move($destinationPath, $filename);
            $validated['banner_image'] = $filename;
        }
    
        $data->update($validated);
        return redirect()->route('Blog.index')->with('success', 'Blog updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Blog::find($id);
        $data->delete();
        return redirect()->route('Blog.index', compact('data'));
    }
    public function updatetitle11(Request $request)
    {
        $data = Title::find(11);
        $data->update($request->all());
        $data->save();
        return redirect()->route('Blog.index')->with('success', 'Successfully Update.');
    }
    // public function update5(Request $request)
    // {
    //     $data = Title::find(5);
    //     $data->update($request->all());
    //     $data->save();
    //     return redirect()->route('Blog.index')->with('success', 'Successfully Update.');
    // } 
    // public function show5()
    // {
    //     $data = DB::table('titles')->select('*')->where('id', 5)->first();
    //     return view('admin.Blog.show', compact('data'));
    // }
    
    public function update5(Request $request)
    {
        try {
            Log::info('Update5 request received at ' . now()->format('Y-m-d H:i:s') . ':', $request->all());
            $data = Title::findOrFail(5);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'sub_title' => 'required|string|max:255',
            ]);

            $updateResult = $data->update($validated);
            if ($updateResult) {
                Log::info('Update successful for ID 5 at ' . now()->format('h:i A IST, d M Y') . ':', $data->toArray());
                return redirect()->route('Blog.index')->with('success', 'Successfully Updated at ' . now()->format('h:i A IST, d M Y'));
            } else {
                Log::warning('Update failed for ID 5 at ' . now()->format('h:i A IST, d M Y') . ':', $data->toArray());
                return redirect()->back()->with('error', 'Update failed. Please try again.');
            }
        } catch (\Exception $e) {
            Log::error('Update5 error at ' . now()->format('Y-m-d H:i:s') . ': ' . $e->getMessage(), $request->all());
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function show5()
    {
        $data = Title::findOrFail(5);
        return view('admin.Blog.show', compact('data'));
    }
}
