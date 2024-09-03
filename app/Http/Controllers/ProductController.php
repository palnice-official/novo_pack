<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Title;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data = Product::all();
        $category = DB::table('products')->join('categories' , 'categories.id' , 'products.category_id')->select('*')->get();

        return view('admin.Product.list', compact('data','category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = Product::all();
        $category = DB::table('categories')->select('*')->get();

        return view('admin.Product.create', compact('data','category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = new Product();
        $data->fill($request->all());
             $destinationPath = public_path('/Backend/images/products');

        $data->category_id = $request->input('category_id');

        $multi_i = [];
        if ($request->hasFile('image')) {
            $files = $request->file('image');
            foreach ($files as $key => $file) {
                $filename = "ProductMulti-" . strtotime(date('d-m-Y h:i:s')) . "." . $file->getClientOriginalName();
                $multi_i[] = $filename;
                $file->move($destinationPath, $filename);
            }
            $data['image'] = implode('|', $multi_i);
        }

        $data->save();

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show10()
    {
        $data = DB::table('titles')->select('*')->where('id', 10)->first();
        return view('Backend.Product.show', compact('data'));
    }
    public function updatetitle10(Request $request)
    {
        $data = Title::find(10);
        $data->update($request->all());
        $data->save();
        return redirect()->route('product.index')->with('success', 'Successfully Update.');
    } 
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::find($id);
        
        $cateogryid=$product->category_id;

        $cateogry = DB::table('products')
        ->join('categories', 'categories.id', 'products.category_id')
        ->select('categories.id', 'categories.category_name')
        ->where('products.id', $id)
        ->first();
        
        // Get categories and subcategories
        $categories = DB::table('categories')
            ->select('id', 'category_name')
            ->get();
    
        // Get the selected category for the gallery item
        $selectedCategory = DB::table('products')
            ->join('categories', 'categories.id', 'products.category_id')
            ->select('categories.id', 'categories.category_name')
            ->where('products.id', $id)
            ->first();
    
        return view('admin.Product.edit', compact('product', 'categories', 'selectedCategory'));
    }
    
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $filename = "";
        $destination = public_path('Backend/images/products/');
    
        // Handle 'multiimage' field
        if ($request->hasFile('image')) {
            $newMultiImages = [];
            $multiImages = $request->file('image');
    
            foreach ($multiImages as $multiImage) {
                $multiImageName = "frpapp-" . uniqid() . "." . $multiImage->getClientOriginalExtension();
                $multiImage->move($destination, $multiImageName);
                $newMultiImages[] = $multiImageName;
            }
    
            // Update the 'multiimage' field with the new image filenames
            $product->image = implode('|', $newMultiImages);
        }
    
        // Update the description field and other fields (excluding 'image' and 'multiimage')
        $product->update($request->except(['image']));
    
        return redirect()->route('product.index')->with('success', 'Product updated successfully');
    }
    
    public function destroy(product $product)
    {
        $product->delete();
        return redirect()->route('product.index', compact('product'));
    }
}
