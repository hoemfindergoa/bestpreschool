<?php
require_once __DIR__ . '/includes/db.php';
page_meta('blog');
require __DIR__ . '/includes/header.php';
page_banner(c('blog_title'), c('blog_sub'), 'blue');
$per = 9; $page = max(1, (int)($_GET['p'] ?? 1));
$cats = array_values(array_unique(array_filter(array_column(blog_list(), 'category'))));
$cat = in_array($_GET['cat'] ?? '', $cats, true) ? $_GET['cat'] : '';
$posts = blog_list($per + 1, ($page - 1) * $per, $cat); $more = count($posts) > $per; $posts = array_slice($posts, 0, $per);
$q = $cat !== '' ? 'cat=' . rawurlencode($cat) . '&' : '';
?>
<section class="sec" style="padding-top:40px"><div class="container">
  <?php if (count($cats) > 1): ?><div class="loc-tabs"><a class="loc-tab <?= $cat === '' ? 'on' : '' ?>" href="blog.php">All</a><?php foreach ($cats as $x) echo '<a class="loc-tab ' . ($x === $cat ? 'on' : '') . '" href="blog.php?cat=' . rawurlencode($x) . '">' . e($x) . '</a>'; ?></div><?php endif; ?>
  <?php if ($posts): ?><div class="kb-grid"><?php foreach ($posts as $i => $p) echo blog_card($p, $i); ?></div>
  <?php else: ?><div class="empty-state">New posts are coming soon 🐝</div><?php endif; ?>
  <?php if ($page > 1 || $more): ?><div class="hero-actions" style="justify-content:center"><?php if ($page > 1): ?><a class="btn btn-white" href="blog.php?<?= e($q) ?>p=<?= $page - 1 ?>">← Newer</a><?php endif; if ($more): ?><a class="btn btn-white" href="blog.php?<?= e($q) ?>p=<?= $page + 1 ?>">Older →</a><?php endif; ?></div><?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
