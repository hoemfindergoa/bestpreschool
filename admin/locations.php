<?php
require_once __DIR__ . '/_inc.php';
require_admin('schools');
check_post();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    $clean = fn($k, $max = 255) => mb_substr(trim($_POST[$k] ?? ''), 0, $max);
    if ($a === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $d = ['brand' => in_array($_POST['brand'] ?? '', ['Cambridge', 'Motherhood'], true) ? $_POST['brand'] : 'Cambridge',
              'status' => ($_POST['status'] ?? '') === 'open' ? 'open' : 'soon',
              'city' => $clean('city', 160), 'state' => $clean('state', 80), 'phone' => $clean('phone', 160), 'address' => $clean('address', 1000),
              'email' => implode(', ', mail_list($clean('email', 160))), 'map_url' => preg_match('#^https://\S+$#i', $clean('map_url', 1000)) ? $clean('map_url', 1000) : '',
              'photo' => img_ok($clean('photo')) ? $clean('photo') : '', 'about' => $clean('about', 5000), 'programs' => $clean('programs'),
              'visible' => !empty($_POST['visible']) ? 1 : 0, 'sort_order' => (int)($_POST['sort_order'] ?? 0), 'updated_at' => now()];
        // "punjab" and "Punjab" must stay one state on the website
        $d['state'] = preg_replace_callback('/(^|\s)\p{Ll}/u', fn($m) => mb_strtoupper($m[0]), $d['state']);
        foreach (all_locations(true) as $x) if ((int)$x['id'] !== $id && mb_strtolower($x['state']) === mb_strtolower($d['state'])) { $d['state'] = $x['state']; break; }
        if ($d['city'] === '' || $d['state'] === '') { flash('City and State are required.', 'err'); }
        elseif ($id) {
            $pdo->prepare('UPDATE locations SET ' . implode('=?,', array_keys($d)) . '=? WHERE id=?')->execute([...array_values($d), $id]);
            log_action('Updated school: ' . brand_full($d['brand']) . ', ' . $d['city']); flash('Location updated.');
        } else {
            $d['created_at'] = now();
            $pdo->prepare('INSERT INTO locations (' . implode(',', array_keys($d)) . ') VALUES (' . implode(',', array_fill(0, count($d), '?')) . ')')->execute(array_values($d));
            log_action('Added school: ' . brand_full($d['brand']) . ', ' . $d['city']); flash('Location added.');
        }
    } elseif ($a === 'toggle') {
        $pdo->prepare("UPDATE locations SET status = CASE WHEN status='open' THEN 'soon' ELSE 'open' END WHERE id=?")->execute([(int)$_POST['id']]);
        log_action('Changed status of school #' . (int)$_POST['id']); flash('Status changed.');
    } elseif ($a === 'delete') {
        if (!can('schools_delete')) flash('You do not have access to delete schools.', 'err');
        else {
            $nm = $pdo->prepare('SELECT brand, city FROM locations WHERE id=?'); $nm->execute([(int)$_POST['id']]); $nm = $nm->fetch() ?: ['brand' => '', 'city' => ''];
            $pdo->prepare('DELETE FROM locations WHERE id=?')->execute([(int)$_POST['id']]);
            log_action('Deleted school: ' . brand_full($nm['brand']) . ', ' . $nm['city']); flash('Location deleted.');
        }
    } elseif ($a === 'import' && !empty($_FILES['csv']['tmp_name'])) {
        $fh = fopen($_FILES['csv']['tmp_name'], 'r');
        $n = 0; $replace = !empty($_POST['replace']) && can('schools_delete');
        $rows = [];
        while (($r = fgetcsv($fh)) !== false) {
            $r = array_map(fn($v) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)$v)), $r);
            if (count($r) < 4 || stripos($r[0], 'brand') === 0) continue; // skip header
            $brand = stripos($r[0], 'mother') !== false ? 'Motherhood' : 'Cambridge';
            $status = stripos($r[1], 'admission') !== false || strtolower($r[1]) === 'open' ? 'open' : 'soon';
            $phone = strtoupper($r[4] ?? '') === 'NA' ? '' : ($r[4] ?? '');
            $addr = strtoupper($r[5] ?? '') === 'NA' ? '' : ltrim($r[5] ?? '', '# ');
            if ($r[2] !== '') $rows[] = [$brand, $status, $r[2], $r[3], $phone, $addr];
        }
        if ($rows) {
            $pdo->beginTransaction();
            if ($replace) $pdo->exec('DELETE FROM locations');
            $st = $pdo->prepare('INSERT INTO locations (brand,status,city,state,phone,address,sort_order,created_at) VALUES (?,?,?,?,?,?,?,?)');
            foreach ($rows as $i => $r) { $st->execute([...$r, $i, now()]); $n++; }
            $pdo->commit();
        }
        if ($n) log_action("Imported $n schools from CSV" . ($replace ? ' (replaced all)' : ''));
        flash($n ? "$n locations imported." : 'No valid rows found in the CSV.', $n ? 'ok' : 'err');
    }
    header('Location: locations.php' . (!empty($_GET) ? '?' . http_build_query($_GET) : '')); exit;
}

