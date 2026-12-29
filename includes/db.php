<?php
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

function db_fail(string $title, string $msg): void {
    http_response_code(500);
    exit('<!DOCTYPE html><meta charset="utf-8"><div style="font-family:sans-serif;max-width:560px;margin:60px auto"><h1>' . $title . '</h1><p>' . $msg . '</p></div>');
}

/* All tables: name => [column => definition]. Used for the backup download. */
function table_defs(): array {
    return [
        'admins' => ['id' => 'PK', 'username' => 'VARCHAR(60) UNIQUE', 'password' => 'VARCHAR(255)', 'email' => 'VARCHAR(160)', 'created_at' => 'VARCHAR(20)',
            'name' => 'VARCHAR(120)', 'role' => "VARCHAR(20) DEFAULT 'admin'", 'permissions' => 'TEXT', 'active' => 'INT DEFAULT 1', 'must_change' => 'INT DEFAULT 0', 'last_login' => 'VARCHAR(20)'],
        'locations' => ['id' => 'PK', 'brand' => 'VARCHAR(60) NOT NULL', 'status' => 'VARCHAR(10) NOT NULL', 'city' => 'VARCHAR(160) NOT NULL', 'state' => 'VARCHAR(80) NOT NULL',
            'phone' => 'VARCHAR(160)', 'address' => 'TEXT', 'sort_order' => 'INT DEFAULT 0', 'created_at' => 'VARCHAR(20)',
            'email' => 'VARCHAR(160)', 'map_url' => 'TEXT', 'photo' => 'VARCHAR(255)', 'about' => 'TEXT', 'programs' => 'VARCHAR(255)', 'visible' => 'INT DEFAULT 1', 'updated_at' => 'VARCHAR(20)'],
        'leads' => ['id' => 'PK', 'type' => 'VARCHAR(20) NOT NULL', 'name' => 'VARCHAR(160)', 'phone' => 'VARCHAR(40)', 'email' => 'VARCHAR(160)', 'city' => 'VARCHAR(160)',
            'location_id' => 'INT', 'location_label' => 'VARCHAR(255)', 'child_name' => 'VARCHAR(160)', 'child_age' => 'VARCHAR(40)', 'program' => 'VARCHAR(80)',
            'investment' => 'VARCHAR(80)', 'message' => 'TEXT', 'extra' => 'TEXT', 'status' => "VARCHAR(20) DEFAULT 'new'", 'notes' => 'TEXT', 'ip' => 'VARCHAR(60)', 'created_at' => 'VARCHAR(20)',
            'mail_status' => 'VARCHAR(10)', 'mail_info' => 'TEXT'],
        'settings' => ['k' => 'VARCHAR(60) PRIMARY KEY', 'v' => 'TEXT'],
        'site_content' => ['k' => 'VARCHAR(80) PRIMARY KEY', 'v' => 'MEDIUMTEXT', 'updated_by' => 'VARCHAR(60)', 'updated_at' => 'VARCHAR(20)'],
        'gallery' => ['id' => 'PK', 'kind' => "VARCHAR(10) DEFAULT 'photo'", 'title' => 'VARCHAR(160)', 'image' => 'VARCHAR(255)', 'video' => 'VARCHAR(255)', 'location_id' => 'INT',
            'on_home' => 'INT DEFAULT 1', 'visible' => 'INT DEFAULT 1', 'sort_order' => 'INT DEFAULT 0', 'created_at' => 'VARCHAR(20)'],
        'blog_posts' => ['id' => 'PK', 'slug' => 'VARCHAR(180) UNIQUE', 'title' => 'VARCHAR(200)', 'category' => 'VARCHAR(80)', 'summary' => 'TEXT', 'body' => 'MEDIUMTEXT', 'image' => 'VARCHAR(255)',
            'author' => 'VARCHAR(120)', 'visible' => 'INT DEFAULT 1', 'created_at' => 'VARCHAR(20)', 'updated_at' => 'VARCHAR(20)'],
        'activity_log' => ['id' => 'PK', 'username' => 'VARCHAR(60)', 'action' => 'VARCHAR(255)', 'ip' => 'VARCHAR(60)', 'created_at' => 'VARCHAR(20)'],
        'login_attempts' => ['id' => 'PK', 'ip' => 'VARCHAR(60)', 'username' => 'VARCHAR(60)', 'at' => 'INT'],
    ];
}

function create_table_sql(string $t): string {
    $cols = [];
    foreach (table_defs()[$t] as $c => $d) $cols[] = "  $c " . ($d === 'PK' ? 'INT AUTO_INCREMENT PRIMARY KEY' : $d);
    return "CREATE TABLE IF NOT EXISTS $t (\n" . implode(",\n", $cols) . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
}

