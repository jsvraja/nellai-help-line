<?php
// Site admin at /admin/ (the old /food/admin/ redirects here).
// Messages from the contact form, and moderation: missing-place suggestions for Visit Nellai, Food Zone shop suggestions and reviews.
// Sign in with user "admin" and the admin_password from nellai-config.php.
$cfg = food_config();
$pass = (string) ($cfg['admin_password'] ?? '');
$db = food_db();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
if ($pass === '' || $db === null) {
    http_response_code(503);
    echo 'Admin is not set up yet. See README: Food Zone ratings.';
    exit;
}
$user = (string) ($_SERVER['PHP_AUTH_USER'] ?? '');
$given = (string) ($_SERVER['PHP_AUTH_PW'] ?? '');
// PHP-FPM / CGI hosts pass the header through .htaccess instead.
$hdr = (string) ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
if ($user === '' && stripos($hdr, 'basic ') === 0) {
    [$user, $given] = array_pad(explode(':', (string) base64_decode(substr($hdr, 6)), 2), 2, '');
}
if (!hash_equals('admin', $user) || !hash_equals($pass, $given)) {
    usleep(400000);
    header('WWW-Authenticate: Basic realm="Nellai Help Line admin", charset="UTF-8"');
    http_response_code(401);
    echo 'Sign in required.';
    exit;
}
$token = hash_hmac('sha256', 'food-admin', food_secret() . $pass);
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!hash_equals($token, (string) ($_POST['token'] ?? ''))) {
        http_response_code(400);
        exit('Bad form token. Go back and reload.');
    }
    $id = (int) ($_POST['id'] ?? 0);
    $act = (string) ($_POST['act'] ?? '');
    $map = [
        'msg_done' => ['contact_messages', 'done'],
        'msg_new' => ['contact_messages', 'new'],
        'msg_spam' => ['contact_messages', 'spam'],
        'approve' => ['food_suggestions', 'approved'],
        'reject' => ['food_suggestions', 'rejected'],
        'pending' => ['food_suggestions', 'pending'],
        'hide' => ['food_reviews', 'hidden'],
        'show' => ['food_reviews', 'live'],
        'place_approve' => ['place_suggestions', 'approved'],
        'place_added' => ['place_suggestions', 'added'],
        'place_reject' => ['place_suggestions', 'rejected'],
    ];
    if (isset($map[$act]) && $id > 0) {
        [$table, $status] = $map[$act];
        $db->prepare("UPDATE $table SET status = ? WHERE id = ?")->execute([$status, $id]);
    } elseif (in_array($act, ['hide_sender', 'reject_sender'], true) && $id > 0) {
        // Everything from the same sender (same IP hash): hide all their reviews and reject all their suggestions.
        $table = $act === 'hide_sender' ? 'food_reviews' : 'food_suggestions';
        $st = $db->prepare("SELECT ip_hash FROM $table WHERE id = ?");
        $st->execute([$id]);
        if ($ip = $st->fetchColumn()) {
            $db->prepare("UPDATE food_reviews SET status = 'hidden' WHERE ip_hash = ?")->execute([$ip]);
            $db->prepare("UPDATE food_suggestions SET status = 'rejected' WHERE ip_hash = ?")->execute([$ip]);
            $db->prepare("UPDATE place_suggestions SET status = 'rejected' WHERE ip_hash = ?")->execute([$ip]);
        }
    } elseif ($act === 'place_reject_sender' && $id > 0) {
        $st = $db->prepare('SELECT ip_hash FROM place_suggestions WHERE id = ?');
        $st->execute([$id]);
        if ($ip = $st->fetchColumn()) {
            $db->prepare("UPDATE place_suggestions SET status = 'rejected' WHERE ip_hash = ?")->execute([$ip]);
            $db->prepare("UPDATE food_suggestions SET status = 'rejected' WHERE ip_hash = ?")->execute([$ip]);
            $db->prepare("UPDATE food_reviews SET status = 'hidden' WHERE ip_hash = ?")->execute([$ip]);
        }
    }
    header('Location: ' . url('admin/'), true, 303);
    exit;
}
place_suggest_db();
contact_db();
$messages = $db->query("SELECT * FROM contact_messages ORDER BY (status = 'new') DESC, id DESC LIMIT 100")->fetchAll();
$places = $db->query("SELECT * FROM place_suggestions ORDER BY (status = 'pending') DESC, (status = 'approved') DESC, id DESC LIMIT 100")->fetchAll();
$suggestions = $db->query("SELECT * FROM food_suggestions ORDER BY (status = 'pending') DESC, id DESC LIMIT 100")->fetchAll();
$reviews = $db->query("SELECT * FROM food_reviews ORDER BY (status = 'pending') DESC, id DESC LIMIT 150")->fetchAll();
$pendingReviews = (int) $db->query("SELECT COUNT(*) FROM food_reviews WHERE status = 'pending'")->fetchColumn();
$today = food_since('-1 day');
$st = $db->prepare('SELECT COUNT(*) FROM food_reviews WHERE created_at > ?');
$st->execute([$today]);
$reviewsToday = (int) $st->fetchColumn();
$names = [];
foreach (food_shops() as $s) {
    $names[$s['slug']] = $s['name'];
}
$btn = function (int $id, string $act, string $label) use ($token): string {
    return '<form method="post" class="inline"><input type="hidden" name="token" value="' . e($token) . '"><input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="act" value="' . e($act) . '"><button class="btn small ghost" type="submit">' . e($label) . '</button></form>';
};
page_start(['title' => 'Nellai Help Line admin', 'description' => 'Moderation', 'path' => 'admin/', 'noindex' => true]);
?>
<div class="wrap section admin">
  <h1>Nellai Help Line admin</h1>
  <h2>Messages</h2>
  <p class="note">Sent with the <a href="<?= e(url('contact/')) ?>">contact form</a>. Each one is also emailed to <?= e((string) (site()['contact_to'] ?? '')) ?>. "Email not sent" means it is only here.</p>
  <table class="admin-table">
    <tr><th>When</th><th>About</th><th>Name</th><th>Phone / email</th><th>Message</th><th>Status</th><th></th></tr>
