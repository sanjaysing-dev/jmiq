<?php

namespace App\Http\Controllers\admin;

use App\Models\ManageTestCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageTestCategoryController extends Controller
{
    public function index()
    {
        $categories = ManageTestCategory::paginate(10); 

        return view('backend.admin.manage-test-category.index', compact('categories'));    
    }

    public function create()
    {
        
        return view('backend.admin.manage-test-category.create');
    }

    public function store(Request $request)
    {
        //echo "<pre>"; print_r($request->all()); exit;
        $request->validate([
            'name' => 'required|string|max:191|unique:manage_categories,name',
        ]);

        ManageTestCategory::create($request->all());

        return redirect()->route('manage-test-category.index')->with('success', 'Category created successfully!');
    }

    public function edit($id)
    {
        $category = ManageTestCategory::findOrFail($id);
        return view('backend.admin.manage-test-category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:191',
        ]);

        $category = ManageTestCategory::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('manage-test-category.index')->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = ManageTestCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('manage-test-category.index')->with('success', 'Category deleted successfully!');
    }
}
