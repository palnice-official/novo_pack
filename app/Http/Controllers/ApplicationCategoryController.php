<?php

namespace App\Http\Controllers;

use App\Models\ApplicationCategory;
use App\Http\Requests\StoreApplicationCategoryRequest;
use App\Http\Requests\UpdateApplicationCategoryRequest;

class ApplicationCategoryController extends Controller
{
    public function index()
    {
        $categories = ApplicationCategory::latest()->paginate(10);
        return view('admin.application-category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.application-category.create');
    }

    public function store(StoreApplicationCategoryRequest $request)
    {
        ApplicationCategory::create($request->validated());

        return redirect()
            ->route('application-category.index')
            ->with('success', 'Application Category created successfully.');
    }

    public function show(ApplicationCategory $applicationCategory)
    {
        return view('admin.application-category.show', compact('applicationCategory'));
    }

    public function edit(ApplicationCategory $applicationCategory)
    {
        return view('admin.application-category.edit', compact('applicationCategory'));
    }

    public function update(UpdateApplicationCategoryRequest $request, ApplicationCategory $applicationCategory)
    {
        $applicationCategory->update($request->validated());

        return redirect()
            ->route('application-category.index')
            ->with('success', 'Application Category updated successfully.');
    }

    public function destroy(ApplicationCategory $applicationCategory)
    {
        $applicationCategory->delete();

        return redirect()
            ->route('application-category.index')
            ->with('success', 'Application Category deleted successfully.');
    }
}
