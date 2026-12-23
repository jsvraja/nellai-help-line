<?php
/** @var array $place set by the router */
$all = load_json('places')['places'];
$nearby = array_values(array_filter($all, fn($p) => $p['cluster'] === $place['cluster'] && $p['slug'] !== $place['slug']));
$more = array_values(array_filter($all, fn($p) => $p['district'] === $place['district'] && $p['cluster'] !== $place['cluster']));
$nearby = array_merge($nearby, $more);
$nearby = array_slice($nearby, 0, 3);
$type = $place['schema_type'] ?? match ($place['kind']) {
    'temple' => 'HinduTemple',
    'wildlife' => 'Park',
    'food' => null, // a dish, not a place: breadcrumbs only
    default => 'TouristAttraction',
};
$name = tr($place, 'name');
$district = t('district_short_' . $place['district']);
// Title: data can set seo_title / seo_title_ta; otherwise "Name, District: best time, how to reach".
$seoTitle = tr($place, 'seo_title');
if ($seoTitle === '') {
    $where = str_contains($name, $district) ? $name : $name . ', ' . $district;
    $seoTitle = $where . ': ' . t('place_title_tail');
}
$description = tr($place, 'description');
if ($description === '') {
    $description = rtrim(tr($place, 'summary')) . ' ' . t('place_desc_tail');
}
$images = $place['images'] ?? [];
$imageUrls = array_map(fn($img) => abs_url($img['src']), $images);
$path = 'visit/' . $place['slug'] . '/';
$jsonld = [];
if ($type !== null) {
    $entity = [
        '@context' => 'https://schema.org',
        '@type' => $type,
        'name' => $name,
        'alternateName' => lang() === 'ta' ? $place['name'] : ($place['name_ta'] ?? ''),
        'description' => tr($place, 'summary'),
        'url' => abs_url(url($path)),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $place['address'] ?? null,
            'addressLocality' => $place['locality'] ?? $place['nearest_town'],
            'addressRegion' => 'Tamil Nadu',
            'addressCountry' => 'IN',
        ],
        'hasMap' => place_map_href($place),
    ];
    $entity['address'] = array_filter($entity['address'], fn($v) => $v !== null);
    if (!empty($place['logo'])) {
        $entity['logo'] = abs_url($place['logo']);
    }
    if ($imageUrls) {
        $entity['image'] = $imageUrls;
    }
    if (isset($place['lat'], $place['lng'])) {
        $entity['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $place['lat'], 'longitude' => $place['lng']];
    }
    if (!empty($place['opening_hours'])) {
        $entity['openingHours'] = $place['opening_hours'];
    }
    $jsonld[] = $entity;
}
$jsonld[] = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => abs_url(url())],
        ['@type' => 'ListItem', 'position' => 2, 'name' => t('nav_visit'), 'item' => abs_url(url('visit/'))],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $name],
    ],
];
page_start([
    'title' => $seoTitle,
    'description' => $description,
    'path' => $path,
    'jsonld' => $jsonld,
    'image' => $images[0]['src'] ?? null,
]);
$faq = $place['faq'] ?? [];
?>
<section class="page-hero place-hero t-<?= e(place_theme($place)) ?>">
  <span class="hero-watermark" aria-hidden="true"><?= icon(place_icon($place), 'ic huge') ?></span>
  <div class="wrap">
    <p class="crumbs"><a href="<?= e(url('visit/')) ?>"><?= e(t('nav_visit')) ?></a> / <a href="<?= e(url('visit/#' . $place['district'])) ?>"><?= e(t('district_' . $place['district'])) ?></a></p>
    <span class="chips">
      <?= new_badge($place) ?>
      <span class="kind on-dark"><?= icon(place_icon($place)) ?> <?= e(t('kind_' . $place['kind'])) ?></span>
<?php if (!empty($place['own'])): ?>
      <span class="kind hot"><?= icon('sparkle') ?> <?= e(t('own_badge')) ?></span>
<?php endif; ?>
<?php if (in_season($place) && !all_year($place)): ?>
      <span class="kind hot"><?= icon('sparkle') ?> <?= e(t('in_season')) ?></span>
<?php endif; ?>
    </span>
    <h1><?= e(tr($place, 'name')) ?></h1>
    <p class="lead"><?= e(tr($place, 'summary')) ?></p>
    <div class="hero-actions">
      <a class="btn" href="<?= e(place_map_href($place)) ?>" rel="noopener" target="_blank"><?= icon('route') ?> <?= e(t('directions')) ?></a>
      <button class="btn ghost on-dark" type="button" data-share data-title="<?= e(tr($place, 'name')) ?>"><?= icon('share') ?> <?= e(t('share')) ?></button>
    </div>
  </div>
</section>
<article class="wrap section place">
  <div class="place-grid">
    <div class="prose reveal">
<?php if ($photo = $images[0] ?? null): ?>
      <figure class="place-photo">
        <img<?= photo_class($photo) ?> src="<?= e($photo['src']) ?>" alt="<?= e(tr($photo, 'alt') ?: $name) ?>"<?= isset($photo['width'], $photo['height']) ? ' width="' . (int) $photo['width'] . '" height="' . (int) $photo['height'] . '"' : '' ?> decoding="async">
<?php if (!empty($photo['credit'])): ?>
        <figcaption><?= e(t('photo_by')) ?>: <?= e($photo['credit']) ?></figcaption>
<?php endif; ?>
      </figure>
<?php endif; ?>
      <p class="big-text"><?= e(tr($place, 'about')) ?></p>
<?php if (tr($place, 'how_to_reach') !== ''): ?>
      <h2><?= e(t('how_to_reach')) ?></h2>
      <p><?= e(tr($place, 'how_to_reach')) ?></p>
<?php endif; ?>
<?php if ($faq): ?>
      <h2><?= e(t('faq_title')) ?></h2>
<?php foreach ($faq as $f): ?>
      <h3><?= e(tr($f, 'q')) ?></h3>
      <p><?= e(tr($f, 'a')) ?></p>
<?php endforeach; ?>
<?php endif; ?>
    </div>
    <aside class="info-card reveal">
      <h2><?= icon('calendar') ?> <?= e(t('best_time')) ?></h2>
      <p><?= e(tr($place, 'best_time')) ?></p>
<?php season_strip($place); ?>
<?php if (tr($place, 'timings') !== ''): ?>
      <h2><?= icon('clock') ?> <?= e(t('timings')) ?></h2>
      <p><?= e(tr($place, 'timings')) ?></p>
<?php endif; ?>
<?php if (tr($place, 'entry_fee') !== ''): ?>
      <h2><?= icon('sparkle') ?> <?= e(t('entry_fee')) ?></h2>
      <p><?= e(tr($place, 'entry_fee')) ?></p>
<?php endif; ?>
      <h2><?= icon('map') ?> <?= e(t('nearest_town')) ?></h2>
      <p><?= e(tr($place, 'nearest_town')) ?></p>
      <?= ask_button(tr($place, 'name') . ': ', 'trip', 'btn full') ?>
      <p class="note"><?= e(t('plan_help')) ?></p>
<?php if ($place['district'] === 'tenkasi' && empty($place['own'])) { tea_promo(true); } ?>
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
