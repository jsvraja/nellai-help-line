<?php
/** @var array $shop set by the router */
$path = 'food/' . $shop['slug'] . '/';
$error = null;
$form = ['rating' => 0, 'name' => '', 'comment' => ''];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    [$error, $status] = food_save_review($shop['slug'], $_POST);
    if ($error === null) {
        header('Location: ' . url($path) . '?thanks=' . ($status === 'pending' ? 'check' : '1') . '#reviews', true, 303);
        exit;
    }
    $form = ['rating' => (int) ($_POST['rating'] ?? 0), 'name' => (string) ($_POST['name'] ?? ''), 'comment' => (string) ($_POST['comment'] ?? '')];
}
$thanks = isset($_GET['thanks']);
$thanksPending = ($_GET['thanks'] ?? '') === 'check';
$name = tr($shop, 'name');
$area = food_area($shop['area']);
$areaName = $area ? tr($area, 'name') : '';
$open = food_is_open($shop);
$summary = food_rating_summary()[$shop['slug']] ?? null;
$reviews = food_reviews($shop['slug']);
$ratingsOn = food_db() !== null;
$images = $shop['images'] ?? [];
$featured = !empty($shop['featured']);
$place = !empty($shop['place']) ? find_by_slug(load_json('places')['places'], $shop['place']) : null;

$entity = [
    '@context' => 'https://schema.org',
    '@type' => $shop['type'] ?? 'Restaurant',
    'name' => $name,
    'alternateName' => lang() === 'ta' ? $shop['name'] : ($shop['name_ta'] ?? ''),
    'description' => tr($shop, 'about'),
    'url' => abs_url(url($path)),
    'servesCuisine' => 'South Indian',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => tr($shop, 'address'),
        'addressLocality' => $areaName,
        'addressRegion' => 'Tamil Nadu',
        'addressCountry' => 'IN',
    ],
    'hasMap' => food_map_href($shop),
];
if (!empty($shop['opening_hours'])) {
    $entity['openingHours'] = $shop['opening_hours'];
}
if (isset($shop['lat'], $shop['lng'])) {
    $entity['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $shop['lat'], 'longitude' => $shop['lng']];
}
if ($images) {
    $entity['image'] = array_map(fn($i) => abs_url($i['src']), $images);
}
if ($summary) {
    $entity['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => $summary['avg'], 'reviewCount' => $summary['count'], 'bestRating' => 5, 'worstRating' => 1];
}
$jsonld = [$entity, [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => t('home'), 'item' => abs_url(url())],
        ['@type' => 'ListItem', 'position' => 2, 'name' => t('nav_food'), 'item' => abs_url(url('food/'))],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $name],
    ],
]];
page_start([
    'title' => sprintf(t('food_shop_title'), $name, tr($shop, 'known_for')),
    'description' => tr($shop, 'about'),
    'path' => $path,
    'jsonld' => $jsonld,
    'image' => $images[0]['src'] ?? null,
    'noindex' => $thanks || $error !== null,
]);
$same = array_values(array_filter(food_shops(), fn($s) => $s['slug'] !== $shop['slug'] && ($s['area'] === $shop['area'] || array_intersect($s['dishes'], $shop['dishes']))));
$same = array_slice($same, 0, 3);
?>
<section class="page-hero place-hero <?= $featured ? 't-chai' : 't-sweet' ?>">
  <span class="hero-watermark" aria-hidden="true"><?= icon(food_dish($shop['dishes'][0])['icon'] ?? 'food', 'ic huge') ?></span>
  <div class="wrap">
    <p class="crumbs"><a href="<?= e(url('food/')) ?>"><?= e(t('nav_food')) ?></a> / <?= e($areaName) ?></p>
    <span class="chips">
      <?= new_badge($shop) ?>
<?php if ($featured): ?>
      <span class="kind hot"><?= icon('sparkle') ?> <?= e(t('food_featured')) ?></span>
<?php endif; ?>
<?php foreach ($shop['dishes'] as $dk): $d = food_dish($dk); ?>
      <span class="kind on-dark"><?= icon($d['icon']) ?> <?= e(tr($d, 'name')) ?></span>
<?php endforeach; ?>
      <span class="kind on-dark"><?= e(t('food_veg_' . $shop['veg'])) ?></span>
<?php if ($open !== null): ?>
      <span class="kind <?= $open ? 'open' : 'closed' ?>"><?= e($open ? t('food_open_now') : t('food_closed_now')) ?></span>
<?php endif; ?>
    </span>
    <h1><?= e($name) ?></h1>
    <p class="lead"><?= e(t('food_famous_for')) ?>: <strong><?= e(tr($shop, 'known_for')) ?></strong></p>
<?php if ($summary): ?>
    <p class="hero-rating"><?= food_stars($summary['avg'], 'stars big') ?> <strong><?= e(number_format($summary['avg'], 1)) ?></strong> · <?= $summary['count'] ?> <?= e(t('food_ratings_word')) ?></p>
<?php endif; ?>
    <div class="hero-actions">
      <a class="btn" href="<?= e(food_map_href($shop)) ?>" rel="noopener" target="_blank"><?= icon('route') ?> <?= e(t('directions')) ?></a>
<?php if ($ratingsOn): ?>
      <a class="btn ghost on-dark" href="#rate"><?= icon('star') ?> <?= e(t('food_rate_it')) ?></a>
<?php endif; ?>
      <button class="btn ghost on-dark" type="button" data-share data-title="<?= e($name) ?>"><?= icon('share') ?> <?= e(t('share')) ?></button>
    </div>
  </div>
