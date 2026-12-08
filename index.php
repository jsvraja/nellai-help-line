<?php
// Front controller: every page request comes here (see .htaccess) and is matched to a page in pages/.
declare(strict_types=1);

require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = trim(rawurldecode($path), '/');

if ($path === 'sitemap.xml') {
    require __DIR__ . '/pages/sitemap.php';
    exit;
}

// Tamil pages live under /ta/.
if ($path === 'ta' || str_starts_with($path, 'ta/')) {
    lang('ta');
    $path = trim(substr($path, 2), '/');
}

$parts = $path === '' ? [] : explode('/', $path);
$page = null;
$params = [];

switch (count($parts)) {
    case 0:
        $page = 'home';
        break;
    case 1:
        $map = [
            'emergency' => 'emergency',
            'directory' => 'directory',
            'visit' => 'visit',
            'search' => 'search',
            'contact' => 'contact',
            'about' => 'about',
            'privacy' => 'privacy',
            'terms' => 'terms',
        ];
        $page = $map[$parts[0]] ?? null;
        break;
    case 2:
        if ($parts[0] === 'directory' && ($c = find_by_slug(load_json('directory')['categories'], $parts[1]))) {
            $page = 'category';
            $params['category'] = $c;
        } elseif ($parts[0] === 'visit' && ($p = find_by_slug(load_json('places')['places'], $parts[1]))) {
            $page = 'place';
            $params['place'] = $p;
        }
        break;
}

// Pages are served with a trailing slash, e.g. /visit/ not /visit.
$requested = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($page !== null && !str_ends_with($requested, '/')) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $requested . '/' . ($qs !== '' ? "?$qs" : ''), true, 301);
    exit;
}

if ($page === null) {
    http_response_code(404);
    $page = '404';
}

extract($params);
require __DIR__ . "/pages/$page.php";
