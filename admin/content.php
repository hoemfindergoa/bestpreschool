<?php
require_once __DIR__ . '/_inc.php';
$schema = content_schema();
$page = is_string($_GET['page'] ?? null) && isset($schema[$_GET['page']]) ? $_GET['page'] : '';
require_admin($page === '' ? 'content' : $schema[$page]['perm']);
check_post();

const ICONS = ['school', 'megaphone', 'target', 'handshake', 'rocket', 'chart', 'shield', 'people', 'globe', 'heart', 'star', 'support', 'bag', 'pin', 'phone', 'mail', 'clock', 'blocks', 'bulb'];

if ($page === '') {
    admin_header('Page Content', 'content');
    echo '<p class="muted" style="margin-bottom:18px">Choose a page to change its texts, pictures and lists.</p><div class="page-cards">';
    foreach ($schema as $k => $p) if ($p['perm'] === 'content') echo '<a class="card pc" href="content.php?page=' . $k . '"><span>' . $p['icon'] . '</span><b>' . e($p['name']) . '</b></a>';
    echo '</div>';
    admin_footer(); exit;
}

/* Cleans one value. Returns null when it is not acceptable. */
function clean_value(string $type, $v, $opts) {
    $v = is_string($v) ? trim(str_replace("\r", '', $v)) : '';
    switch ($type) {
        case 'bool': return $v === '1' ? '1' : '0';
        case 'image': return $v === '' || img_ok($v) ? $v : null;
        case 'color': return preg_match('/^#[0-9a-f]{6}$/i', $v) ? strtolower($v) : null;
        case 'icon': return in_array($v, ICONS, true) ? $v : 'star';
        case 'select': return array_key_exists($v, $opts) ? $v : (string)array_key_first($opts);
        case 'text': return mb_substr(preg_replace('/\s*\n\s*/', ' ', $v), 0, 1000);
        default: return mb_substr($v, 0, 20000);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = is_array($_POST['f'] ?? null) ? $_POST['f'] : [];
    $bad = []; $n = 0;
    if (($_POST['action'] ?? '') === 'reset') {
        foreach ($schema[$page]['groups'] as $fields) foreach ($fields as $fd) save_content($fd[0], null);
        log_action('Restored starting content: ' . $schema[$page]['name']);
        flash('The starting content of this page was restored.');
        header('Location: content.php?page=' . $page); exit;
    }
    if (empty($_POST['complete'])) { // PHP cuts very large forms off silently: never save half a page
        flash('The form was not received completely, so nothing was changed. Ask your hosting to raise max_input_vars.', 'err');
        header('Location: content.php?page=' . $page); exit;
    }
    db()->beginTransaction();
    foreach ($schema[$page]['groups'] as $fields) foreach ($fields as $fd) {
        [$k, $label, $type, $def] = $fd;
        if ($type === 'rows') {
            $rows = [];
            foreach (array_slice(is_array($in[$k] ?? null) ? $in[$k] : [], 0, 100) as $r) {
                $row = []; $has = false;
                foreach ($fd[5] as $col) {
                    $ct = is_array($col[2]) ? 'select' : $col[2];
                    $v = clean_value($ct, $r[$col[0]] ?? '', $col[2]);
                    if ($v === null) { $v = ''; if ($ct === 'image') $bad[] = "$label → $col[1]"; }
                    if (in_array($ct, ['text', 'textarea'], true) && $v !== '') $has = true;
                    if ($col[0] === 'url' && $v !== '' && safe_url($v) === '#' && $v !== '#') { $bad[] = "$label → link “{$v}”"; $v = ''; }
                    $row[$col[0]] = $v;
                }
                if ($has) $rows[] = $row; // completely empty rows are dropped
            }
            $new = json_encode($rows, JSON_UNESCAPED_UNICODE);
            $same = $rows == $def;
            $old = json_encode(c_raw($k), JSON_UNESCAPED_UNICODE);
        } else {
            $new = clean_value($type, $in[$k] ?? '', $fd[5] ?? []);
            if ($new === null) { $bad[] = $label; continue; }
            $same = $new === (string)$def;
            $old = (string)c_raw($k);
        }
        if ($new !== $old) { save_content($k, $same ? null : $new, me()['username']); $n++; }
    }
    db()->commit();
    if ($n) log_action('Edited ' . $schema[$page]['name'] . " ($n change" . ($n === 1 ? '' : 's') . ')');
    flash($bad ? 'Saved, but these were not accepted: ' . implode(', ', array_unique($bad)) . '.' : ($n ? 'Saved. The website is updated.' : 'Nothing was changed.'), $bad ? 'err' : 'ok');
    header('Location: content.php?page=' . $page); exit;
}

function control(string $name, string $type, string $v, $opts = []): string {
    $n = 'name="' . e($name) . '"';
    switch ($type) {
        case 'textarea': return "<textarea $n rows=\"3\">" . e($v) . '</textarea>';
        case 'lines': return "<textarea $n rows=\"" . max(3, min(10, substr_count($v, "\n") + 1)) . '">' . e($v) . '</textarea>';
        case 'color': return "<input type=\"color\" $n value=\"" . e(color_ok($v, '#3b5bdb')) . '">';
        case 'icon': $opts = array_combine(ICONS, array_map('ucfirst', ICONS)); // fall through
        case 'select': $h = "<select $n>"; foreach ($opts as $k => $l) $h .= '<option value="' . e($k) . '"' . ((string)$k === $v ? ' selected' : '') . '>' . e($l) . '</option>'; return $h . '</select>';
        default: return "<input type=\"text\" $n value=\"" . e($v) . '">';
    }
}
function row_html(array $fd, array $r, string $i): string {
    $h = '<div class="row-item"><div class="row-cols">';
    foreach ($fd[5] as $col) {
        $nm = "f[$fd[0]][$i][$col[0]]"; $ct = is_array($col[2]) ? 'select' : $col[2]; $v = (string)($r[$col[0]] ?? '');
        $h .= $ct === 'image' ? image_input($nm, $v, $col[1]) : '<label class="ct-' . $ct . '">' . e($col[1]) . control($nm, $ct, $v, is_array($col[2]) ? $col[2] : []) . '</label>';
    }
    return $h . '</div><div class="row-tools"><button type="button" class="btn btn-sm" data-up title="Move up" aria-label="Move up">▲</button><button type="button" class="btn btn-sm" data-down title="Move down" aria-label="Move down">▼</button><button type="button" class="btn btn-sm btn-danger" data-del title="Remove" aria-label="Remove">✕</button></div></div>';
}

$p = $schema[$page];
admin_header($p['name'], in_array($page, ['site', 'menus'], true) ? $page : 'content');
?>
<?php if ($p['perm'] === 'content'): ?>
<div class="page-tabs"><?php foreach ($schema as $k => $x) if ($x['perm'] === 'content') echo '<a class="' . ($k === $page ? 'on' : '') . '" href="content.php?page=' . $k . '">' . $x['icon'] . ' ' . e($x['name']) . '</a>'; ?></div>
<?php endif; ?>
<p class="muted small" style="margin-bottom:14px">These can be used in any text and are filled in automatically: <code>{open}</code> <code>{soon}</code> <code>{total}</code> <code>{states}</code> schools, <code>{session}</code>, <code>{cambridge}</code> and <code>{motherhood}</code> (the full preschool names), <code>{site}</code>, <code>{phone}</code>, <code>{email}</code>.</p>
<form method="post" class="cform" autocomplete="off">
  <?= csrf_field() ?>
  <?php $gi = 0; foreach ($p['groups'] as $g => $fields): ?>
  <details class="card cgroup" <?= $gi++ < 2 || $page !== 'home' ? 'open' : '' ?>><summary><?= e($g) ?></summary>
    <div class="cfields">
    <?php foreach ($fields as $fd): [$k, $label, $type] = $fd; $help = $fd[4] ?? ''; $v = c_raw($k); ?>
      <?php if ($type === 'rows'): ?>
      <div class="rows wide"><span class="lbl"><?= e($label) ?></span><?php if ($help) echo '<small class="help">' . e($help) . '</small>'; ?>
        <div class="rows-list"><?php foreach (array_values((array)$v) as $i => $r) echo row_html($fd, $r, (string)$i); ?></div>
        <template><?= row_html($fd, array_map(fn() => '', array_flip(array_column($fd[5], 0))) , '__i__') ?></template>
        <button type="button" class="btn btn-sm btn-green" data-add>＋ Add</button>
      </div>
      <?php elseif ($type === 'bool'): ?>
      <label class="inline wide"><input type="checkbox" name="f[<?= $k ?>]" value="1" <?= $v === '1' ? 'checked' : '' ?>> <?= e($label) ?></label>
      <?php elseif ($type === 'image'): ?>
      <?= image_input("f[$k]", (string)$v, $label, $help) ?>
      <?php else: ?>
      <label class="<?= in_array($type, ['textarea', 'lines'], true) ? 'wide' : '' ?>"><?= e($label) ?><?= control("f[$k]", $type, (string)$v, $fd[5] ?? []) ?><?php if ($help) echo '<small class="help">' . e($help) . '</small>'; ?></label>
      <?php endif; endforeach; ?>
    </div>
  </details>
  <?php endforeach; ?>
  <input type="hidden" name="complete" value="1">
  <div class="save-bar"><button class="btn btn-primary">💾 Save changes</button><a class="btn" href="../<?= e($p['url']) ?>" target="_blank">👁 View on website</a></div>
</form>
<form method="post" style="margin-top:16px"><?= csrf_field() ?><input type="hidden" name="action" value="reset"><button class="btn btn-sm btn-danger" data-confirm="Restore the starting texts of “<?= e($p['name']) ?>”? Your changes on this page will be lost.">↺ Restore starting content</button></form>
<script src="admin.js?v=1"></script>
<?php admin_footer(); ?>
