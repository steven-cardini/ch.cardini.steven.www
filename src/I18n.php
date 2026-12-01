<?php

declare(strict_types=1);

final class I18n
{
    public const array LANGUAGES = ['en', 'de'];

    private array $texts;

    public function __construct(public readonly string $lang)
    {
        if (!in_array($lang, self::LANGUAGES, true)) {
            throw new InvalidArgumentException("Unsupported language: $lang");
        }
        $file = dirname(__DIR__) . "/lang/$lang.json";
        $this->texts = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
    }

    // First supported language of: requested, cookie, browser. Default: English.
    public static function detect(mixed $requested = null): string
    {
        $browser = substr((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 0, 2);
        foreach ([$requested, $_COOKIE['lang'] ?? null, $browser] as $lang) {
            if (in_array($lang, self::LANGUAGES, true)) {
                return $lang;
            }
        }
        return self::LANGUAGES[0];
    }

    public function t(string $key): string
    {
        $text = $this->texts[$key] ?? null;
        return is_string($text) ? $text : "Missing translation [$key]";
    }

    /** @return list<array{title: string, paragraphs: list<string>}> */
    public function sections(string $key): array
    {
        return $this->texts[$key] ?? [];
    }
}
