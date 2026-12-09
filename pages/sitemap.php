<?php
// Built from the data files, so new places and categories appear automatically.
// lastmod is the date the data file behind each page last changed.
$mod = fn(string $file) => date('Y-m-d', (int) filemtime(ROOT . '/' . $file));
$paths = [
    '' => $mod('data/places.json'),
    'emergency/' => $mod('data/emergency.json'),
    'directory/' => $mod('data/directory.json'),
    'visit/' => $mod('data/places.json'),
    'food/' => $mod('data/food.json'),
    'contact/' => $mod('data/site.json'),
    'about/' => $mod('pages/about.php'),
    'privacy/' => $mod('pages/privacy.php'),
    'terms/' => $mod('pages/terms.php'),
];
foreach (load_json('directory')['categories'] as $c) {
    $paths['directory/' . $c['slug'] . '/'] = $mod('data/directory.json');
}
foreach (load_json('places')['places'] as $p) {
    $paths['visit/' . $p['slug'] . '/'] = $mod('data/places.json');
}
foreach (food_shops() as $s) {
    $paths['food/' . $s['slug'] . '/'] = $mod('data/food.json');
}
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">', "\n";
foreach ($paths as $path => $lastmod) {
    $path = (string) $path;
    foreach (['en', 'ta'] as $l) {
        echo "  <url>\n    <loc>", e(abs_url(url($path, $l))), "</loc>\n";
        echo "    <lastmod>", $lastmod, "</lastmod>\n";
        echo '    <xhtml:link rel="alternate" hreflang="en-IN" href="', e(abs_url(url($path, 'en'))), "\"/>\n";
        echo '    <xhtml:link rel="alternate" hreflang="ta-IN" href="', e(abs_url(url($path, 'ta'))), "\"/>\n";
        echo '    <xhtml:link rel="alternate" hreflang="x-default" href="', e(abs_url(url($path, 'en'))), "\"/>\n";
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
