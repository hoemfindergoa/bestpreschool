<?php
require_once __DIR__ . '/_inc.php';
require_admin('super');
check_post();
$pdo = db();
$find = function (int $id) use ($pdo) { $s = $pdo->prepare('SELECT * FROM admins WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null; };

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0); $old = $id ? $find($id) : null; $self = $id === (int)me()['id'];
    if ($id && !$old) { flash('This admin no longer exists.', 'err'); header('Location: users.php'); exit; }
    if (($_POST['action'] ?? '') === 'delete') {
        if ($self || !$old) flash('You cannot delete your own account.', 'err');
        else { $pdo->prepare('DELETE FROM admins WHERE id=?')->execute([$id]); log_action('Deleted admin: ' . $old['username']); flash('Admin deleted.'); }
        header('Location: users.php'); exit;
    }
    $user = trim((string)($_POST['username'] ?? '')); $email = trim((string)($_POST['email'] ?? '')); $pass = (string)($_POST['password'] ?? '');
    $role = ($_POST['role'] ?? '') === 'superadmin' ? 'superadmin' : 'admin'; $active = !empty($_POST['active']) ? 1 : 0;
    if ($self) { $role = 'superadmin'; $active = 1; } // so there is always one working Super Admin
    $perms = implode(',', array_values(array_intersect(array_keys(PERMISSIONS), (array)($_POST['perms'] ?? []))));
    $dup = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username=? AND id<>?'); $dup->execute([$user, $id]);
    $err = '';
    if (!preg_match('/^[A-Za-z0-9._@\-]{3,60}$/', $user)) $err = 'Username: 3 or more letters, numbers, dot, dash or @.';
    elseif ((int)$dup->fetchColumn()) $err = 'This username is already used.';
    elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email.';
    elseif ((!$id || $pass !== '') && strlen($pass) < 10) $err = 'The password must have at least 10 characters.';
    if ($err !== '') { flash($err, 'err'); header('Location: users.php?' . ($id ? 'edit=' . $id : 'new=1')); exit; }
    $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 120);
    if ($id) {
        $pdo->prepare('UPDATE admins SET username=?,name=?,email=?,role=?,permissions=?,active=? WHERE id=?')->execute([$user, $name, $email, $role, $perms, $active, $id]);
        if ($pass !== '') {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE admins SET password=?, must_change=? WHERE id=?')->execute([$hash, $self ? 0 : 1, $id]);
            if ($self) login_admin(['id' => $id, 'password' => $hash]);
        }
        log_action('Updated admin: ' . $user);
    } else {
        $pdo->prepare('INSERT INTO admins (username,password,email,name,role,permissions,active,must_change,created_at) VALUES (?,?,?,?,?,?,?,1,?)')
            ->execute([$user, password_hash($pass, PASSWORD_DEFAULT), $email, $name, $role, $perms, $active, now()]);
        log_action('Added ' . $role . ': ' . $user);
    }
    flash('Saved.' . ($pass !== '' && !$self ? ' ' . $user . ' must choose a new password at the next login.' : ''));
    header('Location: users.php'); exit;
}

$edit = !empty($_GET['edit']) ? $find((int)$_GET['edit']) : null;
admin_header('Admin Users', 'users');
if ($edit || isset($_GET['new'])):
    $u = $edit ?: ['id' => 0, 'username' => '', 'name' => '', 'email' => '', 'role' => 'admin', 'permissions' => implode(',', DEFAULT_PERMS), 'active' => 1];
    $has = explode(',', (string)$u['permissions']); $self = (int)$u['id'] === (int)me()['id'];
