<?php
require_once __DIR__ . '/_inc.php';
require_admin('email');
check_post();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bad = []; $p = fn($k) => trim((string)(is_string($_POST[$k] ?? '') ? $_POST[$k] ?? '' : ''));
    foreach (['admin_email' => 'Main email(s)', 'to_admission' => 'Admission emails', 'to_franchise' => 'Franchise emails', 'to_partner' => 'Partner emails', 'mail_admin' => 'Admin copy'] as $k => $l) {
        $good = mail_list($p($k)); $typed = array_filter(preg_split('/[,;\s]+/', $p($k)), 'strlen');
        if (count($good) !== count(array_unique($typed)) || ($k === 'admin_email' && !$good)) $bad[] = $l; else set_setting($k, implode(', ', $good));
    }
    foreach (['resend_from' => 'Resend sender', 'resend_adm_from' => 'Admission “From”', 'mail_from' => 'Sender email'] as $k => $l) {
        if ($p($k) !== '' && !filter_var($p($k), FILTER_VALIDATE_EMAIL)) $bad[] = $l; else set_setting($k, $p($k));
    }
    if (!empty($_POST['remove_key'])) set_setting('resend_key', '');
    elseif ($p('resend_key') !== '') { if (preg_match('/^re_[A-Za-z0-9_\-]{8,}$/', $p('resend_key'))) set_setting('resend_key', $p('resend_key')); else $bad[] = 'Resend API key (it starts with re_)'; }
    set_setting('mail_method', in_array($p('mail_method'), ['resend', 'smtp', 'mail'], true) ? $p('mail_method') : 'resend');
    set_setting('mail_from_name', mb_substr(str_replace(["\r", "\n", '"'], '', $p('mail_from_name')), 0, 100));
    set_setting('autoreply', !empty($_POST['autoreply']) ? '1' : '0');
    set_setting('mail_enabled', !empty($_POST['mail_enabled']) ? '1' : '0');
    set_setting('mail_last_error', '');
    set_setting('mail_school', !empty($_POST['mail_school']) ? '1' : '0');
    set_setting('smtp_host', preg_replace('/[^a-z0-9.\-]/i', '', $p('smtp_host')));
    set_setting('smtp_port', (string)max(1, min(65535, (int)$p('smtp_port') ?: 465)));
    set_setting('smtp_secure', in_array($p('smtp_secure'), ['tls', 'ssl', 'none'], true) ? $p('smtp_secure') : 'ssl');
    set_setting('smtp_user', $p('smtp_user'));
    if (($_POST['smtp_pass'] ?? '') !== '') set_setting('smtp_pass', (string)$_POST['smtp_pass']);
    log_action('Updated email settings');
    if ($bad) flash('Please check: ' . implode(', ', $bad) . '. Everything else was saved.', 'err');
    elseif (($_POST['do'] ?? '') === 'test') {
        $to = mail_list($p('test_to')) ? $p('test_to') : setting('admin_email', site('email'));
        [$ok, $err] = send_mail($to, 'Test email — ' . site('name'), lead_email_html('Test email', ['Status' => 'If you can read this, enquiry emails are working! 🎉', 'Sent by' => me()['name'] ?: me()['username'], 'From' => setting('mail_method', 'resend') === 'resend' ? admission_from() : setting('mail_from', site('email')), 'To' => $to]), '', admission_from());
        if (!$ok) set_setting('mail_last_error', date('d M Y, h:i A') . ' — ' . mb_substr($err, 0, 400));
        flash($ok ? 'Saved. A test email was sent to ' . $to . '. Check the inbox, and the Spam folder the first time.' : 'Saved, but the test email failed. ' . $err, $ok ? 'ok' : 'err');
    } else flash('Email settings saved.');
    header('Location: email.php'); exit;
}

