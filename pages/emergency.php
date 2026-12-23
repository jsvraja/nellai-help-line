<?php
$groups = load_json('emergency')['groups'];
page_start(['title' => t('emergency_seo_title'), 'description' => t('emergency_desc'), 'path' => 'emergency/']);
?>
<section class="page-hero t-red">
  <div class="wrap">
    <span class="eyebrow on-dark"><?= icon('alert') ?> <?= e(t('nav_emergency')) ?></span>
    <h1><?= e(t('emergency_title')) ?></h1>
    <p class="lead"><?= e(t('emergency_lead')) ?></p>
    <a class="btn sos-big" href="tel:112"><?= icon('phone') ?> <?= e(t('call')) ?> 112</a>
  </div>
</section>
<div class="wrap section">
  <div class="filter-box reveal">
    <?= icon('search', 'ic search-ic') ?>
    <input type="search" placeholder="<?= e(t('filter_numbers')) ?>" data-filter=".number-card" aria-label="<?= e(t('filter_numbers')) ?>">
  </div>
<?php foreach ($groups as $g): ?>
  <section class="num-group" data-group>
    <h2><?= e(tr($g, 'title')) ?></h2>
    <ul class="number-grid">
<?php foreach ($g['items'] as $item): ?>
      <li class="number-card reveal<?= !empty($item['verified']) ? ' verified' : '' ?>" data-text="<?= e(mb_strtolower($item['name'] . ' ' . ($item['name_ta'] ?? '') . ' ' . (real_phone($item['phone']) ? $item['phone'] : ''))) ?>">
<?php if (!empty($item['verified'])): ?>
        <a class="num-main" href="tel:<?= e(tel($item['phone'])) ?>"><strong><?= e($item['phone']) ?></strong><span><?= e(tr($item, 'name')) ?></span><span class="call-ic"><?= icon('phone') ?></span></a>
<?php else: ?>
        <div class="num-main"><strong class="muted"><?= e(real_phone($item['phone']) ? $item['phone'] : '…') ?></strong><span><?= e(tr($item, 'name')) ?></span><span class="badge"><?= e(t(real_phone($item['phone']) ? 'to_verify' : 'number_soon')) ?></span></div>
<?php endif; ?>
        <?= number_actions($item) ?>
      </li>
<?php endforeach; ?>
    </ul>
  </section>
<?php endforeach; ?>
  <p class="note"><a href="<?= e(ask_href(t('nav_emergency') . ': ', 'wrong')) ?>" rel="nofollow"><?= e(t('add_listing')) ?></a></p>
</div>
<?php page_end();
