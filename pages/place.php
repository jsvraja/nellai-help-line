<?php
/** @var array $place set by the router */
$all = load_json('places')['places'];
$nearby = array_values(array_filter($all, fn($p) => $p['district'] === $place['district'] && $p['slug'] !== $place['slug']));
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
<article class="wrap section place">
  <p class="crumbs"><a href="<?= e(url('visit/')) ?>"><?= e(t('nav_visit')) ?></a> / <a href="<?= e(url('visit/#' . $place['district'])) ?>"><?= e(t('district_' . $place['district'])) ?></a></p>
  <span class="kind"><?= e(t('kind_' . $place['kind'])) ?></span>
  <h1><?= e(tr($place, 'name')) ?></h1>
  <p class="lead"><?= e(tr($place, 'summary')) ?></p>
  <p><?= e(tr($place, 'about')) ?></p>
  <dl class="facts">
    <dt><?= e(t('best_time')) ?></dt><dd><?= e(tr($place, 'best_time')) ?></dd>
    <dt><?= e(t('nearest_town')) ?></dt><dd><?= e(tr($place, 'nearest_town')) ?></dd>
  </dl>
  <p>
    <a class="button" href="<?= e(maps_link($place['map'])) ?>" rel="noopener" target="_blank"><?= e(t('directions')) ?></a>
    <a class="button ghost" href="<?= e(whatsapp_link($place['name'])) ?>" rel="noopener"><?= e(t('whatsapp_us')) ?></a>
  </p>
  <p class="note"><?= e(t('plan_help')) ?></p>
<?php if ($nearby): ?>
  <h2><?= e(t('more_places')) ?></h2>
  <ul class="places">
<?php foreach ($nearby as $pl) { place_card($pl); } ?>
  </ul>
<?php endif; ?>
  <p><a class="more" href="<?= e(url('visit/')) ?>">← <?= e(t('back_to_visit')) ?></a></p>
</article>
<?php page_end();
