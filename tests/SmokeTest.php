<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Requests against the PHP built-in server with album data from tests/fixtures/data/ and tests/fixtures/version.json.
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
                '-d', 'error_log=' . self::$errorLog, '-S', $address, '-t', "$root/public", "$root/tests/router.php"],
            [['file', '/dev/null', 'r'], ['file', '/dev/null', 'w'], ['file', '/dev/null', 'w']],
            $pipes,
            $root,
            ['DATA_DIR' => __DIR__ . '/fixtures/data', 'VERSION_FILE' => __DIR__ . '/fixtures/version.json'] + getenv(),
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
            'root, no language' => ['GET', '/', [], 302, '/en'],
            'root, German browser' => ['GET', '/', ['Accept-Language: de-CH,de;q=0.9'], 302, '/de'],
            'root, language cookie' => ['GET', '/', ['Cookie: lang=de', 'Accept-Language: en'], 302, '/de'],
            'public, English' => ['GET', '/en', [], 200, '<html lang="en">'],
            'public, German' => ['GET', '/de', [], 200, '<html lang="de">'],
            'public, HEAD' => ['HEAD', '/en', [], 200, null],
            'contact without session' => ['POST', '/api/contact', [], 200, 'session has expired'],
            'contact without session, German' => ['POST', '/api/contact', [], 200, 'Sitzung ist abgelaufen', 'lang=de'],
            'contact via GET' => ['GET', '/api/contact', [], 404, null],
            'album data' => ['GET', '/api/albums/0a1b2c3d?lang=de', [], 200, '"title":"See"'],
            'unknown album' => ['GET', '/api/albums/ffffffff', [], 404, null],
            'invalid album ID' => ['GET', '/api/albums/..%2Falbums', [], 404, null],
            'stylesheet' => ['GET', '/css/style.css', [], 200, null],
            'favicon' => ['GET', '/favicon.ico', [], 200, null],
            'old public page' => ['GET', '/pages/public/public-index.php', [], 404, null],
            'old contact API' => ['POST', '/resources/api/contact.php', [], 404, null],
            'removed admin' => ['GET', '/admin/list-albums', [], 404, null],
            'path ending in "en"' => ['GET', '/hidden', [], 404, null],
            'trailing slash' => ['GET', '/en/', [], 404, null],
            'front controller file' => ['GET', '/index.php', [], 404, null],
            'config outside public' => ['GET', '/../config/config.private.php', [], 404, null],
            'unlisted sub-site' => ['GET', '/architecture/', [], 200, '<h1>Architekten-Kompass</h1>'],
            'unlisted sub-site, no slash' => ['GET', '/architecture', [], 301, '/architecture/'],
            'unlisted sub-site, page' => ['GET', '/architecture/api.html', [], 200, '<h1>API-Prinzipien</h1>'],
            'unlisted sub-site, font' => ['GET', '/vendor/fonts/space-grotesk/700.css', [], 200, 'Space Grotesk'],
            'unlisted sub-site, unknown page' => ['GET', '/architecture/missing.html', [], 404, null],
        ];
    }

    #[DataProvider('routes')]
    public function testRoute(string $method, string $path, array $headers, int $status, ?string $expected, string $body = ''): void
    {
        [$responseStatus, $responseHeaders, $responseBody] = $this->request($method, $path, $headers, $body);

        $this->assertSame($status, $responseStatus);
        if ($status === 301 || $status === 302) {
            $this->assertMatchesRegularExpression('#^Location: ' . preg_quote((string) $expected) . '$#mi', $responseHeaders);
        } elseif ($expected !== null) {
            $this->assertStringContainsString($expected, $responseBody);
        }
        $this->assertSame('', file_get_contents(self::$errorLog), 'PHP errors, warnings or notices');
    }

    #[DataProvider('languages')]
    public function testPageIsCompleteAndEscaped(string $lang): void
    {
        [, , $body] = $this->request('GET', "/$lang");

        $this->assertStringNotContainsString('Missing translation', $body);
        $this->assertStringNotContainsString('/architecture', $body, 'unlisted sub-site linked');
        $this->assertStringEndsWith("</html>\n", $body);
        $this->assertStringContainsString('/albums/0a1b2c3d/front/front%20photo.jpg', $body);
        $this->assertStringContainsString('Version 9f8e7d6 (2025-01-02 03:04)', $body);
        $this->assertStringContainsString('© 2016–2025, Steven Cardini', $body);
        $baseUrl = (require dirname(__DIR__) . '/config/config.php')['base_url'];
        $this->assertStringContainsString("<link rel=\"canonical\" href=\"$baseUrl/$lang\">", $body);
        foreach (['en' => '/en', 'de' => '/de', 'x-default' => '/'] as $hreflang => $path) {
            $this->assertStringContainsString("<link rel=\"alternate\" hreflang=\"$hreflang\" href=\"$baseUrl$path\">", $body);
        }
        $this->assertStringContainsString("<meta property=\"og:url\" content=\"$baseUrl/$lang\">", $body);
        preg_match('#<title>(.+)</title>#', $body, $title);
        $this->assertStringContainsString("<meta property=\"og:title\" content=\"$title[1]\">", $body);
        preg_match('#<meta property="og:image" content="' . preg_quote($baseUrl) . '(/[^"]+)">#', $body, $image);
        $this->assertSame(200, $this->request('GET', $image[1])[0], 'og:image');
        preg_match('#<script type="application/ld\+json">(.+?)</script>#', $body, $jsonLd);
        $person = json_decode($jsonLd[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame(['https://schema.org', 'Person', 'Steven Cardini', "$baseUrl/$lang"], [$person['@context'], $person['@type'], $person['name'], $person['url']]);
        $this->assertStringContainsString("<p class=\"section-subheading text-muted\">{$person['jobTitle']}</p>", $body);
        foreach ($person['sameAs'] as $profile) {
            $this->assertStringContainsString("href=\"$profile\"", $body);
        }
        preg_match_all('#<h([1-6])\b#', $body, $headings);
        $levels = array_map(intval(...), $headings[1]);
        $this->assertSame([1], array_values(array_filter($levels, fn (int $level): bool => $level === 1)), 'one h1');
        foreach (array_slice($levels, 1) as $i => $level) {
            $this->assertLessThanOrEqual($levels[$i] + 1, $level, 'heading level skipped');
        }
        preg_match_all('#<img\b[^>]*>#', $body, $images);
        foreach ($images[0] as $image) {
            $this->assertMatchesRegularExpression('# alt="#', $image);
        }
        if ($lang === 'en') {
            $this->assertStringContainsString('alt="&lt;b&gt;Alps&lt;/b&gt; &amp; lakes"', $body);
            $this->assertStringContainsString('&lt;b&gt;Alps&lt;/b&gt; &amp; lakes', $body);
            $this->assertStringNotContainsString('<b>Alps</b>', $body);
        }
    }

    public static function languages(): array
    {
        return ['English' => ['en'], 'German' => ['de']];
    }

    public function testReferencedFilesExist(): void
    {
        [, , $body] = $this->request('GET', '/en');
        preg_match_all('#(?:src|href)="(/(?:css|js|img|vendor)/[^"]+)"#', $body, $matches);
        $urls = [...array_unique($matches[1]), '/vendor/galleria/themes/classic/galleria.classic.js'];
        foreach (preg_grep('#^/(css|js|vendor)/#', $matches[1]) as $url) {
            $this->assertStringEndsWith('?v=9f8e7d6', $url, 'versioned for long caching');
        }

        $this->assertGreaterThan(10, count($urls));
        for ($i = 0; $i < count($urls); $i++) {
            [$status, , $content] = $this->request('GET', $urls[$i]);
            $this->assertSame(200, $status, $urls[$i]);
            $path = (string) parse_url($urls[$i], PHP_URL_PATH);
            if (str_ends_with($path, '.css')) {
                // First URL of each font src (browsers use the first supported format) and background images.
                preg_match_all('#(?:src:\s*|background(?:-image)?:[^;}]*?)url\([\'"]?([^\'")]+)#', $content, $references);
                foreach (preg_grep('#^data:#', $references[1], PREG_GREP_INVERT) as $reference) {
                    $urls[] = dirname($path) . '/' . strtok($reference, '#');
                }
            }
        }
        $this->assertContains('/css/../img/header-bg.webp', $urls);
    }

    public function testRobotsAndSitemap(): void
    {
        $baseUrl = (require dirname(__DIR__) . '/config/config.php')['base_url'];

        [$status, $headers, $body] = $this->request('GET', '/robots.txt');
        $this->assertSame(200, $status);
        $this->assertMatchesRegularExpression('#^Content-Type: text/plain#mi', $headers);
        $this->assertSame("User-agent: *\nDisallow: /api/\n\nSitemap: $baseUrl/sitemap.xml\n", $body);

        [$status, $headers, $body] = $this->request('GET', '/sitemap.xml');
        $this->assertSame(200, $status);
        $this->assertMatchesRegularExpression('#^Content-Type: application/xml#mi', $headers);
        $sitemap = new DOMDocument();
        $this->assertTrue($sitemap->loadXML($body));
        $this->assertSame('http://www.sitemaps.org/schemas/sitemap/0.9', $sitemap->documentElement->namespaceURI);
        $locations = array_map(fn (DOMNode $loc): string => $loc->textContent, iterator_to_array($sitemap->getElementsByTagName('loc')));
        $this->assertSame(["$baseUrl/en", "$baseUrl/de"], $locations);
        $this->assertSame('', file_get_contents(self::$errorLog), 'PHP errors, warnings or notices');
    }

    public function testContactFormUsesSecureSessionAndCsrfToken(): void
    {
        [, $headers, $body] = $this->request('GET', '/en');
        $this->assertMatchesRegularExpression('#^Set-Cookie: (PHPSESSID=\w+); path=/; secure; HttpOnly; SameSite=Strict$#mi', $headers);
        preg_match('#^Set-Cookie: (PHPSESSID=\w+);#mi', $headers, $cookie);
        preg_match('#id="csrf_token" value="([0-9a-f]{64})"#', $body, $token);
        $this->assertCount(2, $token);

        $post = fn (string $csrfToken): string => $this->request('POST', '/api/contact', ["Cookie: $cookie[1]"], "csrf_token=$csrfToken")[2];
        $this->assertStringContainsString('session has expired', $post(str_repeat('0', 64)));
        $this->assertStringContainsString('provide all required information', $post($token[1]));
        $this->assertSame('', file_get_contents(self::$errorLog), 'PHP errors, warnings or notices');
    }

    public function testAlbumDataIsEscaped(): void
    {
        [, $headers, $body] = $this->request('GET', '/api/albums/0a1b2c3d?lang=en');

        $this->assertMatchesRegularExpression('#^Content-Type: application/json#mi', $headers);
        $this->assertSame(
            [['image' => '/albums/0a1b2c3d/photo%201.jpg', 'thumb' => '/albums/0a1b2c3d/thumbs/photo%201.jpg', 'title' => '&lt;i&gt;Lake&lt;/i&gt;']],
            json_decode($body, true),
        );
    }

    /** @return array{int, string, string} status, headers, body */
    private function request(string $method, string $path, array $headers = [], string $body = ''): array
    {
        file_put_contents(self::$errorLog, '');
        if ($method === 'POST') {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        }
        $context = stream_context_create(['http' => [
            'method' => $method,
            'header' => $headers,
            'content' => $body,
            'follow_location' => 0,
            'ignore_errors' => true,
        ]]);

        $responseBody = (string) file_get_contents(self::$baseUrl . $path, false, $context);
        $responseHeaders = implode("\n", http_get_last_response_headers() ?? []);
        preg_match('#^HTTP/\S+ (\d{3})#', $responseHeaders, $match);
        return [(int) $match[1], $responseHeaders, $responseBody];
    }
}
