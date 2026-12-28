<?php
require_once __DIR__ . '/_inc.php';
require_admin('gallery');
check_post();
need_table('gallery', 'Photos & Videos', 'gallery');
$pdo = db();
$schools = [];
foreach (all_locations(true) as $l) $schools[$l['id']] = $l['city'] . ', ' . $l['state'] . ' — ' . brand_full($l['brand']);
asort($schools);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $s = fn($k, $n = 160) => mb_substr(trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : ''), 0, $n);
    $loc = isset($schools[(int)($_POST['location_id'] ?? 0)]) ? (int)$_POST['location_id'] : null;
    $add = $pdo->prepare('INSERT INTO gallery (kind,title,image,video,location_id,on_home,visible,sort_order,created_at) VALUES (?,?,?,?,?,1,1,?,?)');
    $top = (int)$pdo->query('SELECT MIN(sort_order) FROM gallery')->fetchColumn(); // new ones come first
    if ($a === 'home') save_home_switch('home_s_gallery');
    elseif ($a === 'photos') {
        $n = 0;
        foreach (array_slice(explode("\n", $s('paths', 20000)), 0, 60) as $p) if (img_ok(trim($p))) { $add->execute(['photo', $s('title'), trim($p), '', $loc, --$top, now()]); $n++; }
        if ($n) log_action("Added $n photo" . ($n > 1 ? 's' : ''));
        flash($n ? "$n photo" . ($n > 1 ? 's' : '') . ' added.' : 'Please choose at least one photo.', $n ? 'ok' : 'err');
    } elseif ($a === 'video') {
        $v = $s('video', 255);
        if (yt_id($v) === '' && !video_file_ok($v)) flash('Please paste a YouTube link, or upload an MP4 video.', 'err');
        else { $add->execute(['video', $s('title'), img_ok($s('image', 255)) ? $s('image', 255) : '', $v, $loc, --$top, now()]); log_action('Added a video'); flash('Video added.'); }
    } elseif ($a === 'save') {
        $pdo->prepare('UPDATE gallery SET title=?, location_id=?, on_home=?, visible=?, sort_order=? WHERE id=?')->execute([$s('title'), $loc, !empty($_POST['on_home']) ? 1 : 0, !empty($_POST['visible']) ? 1 : 0, (int)($_POST['sort_order'] ?? 0), $id]);
        log_action('Updated gallery item #' . $id); flash('Saved.');
    } elseif ($a === 'delete') {
        $pdo->prepare('DELETE FROM gallery WHERE id=?')->execute([$id]); log_action('Deleted gallery item #' . $id); flash('Deleted.');
    }
    header('Location: gallery.php'); exit;
}
$items = $pdo->query('SELECT * FROM gallery ORDER BY sort_order, id DESC')->fetchAll();
$opts = function ($cur) use ($schools) { $h = '<option value="0">All schools (general)</option>'; foreach ($schools as $i => $n) $h .= '<option value="' . $i . '"' . ((int)$cur === $i ? ' selected' : '') . '>' . e($n) . '</option>'; return $h; };
admin_header('Photos & Videos', 'gallery');
echo home_switch('home_s_gallery', 'Photos and videos');
?>
<div class="grid2">
  <form method="post" class="card" id="photoForm"><?= csrf_field() ?><input type="hidden" name="action" value="photos"><textarea name="paths" hidden></textarea>
    <h3>📷 Add photos</h3>
    <label>Photos <small>(choose one or many: JPG, PNG, WEBP)</small><input type="file" id="photoFiles" accept="image/png,image/jpeg,image/webp,image/gif" multiple required></label>
    <label>Caption <small>(optional)</small><input name="title" maxlength="160"></label>
    <label>School<select name="location_id"><?= $opts(0) ?></select><small class="help">Choose a school to also show them on that school's page</small></label>
    <button class="btn btn-primary">Upload photos</button> <span class="muted small" id="photoMsg" role="status"></span>
  </form>
  <form method="post" class="card"><?= csrf_field() ?><input type="hidden" name="action" value="video">
    <h3>🎬 Add a video</h3>
    <label>YouTube link<input name="video" id="videoPath" placeholder="https://www.youtube.com/watch?v=…" required></label>
    <label class="btn btn-sm up" style="margin-bottom:12px">📤 Or upload an MP4<input type="file" accept="video/mp4,video/webm" id="videoFile" hidden></label> <span class="muted small" id="videoMsg" role="status"></span>
    <label>Title<input name="title" maxlength="160"></label>
    <label>School<select name="location_id"><?= $opts(0) ?></select></label>
    <?= image_input('image', '', 'Cover picture', 'Optional. YouTube videos use their own cover.') ?>
    <button class="btn btn-primary">Add video</button>
  </form>
