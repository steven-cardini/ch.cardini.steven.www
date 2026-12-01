<?php

declare(strict_types=1);

use ReCaptcha\ReCaptcha;

final class ContactForm
{
    /** @param Closure(string, string, string, string): bool $mail same signature as mail() */
    public function __construct(
        private readonly array $config,
        private readonly I18n $i18n,
        private readonly ReCaptcha $recaptcha,
        private readonly Closure $mail,
    ) {
    }

    // Returns "OK" or an error message for the user.
    public function submit(array $input, string $remoteIp): string
    {
        [$name, $email, $message, $captcha] = array_map(
            fn (string $key): string => is_string($input[$key] ?? null) ? trim($input[$key]) : '',
            ['name', 'email', 'message', 'recaptcha'],
        );

        if ($captcha === '') {
            return $this->i18n->t('form.captcha.required');
        }
        if ($name === '' || $email === '' || $message === '') {
            return $this->i18n->t('form.fields.required');
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->i18n->t('form.email.invalid');
        }
        $verification = $this->recaptcha->verify($captcha, $remoteIp);
        if (!$verification->isSuccess()) {
            $this->log('reCAPTCHA failed: ' . implode(', ', $verification->getErrorCodes()));
            return $this->i18n->t('form.captcha.invalid');
        }

        $headers = "Content-Type: text/plain; charset=UTF-8\r\n"
            . "From: {$this->config['contact_sender']}\r\n"
            . "Reply-To: $email\r\n";
        $text = "Nachricht von $name\r\n" . str_repeat('-', 53) . "\r\n$message";
        if (!($this->mail)($this->config['contact_email'], 'Neue Nachricht über das Kontaktformular', $text, $headers)) {
            return $this->i18n->t('form.send.error');
        }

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
