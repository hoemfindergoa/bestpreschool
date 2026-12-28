<?php
require_once __DIR__ . '/includes/db.php';
page_meta('knowledge');
require __DIR__ . '/includes/header.php';
page_banner(c('knowledge_title'), c('knowledge_sub'), 'pink');
$posts = cr('kb_posts');
$kids = [
  '1' => ['style' => 'pigtails', 'shirt' => '#ff4d8d', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'wave'],
  '2' => ['style' => 'cap', 'shirt' => '#3b5bdb', 'bottom' => '#22b07d', 'pose' => 'up', 'holdColor' => '#ffb020'],
  '3' => ['style' => 'curly', 'shirt' => '#22b07d', 'bottom' => '#9775fa', 'pose' => 'down', 'hold' => 'balloon', 'holdColor' => '#ff6b4a'],
  '4' => ['style' => 'short', 'shirt' => '#ffb020', 'bottom' => '#3b5bdb', 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#ff4d8d'],
  '5' => ['style' => 'long', 'shirt' => '#9775fa', 'bottom' => '#ff4d8d', 'skirt' => true, 'pose' => 'up'],
  '6' => ['style' => 'cap', 'skin' => '#c98b5e', 'shirt' => '#ff6b4a', 'bottom' => '#14206b', 'pose' => 'wave', 'holdColor' => '#22b07d'],
];
?>
<section class="sec" style="padding-top:40px">
  <div class="container">
    <div class="kb-grid">
      <?php foreach ($posts as $i => $p): ?>
      <article class="kb-card reveal" data-delay="<?= ($i % 3) * 100 ?>">
        <div class="kb-art" style="background:<?= color_ok($p['color'] ?? '', '#e7f3ff') ?>"><?= !empty($p['image']) && img_ok($p['image']) ? '<img class="kb-pic" src="' . e($p['image']) . '" alt="" loading="lazy">' : kid_svg($kids[$p['art'] ?? '1'] ?? $kids['1']) ?></div>
        <div class="kb-body"><span class="kb-meta"><?= e($p['cat']) ?></span><h3><?= e($p['title']) ?></h3><p><?= nl2br(e($p['text'])) ?></p>
        <?php if (trim($p['link'] ?? '') !== ''): ?><a class="kb-more" href="<?= e(safe_url($p['link'])) ?>">Read more →</a><?php endif; ?></div>
      </article>
      <?php endforeach; ?>
    </div>
    <p style="text-align:center;margin-top:30px;color:var(--muted);font-weight:700"><?= t('kb_more') ?></p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
