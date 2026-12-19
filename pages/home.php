<?php
$emergencyGroups = load_json('emergency')['groups'];
$sos = $emergencyGroups[0]['items'];
$helplineCount = array_sum(array_map(fn($g) => count($g['items']), $emergencyGroups));
$categories = load_json('directory')['categories'];
$placeData = load_json('places');
$places = $placeData['places'];
$seasonal = array_values(array_filter($places, fn($p) => in_season($p) && !all_year($p)));
$featured = ['nellaiyappar-temple', 'courtallam-main-falls', 'papanasam', 'nellai-halwa', 'koonthankulam', 'tenkasi-kasi-viswanathar'];
$courtallamOn = in_season(find_by_slug($places, 'courtallam-main-falls') ?? []);
// Popular shortcuts link straight to the pages (search results are not indexed).
$quickLinks = ['directory/hospitals/', 'directory/hospitals/', 'directory/transport/', 'directory/government-offices/', 'visit/courtallam-main-falls/', 'visit/nellai-halwa/'];
$quickLabels = lang() === 'ta'
    ? ['மருத்துவமனை', 'இரத்த வங்கி', 'பேருந்து', 'ஆட்சியர்', 'குற்றாலம்', 'அல்வா']
    : ['Hospital', 'Blood bank', 'Bus stand', 'Collector', 'Courtallam', 'Halwa'];
$quick = array_combine($quickLabels, $quickLinks);
$recent = recent_additions();
$org = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Nellai Help Line',
    'url' => abs_url('/'),
    'logo' => abs_url('/assets/icons/apple-touch-icon.png'),
    'email' => site()['email'],
    'areaServed' => ['Tirunelveli district', 'Tenkasi district'],
];
if (real_phone(site()['phone'])) {
    $org['contactPoint'] = ['@type' => 'ContactPoint', 'telephone' => tel(site()['phone']), 'contactType' => 'customer support', 'availableLanguage' => ['English', 'Tamil']];
}
// Social profiles (Instagram, YouTube, WhatsApp channel): add their URLs to "social" in data/site.json.
if (!empty(site()['social'])) {
    $org['sameAs'] = array_values(site()['social']);
}
page_start([
    'title' => t('home_title'),
    'description' => t('home_desc'),
    'path' => '',
    'body_class' => 'home',
    'jsonld' => [$org],
]);
?>
<section class="hero">
  <div class="hero-glow" aria-hidden="true"></div>
  <img class="hero-art" src="/assets/img/hero.svg" alt="" width="1440" height="420">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <span class="eyebrow on-dark"><span class="live-dot"></span> #NammaNellai · <?= e(t('tagline_short')) ?></span>
      <h1><?= e(t('home_h1')) ?></h1>
      <p class="lead"><?= e(t('home_lead')) ?></p>
      <form class="search big" action="<?= e(url('search/')) ?>" method="get" role="search">
        <label class="sr-only" for="q"><?= e(t('search_title')) ?></label>
        <?= icon('search', 'ic search-ic') ?>
        <input id="q" name="q" type="search" placeholder="<?= e(t('search_placeholder')) ?>" autocomplete="off">
        <button type="submit"><?= e(t('search_button')) ?></button>
      </form>
      <p class="quick">
        <span><?= e(t('popular')) ?></span>
<?php foreach ($quick as $label => $href): ?>
        <a href="<?= e(url($href)) ?>"><?= e($label) ?></a>
<?php endforeach; ?>
      </p>
    </div>
    <aside class="glass sos-card" aria-label="<?= e(t('home_emergency')) ?>">
      <p class="glass-title"><?= icon('alert') ?> <?= e(t('emergency_cta')) ?></p>
      <ul class="sos-buttons">
<?php foreach ($sos as $i => $item): ?>
        <li><a class="<?= $i === 0 ? 'primary' : '' ?>" href="tel:<?= e(tel($item['phone'])) ?>"><strong><?= e($item['phone']) ?></strong><span><?= e(tr($item, 'name')) ?></span></a></li>
