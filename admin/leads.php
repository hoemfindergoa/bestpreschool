<?php
require_once __DIR__ . '/_inc.php';
require_admin('leads');
check_post();

// bulk actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ids'])) {
    $ids = array_map('intval', (array)$_POST['ids']);
    $in = implode(',', array_fill(0, count($ids), '?'));
    if (($_POST['bulk'] ?? '') === 'email') {
        $good = 0; $last = '';
        foreach (array_slice($ids, 0, 20) as $one) { [$ok, $er] = email_lead($one, true); if ($ok) $good++; else $last = $er; }
        flash($good . ' enquir' . ($good === 1 ? 'y' : 'ies') . ' emailed.' . ($last !== '' ? ' Problem: ' . $last : '') . (count($ids) > 20 ? ' Only 20 are sent at a time.' : ''), $last === '' ? 'ok' : 'err');
    } elseif (($_POST['bulk'] ?? '') === 'delete') {
        if (!can('leads_delete')) { flash('You do not have access to delete enquiries.', 'err'); header('Location: ' . $_SERVER['REQUEST_URI']); exit; }
        log_action('Deleted ' . count($ids) . ' enquiries');
        db()->prepare("DELETE FROM leads WHERE id IN ($in)")->execute($ids);
        flash(count($ids) . ' enquiries deleted.');
    } elseif (isset(LEAD_STATUSES[$_POST['bulk'] ?? ''])) {
        db()->prepare("UPDATE leads SET status=? WHERE id IN ($in)")->execute(array_merge([$_POST['bulk']], $ids));
        flash(count($ids) . ' enquiries marked as ' . LEAD_STATUSES[$_POST['bulk']] . '.');
    }
    header('Location: ' . $_SERVER['REQUEST_URI']); exit;
}

$type = isset(LEAD_TYPES[$_GET['type'] ?? '']) ? $_GET['type'] : '';
$status = isset(LEAD_STATUSES[$_GET['status'] ?? '']) ? $_GET['status'] : '';
$q = trim($_GET['q'] ?? '');
$mail = in_array($_GET['mail'] ?? '', ['sent', 'failed'], true) ? $_GET['mail'] : '';
$from = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['from'] ?? '') ? $_GET['from'] : '';
$to = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['to'] ?? '') ? $_GET['to'] : '';

