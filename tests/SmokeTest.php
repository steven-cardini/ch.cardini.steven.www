<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// GET requests only: the admin area has no login yet and must not be modified.
final class SmokeTest extends TestCase
{
    private static mixed $server;
    private static string $baseUrl;
    private static string $errorLog;

    public static function setUpBeforeClass(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        self::$baseUrl = "http://$address";
        self::$errorLog = tempnam(sys_get_temp_dir(), 'smoke');

        $root = dirname(__DIR__);
        self::$server = proc_open(
            [PHP_BINARY, '-d', 'display_errors=0', '-d', 'log_errors=1', '-d', 'error_reporting=-1',
                '-d', 'error_log=' . self::$errorLog, '-S', $address, "$root/tests/router.php"],
            [['file', '/dev/null', 'r'], ['file', '/dev/null', 'w'], ['file', '/dev/null', 'w']],
            $pipes,
            $root,
        );

        [$host, $port] = explode(':', $address);
        for ($i = 0; !@fsockopen($host, (int) $port); $i++) {
            if ($i === 50) {
                self::tearDownAfterClass();
                throw new RuntimeException("Server did not start on $address");
            }
            usleep(100_000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$server);
        proc_close(self::$server);
        unlink(self::$errorLog);
    }

    public static function routes(): array
    {
        return [
            'root, no language' => ['/', [], 302, '/en'],
            'root, German browser' => ['/', ['Accept-Language: de-CH,de;q=0.9'], 302, '/de'],
            'public, English' => ['/en', [], 200, null],
            'public, German' => ['/de', [], 200, null],
            'admin home' => ['/admin', [], 200, null],
            'admin, list albums' => ['/admin/list-albums', [], 200, null],
            'admin, add album form' => ['/admin/add-album', [], 200, null],
            'contact API without input' => ['/resources/api/contact.php', [], 200, null],
            'stylesheet' => ['/resources/css/style.css', [], 200, null],
            'unknown page' => ['/does-not-exist.php', [], 404, null],
        ];
    }

    #[DataProvider('routes')]
    public function testRoute(string $path, array $headers, int $status, ?string $location): void
    {
        file_put_contents(self::$errorLog, '');
        $context = stream_context_create(['http' => [
            'header' => $headers,
            'follow_location' => 0,
            'ignore_errors' => true,
        ]]);

        file_get_contents(self::$baseUrl . $path, false, $context);
        $response = implode("\n", http_get_last_response_headers() ?? []);

        $this->assertMatchesRegularExpression("#^HTTP/\S+ $status #", $response);
        if ($location !== null) {
            $this->assertMatchesRegularExpression('#^Location: ' . preg_quote($location) . '$#mi', $response);
        }
        $this->assertStringNotContainsString('Fatal error', (string) file_get_contents(self::$errorLog));
    }
}
