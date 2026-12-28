<?php
require_once __DIR__ . '/includes/db.php';
page_meta('contact');
require __DIR__ . '/includes/header.php';
page_banner(c('contact_title'), c('contact_sub'), 'blue');
?>
<section class="sec" style="padding-top:40px">
  <div class="container contact-grid">
    <div class="reveal">
      <div class="info-card">
        <h3 style="font-size:1.7rem;margin-bottom:8px"><?= t('ct_h') ?></h3>
        <div class="info-row"><span class="ir-ico"><?= icon('phone', '#22b07d') ?></span><div><b>Call Us</b><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', site('phone'))) ?>"><?= t('site_phone') ?></a></div></div>
        <div class="info-row"><span class="ir-ico"><?= icon('mail', '#ff4d8d') ?></span><div><b>Email Us</b><a href="mailto:<?= t('site_email') ?>"><?= t('site_email') ?></a></div></div>
        <div class="info-row"><span class="ir-ico"><?= icon('pin', '#3b5bdb') ?></span><div><b>Our Network</b><?= tb('site_address') ?></div></div>
        <div class="info-row"><span class="ir-ico"><?= icon('clock', '#ffb020') ?></span><div><b>Working Hours</b><?= t('site_hours') ?></div></div>
        <div class="hero-actions"><a class="btn btn-green" target="_blank" rel="noopener" href="https://wa.me/<?= e(preg_replace('/\D/', '', site('whatsapp'))) ?>"><?= t('ct_wa') ?></a></div>
      </div>
      <div class="apply-grid" style="margin-top:24px;gap:16px">
        <a class="btn btn-pink" href="admissions.php">🎒 Admission</a>
        <button class="btn btn-yellow" data-open="franchiseModal">🤝 Franchise</button>
      </div>
    </div>
    <div class="form-card reveal" data-delay="150">
      <span class="tag"><?= t('ct_f_tag') ?></span>
      <h3 style="margin-top:10px"><?= t('ct_f_h') ?></h3>
      <form class="ajax-form" data-type="contact" style="margin-top:16px">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
        <div class="grid-2">
          <label>Your Name*<input name="name" required></label>
          <label>Mobile*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}"></label>
          <label>Email<input name="email" type="email"></label>
          <label>City<input name="city"></label>
        </div>
        <label>I am a…<select name="program"><?= options_html('opt_iam') ?></select></label>
        <label>Message*<textarea name="message" rows="4" required></textarea></label>
        <button class="btn btn-blue btn-block" type="submit"><?= t('ct_f_b') ?></button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
