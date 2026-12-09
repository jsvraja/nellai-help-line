<?php
$data = food_data();
$shops = $data['shops'];
// Featured shops first, then the rest in file order.
usort($shops, fn($a, $b) => (int) !empty($b['featured']) <=> (int) !empty($a['featured']));
$dishCount = [];
foreach ($shops as $s) {
    foreach ($s['dishes'] as $d) {
        $dishCount[$d] = ($dishCount[$d] ?? 0) + 1;
    }
}
$selDish = (string) ($_GET['dish'] ?? '');
$selDish = food_dish($selDish) ? $selDish : 'all';
$featured = array_values(array_filter($shops, fn($s) => !empty($s['featured'])));
$visitorPicks = food_approved_suggestions();
page_start([
    'title' => t('food_title'),
    'description' => t('food_desc'),
    'path' => 'food/',
    'jsonld' => [[
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => t('food_title'),
        'itemListElement' => array_map(fn($s, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => tr($s, 'name'),
            'url' => abs_url(url('food/' . $s['slug'] . '/')),
        ], $shops, array_keys($shops)),
    ]],
]);
?>
<section class="page-hero t-sweet food-hero">
  <span class="hero-watermark" aria-hidden="true"><?= icon('food', 'ic huge') ?></span>
  <div class="wrap">
    <span class="eyebrow on-dark"><?= icon('food') ?> <?= e(t('nav_food')) ?></span>
    <h1><?= e(t('food_h1')) ?></h1>
    <p class="lead"><?= e(t('food_lead')) ?></p>
    <div class="hero-actions">
      <a class="btn" href="#shops"><?= icon('search') ?> <?= e(t('food_find')) ?></a>
      <a class="btn ghost on-dark" href="<?= e(url('food/suggest/')) ?>"><?= icon('plus') ?> <?= e(t('food_suggest_cta')) ?></a>
    </div>
  </div>
</section>

<section class="wrap section">
  <div class="section-head reveal">
    <span class="eyebrow"><?= icon('sparkle') ?> <?= e(t('food_dishes_eyebrow')) ?></span>
    <h2><?= e(t('food_dishes_title')) ?></h2>
    <p><?= e(t('food_dishes_lead')) ?></p>
  </div>
  <ul class="dish-grid">
<?php foreach ($data['dishes'] as $d): ?>
    <li class="reveal">
      <a class="dish-card d-<?= e($d['key']) ?>" href="<?= e(url('food/?dish=' . $d['key'])) ?>#shops" data-pick-dish="<?= e($d['key']) ?>">
        <span class="dish-ic"><?= icon($d['icon'], 'ic') ?></span>
        <strong><?= e(tr($d, 'name')) ?></strong>
        <span class="blurb"><?= e(tr($d, 'blurb')) ?></span>
        <span class="go"><?= (int) ($dishCount[$d['key']] ?? 0) ?> <?= e(t('food_places')) ?> <?= icon('arrow') ?></span>
      </a>
    </li>
<?php endforeach; ?>
  </ul>
</section>

<?php foreach ($featured as $f): $img = $f['images'][0] ?? null; ?>
<section class="wrap section">
  <div class="tea-promo food-feature reveal">
    <div class="tea-copy">
      <span class="eyebrow on-dark"><?= icon('sparkle') ?> <?= e(t('food_featured')) ?></span>
      <h2><?= e(tr($f, 'name')) ?> <span class="tea-place"><?= e(tr(food_area($f['area']), 'name')) ?></span></h2>
      <p><?= e(tr($f, 'about')) ?></p>
      <ul class="tea-points">
        <li><?= icon('tea') ?> <?= e(t('food_famous_for')) ?>: <?= e(tr($f, 'known_for')) ?></li>
        <li><?= icon('clock') ?> <?= e(tr($f, 'timings')) ?></li>
        <li><?= icon('star') ?> <?= food_rating_html($f['slug']) ?: e(t('food_rate_first')) ?></li>
      </ul>
      <div class="hero-actions">
        <a class="btn chai" href="<?= e(url('food/' . $f['slug'] . '/')) ?>"><?= icon('star') ?> <?= e(t('food_rate_it')) ?></a>
        <a class="btn ghost on-dark" href="<?= e(food_map_href($f)) ?>" rel="noopener" target="_blank"><?= icon('route') ?> <?= e(t('directions')) ?></a>
      </div>
    </div>
    <div class="tea-visual">
<?php if ($img): ?>
      <img class="feature-photo" src="<?= e($img['src']) ?>" alt="<?= e(tr($img, 'alt')) ?>" width="<?= (int) $img['width'] ?>" height="<?= (int) $img['height'] ?>" loading="lazy" decoding="async">
