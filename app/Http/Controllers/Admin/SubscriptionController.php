<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionModule;
use App\DataTables\SubscriptionDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Toastr;
use App\Models\Course;

class SubscriptionController extends Controller
{
    public function index(SubscriptionDataTable $dataTable){
        return $dataTable->render('backend.admin.subscription_module.index');
    }

     public function create()
    {    
        $courses = Course::all();    
        return view('backend.admin.subscription_module.create',compact('courses'));
    }

    public function store(Request $request)
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ]);
        }

        $request->validate([
           'module_name'            => 'required|string|max:255|unique:subscription_module,module_name',
             'course_id'      => 'nullable|exists:courses,id',
        ]);

        DB::beginTransaction();
        try {

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('subscriptions/thumbnails', 'public');
            }
                        

            $module = SubscriptionModule::create([
                'module_name'             => $request->module_name,
                'price_inr'              => $request->price_inr ?? 0,
                'price_usd'              => $request->price_usd ?? 0,
                'start_date'              => $request->start_date ?? '',
                'end_date'              => $request->end_date ?? '',
                'image'         => $imagePath,
                'description' => strip_tags($request->short_description),
                  'course_id'              => $request->course_id,
            ]);

            DB::commit();

            Toastr::success(__('create_successful'));

            return response()->json([
                'success' => __('create_successful'),
                'route'   => route('admin.subscriptions.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            DB::rollBack();

            Log::error('Subscriptions module Store Error', [
                'error'   => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($id)
    {
        try {
            $module = SubscriptionModule::findOrFail($id);
            $courses = Course::all();
            return view('backend.admin.subscription_module.edit', compact('module','courses'));
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Toastr::error($e->getMessage());
            return back();
        }
    }

    // update module
    public function update(Request $request, $id)
    {
        if (config('app.demo_mode')) {
            Toastr::info(__('this_function_is_disabled_in_demo_server'));
            return back();
        }

        $request->validate([
             'module_name'             => 'required|string|max:255',
            'course_id'      => 'nullable|exists:courses,id',   
        ]);

        try {
            DB::beginTransaction();

            $module = SubscriptionModule::findOrFail($id);
           
            $module->module_name             = $request->module_name;
            $module->price_inr             = $request->price_inr;
            $module->price_usd         = $request->price_usd;            
            $module->start_date         = $request->start_date;            
            $module->end_date         = $request->end_date;            
            $module->description        = strip_tags($request->short_description);
             $module->course_id         = $request->course_id;     
            
            if ($request->hasFile('image')) {
                if ($module->image && Storage::disk('public')->exists($module->image)) {
                    Storage::disk('public')->delete($module->image);
                }
                $module->image = $request->file('image')->store('subscriptions/thumbnails', 'public');
            }
            
            $module->save();

            DB::commit();

            Toastr::success(__('update_successful'));

            return response()->json([
                'success' => __('update_successful'),
                'route'   => route('admin.subscriptions.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            DB::rollBack();
            Log::error('Module Update Error', [
                'error'   => $e->getMessage(),
                'request' => $request->all(),
            ]);
            Toastr::error($e->getMessage());
            return back()->withInput();
        }
    }

    public function destroy($id)
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ]);
        }

        try {
            $module = SubscriptionModule::findOrFail($id);

            $module->delete();

            Toastr::success(__('delete_successful'));
            return response()->json([
                'status'   => 'success',
                'message'  => __('delete_successful'),
                'title'    => __('success'),
                'redirect' => route('admin.subscriptions.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Log::error('Module Delete Error', [
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => __('error'),
            ]);
        }
    }
}
