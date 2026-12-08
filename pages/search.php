<?php
$q = trim((string) ($_GET['q'] ?? ''));
$q = mb_substr($q, 0, 80);
$results = [];
if ($q !== '') {
    $needle = mb_strtolower($q);
    $match = function (array $item, array $fields) use ($needle): bool {
        foreach ($fields as $f) {
            foreach ([$f, $f . '_ta'] as $key) {
                if (isset($item[$key]) && str_contains(mb_strtolower((string) $item[$key]), $needle)) {
                    return true;
                }
            }
        }
        return false;
    };
    foreach (load_json('emergency')['groups'] as $g) {
        foreach ($g['items'] as $item) {
            if ($match($item, ['name']) || str_contains($item['phone'], $q)) {
                $results[] = ['title' => tr($item, 'name'), 'text' => $item['phone'], 'href' => url('emergency/')];
            }
        }
    }
    foreach (load_json('directory')['categories'] as $c) {
        foreach ($c['items'] as $item) {
            if ($match($item, ['name', 'area', 'note']) || $match($c, ['name'])) {
                $results[] = ['title' => tr($item, 'name'), 'text' => tr($c, 'name') . ' · ' . tr($item, 'area'), 'href' => url('directory/' . $c['slug'] . '/')];
            }
        }
    }
    foreach (load_json('places')['places'] as $pl) {
        if ($match($pl, ['name', 'summary', 'nearest_town']) || str_contains(mb_strtolower(t('kind_' . $pl['kind'])), $needle)) {
            $results[] = ['title' => tr($pl, 'name'), 'text' => tr($pl, 'summary'), 'href' => url('visit/' . $pl['slug'] . '/')];
        }
    }
}
page_start(['title' => t('search_title'), 'description' => t('search_desc'), 'path' => 'search/', 'noindex' => true]);
?>
<div class="wrap section narrow">
  <h1><?= e(t('search_title')) ?></h1>
  <form class="search" action="<?= e(url('search/')) ?>" method="get" role="search">
    <label class="sr-only" for="q"><?= e(t('search_title')) ?></label>
    <?= icon('search', 'ic search-ic') ?>
    <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="<?= e(t('search_placeholder')) ?>">
    <button type="submit"><?= e(t('search_button')) ?></button>
  </form>
<?php if ($q === ''): ?>
  <p><?= e(t('search_type')) ?></p>
<?php elseif (!$results): ?>
  <p><?= e(t('search_none')) ?></p>
  <p><a class="button" href="<?= e(whatsapp_link($q)) ?>" rel="noopener"><?= e(t('whatsapp_us')) ?></a></p>
<?php else: ?>
  <h2><?= e(t('search_results_for')) ?> “<?= e($q) ?>”</h2>
  <ul class="results">
<?php foreach ($results as $r): ?>
    <li><a href="<?= e($r['href']) ?>"><strong><?= e($r['title']) ?></strong></a><br><span><?= e($r['text']) ?></span></li>
<?php endforeach; ?>
  </ul>
<?php endif; ?>
</div>
<?php page_end();
