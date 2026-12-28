<?php
$faqs = cr('faq_list');
?>
<div class="faq-wrap">
  <?php foreach ($faqs as $i => $f): ?>
  <div class="faq reveal" data-delay="<?= ($i % 4) * 80 ?>">
    <button class="faq-q" type="button">Q<?= $i + 1 ?>. <?= e($f['q']) ?></button>
    <div class="faq-a"><p><?= nl2br(e($f['a'])) ?></p></div>
  </div>
  <?php endforeach; ?>
</div>
