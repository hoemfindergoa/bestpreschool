<?php
/* Preschool ERP page. Everything is in this one file: text, design, form and email.
   Enquiries are emailed to the address set in Admin > Email Settings and saved under Contact Messages. */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';

$erpFeat = [['Student Records', 'people', '#3b5bdb'], ['Staff Records', 'heart', '#ff4d8d'], ['Student & Staff Attendance', 'clock', '#22b07d'], ['Class Management', 'blocks', '#ffb020'],
    ['Fee Management', 'bag', '#9775fa'], ['Parent Communication', 'mail', '#1fa7f0'], ['Expense Management', 'chart', '#ff6b4a']];
$erpSizes = ['Up to 50', '51 to 100', '101 to 200', 'More than 200', 'Not started yet'];

$erpErr = '';
$erpIn = [];
foreach (['school' => 160, 'name' => 160, 'phone' => 40, 'email' => 160, 'city' => 160, 'students' => 40, 'message' => 3000] as $k => $max)
    $erpIn[$k] = mb_substr(trim(strip_tags(is_string($_POST[$k] ?? '') ? $_POST[$k] ?? '' : '')), 0, $max);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $n = db()->prepare('SELECT COUNT(*) FROM leads WHERE ip=? AND created_at >= ?');
    $n->execute([$ip, date('Y-m-d H:i:s', time() - 600)]);
    if (!in_array($erpIn['students'], $erpSizes, true)) $erpIn['students'] = '';
    if (!csrf_ok($_POST['csrf'] ?? '')) $erpErr = 'The page was open for too long. Please send the form again.';
    elseif (!empty($_POST['website'])) { header('Location: erp.php?sent=1#erp-form', true, 303); exit; } // bots
    elseif (mb_strlen($erpIn['school']) < 2) $erpErr = 'Please enter your preschool name.';
    elseif (mb_strlen($erpIn['name']) < 2) $erpErr = 'Please enter your name.';
    elseif (!preg_match('/^[0-9+\-\s]{10,15}$/', $erpIn['phone'])) $erpErr = 'Please enter a valid 10-digit mobile number.';
    elseif ($erpIn['email'] !== '' && !filter_var($erpIn['email'], FILTER_VALIDATE_EMAIL)) $erpErr = 'Please enter a valid email address.';
    elseif ($erpIn['city'] === '') $erpErr = 'Please enter your city.';
    elseif ((int)$n->fetchColumn() >= 10) $erpErr = 'Too many enquiries were sent from this connection. Please try again in a few minutes or call us.';
    else {
        // saved first, so an enquiry is never lost if the email fails
        db()->prepare('INSERT INTO leads (type,name,phone,email,city,program,message,extra,status,ip,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
            ->execute(['contact', $erpIn['name'], $erpIn['phone'], $erpIn['email'], $erpIn['city'], 'Preschool ERP Enquiry', $erpIn['message'],
                'Preschool: ' . $erpIn['school'] . ($erpIn['students'] !== '' ? "\nStudents: " . $erpIn['students'] : ''), 'new', $ip, now()]);
        $id = (int)db()->lastInsertId();
        if (setting('mail_enabled', '1') === '1') {
            $to = lead_recipients(['type' => 'contact']);
            [$ok, $why] = send_mail(implode(',', $to), 'New ERP Enquiry — ' . $erpIn['name'], lead_email_html('New ERP Enquiry', ['Enquiry #' => $id, 'Preschool Name' => $erpIn['school'], 'Name' => $erpIn['name'],
                'Phone' => $erpIn['phone'], 'Email' => $erpIn['email'], 'City' => $erpIn['city'], 'Number of Students' => $erpIn['students'], 'Message' => $erpIn['message']]), $erpIn['email']);
            db()->prepare('UPDATE leads SET mail_status=?, mail_info=? WHERE id=?')->execute([$ok ? 'sent' : 'failed', $ok ? implode(', ', $to) . ' · ' . date('d M Y, h:i A') : mb_substr($why, 0, 500), $id]);
        }
        email_visitor(['name' => $erpIn['name'], 'email' => $erpIn['email'], 'type' => 'erp', 'location_label' => '']);
        header('Location: erp.php?sent=1#erp-form', true, 303); exit;
    }
}