if (($_GET['export'] ?? '') === '1') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="school-locations-' . date('Y-m-d') . '.csv"');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['Brand', 'Status', 'City', 'State', 'Phone', 'Address']);
    foreach (all_locations(true) as $l) fputcsv($o, [brand_full($l['brand']), $l['status'] === 'open' ? 'ADMISSION OPEN' : 'OPENING SHORTLY', $l['city'], $l['state'], $l['phone'], $l['address']]);
    exit;
}

$edit = null;
if (!empty($_GET['edit'])) { $s = $pdo->prepare('SELECT * FROM locations WHERE id=?'); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch(); }
$fb = $_GET['brand'] ?? ''; $fs = $_GET['status'] ?? ''; $fq = trim($_GET['q'] ?? '');
$locs = array_filter(all_locations(true), fn($l) => (!$fb || $l['brand'] === $fb) && (!$fs || $l['status'] === $fs)
    && (!$fq || stripos($l['city'] . ' ' . $l['state'] . ' ' . $l['address'], $fq) !== false));
$states = array_values(array_unique(array_column(all_locations(true), 'state'))); sort($states);

admin_header('School Locations', 'loc');
?>
<div class="grid2 loc-admin">
  <div class="card" id="form">
    <h3><?= $edit ? '✏️ Edit location' : '➕ Add new location' ?></h3>
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
      <div class="row2">
        <label style="grid-column:1/-1">Preschool<select name="brand"><?php foreach (['Cambridge', 'Motherhood'] as $b) echo '<option value="' . $b . '"' . (($edit['brand'] ?? '') === $b ? ' selected' : '') . '>' . e(brand_full($b)) . '</option>'; ?></select></label>
        <label>Status<select name="status"><option value="open" <?= ($edit['status'] ?? '') === 'open' ? 'selected' : '' ?>>🟢 Admission Open</option><option value="soon" <?= ($edit['status'] ?? 'soon') === 'soon' ? 'selected' : '' ?>>🟡 Opening Shortly</option></select></label>
        <label>City / Area*<input name="city" required value="<?= e($edit['city'] ?? '') ?>"></label>
        <label>State*<input name="state" required list="states" value="<?= e($edit['state'] ?? '') ?>"></label>
      </div>
      <datalist id="states"><?php foreach ($states as $s) echo '<option value="' . e($s) . '">'; ?></datalist>
      <label>School phone number(s) <small>(separate with ||)</small><input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></label>
      <label>Full address<textarea name="address" rows="3"><?= e($edit['address'] ?? '') ?></textarea></label>
      <details <?= $edit ? 'open' : '' ?>><summary>More details</summary>
        <label>School email <small>(gets a copy of its own enquiries)</small><input name="email" value="<?= e($edit['email'] ?? '') ?>" placeholder="school@example.com"></label>
        <?= image_input('photo', (string)($edit['photo'] ?? ''), 'School photo') ?>
        <label>About this school<textarea name="about" rows="3"><?= e($edit['about'] ?? '') ?></textarea></label>
        <label>Programs<input name="programs" value="<?= e($edit['programs'] ?? '') ?>" placeholder="<?= e(c('sp_programs')) ?>"></label>
        <label>Google Maps link<input name="map_url" value="<?= e($edit['map_url'] ?? '') ?>" placeholder="https://maps.google.com/…  (empty = found from the address)"></label>
        <label>Order <small>(small numbers come first)</small><input type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></label>
      </details>
      <label class="inline"><input type="checkbox" name="visible" value="1" <?= (int)($edit['visible'] ?? 1) ? 'checked' : '' ?>> Show this school on the website</label>
      <button class="btn btn-primary"><?= $edit ? 'Save changes' : 'Add location' ?></button>
      <?php if ($edit): ?><a class="btn" href="locations.php">Cancel</a><?php endif; ?>
    </form>
  </div>
  <div class="card">
    <h3>📤 Import / Export</h3>
    <p class="muted small">Update many schools at once: open your Excel sheet, <b>Save As → CSV</b>, then upload it here. Columns: <code>Brand, Status, City, State, Phone, Address</code>. Status can be “ADMISSION OPEN” or “OPENING SHORTLY”.</p>
    <form method="post" enctype="multipart/form-data" style="margin-top:12px">
      <?= csrf_field() ?><input type="hidden" name="action" value="import">
      <input type="file" name="csv" accept=".csv" required>
      <?php if (can('schools_delete')): ?><label class="inline"><input type="checkbox" name="replace" value="1"> Replace all existing locations</label><?php endif; ?>
      <button class="btn btn-primary" data-confirm="Import this CSV file?">Import CSV</button>
    </form>
    <a class="btn btn-green" style="margin-top:12px" href="locations.php?export=1">⬇ Download current list (CSV)</a>
  </div>
