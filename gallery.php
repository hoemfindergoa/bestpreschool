<?php
require_once __DIR__ . '/includes/db.php';
page_meta('gallery');
require __DIR__ . '/includes/header.php';
page_banner(c('gallery_title'), c('gallery_sub'), 'pink');
$items = gallery_items();
?>
<section class="sec" style="padding-top:40px"><div class="container">
  <?= $items ? gallery_block($items) : '<div class="empty-state">Photos and videos are coming soon 🐝</div>' ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
