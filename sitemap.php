<?php
require_once __DIR__ . '/config.php';
header('Content-Type: text/xml; charset=utf-8');

$urls = [
    ['loc' => route('welcome'), 'priority' => '1.0'],
    ['loc' => route('apbdes.index'), 'priority' => '0.8'],
    ['loc' => route('statistik.index'), 'priority' => '0.8'],
    ['loc' => route('layanan-surat.index'), 'priority' => '0.8'],
    ['loc' => route('pengaduan.index'), 'priority' => '0.7'],
    ['loc' => route('struktur.index'), 'priority' => '0.7'],
];

$berita = $pdo->query('SELECT slug, updated_at FROM beritas WHERE tampilkan = 1')->fetchAll();
foreach ($berita as $b) {
    $urls[] = [
        'loc' => route('berita.show', $b->slug),
        'priority' => '0.6',
        'lastmod' => date(DATE_ATOM, strtotime($b->updated_at)),
    ];
}

$halaman = $pdo->query('SELECT slug, updated_at FROM halaman_desas')->fetchAll();
foreach ($halaman as $h) {
    $urls[] = [
        'loc' => route('halaman.show', $h->slug),
        'priority' => '0.6',
        'lastmod' => date(DATE_ATOM, strtotime($h->updated_at)),
    ];
}
?>
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
    <url>
        <loc><?= htmlspecialchars($url['loc']) ?></loc>
        <?php if (isset($url['lastmod'])): ?>
        <lastmod><?= $url['lastmod'] ?></lastmod>
        <?php endif; ?>
        <priority><?= $url['priority'] ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
