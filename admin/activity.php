<?php
require_once __DIR__ . '/_inc.php';
require_admin('super');
$per = 50; $page = max(1, (int)($_GET['p'] ?? 1)); $off = ($page - 1) * $per;
$rows = db()->query("SELECT * FROM activity_log ORDER BY id DESC LIMIT " . ($per + 1) . " OFFSET $off")->fetchAll();
$more = count($rows) > $per; $rows = array_slice($rows, 0, $per);
admin_header('Activity Log', 'activity');
?>
<div class="card"><p class="muted small" style="margin-bottom:12px">Who changed what, newest first.</p>
<div class="tbl-wrap"><table class="tbl"><thead><tr><th>When</th><th>Who</th><th>What</th><th>IP</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><small><?= date('d M Y, h:i A', strtotime($r['created_at'])) ?></small></td><td><b><?= e($r['username']) ?></b></td><td><?= e($r['action']) ?></td><td><small><?= e($r['ip']) ?></small></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4" class="empty">Nothing yet</td></tr><?php endif; ?>
</tbody></table></div>
<div class="pager"><?php if ($page > 1) echo '<a href="?p=' . ($page - 1) . '">← Newer</a>'; if ($more) echo '<a href="?p=' . ($page + 1) . '">Older →</a>'; ?></div></div>
<?php admin_footer(); ?>