</section>
<article class="wrap section place">
  <div class="place-grid">
    <div class="prose reveal">
<?php if ($photo = $images[0] ?? null): ?>
      <figure class="place-photo">
        <img<?= photo_class($photo) ?> src="<?= e($photo['src']) ?>" alt="<?= e(tr($photo, 'alt') ?: $name) ?>" width="<?= (int) $photo['width'] ?>" height="<?= (int) $photo['height'] ?>" decoding="async">
<?php if (!empty($photo['credit'])): ?>
        <figcaption><?= photo_credit($photo) ?></figcaption>
<?php endif; ?>
      </figure>
<?php endif; ?>
      <p class="big-text"><?= e(tr($shop, 'about')) ?></p>
<?php if (empty($shop['verified'])): ?>
      <p class="note check-note"><?= icon('alert') ?> <?= e(t('food_check_note')) ?></p>
<?php endif; ?>
<?php if ($place): ?>
      <p><a href="<?= e(url('visit/' . $place['slug'] . '/')) ?>"><?= e(t('food_more_about')) ?> <?= icon('arrow') ?></a></p>
<?php endif; ?>

      <section id="reviews" class="reviews">
        <h2><?= icon('star') ?> <?= e(t('food_reviews_title')) ?></h2>
<?php if ($thanks): ?>
        <p class="flash ok" role="status"><?= icon('check') ?> <?= e(t($thanksPending ? 'food_thanks_pending' : 'food_thanks_review')) ?></p>
<?php endif; ?>
<?php if (!$ratingsOn): ?>
        <p class="note"><?= e(t('food_ratings_soon')) ?></p>
<?php else: ?>
<?php if (!$reviews): ?>
        <p class="note"><?= e(t('food_rate_first')) ?></p>
<?php endif; ?>
        <ul class="review-list">
<?php foreach ($reviews as $r): ?>
          <li>
            <p class="review-head"><?= food_stars((float) $r['rating']) ?> <strong><?= e($r['name'] !== '' ? $r['name'] : t('food_anon')) ?></strong> <span class="muted"><?= e(date('j M Y', strtotime($r['created_at']))) ?></span></p>
<?php if ($r['comment'] !== ''): ?>
            <p lang="<?= e($r['lang']) ?>"><?= nl2br(e($r['comment'])) ?></p>
<?php endif; ?>
          </li>
<?php endforeach; ?>
        </ul>

        <form class="rate-form" id="rate" method="post" action="<?= e(url($path)) ?>#rate">
          <h3><?= e(t('food_rate_title')) ?></h3>
<?php if ($error): ?>
          <p class="flash err" role="alert"><?= e(t($error)) ?></p>
<?php endif; ?>
          <fieldset class="star-input">
            <legend><?= e(t('food_your_rating')) ?></legend>
            <div class="star-row">
<?php for ($i = 5; $i >= 1; $i--): ?>
            <input type="radio" id="r<?= $i ?>" name="rating" value="<?= $i ?>"<?= $form['rating'] === $i ? ' checked' : '' ?> required>
            <label for="r<?= $i ?>" title="<?= $i ?>"><span class="sr-only"><?= sprintf(e(t('food_n_stars')), $i) ?></span>★</label>
<?php endfor; ?>
            </div>
          </fieldset>
          <label class="field"><span><?= e(t('food_your_name')) ?></span>
            <input type="text" name="name" maxlength="40" value="<?= e($form['name']) ?>" autocomplete="nickname"></label>
          <label class="field"><span><?= e(t('food_your_review')) ?></span>
            <textarea name="comment" maxlength="400" rows="3" placeholder="<?= e(t('food_review_ph')) ?>"><?= e($form['comment']) ?></textarea></label>
          <?= food_form_guard('review:' . $shop['slug']) ?>
          <button class="btn" type="submit"><?= icon('star') ?> <?= e(t('food_submit_rating')) ?></button>
          <p class="note"><?= e(t('food_review_rules')) ?></p>
        </form>
<?php endif; ?>
      </section>
    </div>
    <aside class="info-card reveal">
      <h2><?= icon('map') ?> <?= e(t('food_address')) ?></h2>
      <p><?= e(tr($shop, 'address')) ?></p>
      <h2><?= icon('clock') ?> <?= e(t('timings')) ?></h2>
      <p><?= e(tr($shop, 'timings') !== '' ? tr($shop, 'timings') : t('food_hours_unknown')) ?></p>
<?php if (!empty($shop['phone'])): ?>
      <h2><?= icon('phone') ?> <?= e(t('phone')) ?></h2>
      <p><?= phone_html(['phone' => $shop['phone'], 'verified' => !empty($shop['verified'])]) ?></p>
<?php endif; ?>
<?php if (!empty($shop['since'])): ?>
      <h2><?= icon('calendar') ?> <?= e(t('food_since')) ?></h2>
      <p><?= (int) $shop['since'] ?></p>
<?php endif; ?>
      <a class="btn full" href="<?= e(food_map_href($shop)) ?>" rel="noopener" target="_blank"><?= icon('route') ?> <?= e(t('directions')) ?></a>
<?php if (!$featured && $shop['district'] === 'tenkasi') { tea_promo(true); } ?>
    </aside>
  </div>
<?php if ($same): ?>
  <h2><?= e(t('food_more_shops')) ?></h2>
  <ul class="food-grid">
<?php foreach ($same as $s) { food_card($s); } ?>
  </ul>
<?php endif; ?>
  <p><a class="btn ghost" href="<?= e(url('food/')) ?>">← <?= e(t('food_back')) ?></a></p>
</article>
<?php page_end();
