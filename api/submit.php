<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/mailer.php';
header('Content-Type: application/json; charset=utf-8');

function out($ok, $msg, $code = 200) { http_response_code($code); echo json_encode(['ok' => $ok, 'message' => $msg]); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 'Invalid request', 405);
if (!csrf_ok($_POST['csrf'] ?? '')) out(false, 'Session expired. Please refresh the page and try again.', 400);
if (!empty($_POST['website'])) out(true, 'Thank you!'); // honeypot for bots

// simple flood protection: 1 submission per 20s per session
if (!empty($_SESSION['last_submit']) && time() - $_SESSION['last_submit'] < 20) out(false, 'Please wait a few seconds before submitting again.', 429);

// ...and at most 10 enquiries in 10 minutes from one address
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$n = db()->prepare('SELECT COUNT(*) FROM leads WHERE ip=? AND created_at >= ?');
$n->execute([$ip, date('Y-m-d H:i:s', time() - 600)]);
if ((int)$n->fetchColumn() >= 10) out(false, 'Too many enquiries were sent from this connection. Please try again in a few minutes or call us.', 429);

$types = MAIL_TYPES;
$type = is_string($_POST['type'] ?? '') ? $_POST['type'] ?? '' : '';
if (!isset($types[$type])) out(false, 'Unknown form type', 400);

$f = fn($k, $max = 160) => mb_substr(trim(strip_tags(is_string($_POST[$k] ?? '') ? $_POST[$k] ?? '' : '')), 0, $max);
$d = [
    'name' => $f('name'), 'phone' => $f('phone', 40), 'email' => $f('email'), 'city' => $f('city'),
    'child_name' => $f('child_name'), 'child_age' => $f('child_age', 40), 'program' => $f('program', 80),
    'investment' => $f('investment', 80), 'message' => $f('message', 3000), 'extra' => $f('extra', 1000),
    'location_id' => (int)($_POST['location_id'] ?? 0),
];

// validation
if (mb_strlen($d['name']) < 2) out(false, 'Please enter your name.', 422);
if (!preg_match('/^[0-9+\-\s]{10,15}$/', $d['phone'])) out(false, 'Please enter a valid 10-digit mobile number.', 422);
if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) out(false, 'Please enter a valid email address.', 422);

if ($type === 'franchise') {
    $inv = ['Cambridge' => 'fr_cam_inv', 'Motherhood' => 'fr_mom_inv'][$f('brand', 20)] ?? '';
    if ($inv === '') out(false, 'Please choose a brand.', 422);
    $d['program'] = brand_full($f('brand', 20));
    $d['investment'] = c($inv);
}

$locLabel = '';
if ($d['location_id']) {
    $st = db()->prepare('SELECT * FROM locations WHERE id=? AND COALESCE(visible,1)=1');
    $st->execute([$d['location_id']]);
    if ($loc = $st->fetch()) {
        $locLabel = brand_full($loc['brand']) . ', ' . $loc['city'] . ', ' . $loc['state'] . ' (' . ($loc['status'] === 'open' ? 'Admission Open' : 'Opening Shortly') . ')';
        if (in_array($type, ['admission', 'notify'])) $type = $loc['status'] === 'open' ? 'admission' : 'notify';
    } else { $d['location_id'] = 0; }
}
if ($type === 'admission' && !$d['location_id']) out(false, 'Please choose a school location.', 422);

$st = db()->prepare('INSERT INTO leads (type,name,phone,email,city,location_id,location_label,child_name,child_age,program,investment,message,extra,status,ip,created_at)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
$st->execute([$type, $d['name'], $d['phone'], $d['email'], $d['city'], $d['location_id'] ?: null, $locLabel, $d['child_name'], $d['child_age'],
              $d['program'], $d['investment'], $d['message'], $d['extra'], 'new', $ip, now()]);
$id = (int)db()->lastInsertId();
$_SESSION['last_submit'] = time();

// The enquiry is already saved, so a mail problem never loses it: the admin sees it as "Not emailed" and can resend.
email_lead($id);
email_visitor(['name' => $d['name'], 'email' => $d['email'], 'type' => $type, 'location_label' => $locLabel]);

out(true, c(in_array($type, ['admission', 'notify', 'franchise'], true) ? 'ok_' . $type : 'ok_other'));
