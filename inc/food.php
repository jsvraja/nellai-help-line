<?php
// Food Zone: shop data helpers, opening hours, and the ratings / suggestions database.
// Listings live in data/food.json. Ratings and suggestions need MySQL: see README "Food Zone ratings".
declare(strict_types=1);

function food_data(): array
{
    return load_json('food');
}

function food_shops(): array
{
    return food_data()['shops'];
}

function food_dish(string $key): ?array
{
    foreach (food_data()['dishes'] as $d) {
        if ($d['key'] === $key) {
            return $d;
        }
    }
    return null;
}

function food_area(string $key): ?array
{
    foreach (food_data()['areas'] as $a) {
        if ($a['key'] === $key) {
            return $a;
        }
    }
    return null;
}

function food_map_href(array $shop): string
{
    return (string) ($shop['map_url'] ?? maps_link($shop['map'] ?? $shop['name']));
}

/* ---------- Opening hours ---------- */

/**
 * Parse a schema.org opening_hours string such as "Mo-Sa 12:00-15:00,17:00-22:00; Su 12:00-15:30"
 * into [day 1-7 (Mon-Sun) => [[openMinute, closeMinute], ...]].
 */
function food_parse_hours(?string $spec): array
{
    $out = [];
    if ($spec === null || trim($spec) === '') {
        return $out;
    }
    $days = ['Mo' => 1, 'Tu' => 2, 'We' => 3, 'Th' => 4, 'Fr' => 5, 'Sa' => 6, 'Su' => 7];
    foreach (explode(';', $spec) as $rule) {
        if (!preg_match('/^\s*([A-Z][a-z](?:-[A-Z][a-z])?(?:,[A-Z][a-z](?:-[A-Z][a-z])?)*)\s+(.+)$/', $rule, $m)) {
            continue;
        }
        $dayList = [];
        foreach (explode(',', $m[1]) as $part) {
            $ends = explode('-', $part);
            $from = $days[$ends[0]] ?? null;
            $to = $days[$ends[1] ?? $ends[0]] ?? null;
            if ($from === null || $to === null) {
                continue;
            }
            for ($d = $from; ; $d = $d % 7 + 1) {
                $dayList[] = $d;
                if ($d === $to) {
                    break;
                }
            }
        }
        foreach (explode(',', $m[2]) as $range) {
            if (!preg_match('/(\d{1,2}):(\d{2})\s*-\s*(\d{1,2}):(\d{2})/', $range, $r)) {
                continue;
            }
            $open = (int) $r[1] * 60 + (int) $r[2];
            $close = (int) $r[3] * 60 + (int) $r[4];
            foreach ($dayList as $d) {
                $out[$d][] = [$open, $close];
            }
        }
    }
    return $out;
}

function food_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata'));
}

/** true / false when hours are known, null when they are not. */
function food_is_open(array $shop, ?DateTimeImmutable $at = null): ?bool
{
    $hours = food_parse_hours($shop['opening_hours'] ?? null);
    if (!$hours) {
        return null;
    }
    $at ??= food_now();
    $day = (int) $at->format('N');
    $min = (int) $at->format('G') * 60 + (int) $at->format('i');
    foreach ($hours[$day] ?? [] as [$o, $c]) {
        if ($c <= $o) {
            $c += 24 * 60;
        }
        if ($min >= $o && $min < $c) {
            return true;
        }
    }
    // A range that ran past midnight from yesterday.
    $prev = $day === 1 ? 7 : $day - 1;
    foreach ($hours[$prev] ?? [] as [$o, $c]) {
        if ($c <= $o && $min < $c) {
            return true;
        }
    }
    return false;
}

/** Opens by 7 AM on some day. */
function food_early(array $shop): bool
{
    foreach (food_parse_hours($shop['opening_hours'] ?? null) as $ranges) {
        foreach ($ranges as [$o]) {
            if ($o <= 7 * 60) {
                return true;
            }
        }
    }
    return false;
}

/** Open at or after 10:30 PM on some day. */
function food_late(array $shop): bool
{
    foreach (food_parse_hours($shop['opening_hours'] ?? null) as $ranges) {
        foreach ($ranges as [$o, $c]) {
            if ($c >= 22 * 60 + 30 || $c <= $o) {
                return true;
            }
        }
    }
    return false;
}

/* ---------- Config and database ---------- */

