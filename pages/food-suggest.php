<?php
$error = null;
$f = ['shop_name' => '', 'area' => '', 'dish' => '', 'map_link' => '', 'note' => '', 'contact' => ''];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $error = food_save_suggestion($_POST);
    if ($error === null) {
        header('Location: ' . url('food/suggest/') . '?thanks=1', true, 303);
        exit;
    }
    foreach ($f as $k => $_) {
        $f[$k] = (string) ($_POST[$k] ?? '');
    }
}
$thanks = isset($_GET['thanks']);
$on = food_db() !== null;
page_start([
    'title' => t('food_suggest_title'),
    'description' => t('food_suggest_lead'),
    'path' => 'food/suggest/',
    'noindex' => true,
]);
?>
<section class="page-hero t-sweet">
  <div class="wrap">
    <p class="crumbs"><a href="<?= e(url('food/')) ?>"><?= e(t('nav_food')) ?></a></p>
    <h1><?= e(t('food_suggest_title')) ?></h1>
    <p class="lead"><?= e(t('food_suggest_lead')) ?></p>
  </div>
</section>
<div class="wrap section narrow">
<?php if ($thanks): ?>
  <p class="flash ok" role="status"><?= icon('check') ?> <?= e(t('food_thanks_suggest')) ?></p>
  <p><a class="btn ghost" href="<?= e(url('food/')) ?>">← <?= e(t('food_back')) ?></a></p>
<?php elseif (!$on): ?>
  <p><?= e(t('food_suggest_off')) ?></p>
  <p><?= ask_button(t('food_suggest_title') . ': ', 'other') ?></p>
<?php else: ?>
  <form class="rate-form suggest-form" method="post" action="<?= e(url('food/suggest/')) ?>">
<?php if ($error): ?>
    <p class="flash err" role="alert"><?= e(t($error)) ?></p>
<?php endif; ?>
    <label class="field"><span><?= e(t('food_s_name')) ?> *</span>
      <input type="text" name="shop_name" required maxlength="100" value="<?= e($f['shop_name']) ?>"></label>
    <label class="field"><span><?= e(t('food_s_area')) ?> *</span>
      <input type="text" name="area" required maxlength="100" value="<?= e($f['area']) ?>" placeholder="<?= e(t('food_s_area_ph')) ?>"></label>
    <label class="field"><span><?= e(t('food_s_dish')) ?></span>
      <input type="text" name="dish" maxlength="150" value="<?= e($f['dish']) ?>" placeholder="<?= e(t('food_s_dish_ph')) ?>"></label>
    <label class="field"><span><?= e(t('food_s_map')) ?></span>
      <input type="url" name="map_link" maxlength="300" value="<?= e($f['map_link']) ?>" placeholder="https://maps.app.goo.gl/…"></label>
    <label class="field"><span><?= e(t('food_s_note')) ?></span>
      <textarea name="note" maxlength="500" rows="3"><?= e($f['note']) ?></textarea></label>
    <label class="field"><span><?= e(t('food_s_contact')) ?></span>
      <input type="text" name="contact" maxlength="100" value="<?= e($f['contact']) ?>"></label>
    <?= food_form_guard('suggest') ?>
    <button class="btn" type="submit"><?= icon('plus') ?> <?= e(t('food_s_send')) ?></button>
    <p class="note"><?= e(t('food_s_rules')) ?></p>
  </form>
<?php endif; ?>
</div>
<?php page_end();
