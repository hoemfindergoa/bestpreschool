</main>

<footer class="site-footer">
  <div class="footer-scallop"></div>
  <div class="footer-bees"><?= bee_svg('bee-svg fb1', 40) ?><?= bee_svg('bee-svg fb2', 30) ?></div>
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <img src="<?= e($logo) ?>" alt="<?= t('site_name') ?>">
        <p><?= t('foot_tag') ?></p>
      </div>
      <?php if (c('foot_partner') !== ''): ?><a class="foot-partner" href="<?= e(safe_url(c('foot_partner_url'))) ?>">🤝 <?= t('foot_partner') ?></a><?php endif; ?>
    </div>
    <div class="footer-grid">
      <div>
        <h4><?= t('foot_about_h') ?></h4>
        <p><?= tb('foot_about') ?></p>
        <div class="socials">
          <?php foreach (['facebook' => ['s-fb', 'f', 'Facebook'], 'instagram' => ['s-ig', '◎', 'Instagram'], 'youtube' => ['s-yt', '▶', 'YouTube'], 'linkedin' => ['s-fb', 'in', 'LinkedIn']] as $k => $x)
            if (site($k) !== '') echo '<a href="' . e(safe_url(site($k))) . '" target="_blank" rel="noopener" aria-label="' . $x[2] . '" class="' . $x[0] . '">' . $x[1] . '</a>'; ?>
          <a href="https://wa.me/<?= e(preg_replace('/\D/', '', site('whatsapp'))) ?>" aria-label="WhatsApp" class="s-wa">✆</a>
        </div>
      </div>
      <div><h4><?= t('foot_h1') ?></h4><ul class="f-links"><?= footer_links('foot_links1') ?></ul></div>
      <div><h4><?= t('foot_h2') ?></h4><ul class="f-links"><?= footer_links('foot_links2') ?></ul></div>
      <div>
        <h4><?= t('foot_contact_h') ?></h4>
        <ul class="f-contact">
          <li><span class="fc-ico"><?= icon('phone', '#1d2a6b') ?></span><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', site('phone'))) ?>"><?= t('site_phone') ?></a></li>
          <li><span class="fc-ico"><?= icon('mail', '#1d2a6b') ?></span><a href="mailto:<?= t('site_email') ?>"><?= t('site_email') ?></a></li>
          <li><span class="fc-ico"><?= icon('pin', '#1d2a6b') ?></span><span><?= tb('site_address') ?></span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= t('foot_copy') ?></span>
      <span class="legal"><?php $leg = array_values(array_filter(cr('foot_legal'), fn($r) => ($r['show'] ?? '1') === '1')); foreach ($leg as $i => $r) echo ($i ? '<i></i>' : '') . '<a ' . menu_attr($r) . '>' . e($r['label']) . '</a>'; ?></span>
    </div>
  </div>
</footer>

<a class="wa-float" href="https://wa.me/<?= e(preg_replace('/\D/', '', site('whatsapp'))) ?>?text=Hi%2C%20I%20want%20to%20know%20about%20admissions" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 32 32"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-4-.5-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7 6.4 6.4 0 0 0 1.3 3.4 14.6 14.6 0 0 0 5.6 5c2.1.9 2.9 1 4 .8a3.3 3.3 0 0 0 2.2-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>
</a>
<button class="to-top" id="toTop" aria-label="Back to top">↑</button>

<?php include __DIR__ . '/modals.php'; ?>
<script src="assets/js/main.js?v=8"></script>
</body>
</html>
