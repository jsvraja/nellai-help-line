<?php
$error = null;
$f = [
    'topic' => contact_field($_GET, 'topic'),
    'name' => '',
    'phone' => '',
    'email' => '',
    'message' => food_clean(contact_field($_GET, 'msg'), 1500),
];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $error = contact_send($_POST);
    if ($error === null) {
        header('Location: ' . url('contact/') . '?thanks=1', true, 303);
        exit;
    }
    foreach ($f as $k => $_) {
        $f[$k] = contact_field($_POST, $k);
    }
}
$thanks = isset($_GET['thanks']);
$on = contact_db() !== null;
page_start(['title' => t('contact_title'), 'description' => t('contact_desc'), 'path' => 'contact/']);
?>
<section class="page-hero">
  <div class="wrap">
    <span class="eyebrow on-dark"><?= icon('chat') ?> <?= e(t('nav_contact')) ?></span>
    <h1><?= e(t('contact_title')) ?></h1>
    <p class="lead"><?= e(t('contact_lead')) ?></p>
  </div>
</section>
<div class="wrap section narrow">
  <div class="callout"><?= icon('alert') ?> <span><?= e(t('contact_hours')) ?></span></div>
<?php if ($thanks): ?>
  <p class="flash ok" role="status"><?= icon('check') ?> <?= e(t('ct_thanks')) ?></p>
  <p><a class="btn ghost" href="<?= e(url('contact/')) ?>"><?= e(t('ct_again')) ?></a></p>
<?php elseif (!$on): ?>
  <p><?= e(t('ct_err_off')) ?></p>
<?php else: ?>
  <form class="rate-form suggest-form" method="post" action="<?= e(url('contact/')) ?>" data-contact>
<?php if ($error): ?>
    <p class="flash err" role="alert"><?= e(t($error)) ?></p>
<?php endif; ?>
    <label class="field"><span><?= e(t('ct_topic')) ?></span>
      <select name="topic">
<?php foreach (CONTACT_TOPICS as $k => $_): ?>
        <option value="<?= e($k) ?>" data-need="<?= e(contact_required($k)) ?>"<?= $f['topic'] === $k ? ' selected' : '' ?>><?= e(t('ct_topic_' . $k)) ?></option>
<?php endforeach; ?>
      </select></label>
    <label class="field"><span><?= e(t('ct_name')) ?> *</span>
      <input type="text" name="name" required minlength="2" maxlength="60" autocomplete="name" value="<?= e($f['name']) ?>"></label>
    <label class="field"><span><?= e(t('phone')) ?> <b data-star="phone" hidden>*</b></span>
      <input type="tel" name="phone" maxlength="25" autocomplete="tel" value="<?= e($f['phone']) ?>"></label>
    <label class="field"><span><?= e(t('email')) ?> <b data-star="email" hidden>*</b></span>
      <input type="email" name="email" maxlength="190" autocomplete="email" value="<?= e($f['email']) ?>"></label>
    <p class="note"><?= e(t('ct_reply_note')) ?></p>
    <label class="field"><span><?= e(t('ct_message')) ?> *</span>
      <textarea name="message" required minlength="5" maxlength="1500" rows="6" placeholder="<?= e(t('ct_message_ph')) ?>"><?= e($f['message']) ?></textarea></label>
    <?= food_form_guard('contact') ?>
    <button class="btn" type="submit"><?= icon('chat') ?> <?= e(t('ct_send')) ?></button>
    <p class="note"><?= e(t('ct_privacy')) ?></p>
  </form>
  <p class="note"><?= e(t('contact_listing')) ?></p>
<?php endif; ?>
</div>
<?php page_end();
