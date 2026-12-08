<?php
$categories = load_json('directory')['categories'];
page_start(['title' => t('directory_title'), 'description' => t('directory_desc'), 'path' => 'directory/']);
?>
<div class="wrap section">
  <h1><?= e(t('directory_title')) ?></h1>
  <p class="lead"><?= e(t('directory_lead')) ?></p>
  <ul class="tiles">
<?php foreach ($categories as $c): ?>
    <li><a href="<?= e(url('directory/' . $c['slug'] . '/')) ?>"><strong><?= e(tr($c, 'name')) ?></strong><span><?= e(tr($c, 'intro')) ?></span></a></li>
<?php endforeach; ?>
    <li><a href="<?= e(url('emergency/')) ?>"><strong><?= e(t('emergency_title')) ?></strong><span><?= e(t('emergency_lead')) ?></span></a></li>
  </ul>
</div>
<?php page_end();