<?php foreach ($messages as $m): ?>
    <tr class="st-<?= e($m['status']) ?>">
      <td><?= e($m['created_at']) ?><br><small><?= e($m['lang']) ?></small></td>
      <td><?= e(CONTACT_TOPICS[$m['topic']] ?? $m['topic']) ?></td>
      <td><strong><?= e($m['name']) ?></strong></td>
      <td><?php if ($m['phone'] !== ''): ?><a href="tel:<?= e(tel($m['phone'])) ?>"><?= e($m['phone']) ?></a><br><?php endif; ?><?php if ($m['email'] !== ''): ?><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><?php endif; ?></td>
      <td><?= nl2br(e($m['message'])) ?></td>
      <td><?= e($m['status']) ?><?php if (!$m['emailed']): ?><br><strong>Email not sent</strong><?php endif; ?></td>
      <td><?= $m['status'] !== 'done' ? $btn((int) $m['id'], 'msg_done', 'Done') : $btn((int) $m['id'], 'msg_new', 'Reopen') ?><?= $m['status'] !== 'spam' ? $btn((int) $m['id'], 'msg_spam', 'Spam') : '' ?></td>
    </tr>
<?php endforeach; ?>
  </table>
  <h2>Missing places (Visit Nellai)</h2>
  <p class="note">Visitors' suggestions from <a href="<?= e(url('visit/suggest/')) ?>">/visit/suggest/</a>. Nothing here is shown on the site. Check the place (visit, call, or ask the sender), then press "Verified". Open "places.json entry", copy it into data/places.json, fill in the missing parts (Tamil text, season, cluster, hours, photos) and press "Added" once it is live.</p>
  <table class="admin-table">
    <tr><th>When</th><th>Place</th><th>Where</th><th>About</th><th>Map / contact</th><th>Status</th><th></th></tr>
<?php foreach ($places as $p): ?>
    <tr class="st-<?= e($p['status']) ?>">
      <td><?= e($p['created_at']) ?><br><small><?= e($p['lang']) ?></small></td>
      <td><strong><?= e($p['name']) ?></strong><br><small><?= e($p['kind']) ?></small></td>
      <td><?= e($p['town']) ?><br><small><?= e($p['district']) ?></small></td>
      <td><?= e($p['about']) ?><?php if ($p['best_time'] !== ''): ?><br><em>Best time:</em> <?= e($p['best_time']) ?><?php endif; ?><?php if ($p['timings'] !== ''): ?><br><em>Timings / fee / reach:</em> <?= e($p['timings']) ?><?php endif; ?>
