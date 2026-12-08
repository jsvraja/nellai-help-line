<?php
$s = site();
page_start(['title' => t('contact_title'), 'description' => t('contact_desc'), 'path' => 'contact/']);
?>
<div class="wrap section">
  <h1><?= e(t('contact_title')) ?></h1>
  <p class="lead"><?= e(t('contact_lead')) ?></p>
  <ul class="numbers">
    <li><span>WhatsApp</span><a href="<?= e(whatsapp_link()) ?>" rel="noopener"><?= e($s['whatsapp']) ?></a></li>
    <li><span><?= e(t('phone')) ?></span><?= phone_html(['phone' => $s['phone'], 'verified' => $s['phone_verified']]) ?></li>
    <li><span><?= e(t('email')) ?></span><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></li>
  </ul>
  <p class="note"><?= e(t('contact_hours')) ?></p>
  <p><?= e(t('contact_listing')) ?></p>
</div>
<?php page_end();
