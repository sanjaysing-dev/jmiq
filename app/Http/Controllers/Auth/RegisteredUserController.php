<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Activation;
use App\Models\Organization;
use App\Models\User;
use App\Repositories\InstructorRepository;
use App\Repositories\OrganizationRepository;
use App\Traits\SendMailTrait;
use App\Traits\SendNotification;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PHPMailer\PHPMailer\PHPMailer;

class RegisteredUserController extends Controller
{
    use SendMailTrait, SendNotification;

    protected $organization;

    protected $instructor;

    public function __construct(OrganizationRepository $organization, InstructorRepository $instructor)
    {
        $this->organization = $organization;
        $this->instructor   = $instructor;
    }

    public function create(): View
    {
        return view('auth.register');
    }

    // student register

    public function store(Request $request) //: RedirectResponse
    {

        $validator = Validator::make($request->all(), [
            'first_name'      => ['required', 'string', 'max:255'],
            'email'           => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'        => ['required', 'confirmed', 'string', 'min:6'],
            'phone'           => ['required', 'unique:users,phone'],
            'terms_condition' => ['required'],
        ]);

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            if ($existingUser->email_verified_at == null) {
                // Email exists but not verified → show resend link
                return redirect()->back()
                    ->with('resend_verification', true)
                    ->with('unverified_email', $request->email)
                    ->withInput()
                    ->with('active_tab', 'register-tab');
            }
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'register') // Named error bag: 'register'
                ->withInput()
                ->with('active_tab', 'register-tab'); // Set the active tab in session
        }

        if ($request->filled('nickname')) {
            abort(403, 'Bot detected.');
        }

        $rand = rand(100000, 999909);
        $otp  = Crypt::encryptString($rand);

        try {
            DB::beginTransaction();
            $user                    = new User();
            $user->first_name        = $request->first_name;
            $user->last_name         = $request->last_name;
            $user->email             = $request->email;
            $user->phone_country_id  = $request->phone_country_id;
            $user->phone             = $request->phone;
            $user->status            = 0;
            $user->password          = Hash::make($request->password);
            $user->status            = 1;
            $user->verification_code = $rand;

            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

                $mail->isSMTP();
                $mail->Host       = env('MAIL_HOST');
                $mail->SMTPAuth   = true;
                $mail->Username   = env('MAIL_USERNAME');
                $mail->Password   = env('MAIL_PASSWORD');
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = env('MAIL_PORT');

                $mail->CharSet  = 'UTF-8';
                $mail->Encoding = 'base64';

                $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME')); // e.g., noreply@yourdomain.com
                $mail->addReplyTo('support@justmyiq.com', 'Just My IQ Support');
                $mail->addAddress($request->email); // recipient

                $mail->Subject = 'User Authentication Code';

                $verificationUrl = url('/email-verify?link=' . urlencode($otp));

                $mail->isHTML(true);
                $mail->Body = "
                    <p>Hello " . htmlspecialchars($request->first_name) . ",</p>
                    <p>You are just one step away from creating your account!</p>
                    <p>Click the link below to verify your email and start exploring <strong>Just My IQ</strong> services.</p>
                    <p><a href=\"{$verificationUrl}\">Verify my account</a></p>
                    <p>Greetings,<br>The Just My IQ Team</p>
                    <p><a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a></p>
                ";

                $mail->AltBody = "Hello " . $request->first_name . ",\n\n"
                    . "You are just one step away from creating your account!\n\n"
                    . "Verification Link: " . $verificationUrl . "\n\n"
                    . "Greetings,\nThe Just My IQ Team\nwww.justmyiq.com";

                $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());
                $mail->addCustomHeader('X-Priority', '3');
                $mail->addCustomHeader('X-MSMail-Priority', 'Normal');
                $mail->addCustomHeader('X-Originating-IP', $_SERVER['SERVER_ADDR'] ?? '127.0.0.1');
                $mail->addCustomHeader('Organization', 'Just My IQ');

                $mail->send();

                Log::info('Verification email sent to ' . $request->email . ' at ' . now());

            } catch (\Throwable $e) {
                Log::error('Failed to send email to ' . $request->email . '. Error: ' . $e->getMessage());
            }

            session()->put('email_link', $request->email);
            session()->put('user_name', $request->first_name);

            $user->role_id = $request->user_role;
            $user->save();
            event(new Registered($user));
            if (setting('disable_email_confirmation') == 1) {

                Toastr::success(__('registration_completed_successfully'));
                //Auth::login($user);
            }

            DB::commit();
            return $this->emailConfirmation($request);

            if (! empty($request->organization_id)) {
                if ($this->organization->find(1000)) {
                    $request['verification_code'] = $rand;
                    $this->instructor->store($request->all());
                    $instructor = User::where('email', $request->email)->first();
                    event(new Registered($instructor));

                    //Auth::login($instructor);
                    DB::commit();

                    return $this->emailConfirmation($request);
                } else {
                    $request['org_name']          = $request->organization_id;
                    $request['person_name']       = $request->first_name . ' ' . $request->last_name;
                    $request['person_email']      = $request->email;
                    $request['person_phone']      = $request->phone;
                    $request['verification_code'] = $rand;
                    if ($this->organization->store($request->all())) {
                        $organization               = Organization::select('id')->where('email', $request->email)->first();
                        $request['organization_id'] = $organization->id;
                        $this->instructor->store($request->all());
                        $instructor = User::where('email', $request->email)->first();
                        event(new Registered($instructor));
                        //Auth::login($instructor);
                        DB::commit();

                        return $this->emailConfirmation($request);
                    }
                }
            }
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            DB::rollBack();
        }
    }

    public function emailConfirmation(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (setting('disable_email_confirmation') != 1) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $data['user_id'] = $user->id;
            $data['code']    = Str::random(32);
            $activation      = Activation::create($data);
            $data            = [
                'user'              => $user,
                'user_id'           => $user->id,
                'code'              => $activation->code,
                'confirmation_link' => url('/') . '/activation/' . $request->email . '/' . $activation->code,
                'template_title'    => 'email_confirmation',
            ];
            $this->sendmail($request->email, 'emails.template_mail', $data);
            Toastr::success(__('user_register_hints'));

            return redirect()->route('account-activation-message');
        } else {
            return redirect()->route('account-activation-message');
        }
    }

    public function account_activation_message(Request $request)
    {

        return view('frontend.account-activation-message');
    }

    public function resend_email_link(Request $request)
    {
        $rand       = rand(100000, 999909);
        $otp        = Crypt::encryptString($rand);
        $email_link = session()->get('email_link');
        $user_name  = session()->get('user_name');

        $user                    = User::where('email', $email_link)->first();
        $user->verification_code = $rand;
        $user->update();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            //Recipients
            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addAddress($email_link);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'User Authentication Code';
            // $mail->Body    = "Hello " . $user_name . "<br><br>" .
            //     "Verification Link: <a href=\"" . url('/email-verify?link=' . $otp) . "\">Click Here!</a>";

            $mail->Body = "
                        <p>Hello " . htmlspecialchars($request->first_name) . ",</p>

                        <p>You are just one step away from creating your account!</p>

                        <p>Click the link below to verify your email and start exploring <strong>Just My IQ</strong> services.</p>

                        <p>
                            <a href=\"" . url('/email-verify?link=' . $otp) . "\">Verify my account</a>
                        </p>

                        <p>Greetings,<br>
                        The Just My IQ Team</p>

                        <p>
                            <a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a>
                        </p>
                    ";

            $mail->send();
        } catch (\Throwable $e) {
            die($e->getMessage());
        }
        Toastr::success(__('Resend link sucessfully send'));
        return back();
    }

    public function resend_email_linkbyform(Request $request)
    {
        $rand = rand(100000, 999909);
        $otp  = Crypt::encryptString($rand);

        // Use session or request input for email
        $email = $request->email;

        $user                    = User::where('email', $email)->first();
        $user->verification_code = $rand;
        $user->update();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = env('MAIL_PORT');

            //Recipients
            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'User Authentication Code';
            // $mail->Body    = "Hello " . $user_name . "<br><br>" .
            //     "Verification Link: <a href=\"" . url('/email-verify?link=' . $otp) . "\">Click Here!</a>";

            $mail->Body = "
                        <p>Hello " . htmlspecialchars($user->first_name) . ",</p>

                        <p>You are just one step away from creating your account!</p>

                        <p>Click the link below to verify your email and start exploring <strong>Just My IQ</strong> services.</p>

                        <p>
                            <a href=\"" . url('/email-verify?link=' . $otp) . "\">Verify my account</a>
                        </p>

                        <p>Greetings,<br>
                        The Just My IQ Team</p>

                        <p>
                            <a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a>
                        </p>
                    ";

            $mail->send();
        } catch (\Throwable $e) {
            die($e->getMessage());
        }
        Toastr::success(__('Resend link sucessfully send'));
        return back()->withSuccess(['email' => 'Verification email send'])->withInput()->with('active_tab', 'register-tab');
        
    }

}