$page_title = 'Smart Preschool ERP Software | Best Preschool and Daycare';
$meta_desc = 'Smart Preschool ERP: student and staff records, attendance, class, fee and expense management and parent communication on one platform.';
require __DIR__ . '/includes/header.php';
?>
<style>
.ep-top{background:#e6f9ef;text-align:center;padding:64px 0 60px}
.ep-top h1{font-size:clamp(2rem,4.6vw,3.4rem);line-height:1.15;margin:16px auto 14px;max-width:860px}
.ep-top p{font-size:1.15rem;color:var(--muted);max-width:640px;margin:0 auto 26px}
.ep-cards{display:flex;flex-wrap:wrap;justify-content:center;gap:20px;margin-top:36px}
.ep-card{flex:0 1 270px;background:#fff;border-radius:22px;padding:26px 18px;text-align:center;font-family:var(--f-head);font-weight:700;font-size:1.1rem;color:var(--navy);box-shadow:var(--shadow-sm);transition:transform .25s}
.ep-card:hover{transform:translateY(-6px)}
.ep-card .ico{display:block;width:56px;height:56px;margin:0 auto 14px}
.ep-pts{display:flex;flex-wrap:wrap;justify-content:center;gap:12px 34px;margin-top:38px;list-style:none;padding:0;font-family:var(--f-head);font-weight:700;font-size:1.15rem;color:#157a55}
.ep-pts li::before{content:"✓";margin-right:9px}
.ep-join{background:#eefbf4}
.ep-join h2{font-size:clamp(1.8rem,3.6vw,2.7rem);line-height:1.2;margin-bottom:14px}
.ep-join .ep-txt p{color:var(--muted);font-size:1.12rem;margin-bottom:20px}
.ep-kids{display:flex;gap:6px;max-width:400px}.ep-kids>svg{flex:1;min-width:0;height:auto}
.ep-err{background:#ffe3e3;color:#a61e1e;border-radius:14px;padding:12px 16px;margin-bottom:14px;font-weight:700}
.ep-ok{text-align:center;padding:40px 10px}.ep-ok b{display:block;font-size:3rem;line-height:1;margin-bottom:12px}
[data-theme=dark] .ep-top,[data-theme=dark] .ep-join{background:#0e2438}[data-theme=dark] .ep-pts{color:#6fe0b0}
[data-theme=dark] .ep-card{background:var(--surface);color:var(--heading);border:1px solid var(--line)}
@media (max-width:640px){.ep-top{padding:44px 0}.ep-cards{gap:12px}.ep-card{flex:1 1 calc(50% - 6px);max-width:calc(50% - 6px);padding:18px 10px;font-size:.98rem}.ep-card .ico{width:44px;height:44px;margin-bottom:10px}.ep-pts{flex-direction:column;align-items:center}}
</style>

<section class="ep-top">
  <div class="container">
    <span class="tag tag-green">Smart Preschool ERP Solution</span>
    <h1>Running Your Own Preschool?</h1>
    <p>Join hands with us and simplify your school management with our Smart Preschool ERP Solution!</p>
    <a class="btn btn-green" href="#erp-form">Join Us Today</a>
  </div>
</section>

<section class="sec">
  <div class="container">
    <div class="sec-head" style="margin-bottom:0"><h2>Manage your entire preschool on one platform</h2></div>
    <div class="ep-cards">
      <?php foreach ($erpFeat as $f) echo '<div class="ep-card">' . icon($f[1], $f[2]) . e($f[0]) . '</div>'; ?>
    </div>
    <ul class="ep-pts"><li>Smart Management</li><li>Better Efficiency</li><li>Hassle-Free Operations</li></ul>
  </div>
</section>

<section class="sec ep-join">
  <div class="container split">
    <div class="ep-txt">
      <h2>Less Paperwork. More Time for Children!</h2>
      <p>Join us today and take a step towards smarter preschool management.</p>
      <div class="ep-kids" aria-hidden="true">
        <?= kid_svg(['style' => 'short', 'shirt' => '#3b5bdb', 'bottom' => '#ffb020', 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#ff4d8d']) ?>
        <?= kid_svg(['style' => 'long', 'skin' => '#e8b48a', 'hair' => '#2b1a10', 'shirt' => '#ff4d8d', 'bottom' => '#9775fa', 'skirt' => true, 'pose' => 'up']) ?>
        <?= kid_svg(['style' => 'curly', 'skin' => '#a86b45', 'hair' => '#1a1a1a', 'shirt' => '#22b07d', 'bottom' => '#3b5bdb', 'pose' => 'wave']) ?>
      </div>
    </div>
    <div class="form-card" id="erp-form" style="border-top-color:var(--green);scroll-margin-top:110px">
      <?php if (isset($_GET['sent']) && !$erpErr): ?>
      <div class="ep-ok"><b>🎉</b><h3>Thank you!</h3><p>Your ERP enquiry has been sent. Our team will contact you shortly.</p></div>
      <?php else: ?>
      <span class="tag tag-green">ERP Enquiry</span>
      <h3 style="margin-top:10px">Join Us Today</h3>
      <p style="color:var(--muted);margin-bottom:18px">Share your details and our team will contact you about the Preschool ERP.</p>
      <?php if ($erpErr): ?><div class="ep-err" role="alert">⚠️ <?= e($erpErr) ?></div><?php endif; ?>
      <form method="post" action="erp.php#erp-form" onsubmit="var b=this.querySelector('button');b.disabled=true;b.textContent='Sending…'">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
        <label>Preschool Name*<input name="school" required maxlength="160" value="<?= e($erpIn['school']) ?>"></label>
        <div class="grid-2">
          <label>Your Name*<input name="name" required value="<?= e($erpIn['name']) ?>"></label>
          <label>Mobile Number*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}" value="<?= e($erpIn['phone']) ?>"></label>
          <label>Email<input name="email" type="email" value="<?= e($erpIn['email']) ?>"></label>
          <label>City*<input name="city" required value="<?= e($erpIn['city']) ?>"></label>
        </div>
        <label>Number of Students<select name="students"><option value="">Select</option><?php foreach ($erpSizes as $s) echo '<option' . ($erpIn['students'] === $s ? ' selected' : '') . '>' . e($s) . '</option>'; ?></select></label>
        <label>Message<textarea name="message" rows="2"><?= e($erpIn['message']) ?></textarea></label>
        <button class="btn btn-green btn-block" type="submit">Send ERP Enquiry 💻</button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
