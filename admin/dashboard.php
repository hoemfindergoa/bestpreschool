<?php
require_once __DIR__ . '/_inc.php';
require_admin();
$pdo = db();
$byType = [];
foreach ($pdo->query('SELECT type, COUNT(*) c FROM leads GROUP BY type') as $r) $byType[$r['type']] = (int)$r['c'];
$total = array_sum($byType);
$newN = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status='new'")->fetchColumn();
$todayN = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE created_at >= '" . date('Y-m-d') . " 00:00:00'")->fetchColumn();
$convN = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status='converted'")->fetchColumn();
$locOpen = (int)$pdo->query("SELECT COUNT(*) FROM locations WHERE status='open'")->fetchColumn();
$locSoon = (int)$pdo->query("SELECT COUNT(*) FROM locations WHERE status='soon'")->fetchColumn();

// last 14 days
$days = [];
for ($i = 13; $i >= 0; $i--) $days[date('Y-m-d', strtotime("-$i day"))] = 0;
$st = $pdo->prepare('SELECT substr(created_at,1,10) d, COUNT(*) c FROM leads WHERE created_at >= ? GROUP BY substr(created_at,1,10)');
$st->execute([array_key_first($days) . ' 00:00:00']);
foreach ($st as $r) if (isset($days[$r['d']])) $days[$r['d']] = (int)$r['c'];
$maxDay = max(1, max($days));

$topLoc = $pdo->query("SELECT location_label, COUNT(*) c FROM leads WHERE location_label <> '' AND location_label IS NOT NULL GROUP BY location_label ORDER BY c DESC LIMIT 6")->fetchAll();
$recent = $pdo->query('SELECT * FROM leads ORDER BY id DESC LIMIT 8')->fetchAll();

$noKey = setting('mail_method', 'resend') === 'resend' && resend_key()[0] === '';
$failed = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE mail_status='failed'")->fetchColumn();
admin_header('Dashboard', 'dash');
?>
<?php if ($noKey && can('email')): ?>
<form method="post" action="resend-key.php" class="card key-card"><?= csrf_field() ?><input type="hidden" name="from" value="dashboard">
  <h3>🔑 Add your Resend API key</h3><p class="muted small">Enquiries are being saved but not emailed yet. Paste the key from <a href="https://resend.com/api-keys" target="_blank" rel="noopener">resend.com → API Keys</a>.</p>
  <div class="key-row"><?= key_input(true) ?><button class="btn btn-primary" name="op" value="save">Save key</button></div></form>
<?php elseif ($failed && can('leads')): ?><div class="flash warn">📧 <?= $failed ?> enquir<?= $failed === 1 ? 'y was' : 'ies were' ?> not emailed. <a href="leads.php?mail=failed"><b>See and resend</b></a></div><?php endif; ?>
<?php if (!can('leads')): ?>
<div class="card"><h3>Welcome, <?= e(me()['name'] ?: me()['username']) ?> 🐝</h3><p class="muted">Use the menu on the left to manage the parts of the website you have access to.</p></div>
<?php admin_footer(); exit; endif; ?>
<div class="stats">
  <div class="stat s-pink"><span>📥</span><b><?= $total ?></b>Total Enquiries</div>
  <div class="stat s-yellow"><span>🆕</span><b><?= $newN ?></b>New (unread)</div>
  <div class="stat s-blue"><span>📅</span><b><?= $todayN ?></b>Today</div>
  <div class="stat s-green"><span>🎉</span><b><?= $convN ?></b>Converted</div>
</div>

<div class="grid2">
  <div class="card">
    <h3>Enquiries — last 14 days</h3>
    <div class="bars">
      <?php foreach ($days as $d => $c): ?>
        <div class="bar-col" title="<?= date('d M', strtotime($d)) ?>: <?= $c ?>"><div class="bar" style="height:<?= max(3, round($c / $maxDay * 100)) ?>%"><i><?= $c ?: '' ?></i></div><small><?= date('d', strtotime($d)) ?></small></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <h3>By enquiry type</h3>
    <div class="type-list">
      <?php foreach (LEAD_TYPES as $k => $t): $c = $byType[$k] ?? 0; ?>
        <a href="leads.php?type=<?= $k ?>" class="type-row"><span><?= $t[1] ?> <?= $t[0] ?></span>
          <span class="type-bar"><i style="width:<?= $total ? round($c / $total * 100) : 0 ?>%;background:<?= $t[2] ?>"></i></span><b><?= $c ?></b></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="grid2">
  <div class="card">
    <div class="card-head"><h3>Latest enquiries</h3><a href="leads.php" class="btn btn-sm">View all</a></div>
    <table class="tbl"><thead><tr><th>Name</th><th>Type</th><th>School / City</th><th>Status</th><th>When</th></tr></thead><tbody>
    <?php foreach ($recent as $r): ?>
      <tr onclick="location='lead.php?id=<?= $r['id'] ?>'" class="click <?= $r['status'] === 'new' ? 'is-new' : '' ?>">
        <td><b><?= e($r['name']) ?></b><br><small><?= e($r['phone']) ?></small></td>
        <td><?= LEAD_TYPES[$r['type']][1] ?? '' ?> <?= e(LEAD_TYPES[$r['type']][0] ?? $r['type']) ?></td>
        <td><small><?= e($r['location_label'] ?: $r['city']) ?></small></td>
        <td><?= status_pill($r['status']) ?></td>
        <td><small><?= date('d M, h:i A', strtotime($r['created_at'])) ?></small></td></tr>
    <?php endforeach; if (!$recent): ?><tr><td colspan="5" class="empty">No enquiries yet. They will appear here as soon as visitors apply. 🐝</td></tr><?php endif; ?>
    </tbody></table>
  </div>
  <div class="card">
    <h3>School locations</h3>
    <div class="loc-sum"><div class="ls open"><b><?= $locOpen ?></b>Admission Open</div><div class="ls soon"><b><?= $locSoon ?></b>Opening Shortly</div></div>
    <h3 style="margin-top:20px">Most enquired schools</h3>
    <ol class="top-list"><?php foreach ($topLoc as $t): ?><li><span><?= e($t['location_label']) ?></span><b><?= $t['c'] ?></b></li><?php endforeach; if (!$topLoc) echo '<li class="empty">No data yet</li>'; ?></ol>
    <?php if (can('schools')): ?><a href="locations.php" class="btn btn-sm" style="margin-top:12px">Manage Locations →</a><?php endif; ?>
  </div>
</div>
<?php admin_footer(); ?>
