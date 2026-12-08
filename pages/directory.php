<?php
$categories = load_json('directory')['categories'];
page_start(['title' => t('directory_title'), 'description' => t('directory_desc'), 'path' => 'directory/']);
?>
<section class="page-hero">
  <div class="wrap">
    <span class="eyebrow on-dark"><?= icon('hospitals') ?> <?= e(t('nav_directory')) ?></span>
    <h1><?= e(t('directory_title')) ?></h1>
    <p class="lead"><?= e(t('directory_lead')) ?></p>
    <form class="search" action="<?= e(url('search/')) ?>" method="get" role="search">
      <label class="sr-only" for="q"><?= e(t('search_title')) ?></label>
      <?= icon('search', 'ic search-ic') ?>
      <input id="q" name="q" type="search" placeholder="<?= e(t('search_placeholder')) ?>">
      <button type="submit"><?= e(t('search_button')) ?></button>
    </form>
  </div>
</section>
<div class="wrap section">
  <ul class="bento">
    <li class="bento-sos reveal">
      <a href="<?= e(url('emergency/')) ?>">
        <span class="tile-ic"><?= icon('alert') ?></span>
        <strong><?= e(t('emergency_title')) ?></strong>
        <span><?= e(t('emergency_lead')) ?></span>
        <span class="go"><?= icon('arrow') ?></span>
      </a>
    </li>
<?php foreach ($categories as $c): ?>
    <li class="reveal">
      <a href="<?= e(url('directory/' . $c['slug'] . '/')) ?>">
        <span class="tile-ic"><?= icon($c['slug']) ?></span>
        <strong><?= e(tr($c, 'name')) ?></strong>
        <span><?= e(tr($c, 'intro')) ?></span>
        <span class="go"><?= count($c['items']) ?> <?= e(t('listings')) ?> <?= icon('arrow') ?></span>
      </a>
    </li>
<?php endforeach; ?>
  </ul>
</div>
<?php page_end();
