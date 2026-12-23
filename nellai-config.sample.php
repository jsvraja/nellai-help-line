<?php
// Food Zone ratings settings. Copy this file to
//   domains/nellaihelpline.com/nellai-config.php
// (one folder ABOVE public_html, so Git deploys never touch it), then fill in the values.
return [
    // From DirectAdmin > MySQL Management. Usually the database and user names start with your DirectAdmin username.
    'db_dsn' => 'mysql:host=localhost;dbname=USERNAME_food;charset=utf8mb4',
    'db_user' => 'USERNAME_food',
    'db_pass' => 'DATABASE-PASSWORD',
    // Any long random text. Used to sign forms and scramble IP addresses.
    'secret' => 'CHANGE-ME-to-a-long-random-string',
    // Password for https://nellaihelpline.com/admin/ (user name: admin).
    'admin_password' => 'CHANGE-ME',

    // Reviews: 'text' = star-only ratings go live at once, written reviews wait for your approval in /admin/ (default).
    // 'all' = everything waits for approval. 'none' = everything goes live at once.
    'moderate_reviews' => 'text',

    // Optional free captcha (Cloudflare Turnstile). Leave empty to turn off.
    // Get keys at dash.cloudflare.com → Turnstile → Add widget (domain: nellaihelpline.com).
    'turnstile_site_key' => '',
    'turnstile_secret' => '',

    // Spam limits (these are the defaults; change only if needed).
    // 'max_reviews_per_ip_hour' => 5,
    // 'max_reviews_per_ip_day' => 15,
    // 'max_reviews_per_shop_hour' => 20,
    // 'max_reviews_per_day' => 300,
    // 'max_reviews_total' => 50000,
    // 'max_suggestions_per_ip_day' => 3,
    // 'max_suggestions_per_day' => 50,
    // 'max_pending_suggestions' => 100,
    // 'max_messages_per_ip_day' => 10,
    // 'max_messages_per_day' => 200,
];
