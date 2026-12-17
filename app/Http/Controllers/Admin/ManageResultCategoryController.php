<?php

namespace App\Http\Controllers\admin;

use App\Models\ManageResultCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\TestResultDataTable;

class ManageResultCategoryController extends Controller
{
    public function index()
    {
        $categories = ManageResultCategory::paginate(10); 
        return view('backend.admin.manage-result-category.index', compact('categories'));    
    }

    public function create()
    {        
        return view('backend.admin.manage-result-category.create');
    }

    public function store(Request $request)
    {
        //echo "<pre>"; print_r($request->all()); exit;
        $request->validate([
            'name' => 'required|string|max:191|unique:manage_categories,name',
        ]);

        ManageResultCategory::create($request->all());
        return redirect()->route('result-category.index')->with('success', 'Category created successfully!');
    }

    public function edit($id)
    {
        $category = ManageResultCategory::findOrFail($id);
        return view('backend.admin.manage-result-category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:191',
        ]);

        $category = ManageResultCategory::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('result-category.index')->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = ManageResultCategory::findOrFail($id);
        $category->delete();
        return redirect()->route('result-category.index')->with('success', 'Category deleted successfully!');
    }
}
