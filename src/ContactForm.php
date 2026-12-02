<?php

declare(strict_types=1);

// Spam protection: CSRF token, honeypot field "website", minimum fill time.
final class ContactForm
{
    public const int MIN_FILL_SECONDS = 3;

    /** @param Closure(string, string, string, string): bool $mail same signature as mail() */
    public function __construct(
        private readonly array $config,
        private readonly I18n $i18n,
        private readonly Closure $mail,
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

        $headers = "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "Content-Transfer-Encoding: 8bit\r\n"
            . "From: {$this->config['contact_sender']}\r\n"
            . "Reply-To: $email\r\n";
        // RFC 2047: mail headers must be ASCII.
        $subject = '=?UTF-8?B?' . base64_encode('Neue Nachricht über das Kontaktformular') . '?=';
        $text = "Nachricht von $name\r\n" . str_repeat('-', 53) . "\r\n$message";
        if (!($this->mail)($this->config['contact_email'], $subject, $text, $headers)) {
            return $this->i18n->t('form.send.error');
        }

        unset($session['form_loaded_at']);
        $this->log("Contact form sent:\nName: $name, EMail: $email, Message: $message");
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