[$key, $src] = resend_key();
$m = setting('mail_method', 'resend');
$smtpSaved = setting('smtp_pass') !== '';
$failed = (int)db()->query("SELECT COUNT(*) FROM leads WHERE mail_status='failed'")->fetchColumn();
admin_header('Email Settings', 'email');
?>
<?php if (setting('mail_last_error') !== ''): ?><div class="flash err">Last sending problem: <?= e(setting('mail_last_error')) ?></div><?php endif; ?>
<?php if ($failed && can('leads')): ?><div class="flash warn"><?= $failed ?> enquir<?= $failed === 1 ? 'y was' : 'ies were' ?> not emailed. <a href="leads.php?mail=failed">Open them</a>, tick them and choose “Resend email”.</div><?php endif; ?>
<form method="post" autocomplete="off">
  <?= csrf_field() ?>
  <div class="card">
    <h3>How should emails be sent?</h3>
    <div class="pick">
      <?php foreach (['resend' => ['⚡ Resend', 'Recommended. Works with just an API key.'], 'smtp' => ['📮 SMTP', 'Your own mailbox, e.g. Hostinger or Gmail.'], 'mail' => ['🖥️ Server mail', 'Nothing to set up, but often lands in Spam.']] as $k => $x): ?>
      <label><input type="radio" name="mail_method" value="<?= $k ?>" <?= $m === $k ? 'checked' : '' ?>><span><b><?= $x[0] ?></b><small><?= $x[1] ?></small></span></label>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card" data-box="resend">
    <h3>⚡ Resend</h3>
    <?php if ($key !== ''): ?><div class="flash">🔑 API key in use: <code><?= e(mask_key($key)) ?></code> <?= $src === 'admin' ? '(saved here)' : '(from config.php)' ?></div>
    <?php else: ?><div class="flash warn">🔑 No API key yet. Enquiries are saved in the admin panel, but cannot be emailed until you add one.</div><?php endif; ?>
    <div class="row2">
      <label><?= $key !== '' ? 'Replace the API key' : 'Resend API key' ?><?= key_input() ?>
        <small class="help"><a href="https://resend.com/api-keys" target="_blank" rel="noopener">resend.com → API Keys</a> → Create API Key (Sending access) → copy and paste it here</small></label>
      <label>Send from<input name="resend_from" type="email" value="<?= e(setting('resend_from')) ?>" placeholder="<?= e(defined('RESEND_FROM') ? RESEND_FROM : '') ?>">
        <small class="help">Must be on a domain verified in Resend. Empty = <?= e(defined('RESEND_FROM') ? RESEND_FROM : '') ?></small></label>
    </div>
    <?php if ($src === 'admin'): ?><label class="inline"><input type="checkbox" name="remove_key" value="1"> Remove the saved API key</label><?php endif; ?>
    <div class="adm-mail"><h3>🎒 Admission enquiry emails</h3>
      <p class="muted small" style="margin-bottom:10px">Used for every admission form and every Opening Shortly request. Franchise, partner and contact forms use “Send from” above.</p>
      <div class="row2">
        <label>From<input type="email" name="resend_adm_from" value="<?= e(setting('resend_adm_from')) ?>" placeholder="<?= e(resend_from()) ?>" data-in="from"><small class="help">Must be on a domain verified in Resend</small></label>
        <label>To<input name="to_admission" value="<?= e(setting('to_admission')) ?>" placeholder="Same as main" data-in="to"><small class="help">One or more emails, separated by commas</small></label>
      </div><?= resend_preview() ?></div>
  </div>

  <div class="card" data-box="smtp">
    <h3>📮 SMTP</h3>
    <div class="row2">
      <label>SMTP host<input name="smtp_host" value="<?= e(setting('smtp_host')) ?>" placeholder="smtp.hostinger.com"></label>
      <label>Port<input name="smtp_port" type="number" value="<?= e(setting('smtp_port', '465')) ?>"></label>
      <label>Security<select name="smtp_secure"><?php foreach (['ssl' => 'SSL (465)', 'tls' => 'TLS (587)', 'none' => 'None'] as $k => $v) echo '<option value="' . $k . '"' . (setting('smtp_secure', 'ssl') === $k ? ' selected' : '') . '>' . $v . '</option>'; ?></select></label>
      <label>Username (mailbox email)<input name="smtp_user" value="<?= e(setting('smtp_user')) ?>" autocomplete="off"></label>
    </div>
    <label>Password<input name="smtp_pass" type="password" autocomplete="new-password" placeholder="<?= $smtpSaved ? 'Saved — leave empty to keep' : '' ?>"></label>
  </div>

  <div class="card">
    <h3>📥 Who gets the enquiries?</h3>
    <label>Main email(s)*<input name="admin_email" value="<?= e(setting('admin_email', site('email'))) ?>" required><small class="help">Several addresses: separate with commas</small></label>
    <div class="row2">
      <label>Admin copy <small>(gets every email)</small><input name="mail_admin" value="<?= e(setting('mail_admin')) ?>" placeholder="e.g. owner@gmail.com"></label>
      <label>Franchise applications<input name="to_franchise" value="<?= e(setting('to_franchise')) ?>" placeholder="Same as main"></label>
      <label>School and brand partners<input name="to_partner" value="<?= e(setting('to_partner')) ?>" placeholder="Same as main"></label>
    </div>
    <label class="inline"><input type="checkbox" name="mail_enabled" value="1" <?= setting('mail_enabled', '1') === '1' ? 'checked' : '' ?>> Email every new enquiry</label>
    <label class="inline"><input type="checkbox" name="mail_school" value="1" <?= setting('mail_school', '1') === '1' ? 'checked' : '' ?>> Also email the chosen school (when its email is filled in under School Locations)</label>
    <label class="inline"><input type="checkbox" name="autoreply" value="1" <?= setting('autoreply', '1') === '1' ? 'checked' : '' ?>> Send a thank-you email to the visitor</label>
  </div>

  <div class="card">
    <h3>✍️ Sender</h3>
    <div class="row2">
      <label>Sender name<input name="mail_from_name" value="<?= e(setting('mail_from_name')) ?>" placeholder="<?= t('site_name') ?>"></label>
      <label>Sender email for SMTP and Server mail<input name="mail_from" type="email" value="<?= e(setting('mail_from')) ?>" placeholder="<?= t('site_email') ?>"></label>
    </div>
  </div>

  <div class="save-bar"><button class="btn btn-primary" name="do" value="save">💾 Save</button>
    <input name="test_to" placeholder="Send the test to… (empty = main email)" aria-label="Test email address"><button class="btn btn-green" name="do" value="test">✉️ Save &amp; send test email</button></div>
</form>
<script>
(function(){const f=()=>{const v=document.querySelector('[name=mail_method]:checked').value;document.querySelectorAll('[data-box]').forEach(b=>b.hidden=b.dataset.box!==v);};
document.querySelectorAll('[name=mail_method]').forEach(r=>r.addEventListener('change',f));f();
document.querySelectorAll('[data-in]').forEach(i=>i.addEventListener('input',()=>{const o=document.querySelector('[data-out="'+i.dataset.in+'"]');if(o)o.textContent=i.value||i.placeholder;}));})();
</script>
<?php admin_footer(); ?>
