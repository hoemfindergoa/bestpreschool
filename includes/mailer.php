<?php
/* Email sending. The method is chosen in Admin → Email Settings:
     resend — Resend HTTPS API (same set-up as the Motherhood website). Only the API key is needed.
     smtp   — your own mailbox, through PHPMailer
     mail   — the server's PHP mail()
   send_mail() returns [true, ''] or [false, 'reason']. */

const MAIL_TYPES = ['admission' => 'Admission Enquiry', 'franchise' => 'Franchise Application', 'contact' => 'Contact Message',
    'notify' => 'Opening Shortly Interest', 'school' => 'School Partnership', 'brand' => 'Brand Partnership'];

function mail_list(string $raw): array {
    return array_values(array_unique(array_filter(preg_split('/[,;\s]+/', $raw), fn($a) => (bool)filter_var($a, FILTER_VALIDATE_EMAIL))));
}
function mail_from_name(): string { return setting('mail_from_name', site('name')); }

/* The key in use and where it is saved: ['re_…', 'admin' | 'config'] */
function resend_key(): array {
    if (setting('resend_key') !== '') return [setting('resend_key'), 'admin'];
    $k = defined('RESEND_API_KEY') ? trim((string)RESEND_API_KEY) : '';
    return $k !== '' ? [$k, 'config'] : ['', ''];
}
function mask_key(string $k): string { return $k === '' ? '' : (strlen($k) > 14 ? substr($k, 0, 5) . str_repeat('•', 8) . substr($k, -4) : str_repeat('•', 8)); }
function resend_from(): string { return setting('resend_from', defined('RESEND_FROM') && RESEND_FROM !== '' ? (string)RESEND_FROM : site('email')); }
/* Admission enquiries (and their thank-you email) may have their own Resend sender */
function admission_from(): string { return setting('resend_adm_from', resend_from()); }
function lead_from(string $type): string { return in_array($type, ['admission', 'notify'], true) ? admission_from() : ''; }

function send_mail(string $to, string $subject, string $html, string $replyTo = '', string $resendFrom = ''): array {
    $list = mail_list($to);
    if (!$list) return [false, 'No valid recipient email address.'];
    $subject = trim(preg_replace('/[\r\n]+/', ' ', $subject));
    if (!filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $replyTo = '';
    $text = trim(html_entity_decode(strip_tags(str_replace(['<br>', '<br />', '</tr>', '</p>', '</h2>', '</div>'], "\n", $html)), ENT_QUOTES, 'UTF-8'));
    $method = setting('mail_method', 'resend');
    try {
        if ($method === 'resend') return resend_send($list, $subject, $html, $text, $replyTo, $resendFrom ?: resend_from());
        return phpmailer_send($method, $list, $subject, $html, $text, $replyTo);
    } catch (Throwable $ex) {
        return [false, $ex->getMessage()];
    }
}

/* POST https://api.resend.com/emails */
function resend_send(array $to, string $subject, string $html, string $text, string $replyTo, string $from): array {
    [$key] = resend_key();
    if ($key === '') return [false, 'Resend API key is missing. Add it in Email Settings.'];
    if (!function_exists('curl_init')) return [false, 'The PHP "curl" extension is switched off on this server. Enable it in the hosting panel, or use SMTP.'];
    $body = ['from' => '"' . str_replace(['"', "\r", "\n"], '', mail_from_name()) . '" <' . $from . '>', 'to' => $to, 'subject' => $subject, 'html' => $html, 'text' => $text];
    if ($replyTo !== '') $body['reply_to'] = $replyTo;
    $ch = curl_init(defined('RESEND_API_URL') ? RESEND_API_URL : 'https://api.resend.com/emails');
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $key, 'Content-Type: application/json', 'User-Agent: BestPreschool-Website/2.0'],
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 10]);
    $resp = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($code >= 200 && $code < 300) return [true, ''];
    $j = json_decode($resp, true);
    $msg = is_array($j) ? (string)($j['message'] ?? $j['error'] ?? '') : '';
    if ($code === 401) $msg = ($msg ?: 'API key rejected') . ' — check the API key.';
    elseif ($code === 403 || $code === 422) $msg = ($msg ?: 'Not allowed') . ' — check the API key, and that the domain of ' . $from . ' is verified in Resend.';
    return [false, 'Resend' . ($code ? " ($code)" : '') . ': ' . ($msg ?: $err ?: 'Unknown error')];
}

function phpmailer_send(string $method, array $to, string $subject, string $html, string $text, string $replyTo): array {
    require_once __DIR__ . '/PHPMailer/Exception.php';
    require_once __DIR__ . '/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/PHPMailer/SMTP.php';
    $m = new PHPMailer\PHPMailer\PHPMailer(true);
    $m->CharSet = 'UTF-8';
    $m->Timeout = 20;
    if ($method === 'smtp') {
        if (setting('smtp_host') === '') return [false, 'SMTP host is empty. Fill in the SMTP settings.'];
        $m->isSMTP();
        $m->Host = setting('smtp_host');
        $m->Port = (int)setting('smtp_port', '465');
        $sec = setting('smtp_secure', 'ssl');
        $m->SMTPSecure = $sec === 'none' ? '' : $sec;
        $m->SMTPAutoTLS = $sec !== 'none';
        $m->SMTPAuth = setting('smtp_user') !== '';
        $m->Username = setting('smtp_user');
        $m->Password = setting('smtp_pass');
    } else {
        $m->isMail();
    }
    $m->setFrom(setting('mail_from', site('email')), mail_from_name());
    foreach ($to as $a) $m->addAddress($a);
    if ($replyTo !== '') $m->addReplyTo($replyTo);
    $m->isHTML(true);
    $m->Subject = $subject;
    $m->Body = $html;
    $m->AltBody = $text;
    $m->send();
    return [true, ''];
}

