<?php

namespace App\Support;

use App\Mail\ConferenceNotificationMail;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ConferenceMailer
{
    /**
     * Send a styled Academic Editorial email safely (never crashes form submission if SMTP is unavailable).
     *
     * @param  array<int, string>  $paragraphs
     * @param  array<string, string>  $details
     */
    public static function sendSafe(
        ?string $recipientEmail,
        string $subject,
        string $kicker,
        string $heading,
        string $greeting,
        array $paragraphs,
        array $details = [],
        ?string $actionLabel = null,
        ?string $actionUrl = null,
        ?string $footnote = null,
    ): bool {
        $email = trim((string) $recipientEmail);
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($email)->send(new ConferenceNotificationMail(
                mailSubject: $subject,
                kicker: $kicker,
                heading: $heading,
                greeting: $greeting,
                paragraphs: $paragraphs,
                details: $details,
                actionLabel: $actionLabel,
                actionUrl: $actionUrl,
                footnote: $footnote,
            ));

            return true;
        } catch (Throwable $e) {
            Log::warning('ICSoLT mail dispatch failed: ' . $e->getMessage(), [
                'recipient' => $email,
                'subject' => $subject,
            ]);

            return false;
        }
    }

    /**
     * Notify the conference secretariat email configured in Website Information.
     *
     * @param  array<int, string>  $paragraphs
     * @param  array<string, string>  $details
     */
    public static function notifySecretariat(
        string $subject,
        string $kicker,
        string $heading,
        array $paragraphs,
        array $details = [],
        ?string $actionLabel = null,
        ?string $actionUrl = null,
    ): bool {
        $secretariatEmail = SiteSetting::getValue('contact_email', 'secretariat@icsolt-conference.org');

        return self::sendSafe(
            recipientEmail: $secretariatEmail,
            subject: $subject,
            kicker: $kicker,
            heading: $heading,
            greeting: 'Dear ICSoLT Secretariat,',
            paragraphs: $paragraphs,
            details: $details,
            actionLabel: $actionLabel,
            actionUrl: $actionUrl,
            footnote: 'Submitted automatically through the ICSoLT 2027 website.',
        );
    }
}
