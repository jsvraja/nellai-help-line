<?php
page_start(['title' => t('privacy'), 'description' => 'How Nellai Help Line handles your information.', 'path' => 'privacy/']);
$email = site()['email'];
?>
<div class="wrap section prose narrow">
  <h1><?= e(t('privacy')) ?></h1>
  <p><em>Last updated: 8 December 2026</em></p>
<?php if (lang() === 'ta'): ?>
  <p>இந்தத் தளத்தைப் பயன்படுத்த உங்கள் பெயரோ கணக்கோ தேவையில்லை. நாங்கள் குக்கீகள் அல்லது விளம்பரக் கண்காணிப்பைப் பயன்படுத்துவதில்லை.</p>
  <p>நீங்கள் வாட்ஸ்அப், தொலைபேசி அல்லது மின்னஞ்சலில் தொடர்புகொண்டால், உங்கள் எண்ணையும் செய்தியையும் உங்களுக்குப் பதில் அளிக்க மட்டுமே பயன்படுத்துவோம். அவற்றை விற்கவோ பகிரவோ மாட்டோம்.</p>
  <p>எங்கள் சர்வர் வழக்கமான தொழில்நுட்பப் பதிவுகளை (IP முகவரி, பார்த்த பக்கம், நேரம்) பாதுகாப்புக்காகக் குறுகிய காலம் வைத்திருக்கலாம்.</p>
  <p>கேள்விகளுக்கு: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
<?php else: ?>
  <p>You do not need an account or give your name to use this site. We do not use cookies or advertising trackers.</p>
  <p>If you contact us by WhatsApp, phone or email, we use your number and message only to reply to you. We do not sell or share them.</p>
  <p>Our web server may keep standard technical logs (IP address, page visited, time) for a short period for security.</p>
  <p>Google Maps links open Google's site, which has its own privacy policy.</p>
  <p>Questions: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
<?php endif; ?>
</div>
<?php page_end();
