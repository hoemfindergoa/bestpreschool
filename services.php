<?php
require_once __DIR__ . '/includes/db.php';
page_meta('services');
require __DIR__ . '/includes/header.php';
page_banner(c('services_title'), c('services_sub'), 'pink');
$svcs = cr('services_list');
?>
<section class="sec" style="padding-top:40px">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('services_tag') ?></span><h2 class="reveal"><?= t('services_h') ?></h2><?= bee_divider() ?></div>
    <div class="svc-grid">
      <?php foreach ($svcs as $i => $s): ?>
      <div class="svc-card reveal" data-delay="<?= $i * 120 ?>">
        <div class="svc-ico"><?= icon($s['icon'], color_ok($s['color'], '#1fa7f0')) ?></div>
        <h3><?= e($s['title']) ?></h3>
        <ul><?php foreach (preg_split('/\R/', trim($s['list'])) as $li) echo '<li>' . e($li) . '</li>'; ?></ul>
        <span class="corner"></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec sec-tint-blue">
  <div class="container">
    <div class="sec-head"><span class="tag reveal"><?= t('services_st_tag') ?></span><h2 class="reveal"><?= t('services_st_h') ?></h2></div>
    <div class="steps">
      <?php foreach (cr('services_steps') as $i => $s): ?>
        <div class="step reveal-pop" data-delay="<?= $i * 150 ?>"><div class="num"><?= $i + 1 ?></div><h4><?= e($s['title']) ?></h4><p><?= e($s['text']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sec">
  <div class="container">
    <div class="grow reveal">
      <div class="sec-head on-dark" style="margin-bottom:0"><span class="tag tag-yellow"><?= t('services_g_tag') ?></span><h2><?= t('services_g_h') ?></h2>
        <p><?= tb('services_g_p') ?></p>
        <div class="hero-actions" style="justify-content:center"><a class="btn btn-yellow" href="solutions.php#partner"><?= t('services_g_b1') ?></a><a class="btn btn-white" href="contact.php"><?= t('services_g_b2') ?></a></div></div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
