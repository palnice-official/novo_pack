<?php
namespace App\Http\Controllers;
use App\Models\Footer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class FooterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $footer = Footer::first();
        return view('admin.footer.list', compact('footer'));
    }
   
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $footer = Footer::findOrFail($id);
        return view('admin.footer.list', compact('footer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $footer = Footer::findOrFail($id);

        // Validation rules
        $validator = Validator::make($request->all(), [
            'news_description' => 'required|string|min:10|max:500',
            'address' => 'required|string|min:10|max:500',
            'phone1' => 'required|digits:10|starts_with:7,8,9',
            'phone2' => 'nullable|digits:10|starts_with:7,8,9',
            'email1' => 'required|email:rfc,dns',
            'email2' => 'nullable|email:rfc,dns',
            'instagram_link' => 'nullable|url|starts_with:https://',
            'facebook_link' => 'nullable|url|starts_with:https://',
            'google_link' => 'nullable',
            'location' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'alt_tag' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keyword' => 'nullable|string|max:500',
            'meta_canonical' => 'nullable|url|starts_with:https://',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $filename = $footer->image;
        $destinationpath = public_path('/Backend/images/blogs/');

        if ($request->hasFile('image')) {
            // Remove old image
            if ($footer->image && File::exists(public_path("/Backend/images/blogs/{$footer->image}"))) {
                File::delete(public_path("/Backend/images/blogs/{$footer->image}"));
            }
            // Upload new image
            $file = $request->file('image');
            $filename = "footer-" . time() . "." . $file->getClientOriginalExtension();
            $file->move($destinationpath, $filename);
        }

        // Update footer data
        $footer->update([
            'news_description' => $request->news_description,
            'address' => $request->address,
            'phone1' => $request->phone1,
            'phone2' => $request->phone2,
            'email1' => $request->email1,
            'email2' => $request->email2,
            'instagram_link' => $request->instagram_link,
            'facebook_link' => $request->facebook_link,
            'google_link' => $request->google_link,
            'location' => $request->location,
            'image' => $filename,
            'alt_tag' => $request->alt_tag,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keyword' => $request->meta_keyword,
            'meta_canonical' => $request->meta_canonical,
        ]);

        return redirect()->route('footer.index')->with('success', 'Footer updated successfully');
    }
}