/* Who receives an enquiry: the address for that form (if set), the main address(es) otherwise */
function lead_recipients(array $lead): array {
    $own = ['admission' => 'to_admission', 'notify' => 'to_admission', 'franchise' => 'to_franchise', 'school' => 'to_partner', 'brand' => 'to_partner'][$lead['type']] ?? '';
    $to = $own !== '' ? mail_list(setting($own)) : [];
    $to = $to ?: mail_list(setting('admin_email', site('email')));
    return array_values(array_unique(array_merge($to, mail_list(setting('mail_admin')))));
}

/* Emails one enquiry and remembers the result. Used by the website forms and by "Resend" in the admin. */
function email_lead(int $id, bool $force = false): array {
    $st = db()->prepare('SELECT * FROM leads WHERE id=?');
    $st->execute([$id]);
    if (!$l = $st->fetch()) return [false, 'Enquiry not found.'];
    if (!$force && setting('mail_enabled', '1') !== '1') return [false, 'Emailing enquiries is switched off.'];
    $type = MAIL_TYPES[$l['type']] ?? 'Enquiry';
    $to = lead_recipients($l);
    if (setting('mail_school', '1') === '1' && $l['location_id']) {
        $s = db()->prepare('SELECT email FROM locations WHERE id=?');
        $s->execute([$l['location_id']]);
        $to = array_merge($to, mail_list((string)$s->fetchColumn()));
    }
    $html = lead_email_html("New $type", ['Enquiry #' => $l['id'], 'Type' => $type, 'Name' => $l['name'], 'Phone' => $l['phone'], 'Email' => $l['email'],
        'School Location' => $l['location_label'], 'City' => $l['city'], 'Child Name' => $l['child_name'], 'Child Age' => $l['child_age'],
        ($l['type'] === 'franchise' ? 'Brand' : 'Program') => $l['program'], 'Investment' => $l['investment'], 'Details' => $l['extra'], 'Message' => $l['message']], $l['created_at']);
    [$ok, $err] = send_mail(implode(',', $to), "New $type — " . ($l['type'] === 'franchise' && $l['program'] ? $l['program'] . ' — ' : '') . $l['name'], $html, (string)$l['email'], lead_from($l['type']));
    if ($ok !== (setting('mail_last_error') === '')) set_setting('mail_last_error', $ok ? '' : date('d M Y, h:i A') . ' — ' . mb_substr($err, 0, 400));
    db()->prepare('UPDATE leads SET mail_status=?, mail_info=? WHERE id=?')->execute([$ok ? 'sent' : 'failed', $ok ? implode(', ', array_unique($to)) . ' · ' . date('d M Y, h:i A') : mb_substr($err, 0, 500), $id]);
    return [$ok, $err];
}

/* Thank-you email to the visitor */
function email_visitor(array $l): void {
    if ($l['email'] === '' || setting('autoreply', '1') !== '1') return;
    $x = ['name' => $l['name'], 'type' => strtolower(MAIL_TYPES[$l['type']] ?? 'enquiry')];
    $html = '<div style="font-family:Arial,sans-serif;padding:24px;background:#fff8e1"><div style="max-width:560px;margin:auto;background:#fff;border-radius:18px;padding:26px">
      <h2 style="color:#3b5bdb;margin-top:0">' . t('em_h', $x) . '</h2><p style="color:#333;line-height:1.6">' . tb('em_body', $x) . '</p>'
      . ($l['location_label'] ? '<p style="color:#333"><b>School:</b> ' . e($l['location_label']) . '</p>' : '')
      . '<p style="color:#888;font-size:13px">' . t('em_sign', $x) . '</p></div></div>';
    [$ok, $err] = send_mail($l['email'], c('em_subject', $x), $html, '', lead_from($l['type']));
    if (!$ok) error_log('Thank-you email: ' . $err);
}

/* Pretty HTML email used for admin alerts */
function lead_email_html(string $title, array $rows, string $when = ''): string {
    $tr = '';
    foreach ($rows as $k => $v) {
        if ($v === '' || $v === null) continue;
        $tr .= '<tr><td style="padding:10px 14px;background:#f4f6ff;font-weight:700;color:#1b2a8a;width:38%;border-bottom:1px solid #e3e7ff">' . e($k) .
               '</td><td style="padding:10px 14px;border-bottom:1px solid #e3e7ff;color:#222">' . nl2br(e($v)) . '</td></tr>';
    }
    return '<div style="font-family:Arial,sans-serif;background:#fff8e1;padding:24px">
      <div style="max-width:620px;margin:auto;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,.08)">
        <div style="background:#3b5bdb;color:#fff;padding:22px 26px"><div style="font-size:13px;opacity:.85">' . t('site_name') . '</div>
        <div style="font-size:22px;font-weight:800;margin-top:4px">🐝 ' . e($title) . '</div></div>
        <table style="width:100%;border-collapse:collapse;font-size:14px">' . $tr . '</table>
        <div style="padding:16px 26px;font-size:12px;color:#777">Received on ' . date('d M Y, h:i A', $when ? strtotime($when) : time()) . ' — log in to the admin panel to manage this enquiry.</div>
      </div></div>';
}
