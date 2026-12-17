<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManageSubCategory;
use App\Models\ManageCategory;

class ManageSubCategoryController extends Controller
{
    public function index()
    {
        $categories = ManageSubCategory::paginate(10);
        return view('backend.admin.manage-sub-categories.index', compact('categories'));    
    }

    public function create()
    {
        $categories = ManageCategory::get();
        return view('backend.admin.manage-sub-categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:manage_categories,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        ManageSubCategory::create($request->only(['category_id', 'name', 'description']));

        return redirect()
            ->route('manage-sub-categories.index')
            ->with('success', 'Sub Category created successfully!');
    }


    public function edit($id)
    {
        $mainCategories = ManageCategory::get();
        $category = ManageSubCategory::findOrFail($id);
        return view('backend.admin.manage-sub-categories.edit', compact('category', 'mainCategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:manage_categories,id',
            'name'        => 'required|string|max:191',
            'description' => 'nullable|string'
        ]);

        $subcategory = ManageSubCategory::findOrFail($id);

        $subcategory->update($request->only(['category_id', 'name', 'description']));

        return redirect()
            ->route('manage-sub-categories.index')
            ->with('success', 'Sub Category updated successfully!');
    }


    public function destroy($id)
    {
        $category = ManageSubCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('manage-sub-categories.index')->with('success', 'Category deleted successfully!');
    }
}