/**
 * Settings for ratings. Kept outside the Git folder so a deploy never overwrites it:
 * domains/nellaihelpline.com/nellai-config.php (one level above public_html).
 * inc/config.local.php is also read, for local testing.
 */
function food_config(): array
{
    static $cfg = null;
    if ($cfg !== null) {
        return $cfg;
    }
    $cfg = [];
    foreach ([ROOT . '/../nellai-config.php', ROOT . '/inc/config.local.php'] as $file) {
        if (is_file($file)) {
            $loaded = require $file;
            if (is_array($loaded)) {
                $cfg = $loaded;
                break;
            }
        }
    }
    return $cfg;
}

/** Database connection, or null when ratings are not set up yet (the page then hides the forms). */
function food_db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    $pdo = null;
    $cfg = food_config();
    if (empty($cfg['db_dsn'])) {
        return null;
    }
    try {
        $pdo = new PDO($cfg['db_dsn'], $cfg['db_user'] ?? null, $cfg['db_pass'] ?? null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        food_db_setup($pdo);
    } catch (Throwable $e) {
        error_log('Food Zone database: ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}

/** Create the two tables on first use, so no SQL needs to be run by hand. */
function food_db_setup(PDO $pdo): void
{
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $id = $mysql ? 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $pdo->exec("CREATE TABLE IF NOT EXISTS food_reviews (
        id $id,
        shop VARCHAR(80) NOT NULL,
        rating SMALLINT NOT NULL,
        name VARCHAR(60) NOT NULL DEFAULT '',
        comment VARCHAR(600) NOT NULL DEFAULT '',
        lang VARCHAR(2) NOT NULL DEFAULT 'en',
        ip_hash CHAR(64) NOT NULL,
        status VARCHAR(10) NOT NULL DEFAULT 'live',
        created_at DATETIME NOT NULL
    )$tail");
    $pdo->exec("CREATE TABLE IF NOT EXISTS food_suggestions (
        id $id,
        name VARCHAR(120) NOT NULL,
        area VARCHAR(120) NOT NULL,
        dish VARCHAR(160) NOT NULL DEFAULT '',
        map_link VARCHAR(300) NOT NULL DEFAULT '',
        note VARCHAR(600) NOT NULL DEFAULT '',
        contact VARCHAR(120) NOT NULL DEFAULT '',
        ip_hash CHAR(64) NOT NULL,
        status VARCHAR(10) NOT NULL DEFAULT 'pending',
        created_at DATETIME NOT NULL
    )$tail");
}

function food_secret(): string
{
    return (string) (food_config()['secret'] ?? 'nellai-food-zone');
}

function food_ip_hash(): string
{
    return hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), food_secret());
}

function food_now_sql(): string
{
    return food_now()->format('Y-m-d H:i:s');
}

/* ---------- Ratings ---------- */

/** [slug => ['avg' => float, 'count' => int]] for live reviews. */
function food_rating_summary(): array
{
    static $sum = null;
    if ($sum !== null) {
        return $sum;
    }
    $sum = [];
    $db = food_db();
    if ($db === null) {
        return $sum;
    }
    try {
        foreach ($db->query("SELECT shop, AVG(rating) AS avg, COUNT(*) AS n FROM food_reviews WHERE status = 'live' GROUP BY shop") as $r) {
            $sum[$r['shop']] = ['avg' => round((float) $r['avg'], 1), 'count' => (int) $r['n']];
        }
    } catch (Throwable $e) {
        error_log('Food Zone ratings: ' . $e->getMessage());
    }
    return $sum;
}

function food_reviews(string $slug, int $limit = 30): array
{
    $db = food_db();
    if ($db === null) {
        return [];
    }
    $st = $db->prepare("SELECT rating, name, comment, lang, created_at FROM food_reviews WHERE shop = ? AND status = 'live' ORDER BY id DESC LIMIT " . max(1, $limit));
    $st->execute([$slug]);
    return $st->fetchAll();
}

/** Five stars, filled to the average. */
function food_stars(float $avg, string $class = 'stars'): string
{
    $pct = max(0, min(100, $avg / 5 * 100));
    return '<span class="' . e($class) . '" style="--fill:' . round($pct, 1) . '%" aria-hidden="true">★★★★★</span>';
}

function food_rating_html(string $slug): string
{
    $s = food_rating_summary()[$slug] ?? null;
    if ($s === null) {
        return food_db() !== null ? '<span class="rating none">' . e(t('food_no_ratings')) . '</span>' : '';
    }
    return '<span class="rating">' . food_stars($s['avg']) . ' <strong>' . e(number_format($s['avg'], 1)) . '</strong> <span class="muted">(' . $s['count'] . ')</span>'
        . '<span class="sr-only">' . e(sprintf(t('food_rating_sr'), number_format($s['avg'], 1), $s['count'])) . '</span></span>';
}

/* ---------- Spam protection ---------- */

/** A limit from the config file, or its default. */
function food_limit(string $key, int $default): int
{
    return (int) (food_config()[$key] ?? $default);
}

/** Cloudflare Turnstile (free captcha) is on when both keys are in the config file. */
function food_turnstile_on(): bool
{
    $c = food_config();
    return !empty($c['turnstile_site_key']) && !empty($c['turnstile_secret']);
}

/**
 * Hidden fields for a form: a timestamp signed together with what the form is for and the
 * visitor's IP hash (so a token cannot be copied to another shop or another machine),
 * a honeypot field, and the Turnstile widget when it is on.
 */
function food_form_guard(string $purpose): string
{
    $ts = (string) time();
    $sig = hash_hmac('sha256', $ts . '|' . $purpose . '|' . food_ip_hash(), food_secret());
    $html = '<input type="hidden" name="ts" value="' . e($ts) . '"><input type="hidden" name="sig" value="' . e($sig) . '">'
        . '<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
    if (food_turnstile_on()) {
        $html .= '<div class="cf-turnstile" data-sitekey="' . e((string) food_config()['turnstile_site_key']) . '" data-language="' . (lang() === 'ta' ? 'ta' : 'en') . '"></div>'
            . '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>';
    }
    return $html;
}

/** Ask Cloudflare whether the Turnstile answer is real. Fails closed if Cloudflare cannot be reached. */
function food_turnstile_ok(string $token): bool
{
    if ($token === '' || strlen($token) > 2048) {
        return false;
    }
    $fields = http_build_query([
        'secret' => (string) food_config()['turnstile_secret'],
        'response' => $token,
        'remoteip' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
    ]);
    $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    $body = false;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $fields, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
        $body = curl_exec($ch);
        curl_close($ch);
    } else {
        $body = @file_get_contents($url, false, stream_context_create(['http' => [
            'method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $fields, 'timeout' => 8,
        ]]));
    }
    if (!is_string($body)) {
        error_log('Food Zone: Turnstile check could not reach Cloudflare');
        return false;
    }
    $res = json_decode($body, true);
    return is_array($res) && !empty($res['success']);
}

