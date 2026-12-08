<?php
/** @var array $place set by the router */
$all = load_json('places')['places'];
$nearby = array_values(array_filter($all, fn($p) => $p['cluster'] === $place['cluster'] && $p['slug'] !== $place['slug']));
$more = array_values(array_filter($all, fn($p) => $p['district'] === $place['district'] && $p['cluster'] !== $place['cluster']));
$nearby = array_merge($nearby, $more);
$nearby = array_slice($nearby, 0, 3);
$type = match ($place['kind']) {
    'temple' => 'HinduTemple',
    'waterfall', 'river', 'dam' => 'TouristAttraction',
    'wildlife' => 'Park',
    'food' => 'TouristAttraction',
    default => 'TouristAttraction',
};
page_start([
    'title' => tr($place, 'name'),
    'description' => tr($place, 'summary'),
    'path' => 'visit/' . $place['slug'] . '/',
    'jsonld' => [[
        '@context' => 'https://schema.org',
        '@type' => $type,
        'name' => $place['name'],
        'alternateName' => $place['name_ta'],
        'description' => $place['summary'],
        'url' => abs_url(url('visit/' . $place['slug'] . '/')),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $place['nearest_town'],
            'addressRegion' => 'Tamil Nadu',
            'addressCountry' => 'IN',
        ],
        'hasMap' => maps_link($place['map']),
    ], [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => abs_url(url())],
            ['@type' => 'ListItem', 'position' => 2, 'name' => t('nav_visit'), 'item' => abs_url(url('visit/'))],
            ['@type' => 'ListItem', 'position' => 3, 'name' => tr($place, 'name')],
        ],
    ]],
]);
?>
<section class="page-hero place-hero t-<?= e(kind_theme($place['kind'])) ?>">
  <span class="hero-watermark" aria-hidden="true"><?= icon($place['kind'], 'ic huge') ?></span>
  <div class="wrap">
    <p class="crumbs"><a href="<?= e(url('visit/')) ?>"><?= e(t('nav_visit')) ?></a> / <a href="<?= e(url('visit/#' . $place['district'])) ?>"><?= e(t('district_' . $place['district'])) ?></a></p>
    <span class="chips">
      <span class="kind on-dark"><?= icon($place['kind']) ?> <?= e(t('kind_' . $place['kind'])) ?></span>
<?php if (in_season($place) && !all_year($place)): ?>
      <span class="kind hot"><?= icon('sparkle') ?> <?= e(t('in_season')) ?></span>
<?php endif; ?>
    </span>
    <h1><?= e(tr($place, 'name')) ?></h1>
    <p class="lead"><?= e(tr($place, 'summary')) ?></p>
    <div class="hero-actions">
      <a class="btn" href="<?= e(maps_link($place['map'])) ?>" rel="noopener" target="_blank"><?= icon('route') ?> <?= e(t('directions')) ?></a>
      <button class="btn ghost on-dark" type="button" data-share data-title="<?= e(tr($place, 'name')) ?>"><?= icon('share') ?> <?= e(t('share')) ?></button>
    </div>
  </div>
</section>
<article class="wrap section place">
  <div class="place-grid">
    <div class="prose reveal">
      <p class="big-text"><?= e(tr($place, 'about')) ?></p>
    </div>
    <aside class="info-card reveal">
      <h2><?= icon('calendar') ?> <?= e(t('best_time')) ?></h2>
      <p><?= e(tr($place, 'best_time')) ?></p>
<?php season_strip($place); ?>
      <h2><?= icon('map') ?> <?= e(t('nearest_town')) ?></h2>
      <p><?= e(tr($place, 'nearest_town')) ?></p>
      <a class="btn wa full" href="<?= e(whatsapp_link($place['name'])) ?>" rel="noopener"><?= icon('whatsapp') ?> <?= e(t('whatsapp_us')) ?></a>
      <p class="note"><?= e(t('plan_help')) ?></p>
    </aside>
  </div>
<?php if ($nearby): ?>
  <h2><?= e(t('more_places')) ?></h2>
  <ul class="places">
<?php foreach ($nearby as $pl) { place_card($pl); } ?>
  </ul>
<?php endif; ?>
  <p><a class="btn ghost" href="<?= e(url('visit/')) ?>">← <?= e(t('back_to_visit')) ?></a></p>
</article>
<?php page_end();