?>
<a href="users.php" class="back">← All admins</a>
<form method="post" class="card" style="max-width:760px" autocomplete="off">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
  <h3><?= $edit ? '✏️ Edit admin' : '➕ Add admin' ?></h3>
  <div class="row2">
    <label>Name<input name="name" value="<?= e($u['name']) ?>"></label>
    <label>Username (login)*<input name="username" value="<?= e($u['username']) ?>" required></label>
    <label>Email<input name="email" type="email" value="<?= e($u['email']) ?>"></label>
    <label><?= $edit ? 'New password' : 'Temporary password*' ?> <small><?= $edit ? '(empty = keep)' : '(10+ characters)' ?></small><input name="password" type="text" autocomplete="off" minlength="10" <?= $edit ? '' : 'required' ?>></label>
  </div>
  <?php if ($self): ?><p class="muted small">This is your own account, so it stays an active Super Admin.</p><?php else: ?>
  <div class="row2">
    <label>Role<select name="role" id="role"><option value="admin" <?= $u['role'] !== 'superadmin' ? 'selected' : '' ?>>Admin — only what is ticked below</option><option value="superadmin" <?= $u['role'] === 'superadmin' ? 'selected' : '' ?>>Super Admin — everything</option></select></label>
    <label class="inline" style="align-self:center"><input type="checkbox" name="active" value="1" <?= (int)$u['active'] ? 'checked' : '' ?>> Can log in</label>
  </div>
  <div id="perms"><span class="lbl">This admin can manage</span>
    <?php foreach (PERMISSIONS as $k => $p): ?><label class="inline perm"><input type="checkbox" name="perms[]" value="<?= $k ?>" <?= in_array($k, $has, true) ? 'checked' : '' ?>> <span><?= e($p[0]) ?><?= $p[1] ? '<small class="help">' . e($p[1]) . '</small>' : '' ?></span></label><?php endforeach; ?>
    <p class="muted small">Site Settings, Admin Users, Activity Log and Database are always for the Super Admin only.</p>
  </div>
  <script>(function(){const r=document.getElementById('role'),p=document.getElementById('perms'),f=()=>p.hidden=r.value==='superadmin';r.addEventListener('change',f);f();})();</script>
  <?php endif; ?>
  <button class="btn btn-primary" style="margin-top:8px">Save</button>
</form>
<?php else: ?>
<div class="card">
  <div class="card-head"><h3>People who can log in</h3><a class="btn btn-primary" href="users.php?new=1">➕ Add admin</a></div>
  <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Name</th><th>Role</th><th>Can manage</th><th>Last login</th><th>Actions</th></tr></thead><tbody>
  <?php foreach ($pdo->query('SELECT * FROM admins ORDER BY role DESC, id') as $u): $sup = $u['role'] === 'superadmin'; ?>
    <tr><td><b><?= e($u['name'] ?: $u['username']) ?></b><?= (int)$u['id'] === (int)me()['id'] ? ' <small>(you)</small>' : '' ?><br><small><?= e($u['username']) ?><?= $u['email'] ? ' · ' . e($u['email']) : '' ?></small></td>
      <td><span class="role <?= $sup ? 'super' : '' ?>"><?= $sup ? 'Super Admin' : 'Admin' ?></span><?= (int)$u['active'] ? '' : '<br><small>🚫 Blocked</small>' ?></td>
      <td><small><?php if ($sup) echo 'Everything'; else { $l = []; foreach (explode(',', (string)$u['permissions']) as $x) if (isset(PERMISSIONS[$x])) $l[] = PERMISSIONS[$x][0]; echo $l ? implode('<br>', array_map('e', $l)) : 'Nothing yet'; } ?></small></td>
      <td><small><?= $u['last_login'] ? date('d M Y, h:i A', strtotime($u['last_login'])) : 'Never' ?></small></td>
      <td class="row-actions"><a class="btn btn-sm" href="users.php?edit=<?= (int)$u['id'] ?>">Edit</a>
        <?php if ((int)$u['id'] !== (int)me()['id']): ?><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn btn-sm btn-danger" data-confirm="Delete <?= e($u['username']) ?>?">Delete</button></form><?php endif; ?></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php endif; admin_footer(); ?>
