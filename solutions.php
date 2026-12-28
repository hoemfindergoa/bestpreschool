<?php
require_once __DIR__ . '/includes/db.php';
page_meta('solutions');
require __DIR__ . '/includes/header.php';
page_banner(c('solutions_title'), c('solutions_sub'), 'green');
?>

<section class="sec" id="schools" style="padding-top:40px;scroll-margin-top:110px">
  <div class="container split">
    <div class="reveal">
      <span class="tag"><?= t('sol_s_tag') ?></span>
      <h2 style="font-size:2.3rem;margin:12px 0 14px"><?= t('sol_s_h') ?></h2>
      <p style="color:var(--muted);margin-bottom:20px"><?= t('sol_s_p') ?></p>
      <ul class="check-list">
        <?php foreach (cl('sol_s_l') as $li) echo '<li>' . e($li) . '</li>'; ?>
      </ul>
    </div>
    <div class="about-art reveal-pop" style="border-radius:40px 120px 40px 40px">
      <?php if (ci('sol_s_img')): echo pic('sol_s_img', ''); else: ?>
      <div class="kids-row">
        <?= kid_svg(['style' => 'cap', 'shirt' => '#22b07d', 'bottom' => '#3b5bdb', 'pose' => 'wave', 'holdColor' => '#ff4d8d']) ?>
        <?= kid_svg(['style' => 'pigtails', 'skin' => '#a86b45', 'hair' => '#1a1a1a', 'shirt' => '#ffd21f', 'bottom' => '#ff6b4a', 'skirt' => true, 'pose' => 'up']) ?>
        <?= kid_svg(['style' => 'short', 'shirt' => '#9775fa', 'bottom' => '#22b07d', 'pose' => 'down', 'hold' => 'book', 'holdColor' => '#ff6b4a']) ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="sec sec-pink" id="brands" style="margin-top:70px;scroll-margin-top:110px">
  <?= wave('#ff8cc6', 'wave-top') ?>
  <div class="container">
    <div class="sec-head"><span class="tag tag-navy reveal"><?= t('sol_b_tag') ?></span><h2 class="reveal"><?= t('sol_b_h') ?></h2>
      <p class="reveal"><?= t('sol_b_p') ?></p></div>
    <div class="partner-cols">
      <div class="pcard reveal"><h3><?= icon('target', '#ff4d8d') ?> <?= t('sol_b1_h') ?></h3>
        <div class="pill-wrap"><?php foreach (cl('sol_b1_l') as $p) echo '<span class="pill">' . e($p) . '</span>'; ?></div></div>
      <div class="pcard reveal" data-delay="150"><h3><?= icon('bag', '#3b5bdb') ?> <?= t('sol_b2_h') ?></h3>
        <div class="pill-wrap"><?php foreach (cl('sol_b2_l') as $p) echo '<span class="pill">' . e($p) . '</span>'; ?></div></div>
    </div>
  </div>
</section>

<section class="sec" id="partner" style="scroll-margin-top:110px">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('sol_p_tag') ?></span><h2 class="reveal"><?= t('sol_p_h') ?></h2><?= bee_divider() ?></div>
    <div class="apply-grid">
      <div class="form-card reveal">
        <span class="tag tag-green">For Schools</span>
        <h3 style="margin-top:10px"><?= t('sol_f1_h') ?></h3>
        <p style="color:var(--muted);margin-bottom:16px"><?= t('sol_f1_p') ?></p>
        <form class="ajax-form" data-type="school">
          <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
          <label>School Name*<input name="extra" required></label>
          <div class="grid-2">
            <label>Contact Person*<input name="name" required></label>
            <label>Mobile*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}"></label>
            <label>Email<input name="email" type="email"></label>
            <label>City*<input name="city" required></label>
          </div>
          <label>School Type<select name="program"><?= options_html('opt_school') ?></select></label>
          <label>What do you need help with?<textarea name="message" rows="2"></textarea></label>
          <button class="btn btn-green btn-block" type="submit"><?= t('sol_f1_b') ?></button>
        </form>
      </div>
      <div class="form-card reveal" data-delay="150" style="border-top-color:var(--blue)">
        <span class="tag" style="background:var(--blue)">For Brands</span>
        <h3 style="margin-top:10px"><?= t('sol_f2_h') ?></h3>
        <p style="color:var(--muted);margin-bottom:16px"><?= t('sol_f2_p') ?></p>
        <form class="ajax-form" data-type="brand">
          <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
          <label>Brand / Company Name*<input name="extra" required></label>
          <div class="grid-2">
            <label>Contact Person*<input name="name" required></label>
            <label>Mobile*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}"></label>
            <label>Email<input name="email" type="email"></label>
            <label>City*<input name="city" required></label>
          </div>
          <label>Category<select name="program"><?= options_html('opt_cat') ?></select></label>
          <label>Your goals<textarea name="message" rows="2"></textarea></label>
          <button class="btn btn-blue btn-block" type="submit"><?= t('sol_f2_b') ?></button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
