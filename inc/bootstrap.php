<?php
// Shared setup: site settings, language, data loading and small helpers.
declare(strict_types=1);

const ROOT = __DIR__ . '/..';

function site(): array
{
    static $site = null;
    return $site ??= load_json('site');
}

function load_json(string $name): array
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $path = ROOT . "/data/$name.json";
        $data = json_decode((string) file_get_contents($path), true);
        if (!is_array($data)) {
            throw new RuntimeException("data/$name.json is missing or not valid JSON");
        }
        $cache[$name] = $data;
    }
    return $cache[$name];
}

/** Current language: 'en' or 'ta'. Set by the router. */
function lang(?string $set = null): string
{
    static $lang = 'en';
    if ($set !== null) {
        $lang = $set === 'ta' ? 'ta' : 'en';
    }
    return $lang;
}

/** UI string in the current language. */
function t(string $key): string
{
    static $strings = null;
    $strings ??= require ROOT . '/inc/strings.php';
    return $strings[lang()][$key] ?? $strings['en'][$key] ?? $key;
}

/** A data field in the current language, e.g. tr($place, 'name') reads name_ta in Tamil. */
function tr(array $item, string $field): string
{
    if (lang() === 'ta' && !empty($item[$field . '_ta'])) {
        return (string) $item[$field . '_ta'];
    }
    return (string) ($item[$field] ?? '');
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Site path in the current language: url('visit/') gives /visit/ or /ta/visit/. */
function url(string $path = '', ?string $forLang = null): string
{
    $l = $forLang ?? lang();
    $path = ltrim($path, '/');
    return ($l === 'ta' ? '/ta/' : '/') . $path;
}

function abs_url(string $path): string
{
    return rtrim(site()['base_url'], '/') . $path;
}

/** Digits and + only, for tel: links. */
function tel(string $phone): string
{
    return preg_replace('/[^0-9+]/', '', $phone) ?? '';
}

/** False for an empty number or a placeholder such as "+91 00000 00000". */
function real_phone(?string $phone): bool
{
    $digits = preg_replace('/\D/', '', (string) $phone) ?? '';
    $local = str_starts_with($digits, '91') && strlen($digits) > 10 ? substr($digits, 2) : $digits;
    return strlen($local) >= 3 && trim($local, '0') !== '';
}

/** True once data/site.json has a real WhatsApp number. Until then WhatsApp buttons point to the contact page. */
function whatsapp_ready(): bool
{
    return real_phone(site()['whatsapp'] ?? '');
}

/** "Ask us" button: WhatsApp (with a prefilled message) when the number is set, otherwise the contact page. */
function ask_button(string $text = '', string $class = 'btn wa'): string
{
    if (whatsapp_ready()) {
        return '<a class="' . e($class) . '" href="' . e(whatsapp_link($text)) . '" rel="noopener">' . icon('whatsapp') . ' ' . e(t('whatsapp_us')) . '</a>';
    }
    return '<a class="' . e(str_replace(' wa', '', $class)) . '" href="' . e(url('contact/')) . '">' . icon('chat') . ' ' . e(t('nav_contact')) . '</a>';
}

/** Link for "tell us" notes: WhatsApp when set, otherwise the contact page. */
function ask_href(string $text = ''): string
{
    return whatsapp_ready() ? whatsapp_link($text) : url('contact/');
}

/** Phone number markup: tap-to-call when verified, plain text with a badge when not. */
function phone_html(array $item): string
{
    $phone = (string) ($item['phone'] ?? '');
    if (!real_phone($phone)) {
        return '<span class="badge">' . e(t('number_soon')) . '</span>';
    }
    if (!empty($item['verified'])) {
        return '<a class="call" href="tel:' . e(tel($phone)) . '">' . e($phone) . '</a>';
    }
    return '<span class="phone-unverified">' . e($phone) . '</span> <span class="badge">' . e(t('to_verify')) . '</span>';
}

/** Directions link for a place: its own "map_url" (an exact Google Maps pin) when set, else a search. */
function place_map_href(array $place): string
{
    return (string) ($place['map_url'] ?? maps_link($place['map']));
}

function maps_link(string $query): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
}