/** Error string key, or null when the post looks human. Nothing is written to the database before this passes. */
function food_guard_error(array $post, string $purpose): ?string
{
    if (trim((string) ($post['website'] ?? '')) !== '') {
        return 'food_err_spam';
    }
    $ts = (string) ($post['ts'] ?? '');
    $sig = (string) ($post['sig'] ?? '');
    $want = hash_hmac('sha256', $ts . '|' . $purpose . '|' . food_ip_hash(), food_secret());
    if (!ctype_digit($ts) || !hash_equals($want, $sig)) {
        return 'food_err_expired';
    }
    $age = time() - (int) $ts;
    if ($age < 4) {
        return 'food_err_spam';
    }
    if ($age > 6 * 3600) {
        return 'food_err_expired';
    }
    if (food_turnstile_on() && !food_turnstile_ok((string) ($post['cf-turnstile-response'] ?? ''))) {
        return 'food_err_captcha';
    }
    return null;
}

/* Device cookie: remembers which shops this browser rated in the last day (signed, no personal data). */

function food_rated_cookie(): array
{
    $raw = (string) ($_COOKIE['fz_rated'] ?? '');
    $parts = explode('.', $raw, 2);
    if (count($parts) !== 2 || !hash_equals(hash_hmac('sha256', $parts[0], food_secret()), $parts[1])) {
        return [];
    }
    $list = json_decode((string) base64_decode($parts[0]), true);
    if (!is_array($list)) {
        return [];
    }
    $cut = time() - 86400;
    return array_filter($list, fn($t) => is_int($t) && $t > $cut);
}

function food_remember_rated(string $slug): void
{
    $list = food_rated_cookie();
    $list[$slug] = time();
    $list = array_slice($list, -40, null, true);
    $val = base64_encode((string) json_encode($list));
    setcookie('fz_rated', $val . '.' . hash_hmac('sha256', $val, food_secret()), [
        'expires' => time() + 86400, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax',
    ]);
}