/* MySQL connection. The tables come from bestpreschool.sql, imported by hand in phpMyAdmin. */
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $help = 'Please check <b>DB_HOST, DB_NAME, DB_USER</b> and <b>DB_PASS</b> in <code>config.php</code>.';
    if (trim((string)DB_NAME) === '') db_fail('Database details are missing', $help);
    $host = DB_HOST; $port = '';
    if (preg_match('/^(.+):(\d+)$/', $host, $m)) { $host = $m[1]; $port = ';port=' . $m[2]; }
    try {
        $p = new PDO("mysql:host=$host$port;dbname=" . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    } catch (PDOException $ex) {
        error_log('DB connection: ' . $ex->getMessage());
        db_fail('Database connection failed', $help);
    }
    try { $p->query('SELECT k FROM site_content LIMIT 1'); }
    catch (PDOException $ex) { db_fail('The database is empty', 'The connection works. Now open <b>phpMyAdmin</b>, choose this database, click <b>Import</b> and select <code>bestpreschool.sql</code>.'); }
    return $pdo = $p;
}

function now(): string { return date('Y-m-d H:i:s'); }

/* ---------- settings (email + system) ---------- */
function setting(string $k, $default = '') {
    if (!isset($GLOBALS['__settings'])) $GLOBALS['__settings'] = db()->query('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    return ($GLOBALS['__settings'][$k] ?? '') !== '' ? $GLOBALS['__settings'][$k] : $default;
}
function set_setting(string $k, string $v): void {
    $pdo = db();
    $pdo->prepare('DELETE FROM settings WHERE k=?')->execute([$k]);
    $pdo->prepare('INSERT INTO settings (k,v) VALUES (?,?)')->execute([$k, $v]);
    unset($GLOBALS['__settings']);
}

/* ---------- admin permissions ---------- */
const PERMISSIONS = [
    'leads'          => ['Enquiries — view, change status, notes', 'Admissions, franchise, partner and contact enquiries'],
    'leads_export'   => ['Enquiries — download CSV', ''],
    'leads_delete'   => ['Enquiries — delete', ''],
    'schools'        => ['School Locations — add and edit', 'Status, phone, address, photo, details'],
    'schools_delete' => ['School Locations — delete and replace all', ''],
    'content'        => ['Page Content — texts, pictures, FAQs', 'Every page of the website'],
    'gallery'        => ['Photos & Videos — add, hide, delete', 'Also show or hide the section on the home page'],
    'blog'           => ['Blog — write, hide, delete', 'Also show or hide the section on the home page'],
    'menu'           => ['Header Menu & Footer links', ''],
    'email'          => ['Email Settings — Resend, SMTP', 'Gives access to change the API key and who receives enquiries'],
];
const DEFAULT_PERMS = ['leads', 'leads_export', 'schools', 'content', 'gallery', 'blog'];

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_ok($t): bool { return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t); }

/* Schools shown on the website. The admin passes true to also get hidden ones. */
function all_locations(bool $withHidden = false): array {
    return db()->query('SELECT * FROM locations ' . ($withHidden ? '' : 'WHERE COALESCE(visible,1)=1 ') . 'ORDER BY status ASC, sort_order ASC, id ASC')->fetchAll();
}
/* Web address of a school's page, made from its full name and city:
   little-dreamers-at-cambridge-preschool-and-daycare-mohali (the .htaccess file sends it to school.php) */
function school_slugs(): array {
    static $map = null;
    if ($map !== null) return $map;
    $map = []; $used = [];
    $all = all_locations(true);
    usort($all, fn($a, $b) => (int)$a['id'] <=> (int)$b['id']);
    foreach ($all as $l) {
        $s = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(brand_full($l['brand']) . ' ' . $l['city'])), '-') ?: 'school';
        if (isset($used[$s])) $s .= '-' . (int)$l['id']; // two schools with the same name
        $used[$s] = 1; $map[(int)$l['id']] = $s;
    }
    return $map;
}
function school_url(int $id): string { return school_slugs()[$id] ?? 'school.php?id=' . $id; }
function first_phone(string $p): string {
    $p = preg_split('/\s*(\|\||\/)\s*/', $p)[0] ?? '';
    return preg_replace('/[^0-9+]/', '', $p);
}

/* Links typed in the admin: page links, http(s), tel, mailto and # only (no javascript:). */
function safe_url(string $u): string {
    $u = trim($u);
    if ($u === '') return '#';
    if (preg_match('/^(https?:\/\/|mailto:|tel:|#|\/(?!\/))/i', $u)) return $u;
    return preg_match('/^[a-z0-9_\-]+[a-z0-9_\-\/.]*([?#].*)?$/i', $u) ? $u : '#';
}

require_once __DIR__ . '/content.php';
require_once __DIR__ . '/media.php';
