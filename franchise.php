<?php
require_once __DIR__ . '/includes/db.php';
page_meta('franchise');
require __DIR__ . '/includes/header.php';
page_banner(c('franchise_title'), c('franchise_sub'), 'yellow');
$locs = all_locations();
?>

<section class="sec" style="padding-top:40px;padding-bottom:10px">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('fr_b_tag') ?></span><h2 class="reveal"><?= t('fr_b_h') ?></h2></div>
    <div class="brand-cards">
      <?php foreach ([['Cambridge', 'cam', 'fr_cam_inv', 'home_b1_p', ['style' => 'curly', 'shirt' => '#ffd21f', 'bottom' => '#ff6b4a', 'pose' => 'up', 'hold' => 'star', 'holdColor' => '#ffd21f']],
          ['Motherhood', 'mom', 'fr_mom_inv', 'home_b2_p', ['style' => 'pigtails', 'shirt' => '#3b5bdb', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'wave', 'hold' => 'balloon', 'holdColor' => '#ffd21f']]] as $i => $b): ?>
      <div class="brand-card <?= $b[1] ?> reveal" data-delay="<?= $i * 150 ?>">
        <div class="bc-art" aria-hidden="true"><?= kid_svg($b[4]) ?></div>
        <?= brand_mark($b[0], 'big on-color') ?>
        <p><?= t($b[3]) ?></p>
        <div class="bc-stats"><div>Investment<b><?= t($b[2]) ?></b></div></div>
        <a href="#apply" class="btn btn-white" data-brand-pick="<?= $b[0] ?>">Apply for This Brand →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec" style="padding-top:60px">
  <div class="container split">
    <div class="reveal">
      <span class="tag"><?= t('fr_tag') ?></span>
      <h2 style="font-size:2.4rem;margin:12px 0 14px"><?= t('fr_h') ?></h2>
      <p style="color:var(--muted);margin-bottom:22px"><?= t('fr_p') ?></p>
      <div class="feature-list">
        <?php foreach (cr('fr_feat') as $f): ?>
          <div class="feature"><?= icon($f['icon'], color_ok($f['color'], '#3b5bdb')) ?><?= e($f['title']) ?></div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="form-card reveal" id="apply" data-delay="150" style="border-top-color:var(--yellow)">
      <span class="tag tag-yellow"><?= t('fr_f_tag') ?></span>
      <h3 style="margin-top:10px"><?= t('fr_f_h') ?></h3>
      <p style="color:var(--muted);margin-bottom:18px"><?= t('fr_f_p') ?></p>
      <form class="ajax-form" data-type="franchise">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
        <?= brand_choice() ?>
        <div class="grid-2">
          <label>Full Name*<input name="name" required></label>
          <label>Mobile Number*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}"></label>
          <label>Email<input name="email" type="email"></label>
          <label>City / Location*<input name="city" required></label>
        </div>
        <label>Do you have a property / space?<select name="extra"><?= options_html('opt_space', 'Select') ?></select></label>
        <label>Message<textarea name="message" rows="3"></textarea></label>
        <button class="btn btn-yellow btn-block" type="submit"><?= t('fr_f_b') ?></button>
      </form>
    </div>
  </div>
</section>

<section class="sec sec-tint-blue">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('fr_j_tag') ?></span><h2 class="reveal"><?= t('fr_j_h') ?></h2><?= bee_divider() ?></div>
    <div class="steps">
      <?php foreach (cr('fr_steps') as $i => $s): ?>
        <div class="step reveal-pop" data-delay="<?= $i * 150 ?>"><div class="num"><?= $i + 1 ?></div><h4><?= e($s['title']) ?></h4><p><?= e($s['text']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec">
  <div class="container">
    <div class="numbers reveal">
      <div><h2 style="font-size:2.3rem"><?= t('fr_n_h') ?></h2><p style="color:var(--muted);margin:12px 0 20px"><?= t('fr_n_p') ?></p>
        <button class="btn btn-pink" data-open="franchiseModal"><?= t('fr_n_b') ?></button></div>
      <div class="bubbles">
        <?php $nOpen = count(array_filter($locs, fn($l) => $l['status'] === 'open')); $nSoon = count($locs) - $nOpen; $nStates = count(array_unique(array_column($locs, 'state'))); ?>
        <div class="bubble b1"><b data-count="<?= $nOpen ?>"><?= $nOpen ?></b>Admission Open</div>
        <div class="bubble b3"><b data-count="<?= $nSoon ?>"><?= $nSoon ?></b>Opening Shortly</div>
        <div class="bubble b2"><b data-count="<?= $nStates ?>"><?= $nStates ?></b>States</div>
      </div>
      <svg class="grass" viewBox="0 0 1200 70" preserveAspectRatio="none"><path d="M0 40 Q300 0 600 30 T1200 20 L1200 70 L0 70Z" fill="#7ed957"/></svg>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
