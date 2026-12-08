<?php
$emergency = load_json('emergency')['groups'][0]['items'];
$categories = load_json('directory')['categories'];
$places = load_json('places')['places'];
$featured = ['nellaiyappar-temple', 'courtallam-main-falls', 'papanasam', 'nellai-halwa', 'five-falls', 'manimuthar'];
page_start([
    'title' => t('home_title'),
    'description' => t('home_desc'),
    'path' => '',
    'jsonld' => [[
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Nellai Help Line',
        'url' => abs_url('/'),
        'logo' => abs_url('/assets/icons/apple-touch-icon.png'),
        'email' => site()['email'],
        'areaServed' => ['Tirunelveli district', 'Tenkasi district'],
    ]],
]);
?>
<section class="hero">
  <div class="wrap">
    <h1><?= e(t('home_h1')) ?></h1>
    <p class="lead"><?= e(t('home_lead')) ?></p>
    <form class="search" action="<?= e(url('search/')) ?>" method="get" role="search">
      <label class="sr-only" for="q"><?= e(t('search_title')) ?></label>
      <input id="q" name="q" type="search" placeholder="<?= e(t('search_placeholder')) ?>">
      <button type="submit"><?= e(t('search_button')) ?></button>
    </form>
  </div>
</section>

<section class="wrap section">
  <h2><?= e(t('home_emergency')) ?></h2>
  <ul class="sos-grid">
<?php foreach ($emergency as $item): ?>
    <li><a href="tel:<?= e(tel($item['phone'])) ?>"><strong><?= e($item['phone']) ?></strong><span><?= e(tr($item, 'name')) ?></span></a></li>
<?php endforeach; ?>
  </ul>
  <p><a class="more" href="<?= e(url('emergency/')) ?>"><?= e(t('home_emergency_all')) ?> →</a></p>
</section>

<section class="wrap section">
  <h2><?= e(t('home_directory')) ?></h2>
  <ul class="tiles">
<?php foreach ($categories as $c): ?>
    <li><a href="<?= e(url('directory/' . $c['slug'] . '/')) ?>"><strong><?= e(tr($c, 'name')) ?></strong><span><?= count($c['items']) ?> <?= e(t('listings')) ?></span></a></li>
<?php endforeach; ?>
  </ul>
</section>

<section class="wrap section">
  <h2><?= e(t('home_visit')) ?></h2>
  <ul class="places">
<?php foreach ($featured as $slug) { if ($pl = find_by_slug($places, $slug)) { place_card($pl); } } ?>
  </ul>
  <p><a class="more" href="<?= e(url('visit/')) ?>"><?= e(t('home_visit_all')) ?> →</a></p>
</section>

<section class="wrap section ask">
  <h2><?= e(t('home_ask_title')) ?></h2>
  <p><?= e(t('home_ask_text')) ?></p>
  <p><a class="button" href="<?= e(whatsapp_link()) ?>" rel="noopener"><?= e(t('whatsapp_us')) ?></a></p>
</section>
<?php page_end();
