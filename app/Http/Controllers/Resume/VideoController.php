<?php

namespace App\Http\Controllers\Resume;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VideoIntro;
use Illuminate\Support\Facades\Auth;
use Vimeo\Vimeo;

class VideoController extends Controller
{
    /**
     * Show the video intro view
     */
    public function show()
    {
        return view('frontend.resume.intro_video');
    }

    /**
     * Handle uploaded video from recording or file input
     */
    public function upload(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/*',
        ]);

        try {
            $delete_old_response = $this->delete(); 

            $file = $request->file('video');

            $vimeo = new Vimeo(
                env('VIMEO_CLIENT_ID'),
                env('VIMEO_CLIENT_SECRET'),
                env('VIMEO_ACCESS_TOKEN')
            );

            // Upload video with privacy settings
            $videoUri = $vimeo->upload($file->getPathname(), [
            'name'        => 'Resume Video',
            'description' => 'User resume videos',
            ]);


            // Fetch video data
            $videoData = $vimeo->request($videoUri);
            $videoLink = $videoData['body']['link'] ?? null;

            if (!$videoLink) {
                throw new \Exception("Failed to retrieve Vimeo video link.");
            }

            // Extract Vimeo video ID from link
            $videoId = basename($videoLink);
            $embedUrl = "https://player.vimeo.com/video/{$videoId}";

            // Save to DB
            auth()->user()->videoIntro()->updateOrCreate([], [
                'video_path' => $embedUrl
            ]);

            return response()->json([
                'success' => true,
                'path' => $embedUrl,
            ]);

        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete uploaded video for the authenticated user
     */
public function delete()
{
    $user = Auth::user();
    $video = $user->videoIntro;
  
    if ($video) {
        try {
            // Delete from Vimeo
            $vimeo = new \Vimeo\Vimeo(
                env('VIMEO_CLIENT_ID'),
                env('VIMEO_CLIENT_SECRET'),
                env('VIMEO_ACCESS_TOKEN')
            );

            $url = $video->video_path;
            $video_path = parse_url($url, PHP_URL_PATH);


            if ($video->video_path) {
                $vimeo->request($video_path, [], 'DELETE');
            }

            // Delete from DB
            $video->delete();

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            return response()->json([
                'success' => false,
                'message' => 'Error deleting from Vimeo: ' . $e->getMessage()
            ]);
        }
    }

    return response()->json(['success' => false, 'message' => 'No video found.']);
}


}
