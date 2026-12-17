<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use Illuminate\Support\Facades\Log;

class BulkEmailService
{
    /**
     * Send bulk email to multiple candidates
     *
     * @param array $emails ['email' => 'Name', ...]
     * @param string $subject
     * @param string $html
     * @return void
     */
    public function sendBulkEmail(array $emails, string $subject, string $html)
    {
        foreach ($emails as $email => $name) {
            $this->sendEmail($email, $name, $subject, $html);
        }
    }

    /**
     * Send single email (PHPMailer)
     */
    private function sendEmail(string $email, ?string $name, string $subject, string $html)
    {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME');
            $mail->Password   = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // ← FIXED
            $mail->Port       = env('MAIL_PORT');



            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom(env('MAIL_FROM_ADDRESS'), env('APP_NAME'));
            $mail->addReplyTo('support@justmyiq.com', env('APP_NAME').' Support');
            $mail->addAddress($email, $name ?? 'Candidate');

            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body = $html;
            $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $html));

            $mail->send();
        } catch (\Exception $e) {
            Log::error("Email send failed to {$email}: ".$e->getMessage());
        }
    }
}
