<?php
require_once __DIR__ . '/_inc.php';
require_admin('leads_export');
log_action('Downloaded enquiries (CSV)');
$type = isset(LEAD_TYPES[$_GET['type'] ?? '']) ? $_GET['type'] : '';
$status = isset(LEAD_STATUSES[$_GET['status'] ?? '']) ? $_GET['status'] : '';
$q = trim($_GET['q'] ?? '');
$from = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['from'] ?? '') ? $_GET['from'] : '';
$to = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['to'] ?? '') ? $_GET['to'] : '';
$where = []; $args = [];
if ($type) { $where[] = 'type=?'; $args[] = $type; }
if ($status) { $where[] = 'status=?'; $args[] = $status; }
if (in_array($_GET['mail'] ?? '', ['sent', 'failed'], true)) { $where[] = 'mail_status=?'; $args[] = $_GET['mail']; }
if ($q !== '') { $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR city LIKE ? OR location_label LIKE ? OR child_name LIKE ?)'; array_push($args, ...array_fill(0, 6, "%$q%")); }
if ($from) { $where[] = 'created_at >= ?'; $args[] = "$from 00:00:00"; }
if ($to) { $where[] = 'created_at <= ?'; $args[] = "$to 23:59:59"; }
$st = db()->prepare('SELECT * FROM leads ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY id DESC');
$st->execute($args);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="enquiries-' . ($type ?: 'all') . '-' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows ₹ correctly
fputcsv($out, ['ID', 'Type', 'Name', 'Phone', 'Email', 'City', 'School Location', 'Child Name', 'Child Age', 'Program/Brand/Category', 'Investment', 'Details', 'Message', 'Status', 'Notes', 'Received']);
$safe = fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v; // stop spreadsheet formula injection
foreach ($st as $r) {
    fputcsv($out, array_map($safe, [$r['id'], LEAD_TYPES[$r['type']][0] ?? $r['type'], $r['name'], $r['phone'], $r['email'], $r['city'], $r['location_label'], $r['child_name'],
        $r['child_age'], $r['program'], $r['investment'], $r['extra'], $r['message'], LEAD_STATUSES[$r['status']] ?? $r['status'], $r['notes'], $r['created_at']]));
}
