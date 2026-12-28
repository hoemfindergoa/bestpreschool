<?php
require_once __DIR__ . '/_inc.php';
if (me()) { header('Location: dashboard.php'); exit; }

// Super Admin password reset written in config.php (used once per value)
if (defined('SUPERADMIN_RESET_PASS') && strlen((string)SUPERADMIN_RESET_PASS) >= 10 && !hash_equals(setting('reset_used'), hash('sha256', SUPERADMIN_RESET_PASS))) {
    $id = (int)db()->query("SELECT MIN(id) FROM admins WHERE role='superadmin'")->fetchColumn();
    db()->prepare('UPDATE admins SET password=?, active=1, must_change=1 WHERE id=?')->execute([password_hash(SUPERADMIN_RESET_PASS, PASSWORD_DEFAULT), $id]);
    set_setting('reset_used', hash('sha256', SUPERADMIN_RESET_PASS));
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $user = is_string($_POST['username'] ?? null) ? mb_substr(trim($_POST['username']), 0, 60) : '';
    $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    db()->prepare('DELETE FROM login_attempts WHERE at < ?')->execute([time() - 900]);
    $n = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip=?'); $n->execute([$ip]);
    if ((int)$n->fetchColumn() >= 8) {
        $err = 'Too many attempts. Please wait 15 minutes.';
    } elseif (!csrf_ok($_POST['csrf'] ?? '')) {
        $err = 'Session expired, please try again.';
    } else {
        $st = db()->prepare('SELECT * FROM admins WHERE username=? AND COALESCE(active,1)=1');
        $st->execute([$user]);
        $a = $st->fetch();
        // the same work is done for unknown names, so the reply time gives nothing away
        $ok = password_verify($pass, $a ? $a['password'] : '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
        if ($a && $ok) {
            login_admin($a);
            db()->prepare('DELETE FROM login_attempts WHERE ip=?')->execute([$ip]);
            db()->prepare('UPDATE admins SET last_login=? WHERE id=?')->execute([now(), $a['id']]);
            log_action('Logged in');
            header('Location: ' . ((int)$a['must_change'] ? 'account.php' : 'dashboard.php')); exit;
        }
        db()->prepare('INSERT INTO login_attempts (ip,username,at) VALUES (?,?,?)')->execute([$ip, $user, time()]);
        $err = 'Wrong username or password.';
    }
}
echo admin_head('Admin Login · ' . site('name'));
?>
<body class="login-body">
  <div class="login-card">
    <img src="<?= e(admin_logo()) ?>" alt="" class="login-logo">
    <h2>Admin Panel</h2>
    <p class="muted">Super Admin and Admin sign in here</p>
    <?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
    <?php if (isset($_GET['timeout'])): ?><div class="flash warn">You were logged out after inactivity.</div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <label>Username<input name="username" required autofocus></label>
      <label>Password<input name="password" type="password" required></label>
      <button class="btn btn-primary btn-block">Login 🐝</button>
    </form>
    <a href="../index.php" class="muted small">← Back to website</a>
  </div>
</body></html>
