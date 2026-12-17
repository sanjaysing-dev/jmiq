<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AskExpertUser;
use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class AskExpertController extends Controller
{
    public function jobseeker()
    {
        return view('frontend.askexpert.jobseeker');
    }

    public function student()
    {
        return view('frontend.askexpert.student');
    }

    // Store user details and show chat
    public function startChat(Request $request)
{
    try {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|max:255',
        'phone'    => ['required','string','max:20','regex:/^[0-9+\-\s()]{7,20}$/'],
        'role'     => 'required|in:student,jobseeker',
        'question' => 'nullable|max:500',
        'form_type'=> 'required|in:expert,ai',
    ]);

  $mode = $request->input('mode');
    if ($mode === 'dashboard') {
       $user_id= auth()->id();
     }else{
       $user_id=0; 
     }

    $user = AskExpertUser::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'question' => $request->question,
        'role'     => $request->role,
        'user_id'  => $user_id,
    ]);

    // ✅ Only check form_type
    if ($request->form_type === 'expert') {
        return response()->json([
            'status'  => 'success',
            'message' => 'Data sent successfully!',
        ]);
    }

    // For AI tab
    return view('frontend.askexpert.chat', [
        'name'     => $user->name,
        'email'    => $user->email,
        'role'     => $user->role,
        'phone'    => $user->phone,
        'question' => $user->question,
    ]);
    } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Toastr::warning(__('sorry_course_not_found'));

            return back();
        }
}

public function chat(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:500',
    ]);
    if (!env('OPENAI_API_KEY')) {
        return response()->json([
            'expert' => '⚠️ OpenAI API key missing! Please add it in .env file.',
        ]);
    }
    $userMessage = $request->message;

    // 🔹 OpenAI se reply
    $response = OpenAI::chat()->create([
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            ['role' => 'system', 'content' => 'You are an expert career counselor.'],
            ['role' => 'user', 'content' => $userMessage],
        ],
    ]);

    $reply = $response->choices[0]->message->content ?? 'Sorry, I could not generate a reply.';

    return response()->json([
        'user'   => $userMessage,
        'expert' => $reply,
    ]);
}

}
