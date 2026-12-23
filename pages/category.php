<?php
/** @var array $category set by the router */
$byDistrict = [];
foreach ($category['items'] as $item) {
    $byDistrict[$item['district'] ?? 'tirunelveli'][] = $item;
}
$schemaType = match ($category['slug']) {
    'hospitals' => 'Hospital',
    'government-offices', 'utilities' => 'GovernmentOffice',
    'police-stations' => 'PoliceStation',
    default => 'Place',
};
$listItems = [];
foreach ($category['items'] as $i => $item) {
    $entry = [
        '@type' => $item['schema_type'] ?? $schemaType,
        'name' => tr($item, 'name'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $item['area'] ?? '',
            'addressRegion' => 'Tamil Nadu',
            'addressCountry' => 'IN',
        ],
        'hasMap' => $item['map_url'] ?? maps_link($item['map'] ?? $item['name']),
    ];
    // Only publish numbers that have been checked.
    if (!empty($item['verified']) && real_phone($item['phone'] ?? '')) {
        $entry['telephone'] = tel($item['phone']);
    }
    $listItems[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => $entry];
}
page_start([
    'title' => sprintf(t('cat_title'), tr($category, 'name')),
    'description' => rtrim(tr($category, 'intro')) . ' ' . t('cat_desc_tail'),
    'path' => 'directory/' . $category['slug'] . '/',
    'jsonld' => [[
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => abs_url(url())],
            ['@type' => 'ListItem', 'position' => 2, 'name' => t('nav_directory'), 'item' => abs_url(url('directory/'))],
            ['@type' => 'ListItem', 'position' => 3, 'name' => tr($category, 'name')],
        ],
    ], [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => tr($category, 'name'),
        'itemListElement' => $listItems,
    ]],
]);
?>
<section class="page-hero">
  <div class="wrap">
    <p class="crumbs"><a href="<?= e(url('directory/')) ?>"><?= e(t('nav_directory')) ?></a> /</p>
    <span class="hero-ic"><?= icon($category['slug']) ?></span>
    <h1><?= e(tr($category, 'name')) ?></h1>
    <p class="lead"><?= e(tr($category, 'intro')) ?></p>
  </div>
</section>
<div class="wrap section">
  <div class="filter-box reveal">
    <?= icon('search', 'ic search-ic') ?>
    <input type="search" placeholder="<?= e(t('filter_numbers')) ?>" data-filter=".listing" aria-label="<?= e(t('filter_numbers')) ?>">
  </div>
<?php foreach ($byDistrict as $district => $items): ?>
  <section data-group>
    <h2><?= e(t('district_' . $district)) ?></h2>
    <ul class="listings">
<?php foreach ($items as $item) { listing_card($item); } ?>
    </ul>
  </section>
<?php endforeach; ?>
  <p class="note"><a href="<?= e(ask_href(tr($category, 'name') . ': ', 'wrong')) ?>" rel="nofollow"><?= e(t('add_listing')) ?></a></p>
</div>
<?php page_end();
