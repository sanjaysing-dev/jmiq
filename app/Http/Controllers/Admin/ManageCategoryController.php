<?php

namespace App\Http\Controllers\Admin;
use App\Models\ManageCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function index()
    {
        $categories = ManageCategory::paginate(10); // per page 10 records

    return view('backend.admin.manage-categories.index', compact('categories'));    
}

    public function create()
    {
        
        return view('backend.admin.manage-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191|unique:manage_categories,name',
        ]);

        ManageCategory::create($request->all());

        return redirect()->route('manage-questions.index')->with('success', 'Category created successfully!');
    }

    public function edit($id)
    {
        $category = ManageCategory::findOrFail($id);
        return view('backend.admin.manage-categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:191',
        ]);

        $category = ManageCategory::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('manage-categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = ManageCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('manage-categories.index')->with('success', 'Category deleted successfully!');
    }
}