</div>
<div class="card"><h3>All photos and videos (<?= count($items) ?>)</h3>
  <div class="ga-list">
  <?php foreach ($items as $g): $th = gallery_thumb($g, '../'); ?>
    <div class="ga-item <?= (int)$g['visible'] ? '' : 'off' ?>">
      <div class="ga-pic"><?= $th !== '' ? '<img src="' . e($th) . '" alt="" loading="lazy">' : '<span>🎬</span>' ?><?= $g['kind'] === 'video' ? '<b>▶ Video</b>' : '' ?></div>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
        <input name="title" value="<?= e($g['title']) ?>" placeholder="Caption" aria-label="Caption" maxlength="160">
        <select name="location_id" aria-label="School"><?= $opts($g['location_id']) ?></select>
        <div class="ga-row"><label class="inline"><input type="checkbox" name="visible" value="1" <?= (int)$g['visible'] ? 'checked' : '' ?>> Show</label><label class="inline"><input type="checkbox" name="on_home" value="1" <?= (int)$g['on_home'] ? 'checked' : '' ?>> On home page</label><label class="inline">Order <input type="number" name="sort_order" value="<?= (int)$g['sort_order'] ?>"></label></div>
        <button class="btn btn-sm btn-primary" name="action" value="save">Save</button> <button class="btn btn-sm btn-danger" name="action" value="delete" data-confirm="Delete this <?= $g['kind'] === 'video' ? 'video' : 'photo' ?>?">Delete</button>
      </form>
    </div>
  <?php endforeach; if (!$items) echo '<p class="muted">Nothing here yet. Add your first photos above.</p>'; ?>
  </div>
</div>
<script src="admin.js?v=2"></script>
<script>
(function () {
  const csrf = document.querySelector('input[name=csrf]').value;
  async function up(file, kind) {
    const fd = new FormData(); fd.append('csrf', csrf); fd.append('kind', kind); fd.append('file', file);
    const r = await fetch('upload.php', { method: 'POST', body: fd, credentials: 'same-origin' });
    let j; try { j = await r.json(); } catch (e) { throw new Error('The file is larger than your hosting allows.'); }
    if (!j.ok) throw new Error(j.message); return j.path;
  }
  const f = document.getElementById('photoForm'), m = document.getElementById('photoMsg');
  f.addEventListener('submit', async e => {
    e.preventDefault(); const files = [...document.getElementById('photoFiles').files], ok = [], bad = []; const b = f.querySelector('button'); b.disabled = true;
    for (let i = 0; i < files.length; i++) { m.textContent = 'Uploading ' + (i + 1) + ' of ' + files.length + '…'; try { ok.push(await up(files[i], 'photo')); } catch (x) { bad.push(files[i].name + ': ' + x.message); } }
    if (bad.length) alert(bad.join('\n')); b.disabled = false; m.textContent = '';
    if (ok.length) { f.paths.value = ok.join('\n'); f.submit(); }
  });
  const vf = document.getElementById('videoFile'), vm = document.getElementById('videoMsg');
  vf.addEventListener('change', async () => { if (!vf.files[0]) return; vm.textContent = 'Uploading…'; try { document.getElementById('videoPath').value = await up(vf.files[0], 'video'); vm.textContent = 'Uploaded. Now press Add video.'; } catch (x) { vm.textContent = x.message; } vf.value = ''; });
})();
</script>
<?php admin_footer(); ?>
