<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategorySpecification;
use App\Models\Title;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::all();
        return view('admin.categories.category', compact('category'));
    }

    public function create()
    {
        $data = Category::all();
        return view('admin.categories.create', compact('data'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = new Category();
        $data->fill($request->except('image','icon'));
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/category'), $filename);
            $data->image = $filename;
        }
    
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/category'), $filename);
            $data->icon = $filename;
        }
    
        $data->save();
    
        return redirect()->route('category.index')->with('success', 'Category created successfully.');
    }

    public function show(Category $About)
    {
        //
    }

    public function edit($id)
    {
        $data = Category::with('specifications')->find($id);
        return view('admin.categories.edit', compact('data'));
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $data = Category::find($id);
        $data->fill($request->except('image','icon'));
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/category'), $filename);
            $data->image = $filename;
        }
    
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/Backend/images/category'), $filename);
            $data->icon = $filename;
        }
    
        $data->save();
    
        return redirect()->route('category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $data = Category::find($id);
        $data->delete();
        return redirect()->route('category.index',compact('data'));
    }

    public function update1(Request $request)
    {
        $data = Title::find(1);
        $data->update($request->all());
        $data->save();
        return redirect()->route('category.index')->with('success', 'Category Title Successfully Updated.');
    } 

    public function show1()
    {
        $data = DB::table('titles')->select('*')->where('id', 1)->first();
        return view('admin.categories.show', compact('data'));
    }

    // Specification Management
    public function manageSpecifications($categoryId)
    {
        $category = Category::with('specifications')->findOrFail($categoryId);
        return view('admin.categories.specifications', compact('category'));
    }

    public function storeSpecification(Request $request, $categoryId)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required|string',
            'dimension' => 'required|string',
            'specification' => 'nullable|string',
            'packaging' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'createSpec')
                ->withInput();
        }
    
        CategorySpecification::create([
            'category_id' => $categoryId,
            'description' => $request->description,
            'dimension' => $request->dimension,
            'specification' => $request->specification,
            'packaging' => $request->packaging,
            'sort_order' => CategorySpecification::where('category_id', $categoryId)->max('sort_order') + 1
        ]);
    
        return redirect()->back()->with('success', 'Specification added successfully.');
    }

    // public function updateSpecification(Request $request, $id)
    // {
    //     $spec = CategorySpecification::findOrFail($id);
    //     $spec->update($request->all());
    //     return redirect()->back()->with('success', 'Specification updated successfully.');
        
    // }
    
    public function updateSpecification(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required|string',
            'dimension' => 'required|string',
            'specification' => 'nullable|string',
            'packaging' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'editSpec')
                ->with('edit_spec_id', $id)  // This is critical!
                ->withInput();
        }
    
        $spec = CategorySpecification::findOrFail($id);
        $spec->update([
            'description' => $request->description,
            'dimension' => $request->dimension,
            'specification' => $request->specification,
            'packaging' => $request->packaging,
        ]);
        
        return redirect()->back()->with('success', 'Specification updated successfully.');
    }
    
    public function deleteSpecification($id)
    {
        CategorySpecification::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Specification deleted successfully.');
    }
}