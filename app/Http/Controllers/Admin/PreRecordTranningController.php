<?php
namespace App\Http\Controllers\Admin;

use App\DataTables\PreRecordedtraningDataTable;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PreRecordedTranning;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Vimeo\Vimeo;
use Illuminate\Support\Facades\Log;

class PreRecordTranningController extends Controller
{
    public function index(PreRecordedtraningDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.pre_recorded_tranning.index');
    }

    public function create()
    {
        $courses = Course::all();
        return view('backend.admin.pre_recorded_tranning.create', compact('courses'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string',
    ]);

    try {
       
        PreRecordedTranning::create([
            'title'       => $request->title,
            'description' => $request->description,
            'video_path'  => $request->videourl ?? '',
            'course_id'   => $request->course_id,
        ]);

        return redirect()->route('pre-recorded-tranning.index')->with('success', 'Training Lecture created.');
    } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );        
        Log::error('Video Upload Error: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        // Debug: See the exception directly during development
        dd($e);
    }
}

    public function edit(PreRecordedTranning $pre_recorded_tranning)
    {
        $courses = Course::all();
        return view('backend.admin.pre_recorded_tranning.edit', compact('pre_recorded_tranning', 'courses'));
    }

    public function update(Request $request, PreRecordedTranning $pre_recorded_tranning)
    {
        $request->validate([
            'title' => 'required|string',
            'video' => 'required',
        ]);


        // Update lecture
        $pre_recorded_tranning->update([
            'title'       => $request->title,
            'description' => $request->description,
            'video_path'  =>  $request->video,
            'course_id'   => $request->course_id,
        ]);

        return redirect()->route('pre-recorded-tranning.index')->with('success', 'Tranning Lecture updated successfully.');
    }

    public function destroy(PreRecordedTranning $pre_recorded_tranning)
    {
        // Extract Vimeo video ID from the URL
        $videoUrl = $pre_recorded_tranning->video_path;
        $videoId  = null;

        if ($videoUrl && preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches)) {
            $videoId = $matches[1];
        }

        // Delete video from Vimeo if ID exists
        if ($videoId) {
            try {
                $vimeo = new Vimeo(
                    env('VIMEO_CLIENT_ID'),
                    env('VIMEO_CLIENT_SECRET'),
                    env('VIMEO_ACCESS_TOKEN') // must have `delete` scope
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
        $pre_recorded_tranning->delete();
        Toastr::success(__('delete_successful'));
        $data = [
            'status'  => 'success',
            'message' => __('delete_successful'),
            'title'   => __('success'),
        ];
        return response()->json($data);

    }

}
