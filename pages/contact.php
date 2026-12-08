<?php
$s = site();
page_start(['title' => t('contact_title'), 'description' => t('contact_desc'), 'path' => 'contact/']);
?>
<section class="page-hero">
  <div class="wrap">
    <span class="eyebrow on-dark"><?= icon('chat') ?> <?= e(t('nav_contact')) ?></span>
    <h1><?= e(t('contact_title')) ?></h1>
    <p class="lead"><?= e(t('contact_lead')) ?></p>
  </div>
</section>
<div class="wrap section">
  <ul class="bento contact-bento">
<?php if (whatsapp_ready()): ?>
    <li class="reveal wa-tile">
      <a href="<?= e(whatsapp_link()) ?>" rel="noopener">
        <span class="tile-ic"><?= icon('whatsapp') ?></span>
        <strong>WhatsApp</strong>
        <span><?= e($s['whatsapp']) ?></span>
        <span class="go"><?= e(t('whatsapp_us')) ?> <?= icon('arrow') ?></span>
      </a>
    </li>
<?php endif; ?>
<?php if (real_phone($s['phone'])): ?>
    <li class="reveal">
      <div class="tile-static">
        <span class="tile-ic"><?= icon('phone') ?></span>
        <strong><?= e(t('phone')) ?></strong>
        <span><?= phone_html(['phone' => $s['phone'], 'verified' => $s['phone_verified']]) ?></span>
      </div>
    </li>
<?php endif; ?>
    <li class="reveal">
      <a href="mailto:<?= e($s['email']) ?>">
        <span class="tile-ic"><?= icon('chat') ?></span>
        <strong><?= e(t('email')) ?></strong>
        <span><?= e($s['email']) ?></span>
        <span class="go"><?= icon('arrow') ?></span>
      </a>
    </li>
  </ul>
  <div class="callout reveal"><?= icon('alert') ?> <span><?= e(t('contact_hours')) ?></span></div>
  <p class="lead"><?= e(t('contact_listing')) ?></p>
</div>
<?php page_end();
