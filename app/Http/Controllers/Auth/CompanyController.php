<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Activation;
use App\Models\Organization;
use App\Models\ActivityLog;
use App\Models\User;
use App\Repositories\InstructorRepository;
use App\Repositories\PageRepository;
use App\Repositories\OrganizationRepository;
use App\Traits\SendMailTrait;
use App\Traits\GetUserBrowser;
use App\Traits\SendNotification;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Validator;



class CompanyController extends Controller
{
    use GetUserBrowser;

    use SendMailTrait, SendNotification;

    protected $organization;

    protected $instructor;

    public function __construct(OrganizationRepository $organization, InstructorRepository $instructor)
    {
        $this->organization = $organization;
        $this->instructor   = $instructor;
    }
    public function index(PageRepository $pageRepository): View
    {
        $privacy = $pageRepository->get(setting('privacy_agreement'));
        $terms   = $pageRepository->get(setting('terms_agreement'));
        $data    = [
            'privacy_url'     => $privacy ? url('page/'.$privacy->link) : '#',
            'terms_condition' => $terms ? url('page/'.$terms->link) : '#',
        ];
        return view('frontend.auth.company_sign_in', $data);
    }
    

    public function company_signup(Request $request) //: RedirectResponse
    {   

        $emailProviders = [
            'gmail.com', 'yahoo.com', 'ymail.com', 'rocketmail.com',
            'outlook.com', 'hotmail.com', 'live.com', 'msn.com',
            'icloud.com', 'me.com', 'mac.com',
            'aol.com',
            'protonmail.com', 'proton.me',
            'zoho.com',
            'gmx.com',
            'yandex.com', 'yandex.ru',
            'mail.com',
            'rediffmail.com',
            'tutanota.com',
            'seznam.cz',
            '163.com', '126.com',
            'web.de',
            'libero.it'
        ];

            $validator = Validator::make($request->all(), [
                'first_name'      => ['required', 'string', 'max:255'],
                'email'           => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                    function ($attribute, $value, $fail) use ($emailProviders) {
                        $domain = strtolower(substr(strrchr($value, "@"), 1));
                        if (in_array($domain, $emailProviders)) {
                            $fail("Registration is not allowed using public email providers like Gmail, Yahoo, Outlook, etc. Please use your company email address.");
                        }
                    },
                ],
                'password'        => ['required', 'confirmed', 'string', 'min:6'],
                'phone'           => ['required', 'unique:users,phone'],
                'terms_condition' => ['required'],
                'recaptcha2'      => ['required'],
                'g-recaptcha-response' => ['required'],
            ]);

            if ($validator->fails()) {
                return back()
                    ->withErrors($validator, 'register')
                    ->withInput()
                    ->with('active_tab', 'register-tab');
            }

         
            if ($request->filled('nickname')) {
                    abort(403, 'Bot detected.');
            }
            // user verification code send in mail
            $rand = rand(100000, 999909);
            $otp = Crypt::encryptString($rand);
            
           
        try {
            DB::beginTransaction();
            $user                   = new User();
            $user->first_name       = $request->first_name;
            $user->last_name        = $request->last_name;
            $user->email            = $request->email;
            $user->phone_country_id = $request->phone_country_id;
            $user->phone            = $request->phone;
            $user->status           = 0;
            $user->password         = Hash::make($request->password);
            $user->status           = 1;
            $user->verification_code = $rand;
            $user->user_type        = 'company';
            $user->role_id        = 7;
            $user->save();
          
            DB::commit();
          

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
                $mail->addAddress($request->email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'User Authentication Code'; 
                // $mail->Body    = "Hello " . $request->first_name . "<br><br>" .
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


            } catch (Exception $e) {
                // die($e->getMessage());
            }
            
            session()->put('email_link', $request->email);
            session()->put('user_name', $request->first_name);
        
            return redirect()->route('account-activation-message');

            
        } catch (\Exception $e) {
            DB::rollBack();
        }
    }
    
    public function company_login(LoginRequest $request)
    {   
    
        if ($this->activityLog($request)) {

            $is_array_returned = $request->authenticate();
            $request->session()->regenerate();

            if (Auth::user()->user_type == 'company') {
                    return redirect()->route('company-first-time-registration');
            } else {
                Auth::logout();
                return redirect()->route('company.dashboard');
            }
        }
    
        return response()->json([
        'success'   => true,
        'is_reload' => 1,
        'route'     => url()->previous(),
        ]);
        
    }



    public function activityLog(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (blank($user)) {
            Toastr::warning(__('user_not_found'));

            return redirect()->back();
        } else {
            if ($user->status == 0) {
                Toastr::warning(__('your_account_is_inactive'));

                return false;
            } elseif ($user->is_deleted == 1) {
                Toastr::warning(__('you_account_has_been_deleted'));

                return false;
            } else {
                try {
                    $log             = [];
                    $log['url']      = $request->fullUrl();
                    $log['method']   = $request->method();
                    $log['ip']       = $request->ip();
                    $log['browser']  = $this->getBrowser($request->header('user-agent'));
                    $log['platform'] = $this->getPlatForm($request->header('user-agent'));
                    $log['user_id']  = $user->id;
                    ActivityLog::create($log);

                    return true;
                } catch (Exception $e) {
                    Toastr::warning(__($e->getMessage()));

                    return redirect()->back();
                }
            }
        }
    }


}