<?php endif; ?>
<?php if (!empty($f['logo'])): ?>
      <img class="feature-logo" src="<?= e($f['logo']) ?>" alt="<?= e(tr($f, 'name')) ?> logo" width="96" height="94" loading="lazy" decoding="async">
<?php endif; ?>
      <span class="tea-stamp"><?= e(t('food_featured')) ?></span>
    </div>
  </div>
</section>
<?php endforeach; ?>

<div class="wrap section" id="shops">
  <div class="section-head reveal">
    <span class="eyebrow"><?= icon('map') ?> <?= e(t('food_shops_eyebrow')) ?></span>
    <h2><?= e(t('food_shops_title')) ?></h2>
  </div>
  <div class="filters reveal" role="group" aria-label="<?= e(t('filter_label')) ?>" data-food-filters data-initial-dish="<?= e($selDish) ?>">
    <div class="chip-row" data-row="dish">
      <button type="button" class="chip<?= $selDish === 'all' ? ' active' : '' ?>" data-v="all"><?= e(t('food_all_dishes')) ?></button>
<?php foreach ($data['dishes'] as $d): ?>
      <button type="button" class="chip<?= $selDish === $d['key'] ? ' active' : '' ?>" data-v="<?= e($d['key']) ?>"><?= icon($d['icon']) ?> <?= e(tr($d, 'name')) ?></button>
<?php endforeach; ?>
    </div>
    <div class="chip-row" data-row="area">
      <button type="button" class="chip active" data-v="all"><?= e(t('food_all_areas')) ?></button>
<?php foreach ($data['areas'] as $a): ?>
      <button type="button" class="chip" data-v="<?= e($a['key']) ?>"><?= e(tr($a, 'name')) ?></button>
<?php endforeach; ?>
    </div>
    <div class="chip-row" data-row="time">
      <button type="button" class="chip active" data-v="all"><?= icon('clock') ?> <?= e(t('food_any_time')) ?></button>
      <button type="button" class="chip hot" data-v="open"><?= e(t('food_open_now')) ?></button>
      <button type="button" class="chip" data-v="early"><?= e(t('food_early')) ?></button>
      <button type="button" class="chip" data-v="late"><?= e(t('food_late')) ?></button>
      <button type="button" class="chip" data-v="veg"><?= e(t('food_veg_veg')) ?></button>
    </div>
  </div>
  <ul class="food-grid" data-food-list>
<?php foreach ($shops as $s) { food_card($s); } ?>
  </ul>
  <p class="note empty-note" data-food-empty hidden><?= e(t('food_none')) ?> <a href="<?= e(url('food/suggest/')) ?>"><?= e(t('food_suggest_cta')) ?></a></p>
  <p class="note food-disclaimer"><?= icon('alert') ?> <?= e(t('food_disclaimer')) ?></p>
</div>

<?php if ($visitorPicks): ?>
<section class="wrap section">
  <div class="section-head reveal">
    <span class="eyebrow"><?= icon('chat') ?> <?= e(t('food_picks_eyebrow')) ?></span>
    <h2><?= e(t('food_picks_title')) ?></h2>
    <p><?= e(t('food_picks_lead')) ?></p>
  </div>
  <ul class="listings">
<?php foreach ($visitorPicks as $p): ?>
    <li class="listing">
      <h3><?= e($p['name']) ?></h3>
      <p class="area"><?= icon('map') ?> <?= e($p['area']) ?></p>
<?php if ($p['dish'] !== ''): ?>
      <p class="note"><?= e(t('food_famous_for')) ?>: <?= e($p['dish']) ?></p>
<?php endif; ?>
      <div class="listing-foot">
        <span class="badge"><?= e(t('food_unchecked')) ?></span>
        <a class="mini-btn" href="<?= e($p['map_link'] !== '' ? $p['map_link'] : maps_link($p['name'] . ', ' . $p['area'])) ?>" rel="noopener nofollow" target="_blank" aria-label="<?= e(t('open_map')) ?>"><?= icon('route') ?></a>
      </div>
    </li>
<?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<section class="wrap section">
  <div class="ask-card reveal">
    <span class="eyebrow on-dark"><?= icon('plus') ?> <?= e(t('food_suggest_eyebrow')) ?></span>
    <h2><?= e(t('food_suggest_title')) ?></h2>
    <p><?= e(t('food_suggest_lead')) ?></p>
    <a class="btn" href="<?= e(url('food/suggest/')) ?>"><?= icon('plus') ?> <?= e(t('food_suggest_cta')) ?></a>
  </div>
</section>
<?php page_end();
