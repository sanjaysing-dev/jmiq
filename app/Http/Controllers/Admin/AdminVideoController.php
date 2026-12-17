<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\VideoIntro;
use App\DataTables\IntroVideoDataTable;
use Illuminate\Support\Facades\Auth;
use Vimeo\Vimeo;
use Brian2694\Toastr\Facades\Toastr;

class AdminVideoController extends Controller
{
    public function index(IntroVideoDataTable $dataTable){

        $resume = VideoIntro::all();

        return $dataTable->render('backend.admin.videointro.index');


    }


private function extractVimeoId($url)
{
    // Match vimeo.com/video/12345678 or vimeo.com/12345678
    preg_match('/(?:vimeo\.com\/(?:video\/)?)(\d+)/', $url, $matches);
    return $matches[1] ?? null;
}

private function deleteFromVimeo($videoUrl)
{
    try {
        $videoId = $this->extractVimeoId($videoUrl);
        if (!$videoId) return false;

        $vimeo = new Vimeo(
            env('VIMEO_CLIENT_ID'),
            env('VIMEO_CLIENT_SECRET'),
            env('VIMEO_ACCESS_TOKEN')
        );

        $response = $vimeo->request("/videos/$videoId", [], 'DELETE');

        return $response['status'] === 204;
    } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
        \Log::error('Vimeo delete failed: ' . $e->getMessage());
        return false;
    }
}

public function destroy($id)
{
    $video = VideoIntro::findOrFail($id);
    try{

    // Try to delete from Vimeo
    $this->deleteFromVimeo($video->video_path);

    // Delete from database
    $video->delete();
    Toastr::success("Video deleted successfully from Vimeo and database.");
        return back();
        }catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );

        Toastr::warning(__($e->getMessage()));
        return back();


    }

}


}