</div>

<div class="card">
  <form class="filters" method="get">
    <input name="q" value="<?= e($fq) ?>" placeholder="🔍 Search city / state…">
    <select name="brand"><option value="">All preschools</option><?php foreach (['Cambridge', 'Motherhood'] as $b) echo '<option value="' . $b . '"' . ($fb === $b ? ' selected' : '') . '>' . e(brand_full($b)) . '</option>'; ?></select>
    <select name="status"><option value="">All statuses</option><option value="open" <?= $fs === 'open' ? 'selected' : '' ?>>Admission Open</option><option value="soon" <?= $fs === 'soon' ? 'selected' : '' ?>>Opening Shortly</option></select>
    <button class="btn btn-primary">Filter</button><a class="btn" href="locations.php">Reset</a>
  </form>
  <div class="tbl-wrap"><table class="tbl">
    <thead><tr><th>Preschool</th><th>City / Area</th><th>State</th><th>Phone</th><th>Status</th><th style="width:220px">Actions</th></tr></thead><tbody>
    <?php foreach ($locs as $l): ?>
      <tr>
        <td><span class="brand <?= $l['brand'] === 'Motherhood' ? 'mom' : '' ?>"><?= e(brand_full($l['brand'])) ?></span><?= (int)($l['visible'] ?? 1) ? '' : '<br><small>🙈 Hidden</small>' ?></td>
        <td><b><?= e($l['city']) ?></b><?= $l['address'] ? '<br><small>' . e(mb_strimwidth($l['address'], 0, 80, '…')) . '</small>' : '' ?></td>
        <td><?= e($l['state']) ?></td>
        <td><small><?= e($l['phone']) ?></small></td>
        <td><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $l['id'] ?>">
          <button class="st-toggle <?= $l['status'] ?>" title="Click to switch status"><?= $l['status'] === 'open' ? '🟢 Admission Open' : '🟡 Opening Shortly' ?></button></form></td>
        <td class="row-actions">
          <a class="btn btn-sm" href="locations.php?edit=<?= $l['id'] ?>#form">Edit</a>
          <a class="btn btn-sm" target="_blank" href="../<?= e(school_url((int)$l['id'])) ?>">View</a>
<?php if (can('schools_delete')): ?>
          <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $l['id'] ?>">
            <button class="btn btn-sm btn-danger" data-confirm="Delete <?= e($l['city']) ?>?">Delete</button></form><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; if (!$locs): ?><tr><td colspan="6" class="empty">No locations found.</td></tr><?php endif; ?>
    </tbody></table></div>
</div>
<script src="admin.js?v=1"></script>
<?php admin_footer(); ?>
