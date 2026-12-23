<?php
page_start(['title' => t('privacy'), 'description' => t('privacy_desc'), 'path' => 'privacy/']);
?>
<div class="wrap section prose narrow">
  <h1><?= e(t('privacy')) ?></h1>
  <p><em>Last updated: 23 December 2026</em></p>
<?php if (lang() === 'ta'): ?>
  <p>இந்தத் தளத்தைப் பயன்படுத்த உங்கள் பெயரோ கணக்கோ தேவையில்லை. நாங்கள் விளம்பரக் கண்காணிப்பைப் பயன்படுத்துவதில்லை.</p>
  <p>எத்தனை பேர் எந்தப் பக்கங்களைப் பார்க்கிறார்கள் என்று அறிய Google Analytics பயன்படுத்துகிறோம். அது உங்கள் உலாவியில் குக்கீகளை வைக்கும், பார்த்த பக்கங்கள், சாதன வகை, தோராயமான இடம் போன்ற விவரங்களை Google-க்கு அனுப்பும். இதை விளம்பரத்துக்குப் பயன்படுத்துவதில்லை. வேண்டாமெனில் உலாவியில் குக்கீகளைத் தடுக்கலாம் அல்லது Google Analytics opt-out add-on பயன்படுத்தலாம்.</p>
  <p>தொடர்புப் படிவத்தை அனுப்பினால், உங்கள் பெயர், தொலைபேசி எண், மின்னஞ்சல், செய்தி ஆகியவை எங்கள் மின்னஞ்சலுக்கு வரும்; தளத்தின் தரவுத்தளத்திலும் சேமிக்கப்படும். ஸ்பேம் தடுக்க உங்கள் IP முகவரியின் மறைக்குறியீடும் சேமிக்கப்படும். உங்களுக்குப் பதில் அளிக்கவும் பதிவைத் திருத்தவும் மட்டுமே இவற்றைப் பயன்படுத்துவோம். வெளியிடவோ விற்கவோ பகிரவோ மாட்டோம்.</p>
  <p>உணவு மண்டலத்தில் நீங்கள் மதிப்பீடு அல்லது கடைப் பரிந்துரை அனுப்பினால், நீங்கள் எழுதியதையும் (பெயர் விருப்பம்) உங்கள் IP முகவரியின் மறைக்குறியீட்டையும் (hash, உண்மையான IP அல்ல) ஸ்பேம் தடுக்க மட்டும் சேமிப்போம். பெயரும் கருத்தும் தளத்தில் வெளியாகும்; தொடர்பு விவரம் வெளியாகாது. மதிப்பீடு அனுப்பிய பிறகு மட்டும், அதே கடையை அன்றே மீண்டும் மதிப்பிடாமல் தடுக்க ஒரு சிறிய குக்கீ (fz_rated, ஒரு நாள்) வைக்கப்படும்; அதில் உங்கள் தனிப்பட்ட விவரம் இல்லை. படிவங்களில் ஸ்பேம் தடுக்க Cloudflare Turnstile சரிபார்ப்பு இருக்கலாம்.</p>
  <p>எங்கள் சர்வர் வழக்கமான தொழில்நுட்பப் பதிவுகளை (IP முகவரி, பார்த்த பக்கம், நேரம்) பாதுகாப்புக்காகக் குறுகிய காலம் வைத்திருக்கலாம்.</p>
  <p>கேள்விகளுக்கு: <a href="<?= e(url('contact/')) ?>"><?= e(t('ct_footer')) ?></a></p>
<?php else: ?>
  <p>You do not need an account or give your name to use this site. We do not use advertising trackers.</p>
  <p>We use Google Analytics to count visits and see which pages are useful. It sets cookies in your browser and sends Google details such as the pages you view, your device type and rough location. We do not use it for advertising. To opt out, block cookies in your browser or use Google's Analytics opt-out browser add-on.</p>
  <p>If you send us the contact form, your name, phone number, email and message are emailed to us and saved in our website database, with a scrambled code made from your IP address to stop spam. We use them only to reply to you or fix the listing. We do not publish, sell or share them.</p>
  <p>If you post a rating or suggest a shop in the Food Zone, we store what you wrote (your name is optional) and a scrambled code made from your IP address (a hash, not the address itself) to stop spam. Your name and review are shown on the site; contact details you give with a suggestion are never shown. Only after you post a rating, a small cookie (fz_rated, kept for one day, no personal details) stops the same browser rating the same shop again that day. The forms may use Cloudflare Turnstile, a privacy-friendly check that you are human.</p>
  <p>Our web server may keep standard technical logs (IP address, page visited, time) for a short period for security.</p>
  <p>Google Maps links open Google's site, which has its own privacy policy.</p>
  <p>Questions: <a href="<?= e(url('contact/')) ?>"><?= e(t('ct_footer')) ?></a></p>
<?php endif; ?>
</div>
<?php page_end();
