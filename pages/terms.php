<?php
page_start(['title' => t('terms'), 'description' => 'Terms of use for Nellai Help Line.', 'path' => 'terms/']);
$email = site()['email'];
?>
<div class="wrap section prose narrow">
  <h1><?= e(t('terms')) ?></h1>
  <p><em>Last updated: 8 December 2026</em></p>
<?php if (lang() === 'ta'): ?>
  <p>இந்தத் தளத்தில் உள்ள தகவல்கள் பொதுப் பயன்பாட்டுக்காகத் தரப்படுகின்றன. எண்களும் நேரங்களும் சரியாக இருக்க முயல்கிறோம், ஆனால் அவை மாறக்கூடும். முக்கியமான பயணம் அல்லது வேலைக்கு முன் நேரடியாகச் சரிபார்க்கவும்.</p>
  <p>அவசரத்தில் எப்போதும் 112, 100, 108 அல்லது 101 அழைக்கவும். இந்தத் தளம் அவசர சேவைகளுக்கு மாற்று அல்ல.</p>
  <p>அருவி, அணை, வனப் பகுதிகளுக்குச் செல்லும்போது காவல்துறை, வனத்துறை விதிகளைப் பின்பற்றவும்.</p>
  <p>தொடர்புக்கு: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
<?php else: ?>
  <p>The information on this site is provided for general use. We try to keep numbers and timings correct, but they can change. Check directly before important travel or work.</p>
  <p>In an emergency always call 112, 100, 108 or 101. This site is not a replacement for emergency services.</p>
  <p>At waterfalls, dams and forest areas, follow police and forest department rules.</p>
  <p>Listings do not mean we endorse a business. Content on this site may not be copied in bulk without permission.</p>
  <p>Contact: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
<?php endif; ?>
</div>
<?php page_end();
