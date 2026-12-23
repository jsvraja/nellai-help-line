<?php
// Contact form (/contact/). Each message is saved in the database (shown in /admin/) and emailed to
// "contact_to" in data/site.json. Uses the same database, config and spam checks as the Food Zone (inc/food.php).
declare(strict_types=1);

/** Topic key => label used in the email and in /admin/. Visitors see t('ct_topic_<key>'). */
const CONTACT_TOPICS = [
    'question' => 'Question',
    'wrong' => 'Wrong or missing number',
    'trip' => 'Trip, taxi or stay help',
    'listing' => 'List my business',
    'other' => 'Other',
];

/** The contact detail a topic must have: 'phone' for trip and taxi help (we call back), 'email' for the rest. */
function contact_required(string $topic): string
{
    return $topic === 'trip' ? 'phone' : 'email';
}

/** Link to the contact form, with the topic chosen and the message started for the visitor. */
function ask_href(string $text = '', string $topic = 'question'): string
{
    $q = array_filter(['topic' => $topic === 'question' ? '' : $topic, 'msg' => $text], fn($v) => $v !== '');
    return url('contact/') . ($q ? '?' . http_build_query($q, '', '&', PHP_QUERY_RFC3986) : '');
}

/** "Ask us" button that opens the contact form. */
function ask_button(string $text = '', string $topic = 'question', string $class = 'btn'): string
{
    return '<a class="' . e($class) . '" href="' . e(ask_href($text, $topic)) . '" rel="nofollow">' . icon('chat') . ' ' . e(t('nav_contact')) . '</a>';
}

/** Create the table on first use. */
function contact_db(): ?PDO
{
    static $ready = false;
    $db = food_db();
    if ($db === null || $ready) {
        return $db;
    }
    $mysql = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $id = $mysql ? 'INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    try {
        $db->exec("CREATE TABLE IF NOT EXISTS contact_messages (
            id $id,
            topic VARCHAR(20) NOT NULL DEFAULT 'other',
            name VARCHAR(80) NOT NULL,
            phone VARCHAR(30) NOT NULL DEFAULT '',
            email VARCHAR(190) NOT NULL DEFAULT '',
            message VARCHAR(2000) NOT NULL,
            lang VARCHAR(2) NOT NULL DEFAULT 'en',
            ip_hash CHAR(64) NOT NULL,
            emailed SMALLINT NOT NULL DEFAULT 0,
            status VARCHAR(10) NOT NULL DEFAULT 'new',
            created_at DATETIME NOT NULL
        )$tail");
    } catch (Throwable $e) {
        error_log('Contact messages table: ' . $e->getMessage());
        return null;
    }
    $ready = true;
    return $db;
}

/** A single form value as text ('' when it is missing or sent as an array). */
function contact_field(array $src, string $key): string
{
    return is_string($src[$key] ?? null) ? $src[$key] : '';
}

/**
 * Save a message and email it. Returns null on success or an error string key.
 * If only the email fails, the message is still safe in /admin/, marked "email not sent".
 * Limits: 10 a day per connection (mobile networks share addresses), 200 a day in all.
 */
function contact_send(array $post): ?string
{
    $db = contact_db();
    if ($db === null) {
        return 'ct_err_off';
    }
    if ($err = food_guard_error($post, 'contact')) {
        return $err;
    }
    $topic = contact_field($post, 'topic');
    if (!isset(CONTACT_TOPICS[$topic])) {
        $topic = 'other';
    }
    // One line only: the name goes into the email subject.
    $name = food_clean((string) preg_replace('/\s+/u', ' ', contact_field($post, 'name')), 60);
    $phone = food_clean(contact_field($post, 'phone'), 25);
    $email = food_clean(contact_field($post, 'email'), 190);
    $message = food_clean(str_replace("\r\n", "\n", contact_field($post, 'message')), 1500);
    if (mb_strlen($name) < 2 || mb_strlen($message) < 5) {
        return 'ct_err_required';
    }
    // 10 to 13 digits (a mobile, or a landline with its STD code), and not one digit repeated.
    $digits = (string) preg_replace('/\D/', '', $phone);
    if ($phone !== '' && (!preg_match('/^\+?[0-9 ()-]+$/', $phone) || !preg_match('/^(?!(\d)\1+$)\d{10,13}$/', $digits))) {
        return 'ct_err_phone';
    }
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'ct_err_email';
    }
    $need = contact_required($topic);
    if (($need === 'phone' ? $phone : $email) === '') {
        return 'ct_err_need_' . $need;
    }
    if (preg_match_all('~https?://|www\.~i', $name . ' ' . $message) > 2) {
        return 'ct_err_links';
    }
    $ip = food_ip_hash();
    if (food_count($db, 'contact_messages', 'ip_hash = ? AND created_at > ?', [$ip, food_since('-1 day')]) >= food_limit('max_messages_per_ip_day', 10)) {
        return 'food_err_many';
    }
    if (food_count($db, 'contact_messages', 'created_at > ?', [food_since('-1 day')]) >= food_limit('max_messages_per_day', 200)) {
        error_log('Contact form: daily limit reached, possible spam run');
        return 'food_err_busy';
    }
    $m = [
        'topic' => $topic, 'name' => $name, 'phone' => $phone, 'email' => $email, 'message' => $message,
        'lang' => lang(), 'ip_hash' => $ip, 'created_at' => food_now_sql(),
    ];
    $db->prepare('INSERT INTO contact_messages (topic, name, phone, email, message, lang, ip_hash, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute(array_values($m));
    $id = (int) $db->lastInsertId();
    if (contact_mail($m)) {
        $db->prepare('UPDATE contact_messages SET emailed = 1 WHERE id = ?')->execute([$id]);
    } else {
        error_log("Contact form: message $id was saved but could not be emailed");
    }
    return null;
}

/** Email one message to the site owner. Reply goes to the visitor when they gave an email address. */
function contact_mail(array $m): bool
{
    $to = (string) (site()['contact_to'] ?? '');
    // Sent from the site's own domain: mail that claims to be from the visitor would be treated as spam.
    $from = (string) site()['email'];
    if ($to === '' || !function_exists('mail')) {
        return false;
    }
    $topic = CONTACT_TOPICS[$m['topic']];
    $body = "New message from nellaihelpline.com\n\n"
        . "About: $topic\n"
        . "Name: {$m['name']}\n"
        . 'Phone: ' . ($m['phone'] !== '' ? $m['phone'] : '-') . "\n"
        . 'Email: ' . ($m['email'] !== '' ? $m['email'] : '-') . "\n"
        . "Time: {$m['created_at']} (India)\n\n"
        . "Message:\n{$m['message']}\n\n"
        . "--\nAll messages: " . abs_url('/admin/') . "\n";
    $headers = [
        'From' => "Nellai Help Line <$from>",
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ];
    if ($m['email'] !== '') {
        $headers['Reply-To'] = $m['email'];
    }
    $subject = mb_encode_mimeheader("Nellai Help Line: $topic - {$m['name']}", 'UTF-8', 'B');
    return mail($to, $subject, chunk_split(base64_encode($body)), $headers, '-f' . $from);
}
