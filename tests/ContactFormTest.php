<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContactFormTest extends TestCase
{
    private const array VALID = ['name' => 'Ann', 'email' => 'ann@example.com', 'message' => 'Hi', 'csrf_token' => 'token', 'website' => ''];

    private string $dataDir;
    private array $mails = [];
    private array $session;

    protected function setUp(): void
    {
        $this->dataDir = sys_get_temp_dir() . '/contact-form-test-' . bin2hex(random_bytes(4));
        $this->session = ['csrf_token' => 'token', 'form_loaded_at' => time() - ContactForm::MIN_FILL_SECONDS];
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
            'no CSRF token' => [['csrf_token' => ''] + self::VALID, 'form.session.expired'],
            'wrong CSRF token' => [['csrf_token' => 'other'] + self::VALID, 'form.session.expired'],
            'CSRF token as array' => [['csrf_token' => ['token']] + self::VALID, 'form.session.expired'],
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
        $this->assertSame((new I18n('en'))->t($errorKey), $this->form()->submit($input, $this->session));
        $this->assertSame([], $this->mails);
    }

    public static function sessions(): array
    {
        return [
            'no session' => [[]],
            'no load time' => [['csrf_token' => 'token']],
            'no token' => [['form_loaded_at' => 0]],
        ];
    }

    #[DataProvider('sessions')]
    public function testRejectsMissingSession(array $session): void
    {
        $this->assertSame((new I18n('en'))->t('form.session.expired'), $this->form()->submit(self::VALID, $session));
        $this->assertSame([], $this->mails);
    }

    public function testRejectsFilledHoneypotAndLogs(): void
    {
        $this->assertSame((new I18n('en'))->t('form.rejected'), $this->form()->submit(['website' => 'x'] + self::VALID, $this->session));
        $this->assertSame([], $this->mails);
        $this->assertStringContainsString('rejected: honeypot filled', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testRejectsFastSubmissionAndLogs(): void
    {
        $this->session['form_loaded_at'] = time() - ContactForm::MIN_FILL_SECONDS + 1;
        $this->assertSame((new I18n('en'))->t('form.rejected'), $this->form()->submit(self::VALID, $this->session));
        $this->assertSame([], $this->mails);
        $this->assertStringContainsString('rejected: sent too fast', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testStartKeepsTokenAndSetsLoadTime(): void
    {
        $session = [];
        ContactForm::start($session);
        $token = $session['csrf_token'];
        $this->assertMatchesRegularExpression('#^[0-9a-f]{64}$#', $token);

        $session['form_loaded_at'] = 0;
        ContactForm::start($session);
        $this->assertSame($token, $session['csrf_token']);
        $this->assertGreaterThanOrEqual(time() - 1, $session['form_loaded_at']);
    }

    public function testSendsMailOncePerPageLoadAndLogs(): void
    {
        $this->assertSame('OK', $this->form()->submit(self::VALID, $this->session));
        $this->assertSame((new I18n('en'))->t('form.session.expired'), $this->form()->submit(self::VALID, $this->session));

        $this->assertCount(1, $this->mails);
        [$to, $subject, $text, $headers] = $this->mails[0];
        $this->assertSame('owner@example.com', $to);
        $this->assertSame('Neue Nachricht über das Kontaktformular', iconv_mime_decode($subject));
        $this->assertMatchesRegularExpression('#^[\x20-\x7e]+$#', $subject);
        $this->assertStringContainsString("Nachricht von Ann\r\n", $text);
        $this->assertStringEndsWith("\r\nHi", $text);
        $this->assertStringContainsString("From: noreply@example.com\r\n", $headers);
        $this->assertStringContainsString("Reply-To: ann@example.com\r\n", $headers);
        $this->assertStringContainsString('EMail: ann@example.com', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testReportsMailFailure(): void
    {
        $this->assertSame((new I18n('de'))->t('form.send.error'), $this->form('de', mailSent: false)->submit(self::VALID, $this->session));
        $this->assertFileDoesNotExist("$this->dataDir/logs/contact.log");
        $this->assertArrayHasKey('form_loaded_at', $this->session);
    }

    private function form(string $lang = 'en', bool $mailSent = true): ContactForm
    {
        $config = ['contact_email' => 'owner@example.com', 'contact_sender' => 'noreply@example.com', 'data_dir' => $this->dataDir];
        $mail = function (string ...$args) use ($mailSent): bool {
            $this->mails[] = $args;
            return $mailSent;
        };
        return new ContactForm($config, new I18n($lang), $mail);
    }
}
