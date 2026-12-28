<?php
/* Shared renderer for Privacy / Terms / Disclaimer. Set $legal = 'privacy' | 'terms' | 'disclaimer' before including. */
require_once __DIR__ . '/db.php';
$legal = in_array($legal ?? '', ['privacy', 'terms', 'disclaimer'], true) ? $legal : 'privacy';
$title = c('lg_' . $legal . '_h');
$sections = cr('lg_' . $legal);
$page_title = $title . ' | ' . site('name');
require __DIR__ . '/header.php';
page_banner($title, '', 'blue');
?>
<section class="sec" style="padding-top:40px">
  <div class="container"><div class="content-card reveal">
    <?php foreach ($sections as $s): ?><h2><?= e($s['title']) ?></h2><p><?= nl2br(e($s['text'])) ?></p><?php endforeach; ?>
    <p style="margin-top:20px;font-size:.9rem">Last updated: <?= date('F Y') ?></p>
  </div></div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
