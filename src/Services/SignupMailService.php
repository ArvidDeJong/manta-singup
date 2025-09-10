<?php

namespace Darvis\MantaSignup\Services;

use Darvis\MantaSignup\Models\Signup;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Manta\FluxCMS\Models\Option;
use Manta\FluxCMS\Mail\MailDefault;

class SignupMailService
{
    /**
     * Send signup form email to configured recipients
     *
     * @param Signup $signup
     * @return bool
     */
    public function sendSignupEmail(Signup $signup): bool
    {

        try {
            $receivers = $this->getEmailReceivers();
            $subject = $this->getEmailSubject();
            $content = $this->processEmailTemplate($signup);

            Log::info('Signup mail sending to receivers: ' . implode(', ', $receivers));
            foreach ($receivers as $receiver) {
                if ($this->shouldSendToSender($receiver, $signup)) {
                    Log::info('Signup mail sending to sender: ' . $signup->email);
                    Mail::to($signup->email)->send(new MailDefault([
                        'subject' => $subject,
                        'html' => $content,
                        'from' => [
                            'address' => config('manta-signup.email.from.address'),
                            'name' => config('manta-signup.email.from.name'),
                        ],
                        'replyTo' => [
                            'address' => $signup->email,
                            'name' => $signup->name,
                        ],
                    ]));
                } elseif ($this->isValidEmail($receiver)) {
                    Log::info('Signup mail sending to receiver: ' . $receiver);
                    Mail::to($receiver)->send(new MailDefault([
                        'subject' => $subject,
                        'html' => $content,
                        'from' => [
                            'address' => config('manta-signup.email.from.address'),
                            'name' => config('manta-signup.email.from.name'),
                        ],
                        'replyTo' => [
                            'address' => $signup->email,
                            'name' => $signup->name,
                        ],
                    ]));
                } else {
                    Log::info('Invalid email receiver: ' . $receiver);
                }
            }
            return true;
        } catch (\Exception $e) {
            // Log error if needed
            Log::error('Signup mail sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get configured email receivers
     *
     * @return array
     */
    private function getEmailReceivers(): array
    {
        $receiversString = Option::get('CONTACT_EMAIL_RECEIVERS', Signup::class, app()->getLocale());
        $receivers = explode(PHP_EOL, $receiversString);

        // Fallback to environment variable if no receivers configured
        if (empty($receivers) || (count($receivers) === 1 && empty($receivers[0]))) {
            $receivers = [env('MAIL_TO_ADDRESS')];
        }

        return array_filter($receivers); // Remove empty entries
    }

    /**
     * Get configured email subject
     *
     * @return string
     */
    private function getEmailSubject(): string
    {
        return Option::get('CONTACT_EMAIL_SUBJECT', Signup::class, app()->getLocale())
            ?? 'Nieuw signupformulier bericht';
    }

    /**
     * Process email template with signup data
     *
     * @param Signup $signup
     * @return string
     */
    private function processEmailTemplate(Signup $signup): string
    {
        $template = Option::get('CONTACT_EMAIL', Signup::class, app()->getLocale());

        if (empty($template)) {
            return $this->getDefaultEmailTemplate($signup);
        }

        // Replace template variables like {{ $signup->name }}
        $pattern = '/\{\{\s*\$(\w+)-&gt;(\w+)\s*\}\}/';

        return preg_replace_callback($pattern, function ($matches) use ($signup) {
            $modelName = $matches[1];   // bijvoorbeeld "signup"
            $attribute = $matches[2];   // bijvoorbeeld "name"

            // Check if the property exists on the signup model
            if ($modelName === 'signup' && isset($signup->{$attribute})) {
                return e($signup->{$attribute});
            }

            return ''; // Fallback for invalid placeholders
        }, $template);
    }

    /**
     * Generate default email template if none configured
     *
     * @param Signup $signup
     * @return string
     */
    private function getDefaultEmailTemplate(Signup $signup): string
    {
        return "
            <h2>Nieuw signupformulier bericht</h2>
            <p><strong>Naam:</strong> {$signup->name}</p>
            <p><strong>Email:</strong> {$signup->email}</p>
            <p><strong>Telefoon:</strong> {$signup->phone}</p>
            <p><strong>Onderwerp:</strong> {$signup->subject}</p>
            <p><strong>Bericht:</strong></p>
            <p>" . nl2br(e($signup->comment)) . "</p>
        ";
    }

    /**
     * Check if email should be sent to the sender
     *
     * @param string $receiver
     * @param Signup $signup
     * @return bool
     */
    private function shouldSendToSender(string $receiver, Signup $signup): bool
    {
        return preg_match('/##ZENDER##/', $receiver) && $this->isValidEmail($signup->email);
    }

    /**
     * Validate email address
     *
     * @param string|null $email
     * @return bool
     */
    private function isValidEmail(?string $email): bool
    {
        return !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
