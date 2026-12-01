<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LintTest extends TestCase
{
    public static function phpFiles(): iterable
    {
        $root = dirname(__DIR__);
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $path = substr($file->getPathname(), strlen($root) + 1);
            if ($file->getExtension() === 'php' && !preg_match('#(^|/)(\.git|vendor|node_modules)/#', $path)) {
                yield $path => [$file->getPathname()];
            }
        }
    }

    #[DataProvider('phpFiles')]
    public function testSyntax(string $file): void
    {
        exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file) . ' 2>&1', $output, $exitCode);
        $this->assertSame(0, $exitCode, implode("\n", $output));
    }

    #[DataProvider('phpFiles')]
    public function testStrictTypes(string $file): void
    {
        $this->assertTrue(str_contains((string) file_get_contents($file), 'declare(strict_types=1);'), 'declare(strict_types=1); missing');
    }
}