<?php if (in_array($p['status'], ['pending', 'approved'], true)): ?>
        <details><summary>places.json entry</summary><pre><?= e(place_suggestion_json($p)) ?></pre></details>
<?php endif; ?></td>
      <td><a href="<?= e($p['map_link'] !== '' ? $p['map_link'] : maps_link($p['name'] . ', ' . $p['town'])) ?>" rel="noopener nofollow" target="_blank">Map</a><?php if ($p['contact'] !== ''): ?><br><em><?= e($p['contact']) ?></em><?php endif; ?></td>
      <td><?= e($p['status']) ?></td>
      <td><?= $p['status'] === 'pending' ? $btn((int) $p['id'], 'place_approve', 'Verified') : '' ?><?= $p['status'] !== 'added' ? $btn((int) $p['id'], 'place_added', 'Added') : '' ?><?= $p['status'] !== 'rejected' ? $btn((int) $p['id'], 'place_reject', 'Reject') : '' ?><?= $btn((int) $p['id'], 'place_reject_sender', 'Block all from sender') ?></td>
    </tr>
<?php endforeach; ?>
  </table>
  <h2>Food Zone shop suggestions</h2>
  <p class="note">Approved suggestions appear on the Food Zone page under "Suggested by visitors", marked as not yet checked. To make one a full listing, add it to data/food.json.</p>
  <table class="admin-table">
    <tr><th>When</th><th>Shop</th><th>Area</th><th>Famous for</th><th>Map / note / contact</th><th>Status</th><th></th></tr>
<?php foreach ($suggestions as $s): ?>
    <tr class="st-<?= e($s['status']) ?>">
      <td><?= e($s['created_at']) ?></td>
      <td><strong><?= e($s['name']) ?></strong></td>
      <td><?= e($s['area']) ?></td>
      <td><?= e($s['dish']) ?></td>
      <td><?php if ($s['map_link'] !== ''): ?><a href="<?= e($s['map_link']) ?>" rel="noopener nofollow" target="_blank">Map</a><br><?php endif; ?><?= e($s['note']) ?><?php if ($s['contact'] !== ''): ?><br><em><?= e($s['contact']) ?></em><?php endif; ?></td>
      <td><?= e($s['status']) ?></td>
      <td><?= $s['status'] !== 'approved' ? $btn((int) $s['id'], 'approve', 'Approve') : '' ?><?= $s['status'] !== 'rejected' ? $btn((int) $s['id'], 'reject', 'Reject') : '' ?><?= $btn((int) $s['id'], 'reject_sender', 'Block all from sender') ?></td>
    </tr>
<?php endforeach; ?>
  </table>
  <h2>Reviews</h2>
  <p class="note"><?= $pendingReviews ?> waiting for approval · <?= $reviewsToday ?> posted in the last 24 hours. Reviews with text wait here until you approve them (config: moderate_reviews). "Hide all from sender" hides every review and rejects every suggestion from the same connection.</p>
  <table class="admin-table">
    <tr><th>When</th><th>Shop</th><th>Stars</th><th>Name</th><th>Review</th><th>Sender</th><th>Status</th><th></th></tr>
<?php foreach ($reviews as $r): ?>
    <tr class="st-<?= e($r['status']) ?>">
      <td><?= e($r['created_at']) ?></td>
      <td><?= e($names[$r['shop']] ?? $r['shop']) ?></td>
      <td><?= (int) $r['rating'] ?></td>
      <td><?= e($r['name']) ?></td>
      <td><?= e($r['comment']) ?></td>
      <td><code><?= e(substr($r['ip_hash'], 0, 6)) ?></code></td>
      <td><?= e($r['status']) ?></td>
      <td><?= $r['status'] !== 'live' ? $btn((int) $r['id'], 'show', $r['status'] === 'pending' ? 'Approve' : 'Show') : '' ?><?= $r['status'] !== 'hidden' ? $btn((int) $r['id'], 'hide', 'Hide') : '' ?><?= $btn((int) $r['id'], 'hide_sender', 'Hide all from sender') ?></td>
    </tr>
<?php endforeach; ?>
  </table>
</div>
<?php page_end();
