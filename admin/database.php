<?php
require_once __DIR__ . '/_inc.php';
require_once __DIR__ . '/../includes/sql_export.php';
require_admin('super');
check_post();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    log_action('Downloaded a database backup');
    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="bestpreschool-backup-' . date('Y-m-d-Hi') . '.sql"');
    echo '-- Backup of ' . str_replace(["\r", "\n"], ' ', site('name')) . ', ' . now() . "\n-- Importing it REPLACES everything in the database.\n";
    sql_export(function ($s) { echo $s; }, true, ['login_attempts']);
    exit;
}
$names = ['admins' => 'Admin accounts', 'locations' => 'School locations', 'leads' => 'Enquiries', 'settings' => 'Email and system settings', 'site_content' => 'Changed texts, menus and pictures', 'gallery' => 'Photos and videos', 'blog_posts' => 'Blog posts', 'activity_log' => 'Activity log'];
admin_header('Database & Backup', 'database');
?>
<div class="grid2">
  <div class="card"><h3>🗄️ Database</h3>
    <p class="muted" style="margin-bottom:12px">Connected to MySQL (<?= e(DB_NAME) ?>).</p>
    <table class="kv"><?php foreach ($names as $t => $n) if (table_ready($t)) echo '<tr><th>' . e($n) . '</th><td>' . (int)db()->query("SELECT COUNT(*) FROM $t")->fetchColumn() . '</td></tr>'; ?></table></div>
  <div class="card"><h3>💾 Backup</h3>
    <p class="muted" style="margin-bottom:12px">Downloads everything as one .sql file for phpMyAdmin. Pictures are not inside it: also copy the <code>uploads</code> folder.</p>
    <div class="flash warn">Keep this file private. It contains parents' details and the email API key.</div>
    <form method="post"><?= csrf_field() ?><button class="btn btn-green">⬇ Download backup</button></form></div>
</div>
<?php admin_footer(); ?>
