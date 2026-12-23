<?php
$error = null;
$f = ['place_name' => '', 'district' => '', 'town' => '', 'kind' => '', 'about' => '', 'best_time' => '', 'timings' => '', 'map_link' => '', 'contact' => ''];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $error = place_save_suggestion($_POST);
    if ($error === null) {
        header('Location: ' . url('visit/suggest/') . '?thanks=1', true, 303);
        exit;
    }
    foreach ($f as $k => $_) {
        $f[$k] = (string) ($_POST[$k] ?? '');
    }
}
$thanks = isset($_GET['thanks']);
$on = place_suggest_db() !== null;
page_start([
    'title' => t('ps_title'),
    'description' => t('ps_lead'),
    'path' => 'visit/suggest/',
    'noindex' => true,
]);
?>
<section class="page-hero t-water">
  <div class="wrap">
    <p class="crumbs"><a href="<?= e(url('visit/')) ?>"><?= e(t('nav_visit')) ?></a></p>
    <h1><?= e(t('ps_title')) ?></h1>
    <p class="lead"><?= e(t('ps_lead')) ?></p>
  </div>
</section>
<div class="wrap section narrow">
<?php if ($thanks): ?>
  <p class="flash ok" role="status"><?= icon('check') ?> <?= e(t('ps_thanks')) ?></p>
  <p><?= e(t('ps_photo_note')) ?></p>
  <p><?= ask_button(t('ps_title') . ': ', 'other') ?> <a class="btn ghost" href="<?= e(url('visit/')) ?>">← <?= e(t('back_to_visit')) ?></a></p>
<?php elseif (!$on): ?>
  <p><?= e(t('ps_off')) ?></p>
  <p><?= ask_button(t('ps_title') . ': ', 'other') ?></p>
<?php else: ?>
  <form class="rate-form suggest-form" method="post" action="<?= e(url('visit/suggest/')) ?>">
<?php if ($error): ?>
    <p class="flash err" role="alert"><?= e(t($error)) ?></p>
<?php endif; ?>
    <label class="field"><span><?= e(t('ps_name')) ?> *</span>
      <input type="text" name="place_name" required maxlength="100" value="<?= e($f['place_name']) ?>" placeholder="<?= e(t('ps_name_ph')) ?>"></label>
    <label class="field"><span><?= e(t('ps_district')) ?></span>
      <select name="district">
<?php foreach (PLACE_SUGGEST_DISTRICTS as $d): ?>
        <option value="<?= e($d) ?>"<?= $f['district'] === $d ? ' selected' : '' ?>><?= e($d === 'other' ? t('ps_district_other') : t('district_' . $d)) ?></option>
<?php endforeach; ?>
      </select></label>
    <label class="field"><span><?= e(t('ps_town')) ?> *</span>
      <input type="text" name="town" required maxlength="100" value="<?= e($f['town']) ?>" placeholder="<?= e(t('ps_town_ph')) ?>"></label>
    <label class="field"><span><?= e(t('ps_kind')) ?></span>
      <select name="kind">
<?php foreach (PLACE_SUGGEST_KINDS as $k): ?>
        <option value="<?= e($k) ?>"<?= $f['kind'] === $k ? ' selected' : '' ?>><?= e($k === 'other' ? t('ps_kind_other') : t('kind_' . $k)) ?></option>
<?php endforeach; ?>
      </select></label>
    <label class="field"><span><?= e(t('ps_about')) ?> *</span>
      <textarea name="about" required minlength="10" maxlength="1000" rows="4" placeholder="<?= e(t('ps_about_ph')) ?>"><?= e($f['about']) ?></textarea></label>
    <label class="field"><span><?= e(t('ps_best_time')) ?></span>
      <input type="text" name="best_time" maxlength="150" value="<?= e($f['best_time']) ?>" placeholder="<?= e(t('ps_best_time_ph')) ?>"></label>
    <label class="field"><span><?= e(t('ps_timings')) ?></span>
      <textarea name="timings" maxlength="500" rows="2"><?= e($f['timings']) ?></textarea></label>
    <label class="field"><span><?= e(t('ps_map')) ?></span>
      <input type="url" name="map_link" maxlength="300" value="<?= e($f['map_link']) ?>" placeholder="https://maps.app.goo.gl/…"></label>
    <label class="field"><span><?= e(t('ps_contact')) ?></span>
      <input type="text" name="contact" maxlength="100" value="<?= e($f['contact']) ?>"></label>
    <?= food_form_guard('place-suggest') ?>
    <button class="btn" type="submit"><?= icon('plus') ?> <?= e(t('food_s_send')) ?></button>
    <p class="note"><?= e(t('ps_photo_note')) ?></p>
    <p class="note"><?= e(t('food_s_rules')) ?></p>
  </form>
<?php endif; ?>
</div>
<?php page_end();