$where = []; $args = [];
if ($type) { $where[] = 'type=?'; $args[] = $type; }
if ($status) { $where[] = 'status=?'; $args[] = $status; }
if ($mail) { $where[] = 'mail_status=?'; $args[] = $mail; }
if ($q !== '') { $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR city LIKE ? OR location_label LIKE ? OR child_name LIKE ?)'; array_push($args, ...array_fill(0, 6, "%$q%")); }
if ($from) { $where[] = 'created_at >= ?'; $args[] = "$from 00:00:00"; }
if ($to) { $where[] = 'created_at <= ?'; $args[] = "$to 23:59:59"; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$cnt = db()->prepare("SELECT COUNT(*) FROM leads $w"); $cnt->execute($args); $count = (int)$cnt->fetchColumn();
$per = 25; $page = max(1, (int)($_GET['p'] ?? 1)); $pages = max(1, (int)ceil($count / $per)); $off = ($page - 1) * $per;
$st = db()->prepare("SELECT * FROM leads $w ORDER BY id DESC LIMIT $per OFFSET $off"); $st->execute($args); $rows = $st->fetchAll();

$qs = fn($extra = []) => '?' . http_build_query(array_filter(array_merge(['type' => $type, 'status' => $status, 'mail' => $mail, 'q' => $q, 'from' => $from, 'to' => $to], $extra), fn($v) => $v !== '' && $v !== null));
admin_header($type ? LEAD_TYPES[$type][0] : 'All Enquiries', $type ?: 'all');
?>
<div class="card">
  <form class="filters" method="get">
    <?php if ($type): ?><input type="hidden" name="type" value="<?= e($type) ?>"><?php endif; ?>
    <input name="q" value="<?= e($q) ?>" placeholder="🔍 Search name, phone, email, school…">
    <select name="status"><option value="">All statuses</option><?php foreach (LEAD_STATUSES as $k => $v) echo '<option value="' . $k . '"' . ($status === $k ? ' selected' : '') . '>' . $v . '</option>'; ?></select>
    <select name="mail"><option value="">Email: all</option><option value="sent" <?= $mail === 'sent' ? 'selected' : '' ?>>Emailed</option><option value="failed" <?= $mail === 'failed' ? 'selected' : '' ?>>Not emailed</option></select>
    <input type="date" name="from" value="<?= e($from) ?>" title="From"><input type="date" name="to" value="<?= e($to) ?>" title="To">
    <button class="btn btn-primary">Filter</button>
    <a class="btn" href="leads.php<?= $type ? '?type=' . $type : '' ?>">Reset</a>
    <?php if (can('leads_export')): ?><a class="btn btn-green" href="export.php<?= e($qs()) ?>">⬇ Export CSV</a><?php endif; ?>
  </form>
</div>

<form method="post" class="card">
  <?= csrf_field() ?>
  <div class="card-head">
    <h3><?= $count ?> enquir<?= $count === 1 ? 'y' : 'ies' ?></h3>
    <div class="bulk">
      <select name="bulk"><option value="">Bulk action…</option><?php foreach (LEAD_STATUSES as $k => $v) echo '<option value="' . $k . '">Mark as ' . $v . '</option>'; ?><option value="email">Resend email</option><?php if (can('leads_delete')): ?><option value="delete">Delete</option><?php endif; ?></select>
      <button class="btn btn-sm" data-confirm="Apply this action to the selected enquiries?">Apply</button>
    </div>
  </div>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th><input type="checkbox" onclick="document.querySelectorAll('.ck').forEach(c=>c.checked=this.checked)"></th><th>#</th><th>Name / Phone</th>
      <?php if (!$type): ?><th>Type</th><?php endif; ?><th>School / City</th><th>Details</th><th>Status</th><th>Email</th><th>Received</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr class="<?= $r['status'] === 'new' ? 'is-new' : '' ?>">
        <td><input type="checkbox" class="ck" name="ids[]" value="<?= $r['id'] ?>"></td>
        <td><a href="lead.php?id=<?= $r['id'] ?>">#<?= $r['id'] ?></a></td>
        <td><a href="lead.php?id=<?= $r['id'] ?>"><b><?= e($r['name']) ?></b></a><br><a href="tel:<?= e($r['phone']) ?>" class="small"><?= e($r['phone']) ?></a><?= $r['email'] ? '<br><small>' . e($r['email']) . '</small>' : '' ?></td>
        <?php if (!$type): ?><td><?= LEAD_TYPES[$r['type']][1] ?? '' ?> <?= e(LEAD_TYPES[$r['type']][0] ?? $r['type']) ?></td><?php endif; ?>
        <td><small><?= e($r['location_label'] ?: $r['city']) ?></small></td>
        <td><small><?= e(implode(' · ', array_filter([$r['child_name'], $r['child_age'], $r['program'], $r['investment'], $r['extra']]))) ?></small></td>
        <td><?= status_pill($r['status']) ?></td>
        <td><?= mail_pill($r) ?></td>
        <td><small><?= date('d M Y', strtotime($r['created_at'])) ?><br><?= date('h:i A', strtotime($r['created_at'])) ?></small></td>
      </tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="9" class="empty">No enquiries found 🐝</td></tr><?php endif; ?>
    </tbody></table></div>
  <?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++) echo '<a class="' . ($i === $page ? 'on' : '') . '" href="' . e($qs(['p' => $i])) . '">' . $i . '</a>'; ?></div><?php endif; ?>
</form>
<?php admin_footer(); ?>
