<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Sends via PHPMailer to tests/smtp_sink.php.
final class ContactFormTest extends TestCase
{
    private const array VALID = ['name' => 'Jürg', 'email' => 'jurg@example.com', 'message' => "Grüezi\n.\nHi", 'csrf_token' => 'token', 'website' => ''];

    private static mixed $sink;
    private static int $sinkPort;
    private static string $mailDir;
    private string $dataDir;
    private array $session;

    public static function setUpBeforeClass(): void
    {
        self::$sinkPort = self::freePort();
        self::$mailDir = sys_get_temp_dir() . '/contact-form-mails-' . bin2hex(random_bytes(4));
        mkdir(self::$mailDir);
        self::$sink = proc_open([PHP_BINARY, __DIR__ . '/smtp_sink.php', (string) self::$sinkPort, self::$mailDir], [], $pipes);
        for ($i = 0; !@fsockopen('127.0.0.1', self::$sinkPort); $i++) {
            if ($i === 50) {
                self::tearDownAfterClass();
                throw new RuntimeException('SMTP sink did not start');
            }
            usleep(100_000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$sink);
        proc_close(self::$sink);
        @rmdir(self::$mailDir);
    }

    protected function setUp(): void
    {
        $this->dataDir = sys_get_temp_dir() . '/contact-form-test-' . bin2hex(random_bytes(4));
        $this->session = ['csrf_token' => 'token', 'form_loaded_at' => time() - ContactForm::MIN_FILL_SECONDS];
    }

    protected function tearDown(): void
    {
        array_map('unlink', [...glob("$this->dataDir/logs/*") ?: [], ...glob(self::$mailDir . '/*') ?: []]);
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
        $this->assertSame([], $this->mails());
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
        $this->assertSame([], $this->mails());
    }

    public function testRejectsFilledHoneypotAndLogs(): void
    {
        $this->assertSame((new I18n('en'))->t('form.rejected'), $this->form()->submit(['website' => 'x'] + self::VALID, $this->session));
        $this->assertSame([], $this->mails());
        $this->assertStringContainsString('rejected: honeypot filled', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testRejectsFastSubmissionAndLogs(): void
    {
        $this->session['form_loaded_at'] = time() - ContactForm::MIN_FILL_SECONDS + 1;
        $this->assertSame((new I18n('en'))->t('form.rejected'), $this->form()->submit(self::VALID, $this->session));
        $this->assertSame([], $this->mails());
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

        $mails = $this->mails();
        $this->assertCount(1, $mails);
        [$to, $headers, $body] = $mails[0];
        $this->assertSame(['owner@example.com'], $to);
        $this->assertSame('Neue Nachricht über das Kontaktformular', $headers['Subject']);
        $this->assertSame('noreply@example.com', $headers['From']);
        $this->assertSame('Jürg <jurg@example.com>', $headers['Reply-To']);
        $this->assertSame('text/plain; charset=utf-8', $headers['Content-Type']);
        $this->assertSame("Nachricht von Jürg\r\n" . str_repeat('-', 53) . "\r\nGrüezi\r\n.\r\nHi", rtrim($body));
        $this->assertStringContainsString('EMail: jurg@example.com', (string) file_get_contents("$this->dataDir/logs/contact.log"));
    }

    public function testReportsAndLogsMailFailure(): void
    {
        $this->assertSame((new I18n('de'))->t('form.send.error'), $this->form('de', self::freePort())->submit(self::VALID, $this->session));
        $log = (string) file_get_contents("$this->dataDir/logs/contact.log");
        $this->assertStringContainsString('Contact form mail failed: SMTP Error: Could not connect to SMTP host.', $log);
        $this->assertStringContainsString('EMail: jurg@example.com', $log);
        $this->assertArrayHasKey('form_loaded_at', $this->session);
    }

    private function form(string $lang = 'en', ?int $smtpPort = null): ContactForm
    {
        $mailer = smtp_mailer(['host' => '127.0.0.1', 'port' => $smtpPort ?? self::$sinkPort, 'encryption' => '',
            'username' => '', 'password' => '', 'from_email' => 'noreply@example.com']);
        $config = ['contact_email' => 'owner@example.com', 'data_dir' => $this->dataDir];
        return new ContactForm($config, new I18n($lang), $mailer);
    }

    /** @return list<array{list<string>, array<string, string>, string}> recipients, decoded headers, body */
    private function mails(): array
    {
        return array_map(function (string $file): array {
            $mail = json_decode((string) file_get_contents($file), true);
            [$headers, $body] = explode("\r\n\r\n", $mail['data'], 2);
            return [$mail['to'], iconv_mime_decode_headers($headers, 0, 'UTF-8'), $body];
        }, glob(self::$mailDir . '/*.json') ?: []);
    }

    private static function freePort(): int
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $port = (int) substr((string) stream_socket_get_name($socket, false), strrpos((string) stream_socket_get_name($socket, false), ':') + 1);
        fclose($socket);
        return $port;
    }
}