function food_has_link(string $s): bool
{
    return (bool) preg_match('~(https?://|www\.|\.com\b|\.in\b|<a\s|\d[\d\s-]{8,}\d)~i', $s);
}

function food_clean(string $s, int $max): string
{
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s) ?? '';
    $s = trim(preg_replace('/[ \t]+/u', ' ', $s) ?? '');
    return mb_substr($s, 0, $max);
}

/** How many rows of $table match $where since $since. */
function food_count(PDO $db, string $table, string $where, array $args): int
{
    $st = $db->prepare("SELECT COUNT(*) FROM $table WHERE $where");
    $st->execute($args);
    return (int) $st->fetchColumn();
}

function food_since(string $modify): string
{
    return food_now()->modify($modify)->format('Y-m-d H:i:s');
}

/** Whether a new review goes live at once or waits for the admin: config 'moderate_reviews' is none, text (default) or all. */
function food_review_status(string $comment): string
{
    $mode = (string) (food_config()['moderate_reviews'] ?? 'text');
    if ($mode === 'all' || ($mode === 'text' && $comment !== '')) {
        return 'pending';
    }
    return 'live';
}

/**
 * Save a review. Returns [error string key or null, status 'live' or 'pending'].
 * Limits: one rating per shop per IP and per browser a day; per IP 5 an hour and 15 a day;
 * per shop 20 an hour from everyone; 300 a day site-wide; 50,000 rows in all.
 */
