<?php

declare(strict_types=1);

// Photo albums: data in data_dir (albums.json, albums/<id>.json), photos in public/albums/<id>/.
final class Albums
{
    public function __construct(private readonly string $dataDir)
    {
    }

    /** @return array<string, array> albums by ID */
    public function all(): array
    {
        return $this->read("$this->dataDir/albums.json");
    }

    /** @return ?list<array> Galleria data source, null if the album does not exist */
    public function photos(string $id, string $lang): ?array
    {
        if (!array_key_exists($id, $this->all())) {
            return null;
        }
        $photos = [];
        foreach ($this->read("$this->dataDir/albums/$id.json") as $fileName => $photo) {
            $url = '/albums/' . rawurlencode($id) . '/';
            $file = rawurlencode((string) $fileName);
            $item = ['image' => "$url$file", 'thumb' => "{$url}thumbs/$file"];
            if (($photo['titles'][$lang] ?? '') !== '') {
                $item['title'] = e($photo['titles'][$lang]);
            }
            if (($photo['captions'][$lang] ?? '') !== '') {
                $item['description'] = e($photo['captions'][$lang]);
            }
            $photos[] = $item;
        }
        return $photos;
    }

    private function read(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }
        return json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
    }
}
