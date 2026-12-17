<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\CareerLanguageTrainingDataTable;
use App\Models\CareerLanguageTraining;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Vimeo\Vimeo;
use Toastr;

class LanguageTrainingController extends Controller
{
    public function index(CareerLanguageTrainingDataTable $dataTable){
        return $dataTable->render('backend.admin.career-program.language-training.index');
    }

    public function create()
    {        
        return view('backend.admin.career-program.language-training.create');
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
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string',
           'video'             =>  'nullable|max:512000', 
        ]);

        DB::beginTransaction();
        try {
            

            $slug = $this->generateUniqueSlug($request->title);

            // vimeo video
           
            $videoLink = null;

            
            if($request->video_option == 'youtube-link'){
                $video_type = 'youtube';
                $videoLink=$request->video_url;
            }
            else if($request->video_option == 'vimeo-link'){
                $video_type = 'vimeo';
                $videoLink=$request->video_url;
            }
            else if($request->video_option == 'upload-video'){
                $video_type = 'upload';
                $videoLink=$request->video_urlvimeo;
            }

           
            $module = CareerLanguageTraining::create([
                'title'             => $request->title,
                'slug'              => $slug,
                'video_path'         => $videoLink,
                'description' => strip_tags($request->short_description),
                'video_type'          => $video_type, 
            ]);

            DB::commit();

            Toastr::success(__('create_successful'));

            return response()->json([
                'success' => __('create_successful'),
                'route'   => route('admin.career-language-training.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            DB::rollBack();

            Log::error('Training module Store Error', [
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
            $module = CareerLanguageTraining::findOrFail($id);

            return view('backend.admin.career-program.language-training.edit', compact('module'));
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
            'title'             => 'required|string|max:255',
            'video_path'         => 'required|url',
            'short_description' => 'required|string', 
        ]);

        try {
            DB::beginTransaction();

            $module = CareerLanguageTraining::findOrFail($id);

            $module->title             = $request->title;
            $module->slug              = $this->generateUniqueSlug($request->title, $module->id);
            $module->video_path         = $request->video_path;            
            $module->description        = strip_tags($request->short_description);
            
            if ($request->hasFile('thumbnail')) {
                if ($module->thumbnail && Storage::disk('public')->exists($module->thumbnail)) {
                    Storage::disk('public')->delete($module->thumbnail);
                }
                $module->thumbnail = $request->file('thumbnail')->store('career-language-training/thumbnails', 'public');
            }
            
            $module->save();

            DB::commit();

            Toastr::success(__('update_successful'));

            return response()->json([
                'success' => __('update_successful'),
                'route'   => route('admin.career-language-training.index'),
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

    // delete module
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
            $module = CareerLanguageTraining::findOrFail($id);

            $module->delete();

            Toastr::success(__('delete_successful'));
            return response()->json([
                'status'   => 'success',
                'message'  => __('delete_successful'),
                'title'    => __('success'),
                'redirect' => route('admin.career-language-training.index'),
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


    // Helper function to create unique slugs
    private function generateUniqueSlug($title, $id = null)
    {
        $slug = \Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (CareerLanguageTraining::where('slug', $slug)->when($id, fn($q) => $q->where('id', '!=', $id))->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

     
}