<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\SkillDevelopmentCoursesDataTable;
use App\Models\SkillDevelopmentCourse;
use App\Models\SkillCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Vimeo\Vimeo;
use Toastr;

class SkillDevelopmentController extends Controller
{
    public function index(SkillDevelopmentCoursesDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.skill.index');
    }

    public function create()
    {
        $categories = SkillCategory::where('status', 1)->get();
        return view('backend.admin.skill.create', compact('categories'));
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
        'category'          => 'required|array|min:1',
        'category.*'        => 'integer|exists:skill_categories,id',
        'video_option'      => 'required|string',
        'video_url'         => 'nullable|url', // will hold Vimeo URL if uploaded
    ]);

    DB::beginTransaction();

    try {
        $slug = $this->generateUniqueSlug($request->title);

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

        // ⚙️ Create Skill record
        $skill = SkillDevelopmentCourse::create([
            'title'       => $request->title,
            'slug'        => $slug,
            'video_url'   => $videoLink,
            'description' => strip_tags($request->short_description),
            'category'    => $request->category,
            'video_type'  => $video_type,
        ]);

        DB::commit();


        Toastr::success(__('create_successful'));

        return response()->json([
            'success' => __('create_successful'),
            'route'   => route('admin.skill.index'),
        ]);
    } catch (\Throwable $e) {
        DB::rollBack();

        storeSystemLog($e->getMessage(), $e->getTraceAsString(), __METHOD__);

        Log::error('Skill Store Error', [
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
            $skill = SkillDevelopmentCourse::findOrFail($id);
            $categories = SkillCategory::where('status', 1)->get();

            // Decode the category field into array
            $selectedCategories = is_array($skill->category)
                ? $skill->category
                : json_decode($skill->category, true) ?? [];

            return view('backend.admin.skill.edit', compact('skill', 'categories', 'selectedCategories'));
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



    public function update(Request $request, $id)
    {
        if (config('app.demo_mode')) {
            Toastr::info(__('this_function_is_disabled_in_demo_server'));
            return back();
        }

        $request->validate([
            'title'             => 'required|string|max:255',
            'video_url'         => 'required|url',
            'short_description' => 'required|string',
            'category'          => 'required|array|min:1',
            'category.*'        => 'integer|exists:skill_categories,id',
        ]);

        try {
            DB::beginTransaction();

            $skill = SkillDevelopmentCourse::findOrFail($id);

            $skill->title             = $request->title;
            $skill->slug              = $this->generateUniqueSlug($request->title, $skill->id);
            $skill->video_url         = $request->video_url;
            $skill->description        = strip_tags($request->short_description);
            $skill->category          = $request->category;

            $skill->save();

            DB::commit();

            Toastr::success(__('update_successful'));

            return response()->json([
                'success' => __('update_successful'),
                'route'   => route('admin.skill.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            DB::rollBack();
            Log::error('Skill Update Error', [
                'error'   => $e->getMessage(),
                'request' => $request->all(),
            ]);
            Toastr::error($e->getMessage());
            return back()->withInput();
        }
    }

    public function checkOrInsertCategory(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $title = trim($request->title);

        $existing = SkillCategory::where('title', $title)->first();
        if ($existing) {
            return response()->json([
                'success' => true,
                'id' => $existing->id,
                'title' => $existing->title,
            ]);
        }

        $category = SkillCategory::create([
            'title' => $title,
            'status' => 1,
        ]);

        return response()->json([
            'success' => true,
            'id' => $category->id,
            'title' => $category->title,
        ]);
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
            $skill = SkillDevelopmentCourse::findOrFail($id);

            if ($skill->thumbnail && Storage::disk('public')->exists($skill->thumbnail)) {
                Storage::disk('public')->delete($skill->thumbnail);
            }

            $skill->delete();

            Toastr::success(__('delete_successful'));
            return response()->json([
                'status'   => 'success',
                'message'  => __('delete_successful'),
                'title'    => __('success'),
                'redirect' => route('admin.skill.index'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Log::error('Skill Delete Error', [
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

        while (SkillDevelopmentCourse::where('slug', $slug)->when($id, fn($q) => $q->where('id', '!=', $id))->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

   public function createUploadLink(Request $request)
{
    $request->validate([
        'video_size' => 'required|numeric',
        'video_name' => 'required|string|max:255',
        'title' => 'nullable|string|max:255',
        'description' => 'nullable|string',
    ]);

    try {
        $vimeo = new Vimeo(
                    env('VIMEO_CLIENT_ID'),
                    env('VIMEO_CLIENT_SECRET'),
                    env('VIMEO_ACCESS_TOKEN')  // Personal access token with upload scope
                );

        // Create upload link + metadata
        $response = $vimeo->request('/me/videos', [
            'upload' => [
                'approach' => 'tus',
                'size' => $request->video_size,
            ],
            'name' => $request->title ?? $request->video_name,
            'description' => $request->description ?? '',
        ], 'POST');

         $videoUri = $response['body']['uri']; 
         $videoId  = str_replace('/videos', '', $videoUri);

        return response()->json([
            'upload_link' => $response['body']['upload']['upload_link'],
            'video_uri' => $videoId,
        ]);
    } catch (\Exception $e) {
        \Log::error('Vimeo upload link error: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
}

}