<?php
page_start(['title' => t('notfound_title'), 'description' => t('notfound_text'), 'path' => '', 'noindex' => true]);
?>
<div class="wrap section narrow">
  <h1><?= e(t('notfound_title')) ?></h1>
  <p><?= e(t('notfound_text')) ?></p>
  <form class="search" action="<?= e(url('search/')) ?>" method="get" role="search">
    <label class="sr-only" for="q"><?= e(t('search_title')) ?></label>
    <?= icon('search', 'ic search-ic') ?>
    <input id="q" name="q" type="search" placeholder="<?= e(t('search_placeholder')) ?>">
    <button type="submit"><?= e(t('search_button')) ?></button>
  </form>
</div>
<?php page_end();
