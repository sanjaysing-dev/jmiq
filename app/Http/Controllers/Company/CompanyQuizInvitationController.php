<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\DataTables\CompanyQuizInvitationDatatable;
use App\Models\CompanyQuiz;
use App\Models\CompanyQuizInvitation;
use App\Models\CompanyDetails;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;


class CompanyQuizInvitationController extends Controller
{
    public function invitation(CompanyQuizInvitationDatatable $dataTable)
    {
        return $dataTable->render('backend.company.invitation.index');
    }

    public function create(){
        $user = auth()->user();
        $company = CompanyDetails::where('user_id', $user->id)->first();

        $allQuiz    = CompanyQuiz::where('company_id', $company->id)->get();
        $allusers    = User::where('education', 'jobseeker')->get();
        return view('backend.company.invitation.create', compact('allQuiz','allusers'));
    }

    public function store(Request $request)
    {
       
        $request->validate([
            'user_id'   => 'required|numeric',
            'quiz_id'   => 'required|numeric',
        ]);

        $user_id = $request->user_id ;
        $quiz_id = $request->quiz_id ;
        $company_id = auth()->user()->id; 

        $exists = CompanyQuizInvitation::where('user_id', $user_id)
                ->where('quiz_id', $quiz_id)
                ->where('company_id', $company_id)
                ->exists();

        if ($exists) {
            Toastr::error('Invitation already sent to this user for the selected quiz');
            return redirect()->back()->withInput();
        }

        $QuizInvitation = CompanyQuizInvitation::create([
            'user_id' => $request->user_id,
            'quiz_id' => $request->quiz_id,
            'company_id' => $company_id,
            'sent_invitation' => 'true',
            'sent_invitation_date' => now(),
        ]);
       
        $user_id = $request->user_id;
        $user    = User::find($user_id); 

        if (!$user) {
            return back()->withErrors(['user_id' => 'Selected user not found.']);
        }

        $email = $user->email;
        $name  = $user->first_name ?? $user->name; 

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
            $mail->Subject = 'Quiz Invitation - ' . env('APP_NAME'); 
            $mail->Body = "
                <p>Hello " . e($name) . ",</p>
            
                <p>You have been invited to participate in a quiz.</p>
            
                <p>Please click the link below to access your test:</p>
            
                <p>
                    <a href=\"" . url('/company-quiz') . "\">Attempt Test</a>
                </p>
            
                <p>Best regards,<br>
                The " . env('APP_NAME') . " Team</p>
            
                <p>
                    <a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a>
                </p>
            ";
            $mail->send();
            Log::info('Invitation email sent to ' . $email . ' at ' . now());

        } catch (Exception $e) {
            Log::error('Failed to send email to ' . $email . '. Error: ' . $e->getMessage());
        }

        Toastr::success(__('create_successful'));

        return response()->json([
            'success' => true,
            'route'   => route('company.invitation'),
        ]);
    }


    public function destroy($id)
    {
        $QuizInvitation = CompanyQuizInvitation::where('id', $id)->first();

        $QuizInvitation->delete();
        Toastr::success(__('delete_successful'));
        
        return response()->json([
            'success' => __('delete_successful'),
            'route'   => route('company.invitation'),
        ]);
    }
}