<?php endforeach; ?>
      </ul>
      <div class="now">
        <div><span class="now-label"><?= icon('clock') ?> <?= e(t('now_in_nellai')) ?></span><strong data-clock><?= e((new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('g:i A')) ?></strong></div>
        <div><span class="now-label"><?= icon('waterfall') ?> <?= e(t('courtallam_status')) ?></span><strong class="<?= $courtallamOn ? 'ok' : 'off' ?>"><?= e($courtallamOn ? t('season_on') : t('season_off')) ?></strong></div>
      </div>
    </aside>
  </div>
</section>

<section class="wrap stats reveal" aria-label="Nellai Help Line">
  <div><strong data-count="<?= count($places) ?>"><?= count($places) ?></strong><span><?= e(t('stat_places')) ?></span></div>
  <div><strong data-count="<?= $helplineCount ?>"><?= $helplineCount ?></strong><span><?= e(t('stat_helplines')) ?></span></div>
  <div><strong data-count="2">2</strong><span><?= e(t('stat_districts')) ?></span></div>
  <div><strong data-count="2">2</strong><span><?= e(t('stat_langs')) ?></span></div>
</section>

<?php if (array_filter($recent)): ?>
<section class="wrap section whats-new">
  <div class="section-head reveal">
    <span class="eyebrow"><?= icon('sparkle') ?> <?= e(t('whatsnew_eyebrow')) ?></span>
    <h2><?= e(t('whatsnew_title')) ?></h2>
    <p><?= e(sprintf(t('whatsnew_lead'), new_days())) ?></p>
  </div>
  <div class="new-cols">
<?php
$cols = [
    'directory' => ['hospitals', 'nav_directory', 'directory/', array_map(fn($x) => [
        'name' => tr($x[0], 'name'),
        'sub' => tr($x[1], 'name') . (tr($x[0], 'area') !== '' ? ' · ' . tr($x[0], 'area') : ''),
        'href' => url('directory/' . $x[1]['slug'] . '/') . '#' . listing_anchor($x[0]),
        'added' => $x[0]['added'],
    ], $recent['directory'])],
    'visit' => ['map', 'nav_visit', 'visit/', array_map(fn($p) => [
        'name' => tr($p, 'name'),
        'sub' => t('kind_' . $p['kind']) . ' · ' . tr($p, 'nearest_town'),
        'href' => url('visit/' . $p['slug'] . '/'),
        'added' => $p['added'],
    ], $recent['visit'])],
    'food' => ['food', 'nav_food', 'food/', array_map(fn($s) => [
        'name' => tr($s, 'name'),
        'sub' => tr($s, 'known_for'),
        'href' => url('food/' . $s['slug'] . '/'),
        'added' => $s['added'],
    ], $recent['food'])],
];
foreach ($cols as $key => [$ic, $label, $all, $rows]):
    if (!$rows) { continue; }
?>
    <div class="new-col reveal">
      <h3><a href="<?= e(url($all)) ?>"><?= icon($ic) ?> <?= e(t($label)) ?></a></h3>
      <ul>
<?php foreach ($rows as $r): $d = added_date($r); ?>
        <li><a href="<?= e($r['href']) ?>">
          <span class="kind new"><?= e(t('new_badge')) ?></span>
          <strong><?= e($r['name']) ?></strong>
          <span class="sub"><?= e($r['sub']) ?></span>
          <time datetime="<?= e($r['added']) ?>"><?= (int) $d->format('j') ?> <?= e(month_names()[(int) $d->format('n')]) ?></time>
        </a></li>
<?php endforeach; ?>
      </ul>
    </div>
<?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="wrap section">
  <div class="section-head reveal">
    <span class="eyebrow"><?= icon('hospitals') ?> <?= e(t('nav_directory')) ?></span>
    <h2><?= e(t('home_directory')) ?></h2>
  </div>
  <ul class="bento">
    <li class="bento-sos reveal">
      <a href="<?= e(url('emergency/')) ?>">
        <span class="tile-ic"><?= icon('alert') ?></span>
        <strong><?= e(t('home_emergency_all')) ?></strong>
        <span><?= $helplineCount ?> <?= e(t('stat_helplines')) ?> · 112 · 100 · 108 · 1091 · 1098</span>
        <span class="go"><?= icon('arrow') ?></span>
      </a>
    </li>
<?php foreach ($categories as $c): ?>
    <li class="reveal">
      <a href="<?= e(url('directory/' . $c['slug'] . '/')) ?>">
        <span class="tile-ic"><?= icon($c['slug']) ?></span>
        <strong><?= e(tr($c, 'name')) ?></strong>
        <span><?= count($c['items']) ?> <?= e(t('listings')) ?></span>
        <span class="go"><?= icon('arrow') ?></span>
      </a>
    </li>
<?php endforeach; ?>
  </ul>
</section>

<?php if ($seasonal): ?>
<section class="section season-band">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow"><?= icon('sparkle') ?> <?= e(month_names()[current_month()]) ?></span>
      <h2><?= e(t('in_season')) ?></h2>
      <p><?= e(t('in_season_lead')) ?></p>
    </div>
    <ul class="rail">
<?php foreach ($seasonal as $pl) { place_card($pl); } ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="wrap section">
  <div class="food-teaser reveal">
    <div>
      <span class="eyebrow"><?= icon('food') ?> <?= e(t('nav_food')) ?></span>
      <h2><?= e(t('food_home_title')) ?></h2>
      <p><?= e(t('food_home_lead')) ?></p>
      <a class="btn" href="<?= e(url('food/')) ?>"><?= e(t('food_home_cta')) ?> <?= icon('arrow') ?></a>
    </div>
    <ul class="teaser-dishes">
<?php foreach (food_data()['dishes'] as $d): ?>
      <li><a href="<?= e(url('food/?dish=' . $d['key'])) ?>#shops"><?= icon($d['icon']) ?> <?= e(tr($d, 'name')) ?></a></li>
<?php endforeach; ?>
    </ul>
  </div>
</section>

<?php tea_promo(); ?>

<div class="wrap section">
<?php trip_planner(); ?>
</div>

<section class="wrap section">
  <div class="section-head reveal">
    <span class="eyebrow"><?= icon('map') ?> <?= e(t('nav_visit')) ?></span>
    <h2><?= e(t('home_visit')) ?></h2>
  </div>
  <ul class="places">
<?php foreach ($featured as $slug) { if ($pl = find_by_slug($places, $slug)) { place_card($pl); } } ?>
  </ul>
  <p class="center"><a class="btn ghost" href="<?= e(url('visit/')) ?>"><?= e(t('home_visit_all')) ?> <?= icon('arrow') ?></a></p>
</section>

<section class="wrap section split">
  <div class="fact-card reveal" data-facts>
    <span class="eyebrow"><?= icon('sparkle') ?> <?= e(t('facts_title')) ?></span>
<?php foreach ($placeData['facts'] as $i => $f): ?>
    <p class="fact<?= $i === 0 ? ' active' : '' ?>"><?= e(tr($f, 'text')) ?></p>
<?php endforeach; ?>
    <button class="btn ghost small" type="button" data-next-fact><?= e(t('facts_next')) ?> <?= icon('arrow') ?></button>
  </div>
  <div class="ask-card reveal">
    <span class="eyebrow on-dark"><?= icon('chat') ?> <?= e(t('nav_contact')) ?></span>
    <h2><?= e(t('home_ask_title')) ?></h2>
    <p><?= e(t('home_ask_text')) ?></p>
    <?= ask_button() ?>
  </div>
</section>
<?php page_end();