function food_save_review(string $slug, array $post): array
{
    $db = food_db();
    if ($db === null) {
        return ['food_err_off', ''];
    }
    if ($err = food_guard_error($post, 'review:' . $slug)) {
        return [$err, ''];
    }
    $rating = (int) ($post['rating'] ?? 0);
    if ($rating < 1 || $rating > 5) {
        return ['food_err_rating', ''];
    }
    $name = food_clean((string) ($post['name'] ?? ''), 40);
    $comment = food_clean((string) ($post['comment'] ?? ''), 400);
    if (food_has_link($name . ' ' . $comment)) {
        return ['food_err_link', ''];
    }
    if (isset(food_rated_cookie()[$slug])) {
        return ['food_err_once', ''];
    }
    $ip = food_ip_hash();
    if (food_count($db, 'food_reviews', 'ip_hash = ? AND shop = ? AND created_at > ?', [$ip, $slug, food_since('-1 day')]) > 0) {
        return ['food_err_once', ''];
    }
    if (food_count($db, 'food_reviews', 'ip_hash = ? AND created_at > ?', [$ip, food_since('-1 hour')]) >= food_limit('max_reviews_per_ip_hour', 5)
        || food_count($db, 'food_reviews', 'ip_hash = ? AND created_at > ?', [$ip, food_since('-1 day')]) >= food_limit('max_reviews_per_ip_day', 15)) {
        return ['food_err_many', ''];
    }
    if (food_count($db, 'food_reviews', 'shop = ? AND created_at > ?', [$slug, food_since('-1 hour')]) >= food_limit('max_reviews_per_shop_hour', 20)
        || food_count($db, 'food_reviews', 'created_at > ?', [food_since('-1 day')]) >= food_limit('max_reviews_per_day', 300)
        || food_count($db, 'food_reviews', '1 = 1', []) >= food_limit('max_reviews_total', 50000)) {
        error_log('Food Zone: review limit reached, possible spam run');
        return ['food_err_busy', ''];
    }
    $status = food_review_status($comment);
    $db->prepare('INSERT INTO food_reviews (shop, rating, name, comment, lang, ip_hash, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([$slug, $rating, $name, $comment, lang(), $ip, $status, food_now_sql()]);
    food_remember_rated($slug);
    return [null, $status];
}

/** Save a shop suggestion for review. Returns null on success or an error string key. */
function food_save_suggestion(array $post): ?string
{
    $db = food_db();
    if ($db === null) {
        return 'food_err_off';
    }
    if ($err = food_guard_error($post, 'suggest')) {
        return $err;
    }
    $name = food_clean((string) ($post['shop_name'] ?? ''), 100);
    $area = food_clean((string) ($post['area'] ?? ''), 100);
    $dish = food_clean((string) ($post['dish'] ?? ''), 150);
    $map = food_clean((string) ($post['map_link'] ?? ''), 300);
    $note = food_clean((string) ($post['note'] ?? ''), 500);
    $contact = food_clean((string) ($post['contact'] ?? ''), 100);
    if (mb_strlen($name) < 2 || mb_strlen($area) < 2) {
        return 'food_err_required';
    }
    if (food_has_link($name . ' ' . $area . ' ' . $dish . ' ' . $note)) {
        return 'food_err_link';
    }
    if ($map !== '' && !preg_match('~^https://(maps\.app\.goo\.gl|goo\.gl/maps|(www\.)?google\.[a-z.]+/maps)/~i', $map)) {
        return 'food_err_map';
    }
    $ip = food_ip_hash();
    if (food_count($db, 'food_suggestions', 'ip_hash = ? AND created_at > ?', [$ip, food_since('-1 day')]) >= food_limit('max_suggestions_per_ip_day', 3)) {
        return 'food_err_many';
    }
    if (food_count($db, 'food_suggestions', "status = 'pending'", []) >= food_limit('max_pending_suggestions', 100)
        || food_count($db, 'food_suggestions', 'created_at > ?', [food_since('-1 day')]) >= food_limit('max_suggestions_per_day', 50)) {
        error_log('Food Zone: suggestion limit reached, possible spam run');
        return 'food_err_busy';
    }
    $db->prepare('INSERT INTO food_suggestions (name, area, dish, map_link, note, contact, ip_hash, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([$name, $area, $dish, $map, $note, $contact, $ip, 'pending', food_now_sql()]);
    return null;
}

/** Suggestions the admin approved, newest first. */
function food_approved_suggestions(): array
{
    $db = food_db();
    if ($db === null) {
        return [];
    }
    try {
        return $db->query("SELECT id, name, area, dish, map_link FROM food_suggestions WHERE status = 'approved' ORDER BY id DESC LIMIT 60")->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

/* ---------- Cards ---------- */

function food_card(array $shop): void
{
    $area = food_area($shop['area']);
    $open = food_is_open($shop);
    $featured = !empty($shop['featured']);
    $primary = food_dish($shop['dishes'][0]);
    ?>
  <li class="food-card reveal<?= $featured ? ' featured' : '' ?>" data-dishes="<?= e(implode(' ', $shop['dishes'])) ?>" data-area="<?= e($shop['area']) ?>" data-district="<?= e($shop['district']) ?>" data-open="<?= $open === null ? '' : ($open ? '1' : '0') ?>" data-early="<?= food_early($shop) ? '1' : '0' ?>" data-late="<?= food_late($shop) ? '1' : '0' ?>" data-veg="<?= e($shop['veg']) ?>">
    <a href="<?= e(url('food/' . $shop['slug'] . '/')) ?>">
<?php if (!empty($shop['images'][0])): $img = $shop['images'][0]; ?>
      <span class="food-photo"><img<?= photo_class($img) ?> src="<?= e($img['src']) ?>" alt="<?= e(tr($img, 'alt')) ?>" width="<?= (int) $img['width'] ?>" height="<?= (int) $img['height'] ?>" loading="lazy" decoding="async"></span>
<?php else: ?>
      <span class="food-art d-<?= e($primary['key'] ?? 'meals') ?>" aria-hidden="true"><?= icon($primary['icon'] ?? 'food', 'ic big') ?></span>
<?php endif; ?>
      <span class="food-body">
        <span class="chips">
          <?= new_badge($shop) ?>
<?php if ($featured): ?>
          <span class="kind hot"><?= icon('sparkle') ?> <?= e(t('food_featured')) ?></span>
<?php endif; ?>
          <span class="kind veg-<?= e($shop['veg']) ?>"><?= e(t('food_veg_' . $shop['veg'])) ?></span>
<?php if ($open !== null): ?>
          <span class="kind <?= $open ? 'open' : 'closed' ?>"><?= e($open ? t('food_open_now') : t('food_closed_now')) ?></span>
<?php endif; ?>
        </span>
        <h3><?= e(tr($shop, 'name')) ?></h3>
        <span class="known"><?= icon('star') ?> <?= e(t('food_famous_for')) ?>: <strong><?= e(tr($shop, 'known_for')) ?></strong></span>
        <?= food_rating_html($shop['slug']) ?>
        <span class="go"><?= icon('map') ?> <?= e($area ? tr($area, 'name') : '') ?> <?= icon('arrow') ?></span>
      </span>
    </a>
  </li>
<?php
}
