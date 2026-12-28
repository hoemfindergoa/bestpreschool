<?php
require_once __DIR__ . '/_inc.php';
require_admin();
check_post();
$me = me();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $err = '';
    $new = (string)($_POST['new'] ?? ''); $user = trim((string)($_POST['username'] ?? '')); $email = trim((string)($_POST['email'] ?? ''));
    $dup = db()->prepare('SELECT COUNT(*) FROM admins WHERE username=? AND id<>?'); $dup->execute([$user, $me['id']]);
    if (!password_verify((string)($_POST['current'] ?? ''), $me['password'])) $err = 'Current password is wrong.';
    elseif (!preg_match('/^[A-Za-z0-9._@\-]{3,60}$/', $user)) $err = 'Username: 3 or more letters, numbers, dot, dash or @.';
    elseif ((int)$dup->fetchColumn()) $err = 'This username is already used.';
    elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email.';
    elseif ((int)$me['must_change'] && $new === '') $err = 'Please choose a new password.';
    elseif ($new !== '' && strlen($new) < 10) $err = 'The new password must have at least 10 characters.';
    elseif ($new !== ($_POST['confirm'] ?? '')) $err = 'The new passwords do not match.';
    elseif ($new !== '' && password_verify($new, $me['password'])) $err = 'Please choose a password that is different from the current one.';
    if ($err !== '') { flash($err, 'err'); header('Location: account.php'); exit; }
    $hash = $new !== '' ? password_hash($new, PASSWORD_DEFAULT) : $me['password'];
    db()->prepare('UPDATE admins SET username=?, name=?, email=?, password=?, must_change=0 WHERE id=?')
        ->execute([$user, mb_substr(trim((string)($_POST['name'] ?? '')), 0, 120), $email, $hash, $me['id']]);
    log_action($new !== '' ? 'Changed own password' : 'Updated own account');
    login_admin(['id' => $me['id'], 'password' => $hash]);
    flash('Your account is saved.');
    header('Location: ' . ((int)$me['must_change'] ? 'dashboard.php' : 'account.php')); exit;
}
admin_header('My Account', 'account');
?>
<?php if ((int)$me['must_change']): ?><div class="flash warn">👋 Welcome! Please choose your own password to continue.</div><?php endif; ?>
<form method="post" class="card" style="max-width:620px" autocomplete="off">
  <?= csrf_field() ?>
  <div class="row2">
    <label>Your name<input name="name" value="<?= e($me['name']) ?>"></label>
    <label>Username (login)<input name="username" value="<?= e($me['username']) ?>" required></label>
  </div>
  <label>Email<input name="email" type="email" value="<?= e($me['email']) ?>"></label>
  <label>Current password*<input name="current" type="password" required autocomplete="current-password"></label>
  <div class="row2">
    <label>New password<?= (int)$me['must_change'] ? '*' : '' ?> <small>(10 or more characters)</small><input name="new" type="password" autocomplete="new-password" minlength="10" <?= (int)$me['must_change'] ? 'required' : '' ?>></label>
    <label>Repeat new password<input name="confirm" type="password" autocomplete="new-password"></label>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
<?php admin_footer(); ?>
