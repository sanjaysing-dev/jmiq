<?php

namespace App\Http\Controllers;

use App\Models\TestInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ManageTest;
use Carbon\Carbon;
use App\Models\ManageSection;
use App\Models\ManageTestQuestion;
use App\Models\ManageQuestion;
use App\Models\TestFeedback;
use PHPMailer\PHPMailer\PHPMailer;
use Illuminate\Support\Facades\Log;





class TestTakeController extends Controller
{
    public function take(Request $request, $testId)
    {
        
      $test = ManageTest::with('invitations')->findOrFail($testId);
      $invitation = $test->invitations->first();

      $user = Auth::user();
      $userEmail = $user->email;
      $userFirstName = $user->first_name;
      $userLastName = $user->last_name;
      $userName = $userFirstName.' '.$userLastName;
      $test->start_time = $test->start_time 
    ? Carbon::parse($test->start_time, 'Asia/Kolkata') 
    : Carbon::today()->setHour(16)->setMinute(0);

      $test->end_time = $test->end_time 
    ? Carbon::parse($test->end_time, 'Asia/Kolkata') 
    : (clone $test->start_time)->addMinutes($test->duration ?? 30);
        return view('frontend.profile.test.Taketest', compact('test', 'invitation', 'userEmail', 'userName'));


    }

     public function systemcheck($testId)
    {

    return view('frontend.profile.test.system-check',compact('testId'));
    }

      public function instruction($testId)
    {
    
      $test = ManageTest::with('invitations')->findOrFail($testId);
      $invitation = $test->invitations->first();
    return view('frontend.profile.test.instruction',compact('test'));
    }


    // public function startassessment($test_id){
    //     $test = ManageTest::findOrFail($test_id);

    //     // Fetch all sections related to this test
    //     $sections = ManageSection::where('test_id', $test_id)->get();

    //     // For each section, get its questions
    //     foreach ($sections as $section) {
    //         $section->questions = ManageTestQuestion::where('section_id', $section->id)
    //             ->with('question')
    //             ->get();
    //     }
    //  return view('frontend.profile.test.section', compact('test', 'sections'));
    // }
     
    public function startassessment($test_id)
{
    $user_id = auth()->id(); // Get logged-in user ID
    $test = ManageTest::findOrFail($test_id);
    $test->duration_seconds = ($test->duration ?? 120) * 60;
    
     $attempt = \App\Models\TestAttempt::where('test_id', $test_id)
        ->where('user_id', $user_id)
        ->first();
    //dd($attempt->is_submitted);

    if ($attempt && $attempt->is_submitted == '1') {
        return response()->view('frontend.profile.test.alredaysubmit', [
            'test' => $test
        ]);
    }


    // Fetch all sections for this test
    $sections = ManageSection::where('test_id', $test_id)->get();

    foreach ($sections as $section) {
        $section->questions = ManageTestQuestion::where('section_id', $section->id)
            ->with('question')
            ->get();

        // ✅ Attach "is_solved" info to each question
        foreach ($section->questions as $testQuestion) {
            $questionId = $testQuestion->question->id ?? null;
            $testQuestion->is_solved = \DB::table('test_answers')
                ->where('user_id', $user_id)
                ->where('test_id', $test_id)
                ->where('question_id', $questionId)
                ->exists();
        }
    }

    return view('frontend.profile.test.section', compact('test', 'sections'));
}




     public function questionddd($testId,$questionId){
        
        //$questionId = 1;
        $question = \App\Models\ManageQuestion::with('options')
        ->where('id', $questionId)
        ->firstOrFail();

        

    $testQuestions = \App\Models\ManageTestQuestion::where('test_id', $testId)
        ->pluck('question_id')
        ->toArray();

    $questions = \App\Models\ManageQuestion::whereIn('id', $testQuestions)
        ->select('id', 'title', 'question_text', 'type')
        ->get();
        $selectedOptions = session('selected_options', []);


    //return view('frontend.test.mcq', compact('question', 'questions', 'testId'));
     return 
     view('frontend.profile.test.question', compact('question', 'questions', 'testId', 'selectedOptions'));
    }

