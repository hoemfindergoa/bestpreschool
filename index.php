<?php
require_once __DIR__ . '/includes/db.php';
page_meta('home');
require __DIR__ . '/includes/header.php';
$locs = all_locations();
$nOpen = count(array_filter($locs, fn($l) => $l['status'] === 'open'));
$nSoon = count($locs) - $nOpen;
$nStates = count(array_unique(array_column($locs, 'state')));
?>

<!-- ============ HERO ============ -->
<section class="hero hero2">
  <div class="night-stars"></div>
  <div class="hero-balloons"></div>
  <div class="pb-cloud pb-c1"></div><div class="pb-cloud pb-c2"></div>
  <div class="container">
    <?php if (c('home_tag') !== ''): ?><span class="tag tag-yellow reveal"><?= t('home_tag') ?></span><?php endif; ?>
    <h1 class="words"><?= hi_words(c('home_ab_h')) ?></h1>
    <?php if (c('home_sub') !== ''): ?><p class="reveal"><?= tb('home_sub') ?></p><?php endif; ?>
    <div class="hero-actions reveal">
      <a class="btn btn-pink" href="admissions.php"><?= t('home_btn1') ?></a>
      <button class="btn btn-yellow" data-open="franchiseModal"><?= t('home_btn2') ?></button>
    </div>
    <?php if (ci('home_hero_img')): ?><img class="custom-pic hero2-pic" src="<?= e(ci('home_hero_img')) ?>" alt=""><?php endif; ?>
  </div>
  <?= ci('home_hero_img') ? wave('#fffdf6') : hero_band() ?>
</section>

