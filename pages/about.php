<?php
page_start(['title' => t('about_title'), 'description' => t('about_desc'), 'path' => 'about/']);
?>
<div class="wrap section prose narrow">
  <h1><?= e(t('about_title')) ?></h1>
<?php if (lang() === 'ta'): ?>
  <p>நெல்லை ஹெல்ப் லைன் திருநெல்வேலி, தென்காசி மாவட்ட மக்களுக்கும் இங்கு வருபவர்களுக்குமான உதவித் தளம். அவசர எண், அரசு அலுவலகம், மருத்துவமனை, பேருந்து, சுற்றுலா இடம் என எந்தத் தேவைக்கும் முதலில் பார்க்கும் இடமாக இருப்பதே எங்கள் நோக்கம்.</p>
  <h2>பதிவுகள் எப்படிச் சரிபார்க்கப்படுகின்றன</h2>
  <p>அழைக்கத் தொடக்கூடிய எண்கள் அதிகாரப்பூர்வ ஆதாரங்களிலிருந்து சரிபார்க்கப்பட்டவை. "சரிபார்க்கப்படுகிறது" எனக் குறிக்கப்பட்டவை இன்னும் சரிபார்க்கப்பட்டு வருகின்றன. தவறான எண்ணைக் கண்டால் <a href="<?= e(ask_href('', 'wrong')) ?>">இந்தப் படிவத்தில் தெரிவியுங்கள்</a>.</p>
  <h2>விளம்பரம் மற்றும் பட்டியல்</h2>
  <p>அவசர மற்றும் அரசு எண்கள் எப்போதும் இலவசம். தொழில், சேவைப் பட்டியல்கள் பற்றி அறிய எங்களைத் தொடர்புகொள்ளுங்கள்.</p>
<?php else: ?>
  <p>Nellai Help Line is a help site for people who live in or visit Tirunelveli and Tenkasi districts. Our aim is simple: whatever you need in Nellai (an emergency number, a government office, a hospital, a bus, a place to visit), this is the first place you check.</p>
  <h2>How listings are checked</h2>
  <p>Numbers you can tap to call have been checked against official sources. Numbers marked "to be verified" are still being checked. If you spot a wrong number, <a href="<?= e(ask_href('', 'wrong')) ?>">tell us with this form</a> and we will fix it.</p>
  <h2>Listings and advertising</h2>
  <p>Emergency and government numbers will always be free. Contact us about listing a business or service.</p>
<?php endif; ?>
  <p><a class="button" href="<?= e(url('contact/')) ?>"><?= e(t('nav_contact')) ?></a></p>
</div>
<?php page_end();
