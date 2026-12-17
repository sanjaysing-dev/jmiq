<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\CompanyDataTable;
use Illuminate\Support\Facades\DB;
use App\Models\CompanyDetails;
use App\Models\Country;
use App\Models\City;
use App\Models\State;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Crypt;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;



class CompanyController extends Controller
{
    /**
     * Display a listing of the companies.
     */
    public function index(CompanyDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.company.index');
    }

    /**
     * Show the form for creating a new company.
     */
    public function create()
    {
        $countries      = Country::where('status', 1)->get();
        $states         = State::where('status', 1)->get();
        $city           = City::where('status', 1)->get();

        return view('backend.admin.company.create', compact('countries','states', 'city'));
    }

    /**
     * Store a newly created company.
     */
    public function store(Request $request)
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status' => 'danger',
                'error'  => __('this_function_is_disabled_in_demo_server'),
                'title'  => 'error',
            ]);
        }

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
        
        $request->validate([
            'first_name'         => ['required', 'string', 'max:255'],
            'last_name'          => ['nullable', 'string', 'max:255'],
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
            'password'           => ['required', 'confirmed', 'string', 'min:6'],
            'phone'              => ['required', 'unique:users,phone'],
            'company_name'       => 'required|string|max:255',
            'industry'           => 'required|string|max:255',
            'number_of_employees'=> 'required|string|max:255',
            'address'            => 'required|string',
            'address2'           => 'nullable|string',
            'country_id'         => 'required|integer',
            'state_id'           => 'required|integer',
            'city_id'            => 'required|integer',
            'postal_code'        => 'required|string|max:20',
        ]);
        DB::beginTransaction();
        try {
            $user = User::create([
                'first_name'  => $request->first_name,
                'last_name'   => $request->last_name,
                'email'       => $request->email,
                'password'    => bcrypt($request->password),
                'phone_country_id'  => $request->phone_country_id,
                'phone'       => $request->phone,
                'address'     => $request->address,
                'address2'    => $request->address2,
                'country_id'  => $request->country_id,
                'state_id'    => $request->state_id,
                'city_id'     => $request->city_id,
                'postal_code' => $request->postal_code,
                'user_type'   => 'company',
                'role_id'     => 7,
            ]);

            CompanyDetails::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name'        => $request->company_name,
                    'industry'            => $request->industry,
                    'number_of_employees' => $request->number_of_employees,
                    'designation'         => $request->designation,
                ]
            );

            $rand = rand(100000, 999909);
            $otp = Crypt::encryptString($rand);
            
            // send email to user
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

                $mail->isSMTP();
                $mail->Host       = env('MAIL_HOST');
                $mail->SMTPAuth   = true;
                $mail->Username   = env('MAIL_USERNAME');
                $mail->Password   = env('MAIL_PASSWORD');
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = env('MAIL_PORT');

                $mail->CharSet = 'UTF-8'; 
                $mail->Encoding = 'base64'; 

                $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));  // e.g., noreply@yourdomain.com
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
            DB::commit();

            Toastr::success(__('Company created successfully.'));

            return response()->json([
                'success' => __('Company created successfully.'),
                'route'   => route('company.index'),
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            storeSystemLog($e->getMessage(), $e->getTraceAsString(), __METHOD__);

            Log::error('Company Store Error', [
                'error'   => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }



    /**
     * Show the form for editing the specified company.
     */
    public function edit($id)
    {
        $companyDetails = CompanyDetails::findOrFail($id);
        $user_id = $companyDetails->user_id;
        $userDetails = User::findOrFail($user_id);
        $countries      = Country::where('status', 1)->get();
        $states         = State::where('status', 1)->get();
        $cities           = City::where('status', 1)->get();

        return view('backend.admin.company.edit', compact('companyDetails', 'userDetails', 'countries', 'states', 'cities'));
    }

    /**
     * Update the specified company.
     */
    public function update(Request $request, $id)
    {
      
        $request->validate([
            'company_name'          => 'required|string|max:255',
            'industry'              => 'nullable|string|max:255',
            'number_of_employees'   => 'nullable|string|min:1',
            'designation'           => 'required|string|max:255',
            'city_id'               => 'required',
            'state_id'              => 'required',
            'country_id'            => 'required',
            'postal_code'            => 'required',
        ]);

        try {
            DB::beginTransaction();
            $company = CompanyDetails::findOrFail($id);
            $company->update([
                'company_name'        => $request->company_name,
                'industry'            => $request->industry,
                'number_of_employees' => $request->number_of_employees,
                'designation'         => $request->designation,
            ]);

            $user_id = $request->user_id; 
            $user = User::findOrFail($user_id);
            
            if ($user) { 
                $user->update([
                    'address' => $request->address,
                    'address2' => $request->address2,
                    'city_id'    => $request->city_id,
                    'state_id'   => $request->state_id,
                    'country_id' => $request->country_id,
                    'postal_code' => $request->postal_code,
                ]);
            }

            DB::commit();

            Toastr::success(__('Company details updated successfully.'));

            return response()->json([
                'success' => __('Company and user details updated successfully.'),
                'route'   => route('company.index'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified company.
     */
    public function destroy($id)
    {
        $company = CompanyDetails::findOrFail($id);
        $company->delete();

        //Toastr::success(__('Company deleted successfully'));

         return response()->json([
            'status'  => 'success',
            'message' => __('Company deleted successfully')
        ]);

    }
}
