<?php
require_once __DIR__ . '/includes/db.php';
page_meta('faq');
require __DIR__ . '/includes/header.php';
page_banner(c('faq_title'), c('faq_sub'), 'yellow');
?>
<section class="sec" style="padding-top:40px">
  <div class="container"><?php include __DIR__ . '/includes/faq_list.php'; ?>
    <div style="text-align:center;margin-top:40px"><p style="font-weight:800;color:var(--heading);margin-bottom:12px"><?= t('faq_end') ?></p><a class="btn btn-pink" href="contact.php"><?= t('faq_btn') ?></a></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
