<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\DoTestDataTable;
use App\Http\Controllers\Controller;
use App\Models\ManageTest;
use App\Models\ManageTestCategory;
use App\Models\TestSection;
use App\Repositories\CourseRepository;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminManageTestController extends Controller
{
   
    public function index(DoTestDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.manage-test.index');
    }

     public function create()
    {
        $manageTestcategory = ManageTestCategory::get(); 
        return view('backend.admin.manage-test.create', compact('manageTestcategory'));
    }
     public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:191',
            'duration'        => 'required|integer',
            'category_id'      => 'required|exists:manage_test_category,id',
        ]);

        ManageTest::create([
            'name'            => $request->name,
            'duration'        => $request->duration,
            'category_id'     => $request->category_id,
            'created_by'      => auth()->id()
        ]);

        Toastr::success(__('create_successful'));

        return response()->json([
            'success' => true,
            'route'   => route('manage-test.index'),
        ]);
    }

    public function show($id)
    {
        //
    }
   

     public function edit(ManageTest $test)
    {
         $manageTestcategory = ManageTestCategory::get(); 
         return view('backend.admin.manage-test.edit', compact('test','manageTestcategory'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name'            => 'required|string|max:191',
        'description'     => 'nullable|string',
        'category_id'      => 'required|exists:manage_test_category,id',
        'duration'        => 'required|integer',
        'total_questions' => 'required|integer',
        'total_sections'  => 'required|integer',
        'total_points'    => 'required|integer',
        'candidate_count' => 'required|integer',
        'status'          => 'required|in:draft,published,archived',
        'is_active'       => 'required|boolean',
    ]);

    $test = ManageTest::findOrFail($id);
    $test->update($request->all());

    Toastr::success(__('update_successful'));
        return response()->json([
            'success' => __('update_successful'),
            'route'   => route('manage-test.index'),
        ]);
}

    public function destroy(ManageTest $test)
    {
        $test->delete();
        Toastr::success(__('delete_successful'));
        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('manage-test.index'),
        ]);
    }
}
