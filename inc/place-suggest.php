<?php
// Visit Nellai: "Suggest a missing place". Visitors send a place; it waits in /food/admin/ until you check it
// and add it to data/places.json. Uses the same database, config and spam checks as the Food Zone (inc/food.php).
declare(strict_types=1);

const PLACE_SUGGEST_DISTRICTS = ['tirunelveli', 'tenkasi', 'thoothukudi', 'other'];
const PLACE_SUGGEST_KINDS = ['waterfall', 'temple', 'river', 'dam', 'wildlife', 'heritage', 'scenic', 'other'];

/** Create the table on first use. */
function place_suggest_db(): ?PDO
{
    static $ready = false;
    $db = food_db();
    if ($db === null || $ready) {
        return $db;
    }
    $mysql = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $id = $mysql ? 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS place_suggestions (
            id $id,
            name VARCHAR(120) NOT NULL,
            district VARCHAR(20) NOT NULL DEFAULT 'other',
            town VARCHAR(120) NOT NULL,
            kind VARCHAR(20) NOT NULL DEFAULT 'other',
            about VARCHAR(1200) NOT NULL DEFAULT '',
            best_time VARCHAR(200) NOT NULL DEFAULT '',
            timings VARCHAR(600) NOT NULL DEFAULT '',
            map_link VARCHAR(300) NOT NULL DEFAULT '',
            contact VARCHAR(120) NOT NULL DEFAULT '',
            lang VARCHAR(2) NOT NULL DEFAULT 'en',
            ip_hash CHAR(64) NOT NULL,
            status VARCHAR(10) NOT NULL DEFAULT 'pending',
            created_at DATETIME NOT NULL
        )$tail");
    } catch (Throwable $e) {
        error_log('Place suggestions table: ' . $e->getMessage());
        return null;
    }
    $ready = true;
    return $db;
}

/**
 * Save a place suggestion for review. Returns null on success or an error string key.
 * Limits (shared config keys with shop suggestions): 3 a day per connection, 50 a day in all, 100 waiting.
 */
function place_save_suggestion(array $post): ?string
{
    $db = place_suggest_db();
    if ($db === null) {
        return 'food_err_off';
    }
    if ($err = food_guard_error($post, 'place-suggest')) {
        return $err;
    }
    $name = food_clean((string) ($post['place_name'] ?? ''), 100);
    $town = food_clean((string) ($post['town'] ?? ''), 100);
    $about = food_clean((string) ($post['about'] ?? ''), 1000);
    $best = food_clean((string) ($post['best_time'] ?? ''), 150);
    $timings = food_clean((string) ($post['timings'] ?? ''), 500);
    $map = food_clean((string) ($post['map_link'] ?? ''), 300);
    $contact = food_clean((string) ($post['contact'] ?? ''), 100);
    $district = (string) ($post['district'] ?? '');
    $kind = (string) ($post['kind'] ?? '');
    if (!in_array($district, PLACE_SUGGEST_DISTRICTS, true)) {
        $district = 'other';
    }
    if (!in_array($kind, PLACE_SUGGEST_KINDS, true)) {
        $kind = 'other';
    }
    if (mb_strlen($name) < 2 || mb_strlen($town) < 2 || mb_strlen($about) < 10) {
        return 'ps_err_required';
    }
    if (food_has_link($name . ' ' . $town . ' ' . $about . ' ' . $best . ' ' . $timings)) {
        return 'food_err_link';
    }
    if ($map !== '' && !preg_match('~^https://(maps\.app\.goo\.gl|goo\.gl/maps|(www\.)?google\.[a-z.]+/maps)/~i', $map)) {
        return 'food_err_map';
    }
    $ip = food_ip_hash();
    if (food_count($db, 'place_suggestions', 'ip_hash = ? AND created_at > ?', [$ip, food_since('-1 day')]) >= food_limit('max_suggestions_per_ip_day', 3)) {
        return 'food_err_many';
    }
    if (food_count($db, 'place_suggestions', "status = 'pending'", []) >= food_limit('max_pending_suggestions', 100)
        || food_count($db, 'place_suggestions', 'created_at > ?', [food_since('-1 day')]) >= food_limit('max_suggestions_per_day', 50)) {
        error_log('Place suggestions: limit reached, possible spam run');
        return 'food_err_busy';
    }
    $db->prepare('INSERT INTO place_suggestions (name, district, town, kind, about, best_time, timings, map_link, contact, lang, ip_hash, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([$name, $district, $town, $kind, $about, $best, $timings, $map, $contact, lang(), $ip, 'pending', food_now_sql()]);
    return null;
}

/** A starting entry for data/places.json, so an approved suggestion can be copied in and finished by hand. */
function place_suggestion_json(array $s): string
{
    $slug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower((string) $s['name'])), '-');
    $entry = [
        'slug' => $slug !== '' ? $slug : 'new-place',
        'name' => $s['lang'] === 'ta' ? '' : $s['name'],
        'name_ta' => $s['lang'] === 'ta' ? $s['name'] : '',
        'district' => $s['district'] === 'other' ? 'tirunelveli' : $s['district'],
        'kind' => $s['kind'] === 'other' ? 'scenic' : $s['kind'],
        'summary' => $s['lang'] === 'ta' ? '' : $s['about'],
        'summary_ta' => $s['lang'] === 'ta' ? $s['about'] : '',
        'about' => $s['lang'] === 'ta' ? '' : $s['about'],
        'about_ta' => $s['lang'] === 'ta' ? $s['about'] : '',
        'best_time' => $s['lang'] === 'ta' ? '' : $s['best_time'],
        'best_time_ta' => $s['lang'] === 'ta' ? $s['best_time'] : '',
        'nearest_town' => $s['lang'] === 'ta' ? '' : $s['town'],
        'nearest_town_ta' => $s['lang'] === 'ta' ? $s['town'] : '',
        'map' => $s['name'] . ', ' . $s['town'],
        'season' => [],
        'cluster' => '',
        'hours' => '',
    ];
    if ($s['map_link'] !== '') {
        $entry['map_url'] = $s['map_link'];
    }
    return (string) json_encode($entry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** The "Suggest a missing place" call-to-action card. */
function place_suggest_card(): void
{
    ?>
  <div class="ask-card reveal">
    <span class="eyebrow on-dark"><?= icon('plus') ?> <?= e(t('ps_eyebrow')) ?></span>
    <h2><?= e(t('ps_title')) ?></h2>
    <p><?= e(t('ps_lead')) ?></p>
    <a class="btn" href="<?= e(url('visit/suggest/')) ?>"><?= icon('plus') ?> <?= e(t('ps_cta')) ?></a>
  </div>
<?php
}
