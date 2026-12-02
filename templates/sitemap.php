<?php declare(strict_types=1); ?>
<?= '<?xml version="1.0" encoding="UTF-8"?>' . "\n" ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (I18n::LANGUAGES as $lang): ?>
    <url><loc><?= e("$baseUrl/$lang") ?></loc></url>
<?php endforeach ?>
</urlset>
