<?php
require_once __DIR__ . '/includes/db.php';
page_meta('about');
require __DIR__ . '/includes/header.php';
page_banner(c('about_title'), c('about_sub'), 'blue');
?>

<section class="sec" style="padding-top:40px">
  <div class="container about-grid" style="margin-top:0">
    <div class="about-art reveal">
      <div class="about-badge"><b>🐝</b>Growth<br>Partner</div>
      <?php if (ci('about_img')): echo pic('about_img', ''); else: ?>
      <div class="kids-row">
        <?= kid_svg(['style' => 'long', 'shirt' => '#9775fa', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#22b07d']) ?>
        <?= kid_svg(['style' => 'short', 'skin' => '#c98b5e', 'shirt' => '#ff6b4a', 'bottom' => '#3b5bdb', 'pose' => 'up']) ?>
        <?= kid_svg(['style' => 'pigtails', 'skin' => '#e8b48a', 'shirt' => '#1fa7f0', 'bottom' => '#ff4d8d', 'skirt' => true, 'pose' => 'down', 'hold' => 'balloon', 'holdColor' => '#ff4d8d']) ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="about-text reveal" data-delay="150">
      <span class="tag"><?= t('about_w_tag') ?></span>
      <h2 style="font-size:2.3rem;margin:12px 0 14px"><?= t('about_w_h') ?></h2>
      <p class="lead"><?= t('about_lead') ?></p>
      <?php foreach (cl('about_body') as $x) echo '<p>' . e($x) . '</p>'; ?>
      <p class="lead"><?= t('about_end') ?></p>
    </div>
  </div>
  <div class="container">
    <div class="mv-box reveal">
      <div class="mv"><div class="mv-ico"><?= icon('rocket', '#3b5bdb') ?></div><h3><?= t('about_vis_h') ?></h3>
        <p><?= tb('about_vis') ?></p></div>
      <div class="mv"><div class="mv-ico"><?= icon('target', '#ff4d8d') ?></div><h3><?= t('about_mis_h') ?></h3>
        <p><?= tb('about_mis') ?></p></div>
    </div>
  </div>
</section>

<section class="sec sec-tint-yellow">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('about_s_tag') ?></span><h2 class="reveal"><?= t('about_s_h') ?></h2><?= bee_divider() ?></div>
    <div class="feature-list" style="grid-template-columns:repeat(auto-fit,minmax(260px,1fr))">
      <?php $str = cr('about_str');
      foreach ($str as $i => $s): ?>
        <div class="feature reveal" data-delay="<?= ($i % 3) * 100 ?>"><?= icon($s['icon'], color_ok($s['color'], '#3b5bdb')) ?><?= e($s['title']) ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec">
  <div class="container split">
    <div class="reveal">
      <span class="tag"><?= t('about_n_tag') ?></span>
      <h2 style="font-size:2.3rem;margin:12px 0 14px"><?= t('about_n_h') ?></h2>
      <?php foreach (cl('about_n_p') as $x) echo '<p style="color:var(--muted);margin-bottom:14px">' . e($x) . '</p>'; ?>
      <a href="admissions.php" class="btn btn-pink"><?= t('about_n_btn') ?></a>
    </div>
    <div class="reveal-pop" style="max-width:460px;margin:auto"><?= pic('about_n_img', hero_scene()) ?></div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
