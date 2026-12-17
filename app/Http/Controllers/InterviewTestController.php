<?php
namespace App\Http\Controllers;

use App\Models\CompanyInterview;
use App\Models\User;
use Illuminate\Http\Request;
use Str;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;
use App\Models\FeedbackInterview;

class InterviewTestController extends Controller
{
    public function show($room)
    {
        return view('interview_test', ['room' => $room]);
    }

    public function telephonicShedule(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'job_id'         => 'required',
            'application_id' => 'required',
            'interview_time' => 'required|date|after:now',
        ]);

        $interview = CompanyInterview::where('user_id', $request->user_id)
        ->where('job_id', $request->job_id)
        ->where('application_id', $request->application_id)
        ->first();

        if ($interview) { 
            $interview->update([
                'telephonic_interview' => $request->interview_time,
            ]);
        } else { 
            $interview = CompanyInterview::create([
                'user_id'              => $request->user_id,
                'job_id'               => $request->job_id,
                'application_id'       => $request->application_id,
                'telephonic_interview' => $request->interview_time,
                'created_by'           => auth()->id(), // company user
            ]);
        }

        $user    = User::find($request->user_id);
        $email   = $user->email;
        $name    = $user->first_name ?? $user->name;

        $interviewDateTime = \Carbon\Carbon::parse($request->interview_time)
            ->format('l, d M Y h:i A');

        $job_id = $request->job_id ;
        $jobUrl = url('all-jobs-list/' . $job_id);
        $jobLinkHtml = ' <a href="' . $jobUrl . '" target="_blank" style="color:#0d6efd; text-decoration:underline;">Click here to view job</a>';

        sendJobNotification(
            $request->user_id,
            'Telephonic Interview has been scheduled',
            'Your telephonic interview has been scheduled. <strong>Date & Time:</strong> ' 
                . $interviewDateTime .
                '<p>You will receive a call from our team at the scheduled time. Please check your job details here: ' . $jobLinkHtml . '</p>'
        );
        
        // send email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Interview Scheduled - ' . env('APP_NAME');
            $mail->Body = "
                <p>Hello " . e($name) . ",</p>

                <p>Your telephonic interview has been scheduled successfully.</p>

                <p><strong>Date & Time:</strong> {$interviewDateTime}</p>

                <p>You will receive a call from our team at the scheduled time.</p>
                

                <br>
                <p>Best regards,<br>
                The " . env('APP_NAME') . " Team</p>

                <p>
                    <a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a>
                </p>
            ";
            $mail->send();
            Log::info('Interview schedule email sent to ' . $email . ' at ' . now());

        } catch (Exception $e) {
            Log::error('Failed to send email to ' . $email . '. Error: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Telephonic Interview scheduled successfully.');
    }

    public function schedule(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'job_id'         => 'required',
            'application_id' => 'required',
            'interview_time' => 'required|date|after:now',
        ]);

        // Generate a unique room ID
        $roomId = Str::uuid();       

        $interview = CompanyInterview::where('user_id', $request->user_id)
        ->where('job_id', $request->job_id)
        ->where('application_id', $request->application_id)
        ->first();

        // Save interview schedule to DB
        if ($interview) { 
            $interview->update([
                'scheduled_time' => $request->interview_time,
                'room_id'        => $roomId,
            ]);
        } else { 
            $interview = CompanyInterview::create([
                'user_id'              => $request->user_id,
                'job_id'               => $request->job_id,
                'application_id'       => $request->application_id,
                'scheduled_time'       => $request->interview_time,
                'room_id'              => $roomId,
                'created_by'           => auth()->id(), // company user
            ]);
        }

       

        $user    = User::find($request->user_id);
        $email   = $user->email;
        $name    = $user->first_name ?? $user->name;

        $interviewDateTime = \Carbon\Carbon::parse($request->interview_time)
            ->format('l, d M Y h:i A');

        $job_id = $request->job_id ;
        $jobUrl = url('all-jobs-list/' . $job_id);
        $jobLinkHtml = ' <a href="' . $jobUrl . '" target="_blank" style="color:#0d6efd; text-decoration:underline;">Click here to view job</a>';
        sendJobNotification(
            $request->user_id,
            'Interview has been scheduled',
            'Your Interview has been scheduled. <strong>Date & Time:</strong> ' . $interviewDateTime . '. Please check your job details here: ' . $jobLinkHtml . ''
        );

        // send email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Interview Scheduled - ' . env('APP_NAME');
            $mail->Body = "
                <p>Hello " . e($name) . ",</p>

                <p>Your interview has been scheduled.</p>

                <p><strong>Date & Time:</strong> {$interviewDateTime}</p>

                <p>You can join the interview using the link below:</p>
                <p>
                    <a href=\"" . url('/user-interview') . "\">Join Interview</a>
                </p>

                <br>
                <p>Best regards,<br>
                The " . env('APP_NAME') . " Team</p>

                <p>
                    <a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a>
                </p>
            ";
            $mail->send();
            Log::info('Interview schedule email sent to ' . $email . ' at ' . now());

        } catch (Exception $e) {
            Log::error('Failed to send email to ' . $email . '. Error: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Interview scheduled successfully.');
    }

    public function joinInterview(Request $request, $id)
{
    $cinterview = CompanyInterview::with('job')->where('room_id', $id)->firstOrFail();
    $uData      = User::find(auth()->id());

    if (!$uData) {
        return redirect()->route('login')->with('error', 'Please login first.');
    }

    $role     = $uData->user_type;
    $room     = $cinterview->room_id;
    $username = $uData->name . '-' . uniqid(); 

    // ✅ Check expiry (10 minutes after scheduled_time)
    if ($cinterview->scheduled_time) {
        $scheduled = \Carbon\Carbon::parse($cinterview->scheduled_time);
        $expireAt  = $scheduled->copy()->addMinutes(10);

        if (now()->greaterThan($expireAt)) {
          dd('This interview link has expired.');
        }
    }

    return view('interview', [
        'role'     => $role,
        'room'     => $room,
        'username' => $username,
        'jobdata'  => $cinterview,
    ]);
}


   public function userjobInterviewList(Request $request){

    $applications = JobApplication::with(['user', 'job', 'interview'])
    ->where('user_id', auth()->id())
    ->withMax('interview', 'scheduled_time') // latest scheduled_time
    ->orderByDesc('interview_max_scheduled_time') // sort by that
    ->paginate(10);

 return view('frontend.profile.userinterviewlist',  compact('applications'));

   }

   public function recording(Request $request)
{
    if ($request->hasFile('video')) {
        $roomId = $request->input('room_id'); // Ensure this is passed from frontend
        $timestamp = now()->format('Ymd_His'); // Unique time-based suffix
        $fileName = "interview-{$roomId}_{$timestamp}.webm";

        // Save into storage/app/public/recordings/
        $path = $request->file('video')->storeAs(
            'recordings',   
            $fileName,      
            'public'   
        );

        return response()->json([
            'message' => 'Uploaded',
            'path' => $path,
            'url' => asset('storage/' . $path)
        ]);
    }

    return response()->json(['message' => 'No file uploaded'], 400);
}

public function storeFeedback(Request $request)
{
    $request->validate([
        'feedback' => 'required|string|max:1000',
        'receiver_role' => 'required|in:employer,jobseeker',
    ]);

    FeedbackInterview::create([
        'sender_id' => auth()->id(),
        'receiver_role' => $request->receiver_role,
        'feedback' => $request->feedback,
        'room_id' => $request->room_id,
        'interview_status' => $request->interview_status,
    ]);

    return back()->with('success', 'Feedback submitted successfully!');
}


}
