<?php
$places = load_json('places')['places'];
page_start(['title' => t('visit_title'), 'description' => t('visit_desc'), 'path' => 'visit/']);
?>
<div class="wrap section">
  <h1><?= e(t('visit_title')) ?></h1>
  <p class="lead"><?= e(t('visit_lead')) ?></p>
<?php foreach (['tirunelveli', 'tenkasi'] as $district): ?>
  <h2 id="<?= e($district) ?>"><?= e(t('district_' . $district)) ?></h2>
  <ul class="places">
<?php foreach ($places as $pl) { if ($pl['district'] === $district) { place_card($pl); } } ?>
  </ul>
<?php endforeach; ?>
  <p class="note"><a href="<?= e(whatsapp_link()) ?>" rel="noopener"><?= e(t('plan_help')) ?></a></p>
</div>
<?php page_end();
