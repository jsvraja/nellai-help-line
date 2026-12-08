<?php
$groups = load_json('emergency')['groups'];
page_start(['title' => t('emergency_title'), 'description' => t('emergency_desc'), 'path' => 'emergency/']);
?>
<div class="wrap section">
  <h1><?= e(t('emergency_title')) ?></h1>
  <p class="lead"><?= e(t('emergency_lead')) ?></p>
<?php foreach ($groups as $g): ?>
  <h2><?= e(tr($g, 'title')) ?></h2>
  <ul class="numbers">
<?php foreach ($g['items'] as $item): ?>
    <li><span><?= e(tr($item, 'name')) ?></span><?= phone_html($item) ?></li>
<?php endforeach; ?>
  </ul>
<?php endforeach; ?>
  <p class="note"><a href="<?= e(whatsapp_link()) ?>" rel="noopener"><?= e(t('add_listing')) ?></a></p>
</div>
<?php page_end();
