<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

// Spam protection: CSRF token, honeypot field "website", minimum fill time.
final class ContactForm
{
    public const int MIN_FILL_SECONDS = 3;

    public function __construct(
        private readonly array $config,
        private readonly I18n $i18n,
        private readonly PHPMailer $mailer,
    ) {
    }

    public static function start(array &$session): void
    {
        $session['csrf_token'] ??= bin2hex(random_bytes(32));
        $session['form_loaded_at'] = time();
    }

    // Returns "OK" or an error message for the user.
    public function submit(array $input, array &$session): string
    {
        [$name, $email, $message, $token, $honeypot] = array_map(
            fn (string $key): string => is_string($input[$key] ?? null) ? trim($input[$key]) : '',
            ['name', 'email', 'message', 'csrf_token', 'website'],
        );

        if (!isset($session['form_loaded_at']) || !hash_equals((string) ($session['csrf_token'] ?? ''), $token)) {
            return $this->i18n->t('form.session.expired');
        }
        if ($name === '' || $email === '' || $message === '') {
            return $this->i18n->t('form.fields.required');
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->i18n->t('form.email.invalid');
        }
        if ($honeypot !== '' || time() - $session['form_loaded_at'] < self::MIN_FILL_SECONDS) {
            $this->log('Contact form rejected: ' . ($honeypot !== '' ? 'honeypot filled' : 'sent too fast'));
            return $this->i18n->t('form.rejected');
        }

        $contact = "Name: $name, EMail: $email, Message: $message";
        try {
            $this->mailer->addAddress($this->config['contact_email']);
            $this->mailer->addReplyTo($email, $name);
            $this->mailer->Subject = 'Neue Nachricht über das Kontaktformular';
            $this->mailer->Body = "Nachricht von $name\n" . str_repeat('-', 53) . "\n$message";
            $this->mailer->send();
        } catch (Exception $e) {
            $this->log("Contact form mail failed: {$e->getMessage()}\n$contact");
            return $this->i18n->t('form.send.error');
        }

        unset($session['form_loaded_at']);
        $this->log("Contact form sent:\n$contact");
        return 'OK';
    }

    private function log(string $text): void
    {
        $dir = "{$this->config['data_dir']}/logs";
        if (!is_dir($dir)) {
            mkdir($dir, 0700, true);
        }
        file_put_contents("$dir/contact.log", date('Y-m-d H:i:s') . " >\r\n$text\r\n", FILE_APPEND);
    }
}
