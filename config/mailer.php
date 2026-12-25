<?php
/**
 * Email sending stub.
 *
 * TODO (integration point): this does NOT send real email yet. Wire up
 * Gmail here later — either:
 *   - Gmail SMTP + an App Password (simplest), via PHPMailer, or
 *   - The real Gmail API with OAuth2 (needs a Google Cloud project,
 *     OAuth client, and a one-time consent flow to get a refresh token).
 *
 * Until then, every OTP is written to storage/otp_log.txt and also
 * handed back to the caller so the login/register pages can show it
 * on-screen in DEV MODE — this lets you test the full flow with no
 * real mailbox. Remove the on-screen OTP display once real sending
 * is wired up.
 */

define('OTP_DEV_MODE', true);

function send_otp_email(string $toEmail, string $code, string $purpose): void
{
    $line = sprintf(
        "[%s] to=%s purpose=%s code=%s\n",
        date('Y-m-d H:i:s'),
        $toEmail,
        $purpose,
        $code
    );
    @file_put_contents(__DIR__ . '/../storage/otp_log.txt', $line, FILE_APPEND);

    // Real send would happen here. Left intentionally blank — see TODO above.
}