<!-- ============ ABOUT ============ -->
<?php if (con('home_s_about')): ?>
<section class="sec about-intro">
  <span class="float-letter fl-a">A</span><span class="float-letter fl-b">B</span><span class="float-letter fl-c">C</span>
  <div class="container">
    <div style="text-align:center"><span class="tag reveal"><?= t('home_ab_tag') ?></span></div>
    <?= bee_divider() ?>
    <h2 class="reveal"><?= t('site_tagline') ?></h2>

    <div class="about-grid">
      <div class="about-art reveal">
        <div class="about-badge"><b><?= $nOpen ?></b>Admission<br>Open</div>
        <?php if (ci('home_ab_img')): echo pic('home_ab_img', ''); else: ?>
        <div class="kids-row">
          <?= kid_svg(['style' => 'short', 'shirt' => '#3b5bdb', 'bottom' => '#ffb020', 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#ff4d8d']) ?>
          <?= kid_svg(['style' => 'long', 'skin' => '#e8b48a', 'hair' => '#2b1a10', 'shirt' => '#ff4d8d', 'bottom' => '#9775fa', 'skirt' => true, 'pose' => 'up']) ?>
          <?= kid_svg(['style' => 'curly', 'skin' => '#a86b45', 'hair' => '#1a1a1a', 'shirt' => '#22b07d', 'bottom' => '#3b5bdb', 'pose' => 'down', 'hold' => 'balloon', 'holdColor' => '#ffd21f']) ?>
        </div>
        <?php endif; ?>
      </div>
      <div class="about-text reveal" data-delay="150">
        <p class="lead"><?= tb('home_ab_lead') ?></p>
        <p><?= tb('home_ab_p') ?></p>
        <ul class="check-list">
          <?php foreach (cl('home_ab_list') as $li) echo '<li>' . e($li) . '</li>'; ?>
        </ul>
        <a href="about.php" class="btn btn-yellow"><?= t('home_ab_btn') ?></a>
      </div>
    </div>

    <div class="mv-box reveal">
      <div class="mv"><div class="mv-ico"><?= icon('target', '#ff4d8d') ?></div><h3><?= t('home_mis_h') ?></h3>
        <p><?= tb('home_mis') ?></p></div>
      <div class="mv"><div class="mv-ico"><?= icon('rocket', '#3b5bdb') ?></div><h3><?= t('home_vis_h') ?></h3>
        <p><?= tb('home_vis') ?></p></div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ TWO APPLY CARDS ============ -->
<?php if (con('home_s_apply')): ?>
<section class="apply-section">
  <div class="container apply-grid">
    <div class="apply-card ac-adm reveal">
      <div class="ac-dots"></div>
      <div class="ac-art"><?= kid_svg(['style' => 'pigtails', 'shirt' => '#ffd21f', 'bottom' => '#3b5bdb', 'skirt' => true, 'pose' => 'wave', 'hold' => 'balloon', 'holdColor' => '#22b07d']) ?></div>
      <span class="tag tag-white"><?= t('home_a_tag') ?></span>
      <h3><?= t('home_a_h') ?></h3>
      <p><?= tb('home_a_p') ?></p>
      <div class="ac-stats"><span><b><?= $nOpen ?></b>Admission Open</span><span><b><?= $nSoon ?></b>Opening Shortly</span></div>
      <a class="btn btn-white" href="admissions.php"><?= t('home_a_btn') ?></a>
    </div>
    <div class="apply-card ac-fr reveal" data-delay="150">
      <div class="ac-dots"></div>
      <div class="ac-art"><?= kid_svg(['style' => 'cap', 'skin' => '#c98b5e', 'shirt' => '#3b5bdb', 'bottom' => '#ff6b4a', 'pose' => 'up', 'hold' => 'star', 'holdColor' => '#ff4d8d']) ?></div>
      <span class="tag tag-navy"><?= t('home_f_tag') ?></span>
      <h3><?= t('home_f_h') ?></h3>
      <p><?= tb('home_f_p') ?></p>
      <div class="ac-stats"><span><b><?= $nStates ?>+</b>States</span><span><b>2</b>Trusted Brands</span></div>
      <button class="btn btn-blue" data-open="franchiseModal"><?= t('home_f_btn') ?></button>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ OUR PRESCHOOLS ============ -->
<?php if (con('home_s_brands')): ?>
<section class="sec" id="partners" style="scroll-margin-top:60px">
  <div class="container">
    <div class="sec-head">
      <h2 class="tag tag-big reveal"><?= t('home_b_tag') ?></h2>
      <?php if (cl('home_b_h')): ?><h3 class="reveal names-h"><?php foreach (cl('home_b_h') as $x) echo '<span>' . e($x) . '</span>'; ?></h3><?php endif; ?>
      <?= bee_divider() ?>
    </div>
    <div class="brand-cards">
      <?php foreach ([['Cambridge', 'cam', 'home_b1_p', ['style' => 'curly', 'shirt' => '#ffd21f', 'bottom' => '#ff6b4a', 'pose' => 'up', 'hold' => 'star', 'holdColor' => '#ffd21f']],
          ['Motherhood', 'mom', 'home_b2_p', ['style' => 'pigtails', 'shirt' => '#3b5bdb', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'wave', 'hold' => 'balloon', 'holdColor' => '#ffd21f']]] as $i => $b):
          $bl = array_filter($locs, fn($l) => $l['brand'] === $b[0]); $bo = count(array_filter($bl, fn($l) => $l['status'] === 'open')); ?>
      <div class="brand-card <?= $b[1] ?> reveal" data-delay="<?= $i * 150 ?>">
        <div class="bc-art" aria-hidden="true"><?= kid_svg($b[3]) ?></div>
        <?= brand_mark($b[0], 'big on-color') ?>
        <p><?= t($b[2]) ?></p>
        <div class="bc-stats"><div><b><?= $bo ?></b>Admission Open</div><div><b><?= count($bl) - $bo ?></b>Opening Shortly</div></div>
        <a href="admissions.php?brand=<?= $b[0] ?>" class="btn btn-white">See Schools →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ PHOTOS & VIDEOS ============ -->
<?php $gal = con('home_s_gallery') ? gallery_items(['home' => 1, 'limit' => 9]) : []; if ($gal): ?>
<section class="sec" id="gallery">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('home_ga_tag') ?></span><h2 class="reveal"><?= t('home_ga_h') ?></h2><p class="reveal"><?= t('home_ga_p') ?></p></div>
    <?= gallery_block($gal) ?>
    <div style="text-align:center;margin-top:36px"><a href="gallery.php" class="btn btn-pink"><?= t('home_ga_btn') ?></a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ SERVICES ============ -->
<?php if (con('home_s_svc')): ?>
<section class="sec sec-orange on-dark" style="margin-top:70px">
  <?= wave('#ff6b4a', 'wave-top') ?>
  <div class="container">
    <div class="sec-head">
      <span class="tag tag-yellow reveal"><?= t('home_sv_tag') ?></span>
      <h2 class="reveal"><?= t('home_sv_h') ?></h2>
      <p class="reveal"><?= tb('home_sv_p') ?></p>
    </div>
    <div class="svc-grid">
      <?php $svcs = cr('home_svcs'); foreach ($svcs as $i => $s): ?>
      <div class="svc-card reveal" data-delay="<?= $i * 120 ?>">
        <div class="svc-ico" style="animation-delay:<?= $i * .5 ?>s"><?= icon($s['icon'], color_ok($s['color'], '#1fa7f0')) ?></div>
        <h3><?= e($s['title']) ?></h3>
        <ul><?php foreach (preg_split('/\R/', trim($s['list'])) as $li) echo '<li>' . e($li) . '</li>'; ?></ul>
        <span class="corner"></span>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:44px"><a href="services.php" class="btn btn-yellow reveal"><?= t('home_sv_btn') ?></a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ WHO CAN PARTNER ============ -->
<?php if (con('home_s_partner')): ?>
<section class="sec sec-pink" style="margin-top:70px">
  <?= wave('#ff8cc6', 'wave-top') ?>
  <div class="container">
    <div class="sec-head">
      <span class="tag tag-navy reveal"><?= t('home_p_tag') ?></span>
      <h2 class="reveal"><?= t('home_p_h') ?></h2>
    </div>
    <div class="partner-cols">
      <div class="pcard reveal">
        <h3><?= icon('school', '#3b5bdb') ?> <?= t('home_p1_h') ?></h3>
        <p class="sub"><?= t('home_p1_p') ?></p>
        <div class="pill-wrap"><?php foreach (cl('home_p1_l') as $p) echo '<span class="pill">' . e($p) . '</span>'; ?></div>
      </div>
      <div class="pcard reveal" data-delay="150">
        <h3><?= icon('bag', '#ff4d8d') ?> <?= t('home_p2_h') ?></h3>
        <p class="sub"><?= t('home_p2_p') ?></p>
        <div class="pill-wrap"><?php foreach (cl('home_p2_l') as $p) echo '<span class="pill">' . e($p) . '</span>'; ?></div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ HOW IT WORKS ============ -->
<?php if (con('home_s_steps')): ?>
<section class="sec">
  <div class="container">
    <div class="sec-head">
      <span class="tag reveal"><?= t('home_st_tag') ?></span>
      <h2 class="reveal"><?= t('home_st_h') ?></h2>
      <?= bee_divider() ?>
    </div>
    <div class="steps">
      <svg class="steps-path" viewBox="0 0 1100 60" preserveAspectRatio="none"><path d="M0 40 C 150 -20, 300 90, 450 30 S 750 -10, 1100 40" stroke="#ffb020" stroke-width="3" stroke-dasharray="8 10" fill="none"/></svg>
      <?php $steps = cr('home_steps');
      foreach ($steps as $i => $s): ?>
      <div class="step reveal-pop" data-delay="<?= $i * 150 ?>"><div class="num"><?= $i + 1 ?></div><h4><?= e($s['title']) ?></h4><p><?= e($s['text']) ?></p></div>
      <?php endforeach; ?>
      <div class="path-bee"><?= bee_svg('bee-svg', 40) ?></div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ WHY CHOOSE ============ -->
<?php if (con('home_s_why')): ?>
<section class="sec sec-tint-blue">
  <div class="container">
    <div class="sec-head">
      <h2 class="tag tag-big reveal"><?= t('home_w_tag') ?></h2>
      <?php if (c('home_w_h') !== ''): ?><h3 class="reveal sub-h"><?= t('home_w_h') ?></h3><?php endif; ?>
      <?php if (c('home_w_p') !== ''): ?><p class="reveal"><?= tb('home_w_p') ?></p><?php endif; ?>
    </div>
    <div class="why-grid">
      <?php $why = cr('home_why');
      foreach ($why as $i => $w): ?>
      <div class="why reveal" data-delay="<?= ($i % 4) * 100 ?>" style="--c:<?= color_ok($w['color'], '#3b5bdb') ?>"><div class="ico-bub"><?= icon($w['icon'], color_ok($w['color'], '#3b5bdb')) ?></div><h4><?= e($w['title']) ?></h4></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ NUMBERS ============ -->
<?php if (con('home_s_num')): ?>
<section class="sec">
  <div class="container">
    <div class="numbers reveal">
      <div>
        <h2 style="font-size:2.4rem"><?= t('home_n_h') ?></h2>
        <p style="color:var(--muted);margin:12px 0 20px"><?= t('home_n_p') ?></p>
        <a href="admissions.php" class="btn btn-yellow"><?= t('home_n_btn') ?></a>
      </div>
      <div class="bubbles">
        <div class="bubble b1"><b data-count="<?= $nOpen ?>"><?= $nOpen ?></b>Admission Open</div>
        <div class="bubble b3"><b data-count="<?= $nSoon ?>"><?= $nSoon ?></b>Opening Shortly</div>
        <div class="bubble b2"><b data-count="<?= $nStates ?>"><?= $nStates ?></b>States</div>
      </div>
      <svg class="grass" viewBox="0 0 1200 70" preserveAspectRatio="none"><path d="M0 40 Q300 0 600 30 T1200 20 L1200 70 L0 70Z" fill="#7ed957"/></svg>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ============ LOCATIONS PREVIEW ============ -->
<?php if (con('home_s_loc')): ?>
<section class="sec sec-tint-yellow">
  <div class="container">
    <div class="sec-head">
      <span class="tag reveal"><?= t('home_l_tag') ?></span>
      <h2 class="reveal"><?= t('home_l_h') ?></h2>
      <p class="reveal"><?= t('home_l_p') ?></p>
    </div>
    <?= state_chips($locs) ?>
    <div style="text-align:center;margin-top:36px"><a href="admissions.php" class="btn btn-pink"><?= t('home_l_btn') ?></a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ BLOG ============ -->
<?php $posts = con('home_s_blog') ? blog_list(3) : []; if ($posts): ?>
<section class="sec" id="blog">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('home_bl_tag') ?></span><h2 class="reveal"><?= t('home_bl_h') ?></h2><?= bee_divider() ?></div>
    <div class="kb-grid"><?php foreach ($posts as $i => $p) echo blog_card($p, $i); ?></div>
    <div style="text-align:center;margin-top:36px"><a href="blog.php" class="btn btn-yellow"><?= t('home_bl_btn') ?></a></div>
  </div>
</section>
<?php endif; ?>

<!-- ============ FAQ ============ -->
<?php if (con('home_s_faq')): ?>
<section class="sec">
  <div class="container">
    <div class="sec-head">
      <span class="tag reveal"><?= t('home_q_tag') ?></span>
      <h2 class="reveal"><?= t('home_q_h') ?></h2>
      <?= bee_divider() ?>
    </div>
    <?php include __DIR__ . '/includes/faq_list.php'; ?>
  </div>
</section>
<?php endif; ?>

<!-- ============ GROW TOGETHER ============ -->
<?php if (con('home_s_grow')): ?>
<section class="sec" style="padding-top:0">
  <div class="container">
    <div class="grow reveal">
      <span class="star" style="left:6%;top:14%">★</span><span class="star" style="right:8%;top:20%;animation-delay:.6s">★</span><span class="star" style="left:46%;bottom:10%;animation-delay:1.2s">★</span>
      <div class="sec-head on-dark" style="margin-bottom:0">
        <span class="tag tag-yellow"><?= t('home_g_tag') ?></span>
        <h2><?= t('home_g_h') ?></h2>
        <p><?= t('home_g_p') ?></p>
      </div>
      <div class="grow-cards">
        <div class="grow-card"><h3><?= t('home_g1_h') ?></h3><p><?= t('home_g1_p') ?></p><a href="solutions.php#partner" class="btn btn-yellow"><?= t('home_g1_b') ?></a></div>
        <div class="grow-card"><h3><?= t('home_g2_h') ?></h3><p><?= t('home_g2_p') ?></p><a href="solutions.php#partner" class="btn btn-pink"><?= t('home_g2_b') ?></a></div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
/* ===== POPUP BANNER (shows for 10 seconds, works on mobile too) =====
   Change the file name below. Image or video both work, e.g.
   popup/1.mp4   popup/1.jpg   popup/banner.png                         */
$popup = 'popup/1.mp4';

if (is_file(__DIR__ . '/' . $popup)):
    $is_video = in_array(strtolower(pathinfo($popup, PATHINFO_EXTENSION)), ['mp4', 'webm']);
    $src = $popup . '?v=' . filemtime(__DIR__ . '/' . $popup);
?>
<div id="ldPopup" class="ld-popup" role="dialog" aria-modal="true">
  <div class="ld-popup-box">
    <button type="button" class="ld-popup-close" aria-label="Close">&times;</button>
    <?php if ($is_video): ?>
      <video src="<?= $src ?>" autoplay muted playsinline webkit-playsinline loop preload="auto"></video>
    <?php else: ?>
      <img src="<?= $src ?>" alt="Little Dreamers at Cambridge">
    <?php endif; ?>
    <div class="ld-popup-timer"><span></span></div>
  </div>
</div>
<style>
.ld-popup{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(10,20,15,.75);opacity:0;visibility:hidden;transition:opacity .4s,visibility .4s;-webkit-tap-highlight-color:transparent}
.ld-popup.show{opacity:1;visibility:visible}
.ld-popup-box{position:relative;width:auto;max-width:min(720px,94vw);border-radius:22px;overflow:hidden;background:#fff;box-shadow:0 30px 80px rgba(0,0,0,.45);transform:scale(.7);transition:transform .55s cubic-bezier(.22,1.5,.36,1)}
.ld-popup.show .ld-popup-box{transform:none}
.ld-popup-box img,.ld-popup-box video{display:block;width:auto;height:auto;max-width:100%;max-height:85vh;max-height:85dvh;margin:auto;object-fit:contain;background:#000}
.ld-popup-box img{background:#fff}
.ld-popup-close{position:absolute;top:10px;right:10px;z-index:2;width:42px;height:42px;border:0;border-radius:50%;background:#fff;color:#173d2a;font-size:30px;line-height:40px;cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,.3);touch-action:manipulation}
.ld-popup-timer{height:6px;background:#e7efe9}
.ld-popup-timer span{display:block;height:100%;background:linear-gradient(90deg,#2e9d4f,#ffd43b,#e8434b);transform-origin:left}
.ld-popup.show .ld-popup-timer span{animation:ldPopupTime 10s linear forwards}
@keyframes ldPopupTime{from{transform:scaleX(1)}to{transform:scaleX(0)}}
body.ld-popup-open{overflow:hidden}

/* ---- mobile phones ---- */
@media (max-width:640px){
  .ld-popup{padding:12px}
  .ld-popup-box{max-width:100%;width:100%;border-radius:16px}
  .ld-popup-box img,.ld-popup-box video{width:100%;max-height:78vh;max-height:78dvh}
  .ld-popup-close{top:8px;right:8px;width:46px;height:46px;font-size:32px;line-height:44px}
}
</style>
<script>
(function () {
  var p = document.getElementById('ldPopup'), v = p.querySelector('video'), t;
  function close() {
    p.classList.remove('show'); document.body.classList.remove('ld-popup-open');
    clearTimeout(t); if (v) v.pause();
    setTimeout(function () { p.remove(); }, 450);
  }
  window.addEventListener('load', function () {
    setTimeout(function () {
      p.classList.add('show'); document.body.classList.add('ld-popup-open');
      if (v) { var pr = v.play(); if (pr && pr.catch) pr.catch(function () {}); }
      t = setTimeout(close, 10000);            // 10 seconds
    }, 600);
  });
  p.querySelector('.ld-popup-close').addEventListener('click', close);
  p.addEventListener('click', function (e) { if (e.target === p) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
})();
</script>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