    public function questionsss($testId)
{
    // Get the test with its questions and options
    $test = ManageTest::with('testQuestions.question.options')->findOrFail($testId);

    // Extract questions collection
    $questions = $test->testQuestions->pluck('question');

    // Get selected answers from session (if any)
    $selectedOptions = session('selected_options', []);

    return view('frontend.profile.test.question', compact('test', 'questions', 'selectedOptions'));
}

public function question($testId, $questionId)
{
    $question = \App\Models\ManageQuestion::with('options')->findOrFail($questionId);

    $testQuestions = \App\Models\ManageTestQuestion::where('test_id', $testId)
        ->pluck('question_id')
        ->toArray();

    $questions = \App\Models\ManageQuestion::with('options')
        ->whereIn('id', $testQuestions)
        ->get();

    $selectedOptions = \App\Models\TestAnswer::where('test_id', $testId)
        ->where('user_id', auth()->id())
        ->pluck('selected_option', 'question_id');

    return view('frontend.profile.test.question', compact('question', 'questions', 'testId', 'selectedOptions'));
}


public function saveAnswer(Request $request)
{
    $validated = $request->validate([
        'test_id' => 'required|integer',
        'question_id' => 'required|integer',
        'selected_option' => 'nullable|string',
    ]);

    // अगर user login है
    $userId = auth()->id() ?? null;

    // पहले से कोई answer है तो update करो
    \App\Models\TestAnswer::updateOrCreate(
        [
            'user_id' => $userId,
            'test_id' => $validated['test_id'],
            'question_id' => $validated['question_id'],
        ],
        [
            'selected_option' => $validated['selected_option'],
        ]
    );

    return response()->json(['success' => true]);
}
    public function autoSubmitsss($testId, Request $request)
    {

        return response()->json(['message' => 'Test submitted']);
    }

    public function autoSubmit(Request $request, $testId)
{
    $userId = auth()->id();

    // Find or create attempt record
    $attempt = \App\Models\TestAttempt::firstOrNew([
        'user_id' => $userId,
        'test_id' => $testId,
    ]);

    // If already submitted, don’t allow again
    if ($attempt->is_submitted) {
        return response()->json([
            'message' => 'Test already submitted'
        ], 400);
    }

    // Mark as submitted
    $attempt->is_submitted = true;
    $attempt->auto_submitted = $request->boolean('auto_submit', false);
    $attempt->submitted_at = now();
    $attempt->end_time = now();
    $attempt->save();

    // (Optional) perform test evaluation logic here if needed

    return response()->json([
        'success' => true,
        'message' => $attempt->auto_submitted
            ? 'Auto-submitted successfully'
            : 'Submitted successfully'
    ]);
}

public function help(){
        return view('frontend.profile.test.help');

}

    public function testdone($testId){

      $test = ManageTest::with('invitations')->findOrFail($testId);
      $invitation = $test->invitations->first();
      
   
         $this->sendSubmitMail(
            $invitation->email,
            $invitation->name,
            $test,
            'Test Submit'
        );
        
     return view('frontend.profile.test.submit', compact('testId'));


 //return view('frontend.profile.test.submit');
 
    }
   public function store(Request $request, $test)
{
    $validated = $request->validate([
        'q1' => 'nullable|integer|min:1|max:10',
        'q2' => 'nullable|integer|min:1|max:10',
        'q3' => 'nullable|integer|min:1|max:10',
        'comments' => 'nullable|string|max:1000',
    ]);

    TestFeedback::create([
        'user_id' => Auth::id(),
        'test_id' => $test, // ✅ route parameter से आएगा
        'q1' => $validated['q1'] ?? null,
        'q2' => $validated['q2'] ?? null,
        'q3' => $validated['q3'] ?? null,
        'comments' => $validated['comments'] ?? null,
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Thank you! Your feedback has been submitted successfully.'
    ]);
}



    private function sendSubmitMail($email, $name, $test, $subject)
{
    try {
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        // ✅ SMTP Setup
        $mail->isSMTP();
        $mail->Host       = env('MAIL_HOST');
        $mail->SMTPAuth   = true;
        $mail->Username   = env('MAIL_USERNAME');
        $mail->Password   = env('MAIL_PASSWORD');
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = env('MAIL_PORT');

        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        // ✅ Sender Info
        $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
        $mail->addReplyTo('support@justmyiq.com', 'Just My IQ Support');
        $mail->addAddress($email, $name);

        // ✅ Subject
        $mail->Subject = $subject;

        // ✅ Email Content (HTML)
        $mail->isHTML(true);
        $mail->Body = '
    <p>Hello <strong>' . htmlspecialchars($name ?? "Candidate") . '</strong>,</p>
    <p>We’re happy to inform you that you have successfully <strong>submitted</strong> your test:</p>
    <p><strong>' . htmlspecialchars($test->name) . '</strong></p>

    <p><b>Duration:</b> ' . $test->duration . ' minutes<br>
       <b>Total Marks:</b> ' . ($test->total_points ?? "N/A") . '<br>
       <b>Cutoff:</b> ' . ($test->cutoff ?? "N/A") . '</p>

    <p>Our team will review your responses soon. You’ll be notified once your results are available.</p>
    <p>Thank you for participating!<br>
    <strong>The Just My IQ Team</strong></p>
';


        // ✅ Send Mail
        $mail->send();

        Log::info("✅ Test submission email sent to {$email}");
    } catch (\Exception $e) {
        Log::error("❌ Failed to send test submission email to {$email}: " . $e->getMessage());
    }
}



}



