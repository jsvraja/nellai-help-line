<?php
// Built from the data files, so new places and categories appear automatically.
$paths = ['', 'emergency/', 'directory/', 'visit/', 'contact/', 'about/', 'privacy/', 'terms/'];
foreach (load_json('directory')['categories'] as $c) {
    $paths[] = 'directory/' . $c['slug'] . '/';
}
foreach (load_json('places')['places'] as $p) {
    $paths[] = 'visit/' . $p['slug'] . '/';
}
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">', "\n";
foreach ($paths as $path) {
    foreach (['en', 'ta'] as $l) {
        echo "  <url>\n    <loc>", e(abs_url(url($path, $l))), "</loc>\n";
        echo '    <xhtml:link rel="alternate" hreflang="en-IN" href="', e(abs_url(url($path, 'en'))), "\"/>\n";
        echo '    <xhtml:link rel="alternate" hreflang="ta-IN" href="', e(abs_url(url($path, 'ta'))), "\"/>\n";
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