function whatsapp_link(string $text = ''): string
{
    $n = preg_replace('/\D/', '', site()['whatsapp']);
    return 'https://wa.me/' . $n . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function find_by_slug(array $items, string $slug): ?array
{
    foreach ($items as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }
    return null;
}

/** Current month (1-12) in India time. */
function current_month(): int
{
    return (int) (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('n');
}

function in_season(array $place, ?int $month = null): bool
{
    return in_array($month ?? current_month(), $place['season'] ?? [], true);
}

function all_year(array $place): bool
{
    return count($place['season'] ?? []) === 12;
}

/** Short month names in the current language, 1-indexed. */
function month_names(): array
{
    $m = explode(',', t('months'));
    return array_combine(range(1, 12), $m);
}

/** Card colour theme for a place: its own "theme" field, else from its kind. */
function place_theme(array $place): string
{
    return (string) ($place['theme'] ?? kind_theme($place['kind']));
}

/** Icon name for a place: its own "icon" field, else its kind. */
function place_icon(array $place): string
{
    return (string) ($place['icon'] ?? $place['kind']);
}

/** The site's own featured business (a place with "own": true), if any. */
function own_place(): ?array
{
    foreach (load_json('places')['places'] as $p) {
        if (!empty($p['own'])) {
            return $p;
        }
    }
    return null;
}

/** Visual theme for a place kind: used for card colours. */
function kind_theme(string $kind): string
{
    return match ($kind) {
        'temple', 'heritage' => 'saffron',
        'waterfall', 'river', 'dam' => 'water',
        'wildlife', 'scenic' => 'forest',
        'food' => 'sweet',
        default => 'water',
    };
}

/** Days a listing keeps its "New" badge after its "added" date. Change with "new_days" in data/site.json. */
function new_days(): int
{
    return (int) (site()['new_days'] ?? 30);
}

/** A listing's "added" date (YYYY-MM-DD), or null when it has none or it is not a valid date. */
function added_date(array $item): ?DateTimeImmutable
{
    $added = (string) ($item['added'] ?? '');
    $tz = new DateTimeZone('Asia/Kolkata');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $added, $tz);
    return $date && $date->format('Y-m-d') === $added ? $date : null;
}

/** True when a listing was added in the last new_days() days (India time). */
function is_new(array $item): bool
{
    $date = added_date($item);
    if ($date === null) {
        return false;
    }
    $today = new DateTimeImmutable('today', new DateTimeZone('Asia/Kolkata'));
    return $date <= $today && $date->diff($today)->days < new_days();
}

/** "New" chip for a recently added listing, or '' for older ones. */
function new_badge(array $item): string
{
    return is_new($item) ? '<span class="kind new">' . e(t('new_badge')) . '</span>' : '';
}

/** Anchor id for a directory listing, so links can jump to it on its category page. */
function listing_anchor(array $item): string
{
    return 'l-' . substr(md5((string) ($item['name'] ?? '')), 0, 8);
}

/**
 * Recently added listings for the home page, newest first, at most $limit of each:
 * ['directory' => [[item, category], ...], 'visit' => [place, ...], 'food' => [shop, ...]].
 */
function recent_additions(int $limit = 4): array
{
    $newest = function (array $list, callable $item) use ($limit): array {
        $list = array_values(array_filter($list, fn($x) => is_new($item($x))));
        usort($list, fn($a, $b) => strcmp((string) $item($b)['added'], (string) $item($a)['added']));
        return array_slice($list, 0, $limit);
    };
    $dir = [];
    foreach (load_json('directory')['categories'] as $c) {
        foreach ($c['items'] as $i) {
            $dir[] = [$i, $c];
        }
    }
    return [
        'directory' => $newest($dir, fn($x) => $x[0]),
        'visit' => $newest(load_json('places')['places'], fn($x) => $x),
        'food' => $newest(load_json('food')['shops'], fn($x) => $x),
    ];
}

/** Cache-busting version for a file under assets/: changes whenever the file changes, so browsers fetch the new copy. */
function asset_version(string $file): string
{
    $path = ROOT . '/assets/' . $file;
    return is_file($path) ? substr(md5_file($path), 0, 8) : '1';
}
