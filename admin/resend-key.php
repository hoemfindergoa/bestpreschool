<?php
/* One simple page to add, replace, remove and test the Resend API key (same idea as on the Motherhood website). */
require_once __DIR__ . '/_inc.php';
require_admin('email');
check_post();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? 'save';
    $back = ($_POST['from'] ?? '') === 'dashboard' ? 'dashboard.php' : 'resend-key.php';
    $k = is_string($_POST['resend_key'] ?? null) ? trim($_POST['resend_key']) : '';
    if ($op === 'remove') {
        set_setting('resend_key', ''); log_action('Removed the Resend API key'); flash('The API key was removed.');
    } elseif ($op !== 'test' && !preg_match('/^re_[A-Za-z0-9_\-]{8,}$/', $k)) {
        flash('That does not look like a Resend API key. It starts with re_ — copy it from resend.com → API Keys.', 'err');
    } else {
        if ($op !== 'test') { set_setting('resend_key', $k); set_setting('mail_method', 'resend'); set_setting('mail_last_error', ''); log_action('Saved a new Resend API key'); }
        if ($op === 'save') flash('Resend API key saved. All website emails now use it.');
        else {
            $to = setting('to_admission', setting('admin_email', site('email')));
            [$ok, $err] = send_mail($to, 'Test email — ' . site('name'), lead_email_html('Resend is connected', ['From' => admission_from(), 'To' => $to, 'Sent by' => me()['name'] ?: me()['username']]), '', admission_from());
            flash($ok ? 'Test email sent to ' . $to . '. Check the inbox, and the Spam folder the first time.' : 'The test email failed. ' . $err, $ok ? 'ok' : 'err');
        }
    }
    header('Location: ' . $back); exit;
}
[$key, $src] = resend_key();
admin_header('Resend API Key', 'resend');
?>
<div class="grid2">
  <div class="card">
    <h3>🔑 Resend API key</h3>
    <p class="muted small" style="margin-bottom:12px">Every email from the website is sent with this key: enquiries and thank-you emails.</p>
    <?php if ($key !== ''): ?><div class="flash">API key in use: <code><?= e(mask_key($key)) ?></code> <?= $src === 'admin' ? '(saved here)' : '(from config.php)' ?></div>
    <?php else: ?><div class="flash warn">No API key yet. Emails can't be sent until you add one.</div><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <span class="lbl"><?= $key !== '' ? 'Replace the API key' : 'Add your API key' ?></span><?= key_input(true) ?>
      <div class="actions"><button class="btn btn-primary" name="op" value="save">Save API key</button><button class="btn btn-green" name="op" value="save_test">✉️ Save &amp; send test email</button></div>
    </form>
    <?php if ($key !== ''): ?><form method="post" class="actions"><?= csrf_field() ?><button class="btn btn-sm" name="op" value="test">Send a test with the current key</button>
      <?php if ($src === 'admin'): ?><button class="btn btn-sm btn-danger" name="op" value="remove" data-confirm="Remove the saved API key? Emails will stop until a new key is added.">Remove saved key</button><?php endif; ?></form><?php endif; ?>
    <ol class="steps-list"><li>Sign in at <a href="https://resend.com/api-keys" target="_blank" rel="noopener">resend.com → API Keys</a></li><li>Click <b>Create API Key</b>, permission <i>Sending access</i></li><li>Copy the key (starts with <code>re_</code>), paste it above and save</li></ol>
  </div>
  <div class="card"><h3>🎒 Admission enquiry emails</h3><?= resend_preview() ?>
    <p class="muted small" style="margin-top:12px">Change From and To in <a href="email.php">Email Settings</a>. The From address must be on a domain verified in Resend.</p></div>
</div>
<?php admin_footer(); ?>
