<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReCaptcha\ReCaptcha;
use ReCaptcha\RequestMethod;
use ReCaptcha\RequestParameters;

final class ContactFormTest extends TestCase
{
    private const array VALID = ['name' => 'Ann', 'email' => 'ann@example.com', 'message' => 'Hi', 'recaptcha' => 'token'];

    private string $dataDir;
    private array $mails = [];

    protected function setUp(): void
    {
        $this->dataDir = sys_get_temp_dir() . '/contact-form-test-' . bin2hex(random_bytes(4));
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob("$this->dataDir/logs/*") ?: []);
        @rmdir("$this->dataDir/logs");
        @rmdir($this->dataDir);
    }

    public static function invalidInputs(): array
    {
        return [
            'no captcha' => [['recaptcha' => ''] + self::VALID, 'form.captcha.required'],
            'no name' => [['name' => ' '] + self::VALID, 'form.fields.required'],
            'name as array' => [['name' => ['Ann']] + self::VALID, 'form.fields.required'],
            'no message' => [['message' => ''] + self::VALID, 'form.fields.required'],
            'invalid email' => [['email' => 'ann'] + self::VALID, 'form.email.invalid'],
            'header injection' => [['email' => "ann@example.com\r\nBcc: x@example.com"] + self::VALID, 'form.email.invalid'],
        ];
    }

    #[DataProvider('invalidInputs')]
    public function testRejectsInvalidInput(array $input, string $errorKey): void
    {
        $this->assertSame((new I18n('en'))->t($errorKey), $this->form()->submit($input, '127.0.0.1'));
        $this->assertSame([], $this->mails);
    }

    public function testRejectsFailedCaptchaAndLogsErrorCodes(): void
    {
        $this->assertSame((new I18n('en'))->t('form.captcha.invalid'), $this->form(captchaValid: false)->submit(self::VALID, '127.0.0.1'));
        $this->assertSame([], $this->mails);
        $this->assertStringContainsString('reCAPTCHA failed: invalid-input-secret', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testSendsMailAndLogs(): void
    {
        $this->assertSame('OK', $this->form()->submit(self::VALID, '127.0.0.1'));

        $this->assertCount(1, $this->mails);
        [$to, , $text, $headers] = $this->mails[0];
        $this->assertSame('owner@example.com', $to);
        $this->assertStringContainsString("Nachricht von Ann\r\n", $text);
        $this->assertStringEndsWith("\r\nHi", $text);
        $this->assertStringContainsString("From: noreply@example.com\r\n", $headers);
        $this->assertStringContainsString("Reply-To: ann@example.com\r\n", $headers);
        $this->assertStringContainsString('EMail: ann@example.com', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testReportsMailFailure(): void
    {
        $this->assertSame((new I18n('de'))->t('form.send.error'), $this->form('de', mailSent: false)->submit(self::VALID, '127.0.0.1'));
        $this->assertFileDoesNotExist("$this->dataDir/logs/contact.log");
    }

    private function form(string $lang = 'en', bool $captchaValid = true, bool $mailSent = true): ContactForm
    {
        $captcha = new class ($captchaValid) implements RequestMethod {
            public function __construct(private readonly bool $valid)
            {
            }

            public function submit(RequestParameters $params): string
            {
                return json_encode($this->valid ? ['success' => true] : ['success' => false, 'error-codes' => ['invalid-input-secret']]);
            }
        };
        $config = ['contact_email' => 'owner@example.com', 'contact_sender' => 'noreply@example.com', 'data_dir' => $this->dataDir];
        $mail = function (string ...$args) use ($mailSent): bool {
            $this->mails[] = $args;
            return $mailSent;
        };
        return new ContactForm($config, new I18n($lang), new ReCaptcha('secret', $captcha), $mail);
    }
}
