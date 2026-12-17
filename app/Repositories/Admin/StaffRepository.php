<?php

namespace App\Repositories\Admin;

use App\Models\User;
use App\Traits\ImageTrait;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\PHPMailer;


class StaffRepository
{
    use ImageTrait;

    public function all()
    {
        return $all = User::orderBy('id', 'desc')->paginate(setting('paginate'));
    }

    public function store($request)
    {
        //echo $request['email']; 
        //echo "<pre>";print_r($request); exit;
        if (arrayCheck('image', $request)) {
            $requestImage      = $request['image'];
            $response          = $this->saveImage($requestImage, '_staff_');
            $request['images'] = $response['images'];
        }
        if (arrayCheck('password', $request)) {
            $request['password'] = bcrypt($request['password']);
        }

        /* send email code */
        $rand = rand(100000, 999909);
        $otp  = Crypt::encryptString($rand);

        if (empty($request['verification_code'])) {
            $request['verification_code'] = $rand;
        }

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
                $mail->addAddress($request['email']); // recipient

                $mail->Subject = 'User Authentication Code';

                $verificationUrl = url('/email-verify?link=' . urlencode($otp));

                $mail->isHTML(true);
                $mail->Body = "
                    <p>Hello " . htmlspecialchars($request['first_name']) . ",</p>
                    <p>You are just one step away from creating your account!</p>
                    <p>Click the link below to verify your email and start exploring <strong>Just My IQ</strong> services.</p>
                    <p><a href=\"{$verificationUrl}\">Verify my account</a></p>
                    <p>Greetings,<br>The Just My IQ Team</p>
                    <p><a href='https://www.justmyiq.com' target='_blank'>www.justmyiq.com</a></p>
                ";

                $mail->AltBody = "Hello " . $request['first_name'] . ",\n\n"
                    . "You are just one step away from creating your account!\n\n"
                    . "Verification Link: " . $verificationUrl . "\n\n"
                    . "Greetings,\nThe Just My IQ Team\nwww.justmyiq.com";

                $mail->addCustomHeader('X-Mailer', 'PHP/' . phpversion());
                $mail->addCustomHeader('X-Priority', '3');
                $mail->addCustomHeader('X-MSMail-Priority', 'Normal');
                $mail->addCustomHeader('X-Originating-IP', $_SERVER['SERVER_ADDR'] ?? '127.0.0.1');
                $mail->addCustomHeader('Organization', 'Just My IQ');

                $mail->send();

                Log::info('Verification email sent to ' . $request['email'] . ' at ' . now());

            } catch (\Throwable $e) {
                Log::error('Failed to send email to ' . $request['email'] . '. Error: ' . $e->getMessage());
            }

        return User::create($request);
    }

    public function edit($id)
    {
        return User::findOrfail($id);
    }

    public function update($request, $id)
    {
        if (arrayCheck('image', $request)) {
            $requestImage      = $request['image'];
            $response          = $this->saveImage($requestImage, '_staff_');
            $request['images'] = $response['images'];
        }
        if (arrayCheck('password', $request)) {
            $request['password'] = bcrypt($request['password']);
        }
        if (! arrayCheck('permissions', $request)) {
            $request['permissions'] = [];
        }

        return User::findOrfail($id)->update($request);
    }
}
