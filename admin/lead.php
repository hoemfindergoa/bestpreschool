<?php
require_once __DIR__ . '/_inc.php';
require_admin('leads');
check_post();
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM leads WHERE id=?'); $st->execute([$id]); $r = $st->fetch();
if (!$r) { flash('Enquiry not found', 'err'); header('Location: leads.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'email') {
        [$ok, $er] = email_lead($id, true);
        flash($ok ? 'Email sent.' : 'The email could not be sent. ' . $er, $ok ? 'ok' : 'err'); header('Location: lead.php?id=' . $id); exit;
    }
    if (($_POST['action'] ?? '') === 'delete') {
        if (!can('leads_delete')) { flash('You do not have access to delete enquiries.', 'err'); header('Location: lead.php?id=' . $id); exit; }
        log_action('Deleted enquiry #' . $id . ' (' . $r['name'] . ')');
        db()->prepare('DELETE FROM leads WHERE id=?')->execute([$id]);
        flash('Enquiry deleted.'); header('Location: leads.php?type=' . $r['type']); exit;
    }
    $s = isset(LEAD_STATUSES[$_POST['status'] ?? '']) ? $_POST['status'] : $r['status'];
    db()->prepare('UPDATE leads SET status=?, notes=? WHERE id=?')->execute([$s, mb_substr($_POST['notes'] ?? '', 0, 5000), $id]);
    flash('Enquiry updated.'); header('Location: lead.php?id=' . $id); exit;
}
// opening an unread lead does not change its status automatically; admin decides.
$t = LEAD_TYPES[$r['type']] ?? [$r['type'], '📄', '#999'];
$fields = ['Name' => $r['name'], 'Phone' => $r['phone'], 'Email' => $r['email'], 'School Location' => $r['location_label'], 'City' => $r['city'],
    'Child Name' => $r['child_name'], 'Child Age' => $r['child_age'],
    ($r['type'] === 'franchise' ? 'Brand' : ($r['type'] === 'school' ? 'School Type' : ($r['type'] === 'brand' ? 'Category' : ($r['type'] === 'contact' ? 'Visitor Type' : 'Program')))) => $r['program'],
    'Investment' => $r['investment'],
    ($r['type'] === 'franchise' ? 'Property / Space' : ($r['type'] === 'school' ? 'School Name' : ($r['type'] === 'brand' ? 'Brand Name' : 'Details'))) => $r['extra'],
    'Message' => $r['message'], 'Received' => date('d M Y, h:i A', strtotime($r['created_at'])), 'IP Address' => $r['ip']];
$wa = preg_replace('/\D/', '', $r['phone']); if (strlen($wa) === 10) $wa = '91' . $wa;
admin_header('Enquiry #' . $r['id'], $r['type']);
?>
<a href="leads.php?type=<?= e($r['type']) ?>" class="back">← Back to <?= e($t[0]) ?></a>
<div class="grid2 lead-grid">
  <div class="card">
    <div class="card-head"><h3><?= $t[1] ?> <?= e($t[0]) ?></h3><?= status_pill($r['status']) ?></div>
    <table class="kv"><?php foreach ($fields as $k => $v) if ($v !== '' && $v !== null) echo '<tr><th>' . e($k) . '</th><td>' . nl2br(e($v)) . '</td></tr>'; ?></table>
    <div class="actions">
      <a class="btn btn-green" href="tel:<?= e($r['phone']) ?>">📞 Call</a>
      <a class="btn btn-green" target="_blank" href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Hello ' . $r['name'] . ', thank you for your enquiry with ' . site('name') . '.') ?>">💬 WhatsApp</a>
      <?php if ($r['email']): ?><a class="btn" href="mailto:<?= e($r['email']) ?>">✉️ Email</a><?php endif; ?>
    </div>
  </div>
  <div class="card">
    <h3>Update</h3>
    <form method="post">
      <?= csrf_field() ?>
      <label>Status<select name="status"><?php foreach (LEAD_STATUSES as $k => $v) echo '<option value="' . $k . '"' . ($r['status'] === $k ? ' selected' : '') . '>' . $v . '</option>'; ?></select></label>
      <label>Internal notes<textarea name="notes" rows="6" placeholder="e.g. Called on Monday, visit booked for Saturday"><?= e($r['notes']) ?></textarea></label>
      <button class="btn btn-primary">Save</button>
    </form>
    <div class="mail-box"><b>Email to the team</b> <?= mail_pill($r) ?><?php if ($r['mail_info']): ?><p class="muted small"><?= e($r['mail_info']) ?></p><?php endif; ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="email"><button class="btn btn-sm">📧 Resend email</button></form></div>
    <?php if (can('leads_delete')): ?><form method="post" style="margin-top:18px"><?= csrf_field() ?><input type="hidden" name="action" value="delete">
      <button class="btn btn-danger" data-confirm="Delete this enquiry permanently?">🗑 Delete enquiry</button></form><?php endif; ?>
  </div>
</div>
<?php admin_footer(); ?>
