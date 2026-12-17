<?php
$places = load_json('places')['places'];
$kinds = array_values(array_unique(array_column($places, 'kind')));
page_start(['title' => t('visit_title'), 'description' => t('visit_desc'), 'path' => 'visit/', 'jsonld' => [[
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => t('visit_title'),
    'itemListElement' => array_map(fn($pl, $i) => [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => tr($pl, 'name'),
        'url' => abs_url(url('visit/' . $pl['slug'] . '/')),
    ], $places, array_keys($places)),
]]]);
?>
<section class="page-hero t-water">
  <img class="hero-art" src="/assets/img/hero.svg" alt="" width="1440" height="420">
  <div class="wrap">
    <span class="eyebrow on-dark"><?= icon('map') ?> <?= e(t('nav_visit')) ?></span>
    <h1><?= e(t('visit_title')) ?></h1>
    <p class="lead"><?= e(t('visit_lead')) ?></p>
    <div class="hero-actions">
      <a class="btn" href="#planner"><?= icon('route') ?> <?= e(t('planner_title')) ?></a>
      <a class="btn ghost on-dark" href="<?= e(url('visit/suggest/')) ?>"><?= icon('plus') ?> <?= e(t('ps_cta')) ?></a>
    </div>
  </div>
</section>
<div class="wrap section">
  <div class="filters reveal" role="group" aria-label="<?= e(t('filter_label')) ?>" data-place-filters>
    <div class="chip-row">
      <button type="button" class="chip active" data-f-district="all"><?= e(t('filter_all')) ?></button>
      <button type="button" class="chip" data-f-district="tirunelveli"><?= e(t('district_tirunelveli')) ?></button>
      <button type="button" class="chip" data-f-district="tenkasi"><?= e(t('district_tenkasi')) ?></button>
    </div>
    <div class="chip-row">
      <button type="button" class="chip active" data-f-kind="all"><?= e(t('filter_all')) ?></button>
      <button type="button" class="chip hot" data-f-kind="season"><?= icon('sparkle') ?> <?= e(t('in_season')) ?></button>
<?php foreach ($kinds as $k): ?>
      <button type="button" class="chip" data-f-kind="<?= e($k) ?>"><?= icon($k) ?> <?= e(t('kind_' . $k)) ?></button>
<?php endforeach; ?>
    </div>
  </div>
<?php foreach (['tirunelveli', 'tenkasi'] as $district): ?>
  <section class="district-block" data-district-block="<?= e($district) ?>">
    <h2 id="<?= e($district) ?>"><?= e(t('district_' . $district)) ?></h2>
    <ul class="places">
<?php foreach ($places as $pl) { if ($pl['district'] === $district) { place_card($pl); } } ?>
    </ul>
  </section>
<?php endforeach; ?>
</div>
<div class="wrap section">
<?php trip_planner(); ?>
</div>
<section class="wrap section">
<?php place_suggest_card(); ?>
</section>
<?php page_end();
