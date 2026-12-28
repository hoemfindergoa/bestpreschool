<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';

const LEAD_TYPES = [
    'admission' => ['Admissions', '🎒', '#ff4d8d'],
    'notify'    => ['Opening Shortly Interest', '🔔', '#e8a400'],
    'franchise' => ['Franchise', '🤝', '#3b5bdb'],
    'school'    => ['School Partners', '🏫', '#22b07d'],
    'brand'     => ['Brand Partners', '🛍️', '#9775fa'],
    'contact'   => ['Contact Messages', '✉️', '#ff6b4a'],
];
const LEAD_STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'];

/* The logged-in admin, read fresh from the database on every page so a role change or block works at once. */
function me(): ?array {
    static $me = false;
    if ($me === false) {
        $me = null;
        if (!empty($_SESSION['admin_id'])) {
            $st = db()->prepare('SELECT * FROM admins WHERE id=? AND COALESCE(active,1)=1');
            $st->execute([$_SESSION['admin_id']]);
            $me = $st->fetch() ?: null;
            // a password change signs out every other device
            if ($me && !hash_equals(substr(hash('sha256', $me['password']), 0, 24), (string)($_SESSION['admin_pw'] ?? ''))) $me = null;
        }
    }
    return $me;
}
function login_admin(array $a): void {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $a['id'];
    $_SESSION['admin_pw'] = substr(hash('sha256', $a['password']), 0, 24);
    $_SESSION['admin_seen'] = time();
}
function is_super(): bool { return (me()['role'] ?? '') === 'superadmin'; }
function can(string $perm): bool {
    if (!me()) return false;
    return is_super() || ($perm !== 'super' && in_array($perm, explode(',', (string)me()['permissions']), true));
}
/* Call on top of every admin page. $perm = '' (any admin), a key of PERMISSIONS, or 'super'. */
function require_admin(string $perm = ''): void {
    // 2-hour idle timeout
    if (!me() || (!empty($_SESSION['admin_seen']) && time() - $_SESSION['admin_seen'] > 7200)) {
        $_SESSION = []; session_destroy(); header('Location: index.php?timeout=1'); exit;
    }
    $_SESSION['admin_seen'] = time();
    header('Cache-Control: no-store');
    if ((int)me()['must_change'] && basename($_SERVER['SCRIPT_NAME']) !== 'account.php') { header('Location: account.php'); exit; }
    if ($perm !== '' && !can($perm)) {
        http_response_code(403);
        admin_header('No access');
        echo '<div class="card"><h3>🔒 This page is not in your access</h3><p class="muted">Please ask the Super Admin if you need it.</p></div>';
        admin_footer(); exit;
    }
}
function log_action(string $what): void {
    db()->prepare('INSERT INTO activity_log (username,action,ip,created_at) VALUES (?,?,?,?)')
        ->execute([me()['username'] ?? '-', mb_substr($what, 0, 255), $_SERVER['REMOTE_ADDR'] ?? '', now()]);
}
function mail_pill(array $r): string {
    if (($r['mail_status'] ?? '') === 'sent') return '<span class="st st-converted" title="' . e($r['mail_info']) . '">✔ Sent</span>';
    if (($r['mail_status'] ?? '') === 'failed') return '<span class="st st-fail" title="' . e($r['mail_info']) . '">✖ Not sent</span>';
    return '<span class="st st-closed">—</span>';
}
function flash($msg = null, $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    if (!empty($_SESSION['flash'])) { [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']); echo '<div class="flash ' . $t . '">' . e($m) . '</div>'; }
}
function new_counts(): array {
    $r = [];
    foreach (db()->query("SELECT type, COUNT(*) c FROM leads WHERE status='new' GROUP BY type") as $row) $r[$row['type']] = (int)$row['c'];
    return $r;
}
function status_pill($s) { return '<span class="st st-' . e($s) . '">' . e(LEAD_STATUSES[$s] ?? $s) . '</span>'; }
function check_post() { if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_ok($_POST['csrf'] ?? '')) { http_response_code(400); exit('Invalid session token. Go back and refresh.'); } }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }

