<?php
// Page header and footer shared by every page, plus reusable cards.
declare(strict_types=1);

require_once __DIR__ . '/icons.php';

/**
 * @param array{title:string, description:string, path:string, jsonld?:array, noindex?:bool, body_class?:string, image?:string} $p
 *   image is a site path for the share picture, e.g. '/assets/img/places/papanasam.jpg'.
 *   path is the page path without the language prefix, e.g. 'visit/' or '' for home.
 */
function page_start(array $p): void
{
    // Add the brand only when there is room: Google shows about 60 characters, and the keywords matter more.
    $title = $p['path'] === '' || mb_strlen($p['title']) > 50 ? $p['title'] : $p['title'] . ' | ' . t('site_name');
    $canonical = abs_url(url($p['path']));
    $en = abs_url(url($p['path'], 'en'));
    $ta = abs_url(url($p['path'], 'ta'));
    $other = lang() === 'ta' ? url($p['path'], 'en') : url($p['path'], 'ta');
    $nav = [
        'emergency/' => t('nav_emergency'),
        'directory/' => t('nav_directory'),
        'visit/' => t('nav_visit'),
        'food/' => t('nav_food'),
        'contact/' => t('nav_contact'),
    ];
    $jsonld = $p['jsonld'] ?? [];
    $jsonld[] = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Nellai Help Line',
        'url' => abs_url('/'),
        'inLanguage' => ['en-IN', 'ta-IN'],
    ];
    $image = abs_url($p['image'] ?? '/og-image.jpg');
    $i18n = ['copy' => t('copy'), 'copied' => t('copied'), 'share' => t('share')];
    ?>
