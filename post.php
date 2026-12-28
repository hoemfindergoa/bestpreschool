<?php
require_once __DIR__ . '/includes/db.php';
$post = null;
foreach (blog_list() as $x) if ($x['slug'] === ($_GET['slug'] ?? '')) $post = $x;
if (!$post) { header('Location: blog.php'); exit; }
$page_title = $post['title'] . ' | ' . site('name');
$meta_desc = $post['summary'];
require __DIR__ . '/includes/header.php';
page_banner($post['title'], '', 'blue');
$others = array_slice(array_values(array_filter(blog_list(4), fn($x) => $x['id'] !== $post['id'])), 0, 3);
?>
<section class="sec" style="padding-top:30px"><div class="container">
  <article class="content-card post-body">
    <p class="post-meta"><?php if ($post['category']): ?><span class="tag"><?= e($post['category']) ?></span><?php endif; ?> <?= date('d M Y', strtotime($post['created_at'])) ?><?= $post['author'] ? ' · ' . e($post['author']) : '' ?></p>
    <?php if (img_ok((string)$post['image'])): ?><img class="custom-pic" src="<?= e($post['image']) ?>" alt=""><?php endif; ?>
    <?= blog_html((string)$post['body']) ?>
    <div class="hero-actions"><a class="btn btn-pink" href="admissions.php">🎒 Find a School</a><a class="btn btn-white" href="blog.php">← All Posts</a></div>
  </article>
</div></section>
<?php if ($others): ?><section class="sec" style="padding-top:0"><div class="container"><div class="sec-head"><h2>More to Read</h2></div><div class="kb-grid"><?php foreach ($others as $i => $p) echo blog_card($p, $i); ?></div></div></section><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
