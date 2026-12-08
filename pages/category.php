<?php
/** @var array $category set by the router */
$byDistrict = [];
foreach ($category['items'] as $item) {
    $byDistrict[$item['district'] ?? 'tirunelveli'][] = $item;
}
page_start([
    'title' => tr($category, 'name'),
    'description' => tr($category, 'intro'),
    'path' => 'directory/' . $category['slug'] . '/',
    'jsonld' => [[
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => abs_url(url())],
            ['@type' => 'ListItem', 'position' => 2, 'name' => t('nav_directory'), 'item' => abs_url(url('directory/'))],
            ['@type' => 'ListItem', 'position' => 3, 'name' => tr($category, 'name')],
        ],
    ]],
]);
?>
<div class="wrap section">
  <p class="crumbs"><a href="<?= e(url('directory/')) ?>"><?= e(t('nav_directory')) ?></a> /</p>
  <h1><?= e(tr($category, 'name')) ?></h1>
  <p class="lead"><?= e(tr($category, 'intro')) ?></p>
<?php foreach ($byDistrict as $district => $items): ?>
  <h2><?= e(t('district_' . $district)) ?></h2>
  <ul class="listings">
<?php foreach ($items as $item) { listing_card($item); } ?>
  </ul>
<?php endforeach; ?>
  <p class="note"><a href="<?= e(whatsapp_link()) ?>" rel="noopener"><?= e(t('add_listing')) ?></a></p>
</div>
<?php page_end();
