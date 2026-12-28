<!-- ================= FRANCHISE POPUP ================= -->
<div class="modal" id="franchiseModal" aria-hidden="true" role="dialog" aria-labelledby="frTitle">
  <div class="modal-backdrop" data-close></div>
  <div class="modal-box">
    <button class="modal-x" data-close aria-label="Close">×</button>
    <div class="modal-head head-yellow">
      <div class="mh-art"><?= kid_svg(['style' => 'cap', 'skin' => '#c98b5e', 'shirt' => '#3b5bdb', 'bottom' => '#22b07d', 'pose' => 'up', 'holdColor' => '#ff6b4a']) ?></div>
      <div>
        <span class="tag tag-navy"><?= t('pop_f_tag') ?></span>
        <h3 id="frTitle"><?= t('pop_f_h') ?></h3>
        <?php if (c('pop_f_p') !== ''): ?><p><?= t('pop_f_p') ?></p><?php endif; ?>
      </div>
      <?= bee_svg('bee-svg modal-bee', 44) ?>
    </div>
    <form class="ajax-form" data-type="franchise">
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
      <?= brand_choice() ?>
      <div class="grid-2">
        <label>Full Name*<input name="name" required placeholder="Your full name"></label>
        <label>Mobile Number*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}" placeholder="10-digit mobile"></label>
        <label>Email<input name="email" type="email" placeholder="you@example.com"></label>
        <label>City / Location*<input name="city" required placeholder="Where do you want to start?"></label>
      </div>
      <label>Do you have a property / space?
        <select name="extra"><?= options_html('opt_space', 'Select') ?></select></label>
      <label>Message<textarea name="message" rows="2" placeholder="Tell us a little about yourself"></textarea></label>
      <button class="btn btn-yellow btn-block" type="submit"><span class="btn-txt"><?= t('pop_f_b') ?></span></button>
    </form>
  </div>
</div>

<!-- ================= SUCCESS POPUP ================= -->
<div class="modal" id="successModal" aria-hidden="true" role="dialog">
  <div class="modal-backdrop" data-close></div>
  <div class="modal-box modal-sm success-box">
    <button class="modal-x" data-close aria-label="Close">×</button>
    <div class="success-art"><?= kid_svg(['style' => 'curly', 'shirt' => '#22b07d', 'bottom' => '#ffb020', 'pose' => 'up']) ?></div>
    <h3><?= t('pop_ok_h') ?></h3>
    <p id="successMsg">We have received your request.</p>
    <button class="btn btn-blue" data-close>Okay, great!</button>
  </div>
</div>
