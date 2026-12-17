<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\PreRecordedLectureDataTable;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PreRecordedLecture;
use Illuminate\Http\Request;
use Vimeo\Vimeo;
use Brian2694\Toastr\Facades\Toastr;

class PreRecordedLectureController extends Controller
{
    public function index(PreRecordedLectureDataTable $dataTable)
    {

        return $dataTable->render('backend.admin.pre_recorded_lectures.index');
    }

    public function create()
    {
        $courses = Course::all();
        return view('backend.admin.pre_recorded_lectures.create', compact('courses'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'title'     => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'price_usd' => 'required',
            'price_inr' => 'required',
        ]);

        
    
        PreRecordedLecture::create([
            'title'       => $request->title,
            'description' => $request->description,
            'video_path'  => $request->videourl ?? '',
            'course_id'   => $request->course_id,
            'price_usd'   => $request->price_usd,
            'price_inr'   => $request->price_inr,
        ]);

        return redirect()->route('pre-recorded-lectures.index')->with('success', 'Lecture created.');

    }

    public function edit(PreRecordedLecture $pre_recorded_lecture)
    {
        $courses = Course::all();
        return view('backend.admin.pre_recorded_lectures.edit', compact('pre_recorded_lecture', 'courses'));
    }

   public function update(Request $request, PreRecordedLecture $pre_recorded_lecture)
{
    $request->validate([
        'title'     => 'required|string',
        'video'     => 'required',
        'course_id' => 'required|exists:courses,id',
        'price_usd' => 'required',
        'price_inr' => 'required',
    ]);


    // Update lecture
    $pre_recorded_lecture->update([
        'title'       => $request->title,
        'description' => $request->description,
        'video_path'  => $request->video,
        'course_id'   => $request->course_id,
        'price_usd'   => $request->price_usd,
        'price_inr'   => $request->price_inr,
    ]);

    return redirect()->route('pre-recorded-lectures.index')->with('success', 'Lecture updated successfully.');
}


    public function destroy(PreRecordedLecture $pre_recorded_lecture)
{

    // Extract Vimeo video ID from the URL
    $videoUrl = $pre_recorded_lecture->video_path;
    $videoId = null;

    if ($videoUrl && preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches)) {
        $videoId = $matches[1];
    }

    // Delete video from Vimeo if ID exists
    if ($videoId) {
        try {
            $vimeo = new Vimeo(
                env('VIMEO_CLIENT_ID'),
                env('VIMEO_CLIENT_SECRET'),
                env('VIMEO_ACCESS_TOKEN')  // must have `delete` scope
            );

            $vimeo->request("/videos/$videoId", [], 'DELETE');
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            // Optionally log error or notify admin
            \Log::error('Vimeo video delete failed: ' . $e->getMessage());
        }
    }

    // Delete the lecture record
    $pre_recorded_lecture->delete();
    Toastr::success(__('delete_successful'));
            $data = [
                'status'  => 'success',
                'message' => __('delete_successful'),
                'title'   => __('success'),
            ];
    return response()->json($data);

}

    
}