function admin_logo(): string { $l = ci('site_logo') ?: 'assets/img/logo.png'; return preg_match('#^https://#', $l) ? $l : '../' . $l; }
function admin_head(string $title): string {
    $icon = ci('site_favicon') ?: 'assets/img/favicon.png';
    return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>' . e($title) . '</title><link rel="icon" href="' . e(preg_match('#^https://#', $icon) ? $icon : '../' . $icon) . '"><link rel="stylesheet" href="admin.css?v=6"><script>(function(){var t="dark";try{t=localStorage.getItem("bp-theme")||"dark"}catch(e){}document.documentElement.setAttribute("data-theme",t);})();</script></head>';
}
function admin_header(string $title, string $nav = '') {
    $nc = can('leads') ? new_counts() : []; $total = array_sum($nc);
    $ready = !(int)me()['must_change'];
    $link = fn($href, $key, $text) => '<a href="' . $href . '" class="' . ($nav === $key ? 'on' : '') . '">' . $text . '</a>';
    echo admin_head(($total ? "($total) " : '') . $title . ' · Admin');
    ?>
<body><div class="layout">
<aside class="side" id="side">
  <a href="dashboard.php" class="side-logo"><img src="<?= e(admin_logo()) ?>" alt=""></a>
  <nav>
    <?php if ($ready): ?>
    <?= $link('dashboard.php', 'dash', '📊 Dashboard') ?>
    <?php if (can('leads')): ?>
    <div class="side-label">Enquiries</div>
    <?php foreach (LEAD_TYPES as $k => $t) echo $link('leads.php?type=' . $k, $k, $t[1] . ' ' . $t[0] . (!empty($nc[$k]) ? '<b class="badge">' . $nc[$k] . '</b>' : '')); ?>
    <?= $link('leads.php', 'all', '📥 All Enquiries' . ($total ? '<b class="badge">' . $total . '</b>' : '')) ?>
    <?php endif; ?>
    <div class="side-label">Website</div>
    <?php if (can('schools')) echo $link('locations.php', 'loc', '📍 School Locations'); ?>
    <?php if (can('content')) echo $link('content.php', 'content', '📝 Page Content'); ?>
    <?php if (can('gallery')) echo $link('gallery.php', 'gallery', '📷 Photos & Videos'); if (can('blog')) echo $link('blog.php', 'blog', '✏️ Blog'); ?>
    <?php if (can('menu')) echo $link('content.php?page=menus', 'menus', '🧭 Header Menu & Footer'); ?>
    <a href="../index.php" target="_blank">🌐 View Website</a>
    <?php if (can('email') || is_super()): ?><div class="side-label"><?= is_super() ? 'Super Admin' : 'Settings' ?></div><?php endif; ?>
    <?php if (can('email')) echo $link('resend-key.php', 'resend', '🔑 Resend API Key' . (resend_key()[0] === '' ? '<b class="badge" title="No key yet">!</b>' : '')) . $link('email.php', 'email', '📧 Email Settings'); ?>
    <?php if (is_super()) echo $link('content.php?page=site', 'site', '⚙️ Site Settings') . $link('users.php', 'users', '👥 Admin Users') . $link('activity.php', 'activity', '🕘 Activity Log') . $link('database.php', 'database', '🗄️ Database & Backup'); ?>
    <?php endif; ?>
    <div class="side-label">Me</div>
    <?= $link('account.php', 'account', '🔐 My Account') ?>
    <form method="post" action="logout.php"><?= csrf_field() ?><button class="side-btn">🚪 Logout</button></form>
  </nav>
</aside>
<div class="main">
  <header class="topbar"><button class="menu-btn" onclick="document.getElementById('side').classList.toggle('open')">☰</button>
    <h1><?= e($title) ?></h1>
    <div class="tb-right"><button class="theme-toggle" id="themeToggle" type="button" title="Dark / Light mode" aria-label="Switch between dark and light mode"><span>☀️</span><span>🌙</span><i></i></button><?php if (can('leads')): ?><span class="bell" title="New enquiries">🔔<b id="newCount" data-n="<?= $total ?>"><?= $total ?></b></span><?php endif; ?><span class="who">👤 <?= e(me()['name'] ?: me()['username']) ?> <small class="role <?= is_super() ? 'super' : '' ?>"><?= is_super() ? 'Super Admin' : 'Admin' ?></small></span></div>
  </header>
  <div class="content"><?php flash();
}
function admin_footer() { ?>
  </div></div></div>
<div id="toast" class="toast"></div>
<script>
// poll for new enquiries every 30 seconds
(function(){const el=document.getElementById('newCount');if(!el)return;setInterval(async()=>{try{const r=await fetch('poll.php',{credentials:'same-origin'});const d=await r.json();const old=+el.dataset.n;
if(d.new>old){const t=document.getElementById('toast');t.innerHTML='🐝 '+(d.new-old)+' new enquiry received! <a href="leads.php">View</a>';t.classList.add('show');setTimeout(()=>t.classList.remove('show'),8000);}
el.dataset.n=d.new;el.textContent=d.new;document.title=document.title.replace(/^\(\d+\)\s*/,'');if(d.new)document.title='('+d.new+') '+document.title;}catch(e){}},30000);})();
document.getElementById('themeToggle').addEventListener('click',()=>{const r=document.documentElement,t=r.getAttribute('data-theme')==='dark'?'light':'dark';r.setAttribute('data-theme',t);try{localStorage.setItem('bp-theme',t)}catch(e){}});
document.querySelectorAll('[data-confirm]').forEach(b=>b.addEventListener('click',e=>{if(!confirm(b.dataset.confirm))e.preventDefault();}));
</script></body></html><?php
}

