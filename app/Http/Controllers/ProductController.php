<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Models\Title;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    // public function index()
    // {
    //     $data = Product::all();
    //     $category = DB::table('products')
    //         ->join('categories', 'categories.id', 'products.category_id')
    //         ->select('*')
    //         ->get();

    //     return view('admin.Product.list', compact('data', 'category'));
    // }
    
    public function index()
    {
        // Paginate products (10 per page)
        $data = Product::paginate(10);
        
        // Get categories for joining (unchanged)
        $category = DB::table('products')
            ->join('categories', 'categories.id', 'products.category_id')
            ->select('*')
            ->get();

        return view('admin.Product.list', compact('data', 'category'));
    }

    public function create()
    {
        $data = Product::all();
        $category = DB::table('categories')->select('*')->get();

        return view('admin.Product.create', compact('data', 'category'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = new Product();
        $data->fill($request->validated());
        $destinationPath = public_path('/Backend/images/products');

        // Handle image upload with dimension validation
        $multi_i = [];
        if ($request->hasFile('image')) {
            $files = $request->file('image');
            foreach ($files as $file) {
                // Validate image dimensions
                [$width, $height] = getimagesize($file);
                if ($width < 100 || $height < 100) {
                    return redirect()->back()->withErrors(['image' => 'Image dimensions must be at least 100x100 pixels.'])->withInput();
                }

                $filename = "ProductMulti-" . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($destinationPath, $filename);
                $multi_i[] = $filename;
            }
            $data->image = implode('|', $multi_i);
        }

        $data->save();

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }

    public function show10()
    {
        $data = DB::table('titles')->select('*')->where('id', 10)->first();
        return view('Backend.Product.show', compact('data'));
    }

    public function updatetitle10(UpdateProductRequest $request)
    {
        $data = Title::findOrFail(10);
        $data->update($request->validated());
        $data->save();
        return redirect()->route('product.index')->with('success', 'Successfully Updated.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = DB::table('categories')->select('id', 'category_name')->get();
        $selectedCategory = DB::table('categories')
            ->select('categories.id', 'categories.category_name')
            ->join('products', 'categories.id', 'products.category_id')
            ->where('products.id', $id)
            ->first();

        return view('admin.Product.edit', compact('product', 'categories', 'selectedCategory'));
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $destination = public_path('Backend/images/products/');
        $existingImages = explode('|', $product->image ?? '');

        // Handle new images with dimension validation
        if ($request->hasFile('image')) {
            $newImages = [];
            foreach ($request->file('image') as $file) {
                // Validate image dimensions
                [$width, $height] = getimagesize($file);
                if ($width < 100 || $height < 100) {
                    return redirect()->back()->withErrors(['image' => 'Image dimensions must be at least 100x100 pixels.'])->withInput();
                }

                $filename = "frpapp-" . uniqid() . "." . $file->getClientOriginalExtension();
                $file->move($destination, $filename);
                $newImages[] = $filename;
            }
            $allImages = array_merge($existingImages, $newImages);
            $product->image = implode('|', $allImages);
        }

        $product->update($request->validated());

        return redirect()->route('product.index')->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        // Delete associated images
        $destination = public_path('Backend/images/products/');
        $images = explode('|', $product->image ?? '');
        foreach ($images as $image) {
            if (File::exists($destination . $image)) {
                File::delete($destination . $image);
            }
        }

        $product->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }
}