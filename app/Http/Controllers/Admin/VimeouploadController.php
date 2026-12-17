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

class VimeouploadController extends Controller
{
   
    public function createUploadLink(Request $request)
{
    try {
        // 🧾 1️⃣ Validate incoming data
        $request->validate([
            'video_name'        => 'required|string',
            'video_size'        => 'required|numeric',
            'title'             => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
        ]);

        // 🧠 2️⃣ Initialize Vimeo client
        $vimeo = new Vimeo(
            env('VIMEO_CLIENT_ID'),
            env('VIMEO_CLIENT_SECRET'),
            env('VIMEO_ACCESS_TOKEN')
        );

        // ⚙️ 3️⃣ Create an upload link (TUS approach)
        $response = $vimeo->request('/me/videos', [
            'upload' => [
                'approach' => 'tus',
                'size'     => (int) $request->video_size,
            ],
            'name'        => $request->input('title', $request->video_name),
            'description' => strip_tags($request->input('short_description', '')),
        ], 'POST');

        // 🧩 4️⃣ Handle Vimeo response
        if (!isset($response['body']['upload']['upload_link'])) {
            Log::error('Vimeo upload link creation failed', ['response' => $response]);
            return response()->json([
                'status'  => 'error',
                'message' => 'Could not create Vimeo upload link',
                'response' => $response,
            ], 500);
        }

        // ✅ 5️⃣ Return upload link and video URI to frontend
        return response()->json([
            'status'       => 'success',
            'upload_link'  => $response['body']['upload']['upload_link'],
            'video_uri'    => $response['body']['uri'] ?? null,
            'vimeo_id'     => basename($response['body']['uri'] ?? ''), // e.g., 123456789
        ]);
    } catch (\Throwable $e) {
        Log::error('Vimeo upload link creation error', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
}
    
}