<?php
require_once __DIR__ . '/_inc.php';
require_admin('blog');
check_post();
need_table('blog_posts', 'Blog', 'blog');
$pdo = db();
$find = function (int $id) use ($pdo) { $s = $pdo->prepare('SELECT * FROM blog_posts WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null; };
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0); $old = $id ? $find($id) : null;
    if ($a === 'home') { save_home_switch('home_s_blog'); header('Location: blog.php'); exit; }
    if ($id && !$old) { flash('This post no longer exists.', 'err'); header('Location: blog.php'); exit; }
    if ($a === 'delete') { $pdo->prepare('DELETE FROM blog_posts WHERE id=?')->execute([$id]); log_action('Deleted blog post: ' . ($old['title'] ?? '')); flash('Post deleted.'); header('Location: blog.php'); exit; }
    if ($a === 'toggle') { $pdo->prepare('UPDATE blog_posts SET visible=1-visible WHERE id=?')->execute([$id]); log_action('Changed visibility of blog post: ' . $old['title']); flash('Saved.'); header('Location: blog.php'); exit; }
    $s = fn($k, $n) => mb_substr(trim(str_replace("\r", '', is_string($_POST[$k] ?? null) ? $_POST[$k] : '')), 0, $n);
    $title = $s('title', 200); $body = $s('body', 60000);
    if ($title === '' || $body === '') {
        $_SESSION['blog_draft'] = ['id' => $id, 'slug' => $old['slug'] ?? ''] + array_map(fn($v) => is_string($v) ? $v : '', $_POST);
        flash('Title and text are needed.', 'err'); header('Location: blog.php?' . ($id ? "edit=$id" : 'new=1')); exit;
    }
    $slug = $old['slug'] ?? '';
    if ($slug === '') { // the web address is made once, so shared links keep working
        $base = trim(mb_substr(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), 0, 150), '-') ?: 'post'; $slug = $base;
        $c = $pdo->prepare('SELECT COUNT(*) FROM blog_posts WHERE slug=?');
        for ($i = 2; $c->execute([$slug]) && (int)$c->fetchColumn(); $i++) $slug = "$base-$i";
    }
    $day = preg_match('/^\d{4}-\d{2}-\d{2}$/', $s('date', 10)) && strtotime($s('date', 10)) ? $s('date', 10) : date('Y-m-d');
    $when = $day === substr((string)($old['created_at'] ?? now()), 0, 10) ? ($old['created_at'] ?? now()) : $day . ' 00:00:00';
    $sum = $s('summary', 400) ?: mb_strimwidth(trim(preg_replace('/\s+/', ' ', preg_replace('/^(#+|-)\s+/m', '', $body))), 0, 160, '…');
    $d = [$slug, $title, $s('category', 80), $sum, $body, img_ok($s('image', 255)) ? $s('image', 255) : '', $s('author', 120), !empty($_POST['visible']) ? 1 : 0, $when, now()];
    if ($id) $pdo->prepare('UPDATE blog_posts SET slug=?,title=?,category=?,summary=?,body=?,image=?,author=?,visible=?,created_at=?,updated_at=? WHERE id=?')->execute([...$d, $id]);
    else $pdo->prepare('INSERT INTO blog_posts (slug,title,category,summary,body,image,author,visible,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute($d);
    log_action(($id ? 'Updated' : 'Added') . ' blog post: ' . $title); flash('Post saved.'); header('Location: blog.php'); exit;
}
admin_header('Blog', 'blog');
$edit = !empty($_GET['edit']) ? $find((int)$_GET['edit']) : null;
if ($edit || isset($_GET['new'])):
    $p = $edit ?: ['id' => 0, 'title' => '', 'category' => 'For Parents', 'summary' => '', 'body' => '', 'image' => '', 'author' => site('name'), 'visible' => 1, 'created_at' => now()];
    if (!empty($_SESSION['blog_draft']) && (int)$_SESSION['blog_draft']['id'] === (int)$p['id']) $p = array_merge($p, array_intersect_key($_SESSION['blog_draft'], $p));
    unset($_SESSION['blog_draft']);
?>
<a href="blog.php" class="back">← All posts</a>
<form method="post" class="card cform" style="max-width:900px"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <h3><?= $edit ? '✏️ Edit post' : '➕ New post' ?></h3>
  <label>Title*<input name="title" value="<?= e($p['title']) ?>" required maxlength="200"></label>
  <div class="row2"><label>Category<input name="category" value="<?= e($p['category']) ?>" maxlength="80"></label><label>Author<input name="author" value="<?= e($p['author']) ?>" maxlength="120"></label></div>
  <label>Short summary <small>(shown on the card; empty = made from the text)</small><textarea name="summary" rows="2" maxlength="400"><?= e($p['summary']) ?></textarea></label>
  <label>Text*<textarea name="body" rows="16" required><?= e($p['body']) ?></textarea><small class="help">Empty line = new paragraph. Start a line with <code>## </code> for a heading, or <code>- </code> for a list.</small></label>
  <?= image_input('image', (string)$p['image'], 'Picture', 'Empty = a cartoon child is shown') ?>
  <div class="row2"><label>Date <small>(a future date publishes it on that day)</small><input type="date" name="date" value="<?= e(substr((string)$p['created_at'], 0, 10)) ?>"></label><label class="inline" style="align-self:center"><input type="checkbox" name="visible" value="1" <?= (int)$p['visible'] ? 'checked' : '' ?>> Show on the website</label></div>
  <button class="btn btn-primary">💾 Save post</button>
</form>
<script src="admin.js?v=2"></script>
<?php else: echo home_switch('home_s_blog', 'Blog posts'); $rows = $pdo->query('SELECT * FROM blog_posts ORDER BY created_at DESC, id DESC')->fetchAll(); ?>
<div class="card"><div class="card-head"><h3>Posts (<?= count($rows) ?>)</h3><a class="btn btn-primary" href="blog.php?new=1">➕ New post</a></div>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Website</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><b><?= e($r['title']) ?></b></td><td><?= e($r['category']) ?></td><td><small><?= date('d M Y', strtotime($r['created_at'])) ?></small></td>
  <td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="st-toggle <?= (int)$r['visible'] ? 'open' : 'soon' ?>" name="action" value="toggle" title="Click to change"><?= (int)$r['visible'] ? ($r['created_at'] > now() ? '🕒 Scheduled' : '🟢 Shown') : '⚪ Hidden' ?></button></form></td>
  <td class="row-actions"><a class="btn btn-sm" href="blog.php?edit=<?= (int)$r['id'] ?>">Edit</a> <a class="btn btn-sm" target="_blank" href="../post.php?slug=<?= e(rawurlencode($r['slug'])) ?>">View</a>
    <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-danger" name="action" value="delete" data-confirm="Delete “<?= e($r['title']) ?>”?">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5" class="empty">No posts yet</td></tr><?php endif; ?></tbody></table></div></div>
<?php endif; admin_footer(); ?>