/* The PHP call that sends an admission enquiry, shown with the real From / To */
function resend_preview(): string {
    [$key] = resend_key(); $q = fn($id, $v) => "<s>'<span" . ($id ? ' data-out="' . $id . '"' : '') . '>' . e($v) . "</span>'</s>";
    return '<div class="code-prev"><div class="cp-head"><i></i><i></i><i></i><em>How an admission enquiry is sent</em></div><pre>Resend::client(' . $q('', $key !== '' ? mask_key($key) : 're_xxxxxxxxx') . ")\n  -&gt;emails-&gt;send([\n    'from'     =&gt; " . $q('from', admission_from())
        . ",\n    'to'       =&gt; " . $q('to', setting('to_admission', setting('admin_email', site('email')))) . ",\n    'subject'  =&gt; " . $q('', 'New Admission Enquiry — Parent name') . ",\n    'html'     =&gt; \$enquiryEmail,\n    'reply_to' =&gt; " . $q('', 'parent@email.com') . ",\n  ]);</pre></div>";
}
function key_input(bool $required = false): string {
    return '<div class="key-in"><input name="resend_key" type="password" autocomplete="new-password" spellcheck="false" placeholder="re_xxxxxxxxxxxxxxxxxxxx" aria-label="Resend API key"' . ($required ? ' required' : '') . '><button type="button" class="btn btn-sm" title="Show / hide" aria-label="Show or hide the key" onclick="var i=this.previousElementSibling;i.type=i.type===\'password\'?\'text\':\'password\'">👁</button></div>';
}

/* Picture field: preview, upload button and path (used in Page Content and School Locations) */
function image_input(string $name, string $val, string $label, string $help = ''): string {
    $src = img_ok($val) ? (preg_match('#^https://#i', $val) ? $val : '../' . $val) : '';
    return '<div class="f-img"><span class="lbl">' . e($label) . '</span><div class="imgbox"><img src="' . e($src) . '" alt=""' . ($src === '' ? ' hidden' : '') . '>
      <div><input name="' . e($name) . '" value="' . e($val) . '" placeholder="No picture" data-img aria-label="' . e($label) . '">
      <label class="btn btn-sm up">📤 Upload<input type="file" accept="image/png,image/jpeg,image/webp,image/gif" data-upload hidden></label> <button type="button" class="btn btn-sm" data-clear>Clear</button></div></div>'
      . ($help !== '' ? '<small class="help">' . e($help) . '</small>' : '') . '</div>';
}

/* Show / hide switch of a home page section, used on the Gallery and Blog pages */
function home_switch(string $key, string $what): string {
    $on = con($key);
    return '<form method="post" class="card switch-card">' . csrf_field() . '<input type="hidden" name="action" value="home"><input type="hidden" name="on" value="' . ($on ? '0' : '1') . '"><div><b>' . ($on ? '🟢 ' . $what . ' are shown on the home page' : '⚪ ' . $what . ' are hidden on the home page') . '</b><small class="help">All sections can be switched in Page Content → Home Page.</small></div><button class="btn ' . ($on ? '' : 'btn-green') . '">' . ($on ? 'Hide the section' : 'Show the section') . '</button></form>';
}
function save_home_switch(string $key): void {
    save_content($key, ($_POST['on'] ?? '') === '1' ? null : '0', me()['username']);
    log_action((($_POST['on'] ?? '') === '1' ? 'Showed' : 'Hid') . ' a home page section: ' . $key);
    flash(($_POST['on'] ?? '') === '1' ? 'The section is shown on the home page.' : 'The section is hidden on the home page.');
}
function need_table(string $t, string $title, string $nav): void {
    if (table_ready($t)) return;
    admin_header($title, $nav);
    echo '<div class="card"><h3>🗄️ One database step is needed</h3><p class="muted">In phpMyAdmin choose your database, click <b>Import</b> and select <code>update-gallery-blog.sql</code>. Your schools, enquiries and settings are not touched.</p></div>';
    admin_footer(); exit;
}