<!DOCTYPE html>
<html lang="<?= lang() === 'ta' ? 'ta' : 'en' ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XNX72411FZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XNX72411FZ');
</script>
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($p['description']) ?>">
<?php if (!empty($p['noindex'])): ?>
<meta name="robots" content="noindex">
<?php endif; ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<link rel="alternate" hreflang="en-IN" href="<?= e($en) ?>">
<link rel="alternate" hreflang="ta-IN" href="<?= e($ta) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($en) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Nellai Help Line">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($p['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($image) ?>">
<meta property="og:locale" content="<?= lang() === 'ta' ? 'ta_IN' : 'en_IN' ?>">
<meta property="og:locale:alternate" content="<?= lang() === 'ta' ? 'en_IN' : 'ta_IN' ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#06352c">
<link rel="icon" href="/assets/icons/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/icons/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preload" href="/assets/fonts/jakarta.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/css/site.css?v=<?= asset_version('css/site.css') ?>">
<script>
  // Apply the saved light/dark choice before the page paints.
  try { var th = localStorage.getItem('theme'); if (th) document.documentElement.dataset.theme = th; } catch (e) {}
  document.documentElement.classList.add('js');
</script>
<script src="/assets/js/site.js?v=<?= asset_version('js/site.js') ?>" defer></script>
<?php foreach ($jsonld as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body class="<?= e($p['body_class'] ?? '') ?>" data-i18n="<?= e(json_encode($i18n, JSON_UNESCAPED_UNICODE)) ?>">
<a class="skip" href="#main"><?= e(t('skip')) ?></a>
<div class="sos-bar">
  <div class="wrap sos-inner">
    <span class="pulse-dot" aria-hidden="true"></span>
    <span class="sos-label"><?= e(t('sos_label')) ?></span>
    <a href="tel:112">112</a>
    <a href="tel:100"><?= e(t('police')) ?> 100</a>
    <a href="tel:108"><?= e(t('ambulance')) ?> 108</a>
    <a href="tel:101"><?= e(t('fire')) ?> 101</a>
  </div>
</div>
<header class="site-header">
  <div class="wrap header-row">
    <a class="brand" href="<?= e(url()) ?>">
      <img src="/assets/icons/favicon.svg" alt="" width="38" height="38">
      <span><strong>Nellai Help Line</strong><small><?= e(t('tagline_short')) ?></small></span>
    </a>
    <nav aria-label="<?= e(t('main_menu')) ?>">
      <ul>
<?php foreach ($nav as $href => $label): ?>
        <li><a href="<?= e(url($href)) ?>"<?= $p['path'] === $href || str_starts_with($p['path'], $href) ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
      </ul>
    </nav>
    <div class="header-tools">
      <a class="pill-btn" href="<?= e(url('search/')) ?>" aria-label="<?= e(t('search_title')) ?>"><?= icon('search') ?></a>
      <button class="pill-btn theme-toggle" type="button" aria-label="<?= e(t('theme')) ?>" title="<?= e(t('theme')) ?>"><?= icon('moon', 'ic i-moon') ?><?= icon('sun', 'ic i-sun') ?></button>
      <a class="pill-btn lang" href="<?= e($other) ?>" hreflang="<?= lang() === 'ta' ? 'en' : 'ta' ?>"><?= lang() === 'ta' ? 'EN' : 'தமிழ்' ?></a>
    </div>
  </div>
</header>
<main id="main">
<?php
}

function page_end(): void
{
    $s = site();
    ?>
</main>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <a class="brand" href="<?= e(url()) ?>">
        <img src="/assets/icons/favicon.svg" alt="" width="38" height="38">
        <span><strong>Nellai Help Line</strong><small><?= e(t('tagline_short')) ?></small></span>
      </a>
      <p><?= e(t('footer_about')) ?></p>
    </div>
    <div>
      <h2><?= e(t('contact_us')) ?></h2>
      <p>
<?php if (real_phone($s['phone'])): ?>
        <?= e(t('phone')) ?>: <?= phone_html(['phone' => $s['phone'], 'verified' => $s['phone_verified']]) ?><br>
<?php endif; ?>
        <a href="<?= e(url('contact/')) ?>"><?= e(t('ct_footer')) ?></a>
      </p>
    </div>
    <div>
      <h2><?= e(t('links')) ?></h2>
      <ul>
        <li><a href="<?= e(url('emergency/')) ?>"><?= e(t('nav_emergency')) ?></a></li>
        <li><a href="<?= e(url('directory/')) ?>"><?= e(t('nav_directory')) ?></a></li>
        <li><a href="<?= e(url('visit/')) ?>"><?= e(t('nav_visit')) ?></a></li>
        <li><a href="<?= e(url('food/')) ?>"><?= e(t('nav_food')) ?></a></li>
        <li><a href="<?= e(url('about/')) ?>"><?= e(t('nav_about')) ?></a></li>
        <li><a href="<?= e(url('privacy/')) ?>"><?= e(t('privacy')) ?></a></li>
        <li><a href="<?= e(url('terms/')) ?>"><?= e(t('terms')) ?></a></li>
      </ul>
    </div>
  </div>
  <p class="wrap copyright">© <?= date('Y') ?> nellaihelpline.com · <?= e(t('footer_note')) ?></p>
</footer>
<nav class="dock" aria-label="<?= e(t('main_menu')) ?>">
  <a class="dock-sos" href="tel:112"><?= icon('phone') ?><span><?= e(t('call')) ?> 112</span></a>
  <a href="<?= e(url('directory/')) ?>"><?= icon('hospitals') ?><span><?= e(t('nav_directory')) ?></span></a>
  <a href="<?= e(url('visit/')) ?>"><?= icon('map') ?><span><?= e(t('explore')) ?></span></a>
  <a href="<?= e(url('contact/')) ?>"><?= icon('chat') ?><span><?= e(t('chat')) ?></span></a>
</nav>
</body>
</html>
<?php
}

/** Number row actions: call (verified only) and copy. */
function number_actions(array $item): string
{
    $phone = (string) ($item['phone'] ?? '');
    if (!real_phone($phone)) {
        return '';
    }
    return '<button class="mini-btn" type="button" data-copy="' . e($phone) . '" aria-label="' . e(t('copy') . ' ' . $phone) . '">' . icon('copy') . '</button>';
}

/** Card for one directory listing. */
function listing_card(array $item): void
{
    $area = tr($item, 'area');
    ?>
  <li class="listing reveal<?= is_new($item) ? ' is-new' : '' ?>" id="<?= e(listing_anchor($item)) ?>" data-text="<?= e(mb_strtolower($item['name'] . ' ' . ($item['name_ta'] ?? '') . ' ' . ($item['area'] ?? '') . ' ' . ($item['area_ta'] ?? ''))) ?>">
    <h3><?= e(tr($item, 'name')) ?> <?= new_badge($item) ?></h3>
<?php if ($area !== ''): ?>
    <p class="area"><?= icon('map') ?> <?= e($area) ?></p>
<?php endif; ?>
<?php if (tr($item, 'note') !== ''): ?>
    <p class="note"><?= e(tr($item, 'note')) ?></p>
<?php endif; ?>
    <div class="listing-foot">
      <p class="phone"><?= phone_html($item) ?></p>
      <div class="actions">
        <?= number_actions($item) ?>
<?php if (!empty($item['map_url']) || !empty($item['map'])): ?>
        <a class="mini-btn" href="<?= e($item['map_url'] ?? maps_link($item['map'])) ?>" rel="noopener" target="_blank" aria-label="<?= e(t('open_map')) ?>"><?= icon('route') ?></a>
<?php endif; ?>
      </div>
    </div>
  </li>
<?php
}

/** Class for photos that must keep their top edge when a card crops them ("focus": "top"). */
function photo_class(array $photo): string
{
    return ($photo['focus'] ?? '') === 'top' ? ' class="focus-top"' : '';
}

/** "Photo: Name, CC BY-SA 4.0" line, with links to the source page and licence when given. */
function photo_credit(array $photo): string
{
    $link = function (string $text, string $href): string {
        return preg_match('~^https://~', $href)
            ? '<a href="' . e($href) . '" target="_blank" rel="noopener">' . e($text) . '</a>'
            : e($text);
    };
    $out = e(t('photo_by')) . ': ' . $link($photo['credit'], $photo['source_url'] ?? '');
    if (!empty($photo['license'])) {
        $out .= ', ' . $link($photo['license'], $photo['license_url'] ?? '') . ' (' . e(t('photo_resized')) . ')';
    }
    return $out;
}

/** Card for one tourist place, linking to its page. */
function place_card(array $place, string $extra = ''): void
{
    $theme = place_theme($place);
    $season = in_season($place) && !all_year($place);
    ?>
  <li class="place-card reveal t-<?= e($theme) ?> <?= e($extra) ?>" data-kind="<?= e($place['kind']) ?>" data-district="<?= e($place['district']) ?>" data-season="<?= in_season($place) ? '1' : '0' ?>">
    <a href="<?= e(url('visit/' . $place['slug'] . '/')) ?>">
<?php if ($photo = $place['images'][0] ?? null): ?>
      <span class="place-art has-photo" aria-hidden="true"><img<?= photo_class($photo) ?> src="<?= e($photo['src']) ?>" alt="" width="<?= (int) $photo['width'] ?>" height="<?= (int) $photo['height'] ?>" loading="lazy" decoding="async"></span>
<?php else: ?>
      <span class="place-art" aria-hidden="true"><?= icon(place_icon($place), 'ic big') ?></span>
<?php endif; ?>
      <span class="place-body">
        <span class="chips">
          <?= new_badge($place) ?>
          <span class="kind"><?= e(t('kind_' . $place['kind'])) ?></span>
<?php if (!empty($place['own'])): ?>
          <span class="kind own"><?= icon('sparkle') ?> <?= e(t('own_badge')) ?></span>
<?php endif; ?>
<?php if ($season): ?>
          <span class="kind hot"><?= icon('sparkle') ?> <?= e(t('in_season')) ?></span>
<?php endif; ?>
        </span>
        <h3><?= e(tr($place, 'name')) ?></h3>
        <span class="desc"><?= e(tr($place, 'summary')) ?></span>
        <span class="go"><?= e(tr($place, 'nearest_town')) ?> <?= icon('arrow') ?></span>
      </span>
    </a>
  </li>
<?php
}

/** Twelve-month bar that lights up a place's best months. */
function season_strip(array $place): void
{
    $now = current_month();
    ?>
  <div class="season-strip" role="img" aria-label="<?= e(t('season_strip') . ': ' . tr($place, 'best_time')) ?>">
<?php foreach (month_names() as $n => $label): ?>
    <span class="<?= in_array($n, $place['season'] ?? [], true) ? 'on' : '' ?><?= $n === $now ? ' now' : '' ?>"><?= e($label) ?></span>
<?php endforeach; ?>
  </div>
<?php
}

/** Trip planner widget; the plan itself is built in the browser by assets/js/site.js. */
function trip_planner(): void
{
    $data = load_json('places');
    $places = array_map(fn($p) => [
        'slug' => $p['slug'],
        'name' => tr($p, 'name'),
        'kind' => $p['kind'],
        'cluster' => $p['cluster'],
        'hours' => $p['hours'],
        'season' => $p['season'],
        'url' => url('visit/' . $p['slug'] . '/'),
    ], $data['places']);
    $clusters = [];
    foreach ($data['clusters'] as $c) {
        $clusters[$c['slug']] = tr($c, 'name');
    }
    $cfg = [
        'places' => $places,
        'clusters' => $clusters,
        'month' => current_month(),
        'ask' => ask_href('', 'trip'),
        't' => [
            'day' => t('planner_day'),
            'hrs' => t('planner_hours'),
            'send' => t('planner_send'),
            'empty' => t('planner_empty'),
            'season' => t('in_season'),
        ],
    ];
    ?>
  <section class="planner reveal" id="planner">
    <div class="planner-head">
      <span class="eyebrow"><?= icon('route') ?> <?= e(t('planner_title')) ?></span>
      <h2><?= e(t('planner_title')) ?></h2>
      <p><?= e(t('planner_lead')) ?></p>
    </div>
    <form class="planner-form" data-planner="<?= e(json_encode($cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
      <fieldset>
        <legend><?= e(t('planner_days')) ?></legend>
        <div class="seg">
<?php foreach ([1, 2, 3] as $d): ?>
          <label><input type="radio" name="days" value="<?= $d ?>"<?= $d === 2 ? ' checked' : '' ?>><span><?= $d ?></span></label>
<?php endforeach; ?>
        </div>
      </fieldset>
      <fieldset>
        <legend><?= e(t('planner_interests')) ?></legend>
        <div class="toggles">
<?php foreach (['temple', 'nature', 'food', 'wildlife'] as $k): ?>
          <label><input type="checkbox" name="interest" value="<?= $k ?>"<?= in_array($k, ['temple', 'nature', 'food'], true) ? ' checked' : '' ?>><span><?= e(t('int_' . $k)) ?></span></label>
<?php endforeach; ?>
        </div>
      </fieldset>
      <div class="planner-actions">
        <button class="btn" type="submit"><?= icon('sparkle') ?> <?= e(t('planner_make')) ?></button>
        <button class="btn ghost" type="button" data-shuffle hidden><?= icon('shuffle') ?> <?= e(t('planner_shuffle')) ?></button>
      </div>
    </form>
    <div class="plan-out" aria-live="polite"></div>
    <noscript><p class="note"><a href="<?= e(ask_href('', 'trip')) ?>"><?= e(t('plan_help')) ?></a></p></noscript>
  </section>
<?php
}

/** Tea glass illustration for the Namma Tea Kadai feature (decorative). */
function tea_art(): string
{
    return '<svg class="tea-art" viewBox="0 0 200 220" aria-hidden="true" focusable="false">'
        . '<defs><linearGradient id="teaG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e9a25a"/><stop offset="1" stop-color="#8a4512"/></linearGradient>'
        . '<linearGradient id="glassG" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity=".55"/><stop offset=".35" stop-color="#fff" stop-opacity=".12"/><stop offset="1" stop-color="#fff" stop-opacity=".35"/></linearGradient></defs>'
        . '<ellipse cx="100" cy="206" rx="70" ry="9" fill="#000" opacity=".22"/>'
        . '<g class="steam" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".75">'
        . '<path d="M78 52c-10-10 10-18 0-30"/><path d="M100 46c-10-12 12-20 0-36"/><path d="M122 52c-10-10 10-18 0-30"/></g>'
        . '<path d="M52 62h96l-11 132a10 10 0 0 1-10 9H73a10 10 0 0 1-10-9z" fill="url(#glassG)" stroke="#fff" stroke-opacity=".7" stroke-width="3"/>'
        . '<path d="M56 86h88l-9 106a8 8 0 0 1-8 7H73a8 8 0 0 1-8-7z" fill="url(#teaG)"/>'
        . '<path d="M56 86h88l-1 10c-12 5-26-3-43 2s-30 2-43-2z" fill="#f7dcb4"/>'
        . '<path d="M58 106h84M60 130h80M62 154h76" stroke="#fff" stroke-opacity=".18" stroke-width="3"/>'
        . '<path d="M70 70l8 120" stroke="#fff" stroke-opacity=".45" stroke-width="5" stroke-linecap="round"/>'
        . '</svg>';
}

/** Featured card for the site's own tea shop. $compact gives the small side-card version. */
function tea_promo(bool $compact = false): void
{
    $shop = own_place();
    if ($shop === null) {
        return;
    }
    $href = url('visit/' . $shop['slug'] . '/');
    if ($compact) {
        ?>
      <a class="tea-mini" href="<?= e($href) ?>">
<?php if (!empty($shop['logo'])): ?>
        <img class="tea-mini-logo" src="<?= e($shop['logo']) ?>" alt="" width="48" height="47" loading="lazy" decoding="async">
<?php else: ?>
        <span class="tea-mini-ic"><?= icon('tea') ?></span>
<?php endif; ?>
        <span><small><?= e(t('tea_mini_label')) ?></small><strong><?= e(t('tea_name')) ?></strong><span><?= e(t('tea_mini_text')) ?></span></span>
        <?= icon('arrow') ?>
      </a>
<?php
        return;
    }
    ?>
<section class="wrap section">
  <div class="tea-promo reveal">
    <div class="tea-copy">
      <span class="eyebrow on-dark"><?= icon('sparkle') ?> <?= e(t('tea_eyebrow')) ?></span>
      <h2><?= e(t('tea_name')) ?> <span class="tea-place"><?= e(tr($shop, 'nearest_town')) ?></span></h2>
      <p><?= e(t('tea_text')) ?></p>
      <ul class="tea-points">
        <li><?= icon('tea') ?> <?= e(t('tea_point_1')) ?></li>
        <li><?= icon('route') ?> <?= e(t('tea_point_2')) ?></li>
        <li><?= icon('clock') ?> <?= e(t('tea_point_3')) ?></li>
      </ul>
      <div class="hero-actions">
        <a class="btn chai" href="<?= e($href) ?>"><?= e(t('tea_cta')) ?> <?= icon('arrow') ?></a>
        <a class="btn ghost on-dark" href="<?= e(place_map_href($shop)) ?>" rel="noopener" target="_blank"><?= icon('route') ?> <?= e(t('directions')) ?></a>
      </div>
    </div>
    <div class="tea-visual">
<?php if (!empty($shop['logo'])): ?>
      <img class="tea-logo" src="<?= e($shop['logo']) ?>" alt="<?= e(t('tea_name')) ?> logo" width="480" height="468" loading="lazy" decoding="async">
<?php else: ?>
      <?= tea_art() ?>
<?php endif; ?>
      <span class="tea-stamp"><?= e(t('own_badge')) ?></span>
    </div>
  </div>
</section>
<?php
}
