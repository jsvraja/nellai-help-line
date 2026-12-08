<?php
// Page header and footer shared by every page.
declare(strict_types=1);

/**
 * @param array{title:string, description:string, path:string, jsonld?:array, noindex?:bool} $p
 *   path is the page path without the language prefix, e.g. 'visit/' or '' for home.
 */
function page_start(array $p): void
{
    $s = site();
    $title = $p['path'] === '' ? $p['title'] : $p['title'] . ' | ' . t('site_name');
    $canonical = abs_url(url($p['path']));
    $en = abs_url(url($p['path'], 'en'));
    $ta = abs_url(url($p['path'], 'ta'));
    $other = lang() === 'ta' ? url($p['path'], 'en') : url($p['path'], 'ta');
    $nav = [
        'emergency/' => t('nav_emergency'),
        'directory/' => t('nav_directory'),
        'visit/' => t('nav_visit'),
        'contact/' => t('nav_contact'),
    ];
    $jsonld = $p['jsonld'] ?? [];
    $jsonld[] = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'Nellai Help Line',
        'url' => abs_url('/'),
        'inLanguage' => ['en-IN', 'ta-IN'],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => abs_url('/search/?q={q}'),
            'query-input' => 'required name=q',
        ],
    ];
    ?>
<!DOCTYPE html>
<html lang="<?= lang() === 'ta' ? 'ta' : 'en' ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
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
<meta property="og:image" content="<?= e(abs_url('/og-image.jpg')) ?>">
<meta property="og:locale" content="<?= lang() === 'ta' ? 'ta_IN' : 'en_IN' ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0b5d4b">
<link rel="icon" href="/assets/icons/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/icons/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="stylesheet" href="/assets/css/site.css?v=1">
<?php foreach ($jsonld as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip" href="#main"><?= e(t('skip')) ?></a>
<div class="sos-bar">
  <div class="wrap">
    <span><?= e(t('sos_label')) ?></span>
    <a href="tel:112">112</a>
    <a href="tel:100"><?= e(t('police')) ?> 100</a>
    <a href="tel:108"><?= e(t('ambulance')) ?> 108</a>
    <a href="tel:101"><?= e(t('fire')) ?> 101</a>
  </div>
</div>
<header class="site-header">
  <div class="wrap header-row">
    <a class="brand" href="<?= e(url()) ?>">
      <img src="/assets/icons/favicon.svg" alt="" width="36" height="36">
      <span><strong>Nellai Help Line</strong><small><?= e(t('tagline_short')) ?></small></span>
    </a>
    <nav aria-label="<?= e(t('main_menu')) ?>">
      <ul>
<?php foreach ($nav as $href => $label): ?>
        <li><a href="<?= e(url($href)) ?>"<?= $p['path'] === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
        <li><a class="lang" href="<?= e($other) ?>" hreflang="<?= lang() === 'ta' ? 'en' : 'ta' ?>"><?= lang() === 'ta' ? 'English' : 'தமிழ்' ?></a></li>
      </ul>
    </nav>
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
    <div>
      <strong>Nellai Help Line</strong>
      <p><?= e(t('footer_about')) ?></p>
    </div>
    <div>
      <strong><?= e(t('contact_us')) ?></strong>
      <p>
        <?= e(t('phone')) ?>: <?= phone_html(['phone' => $s['phone'], 'verified' => $s['phone_verified']]) ?><br>
        WhatsApp: <a href="<?= e(whatsapp_link()) ?>" rel="noopener"><?= e($s['whatsapp']) ?></a><br>
        <?= e(t('email')) ?>: <a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a>
      </p>
    </div>
    <div>
      <strong><?= e(t('links')) ?></strong>
      <ul>
        <li><a href="<?= e(url('about/')) ?>"><?= e(t('nav_about')) ?></a></li>
        <li><a href="<?= e(url('privacy/')) ?>"><?= e(t('privacy')) ?></a></li>
        <li><a href="<?= e(url('terms/')) ?>"><?= e(t('terms')) ?></a></li>
      </ul>
    </div>
  </div>
  <p class="wrap copyright">© <?= date('Y') ?> nellaihelpline.com · <?= e(t('footer_note')) ?></p>
</footer>
</body>
</html>
<?php
}

/** Card for one directory listing. */
function listing_card(array $item): void
{
    $area = tr($item, 'area');
    ?>
  <li class="listing">
    <h3><?= e(tr($item, 'name')) ?></h3>
<?php if ($area !== ''): ?>
    <p class="area"><?= e($area) ?></p>
<?php endif; ?>
<?php if (tr($item, 'note') !== ''): ?>
    <p class="note"><?= e(tr($item, 'note')) ?></p>
<?php endif; ?>
    <p class="phone"><?= phone_html($item) ?></p>
<?php if (!empty($item['map'])): ?>
    <p><a href="<?= e(maps_link($item['map'])) ?>" rel="noopener" target="_blank"><?= e(t('open_map')) ?></a></p>
<?php endif; ?>
  </li>
<?php
}

/** Card for one tourist place, linking to its page. */
function place_card(array $place): void
{
    ?>
  <li class="place-card">
    <a href="<?= e(url('visit/' . $place['slug'] . '/')) ?>">
      <span class="kind"><?= e(t('kind_' . $place['kind'])) ?></span>
      <h3><?= e(tr($place, 'name')) ?></h3>
      <p><?= e(tr($place, 'summary')) ?></p>
    </a>
  </li>
<?php
}
