<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\Techonology;
use App\Models\Technology;
use Brian2694\Toastr\Facades\Toastr;

class TechnologyController extends Controller
{
   public function index(Techonology $dataTable)
    {
        $dataTable->setActionView('backend.company.technology.action');
        return $dataTable->render('backend.company.technology.index');
    }

    public function create()
    {
        return view('backend.company.technology.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:technologies,name',
        ]);

        Technology::create([
            'name' => $request->name
        ]);

         Toastr::success(__('create_successful'));

        return response()->json([
            'success' => true,
            'route'   => route('company.technologies.index'),
        ]);

    }

    public function edit(Technology $technology)
    {
        return view('backend.company.technology.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:technologies,name,' . $technology->id,
        ]);

        $technology->update([
            'name' => $request->name
        ]);

         Toastr::success(__('update_successful'));

        return response()->json([
            'success' => true,
            'route'   => route('company.technologies.index'),
        ]);

    }

    public function destroy(Technology $technology)
    {
        $technology->delete();

         Toastr::success(__('delete_successful'));
        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('company.technologies.index'),
        ]);

    }
}
