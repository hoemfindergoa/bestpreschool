<?php
require_once __DIR__ . '/includes/db.php';
$slug = is_string($_GET['slug'] ?? null) ? strtolower($_GET['slug']) : '';
$id = $slug !== '' ? (int)array_search($slug, school_slugs(), true) : (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM locations WHERE id=? AND COALESCE(visible,1)=1');
$st->execute([$id]);
$loc = $st->fetch();
if (!$loc && $slug === '') { header('Location: admissions.php'); exit; }
if (!$loc) {
    http_response_code(404);
    $page_title = 'Page not found | ' . site('name');
    require __DIR__ . '/includes/header.php';
    page_banner('Page Not Found', 'This page has moved or does not exist.', 'yellow');
    echo '<section class="sec" style="text-align:center"><a class="btn btn-pink" href="admissions.php">See All Schools →</a></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
// old links (school.php?id=15) go to the address with the school's name
if ($slug === '') { header('Location: ' . school_url((int)$loc['id']), true, 301); exit; }
$open = $loc['status'] === 'open';
$tk = ['city' => $loc['city'], 'town' => town_of($loc['city']), 'state' => $loc['state'], 'brand' => brand_full($loc['brand'])];
$page_title = c('sp_seo_title', $tk);
$meta_desc = c($open ? 'sp_seo_open' : 'sp_seo_soon', $tk);
$host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? '');
$base = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $host . rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
$canonical = $base . school_url((int)$loc['id']);
// tells Google that this page is about one school at this address
$json_ld = ['@context' => 'https://schema.org', '@type' => ['Preschool', 'ChildCare'], 'name' => $tk['brand'] . ', ' . $loc['city'], 'description' => $meta_desc, 'url' => $canonical,
    'address' => array_filter(['@type' => 'PostalAddress', 'streetAddress' => trim((string)$loc['address']), 'addressLocality' => $tk['town'], 'addressRegion' => $loc['state'], 'addressCountry' => 'IN'])];
if ($open && first_phone((string)$loc['phone']) !== '') $json_ld['telephone'] = first_phone((string)$loc['phone']);
require __DIR__ . '/includes/header.php';

school_banner($loc, c($open ? 'sp_open_sub' : 'sp_soon_sub', $tk), $open, $tk);
$media = gallery_items(['school' => $loc['id']]);

$phones = array_filter(array_map('trim', preg_split('/\|\||\//', (string)$loc['phone'])));
$nearby = db()->prepare('SELECT * FROM locations WHERE state=? AND id<>? AND COALESCE(visible,1)=1 ORDER BY status ASC LIMIT 3');
$nearby->execute([$loc['state'], $loc['id']]);
$nearby = $nearby->fetchAll();
?>

<section class="sec" style="padding-top:40px">
  <div class="container school-hero">
    <?php if ($open): ?>
    <!-- ======== ADMISSION OPEN layout ======== -->
    <div class="reveal">
      <div class="info-card">
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:8px">
          <span class="status-badge open"><i class="dot"></i>Admission Open <?= t('site_session') ?></span>
        </div>
        <h2 style="font-size:2rem;margin:10px 0 6px"><?= e($loc['city']) ?></h2>
        <div class="info-row"><span class="ir-ico"><?= icon('pin', '#ff4d8d') ?></span><div><b>School Address</b><?= e($loc['address']) ?></div></div>
        <div class="info-row"><span class="ir-ico"><?= icon('phone', '#22b07d') ?></span><div><b>Call the School</b>
          <?php foreach ($phones as $p): $t = preg_replace('/[^0-9+]/', '', $p); ?><a href="tel:<?= e($t) ?>" style="display:inline-block;margin-right:14px;color:var(--blue);font-weight:800"><?= e($p) ?></a><?php endforeach; ?></div></div>
        <div class="info-row"><span class="ir-ico"><?= icon('globe', '#3b5bdb') ?></span><div><b>State</b><?= e($loc['state']) ?></div></div>
        <div class="info-row"><span class="ir-ico"><?= icon('blocks', '#ffb020') ?></span><div><b>Programs</b><?= e($loc['programs'] ?: c('sp_programs')) ?></div></div>
        <?php if (trim((string)$loc['about']) !== ''): ?><p style="margin-top:12px"><?= nl2br(e($loc['about'])) ?></p><?php endif; ?>
        <div class="hero-actions">
          <a class="btn btn-blue" target="_blank" rel="noopener" href="<?= e(preg_match('#^https://#i', (string)$loc['map_url']) ? $loc['map_url'] : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($loc['address'] ?: $loc['city'] . ', ' . $loc['state'])) ?>">🗺️ Get Directions</a>
          <?php if ($phones): ?><a class="btn btn-green" href="https://wa.me/91<?= e(substr(preg_replace('/\D/', '', reset($phones)), -10)) ?>" target="_blank" rel="noopener">💬 WhatsApp</a><?php endif; ?>
        </div>
      </div>
      <?php if (img_ok((string)$loc['photo'])): ?><div class="about-art" style="margin-top:30px;border-radius:30px"><img class="custom-pic" src="<?= e($loc['photo']) ?>" alt="<?= t('sp_seo_h1', $tk) ?>"></div><?php endif; ?>
    </div>
    <div class="form-card reveal" id="apply" data-delay="150">
      <span class="tag"><?= t('sp_form_tag') ?></span>
      <h3 style="margin-top:10px"><?= t('sp_form_h') ?></h3>
      <p style="color:var(--muted);margin-bottom:18px"><?= t('sp_form_p', $tk) ?></p>
      <form class="ajax-form" data-type="admission">
        <input type="hidden" name="location_id" value="<?= (int)$loc['id'] ?>">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
        <div class="grid-2">
          <label>Parent's Name*<input name="name" required></label>
          <label>Mobile Number*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}"></label>
          <label>Email<input name="email" type="email"></label>
          <label>Child's Name<input name="child_name"></label>
          <label>Child's Age<select name="child_age"><?= options_html('opt_age', 'Select age') ?></select></label>
          <label>Program<select name="program"><?= options_html('opt_program', 'Select') ?></select></label>
        </div>
        <label>Message<textarea name="message" rows="3"></textarea></label>
        <button class="btn btn-pink btn-block" type="submit"><?= t('sp_form_b') ?></button>
      </form>
    </div>

    <?php else: ?>
    <!-- ======== OPENING SOON layout ======== -->
    <div class="soon-panel reveal">
      <span class="status-badge soon" style="font-size:.9rem"><i class="dot"></i>Opening Shortly</span>
      <h2 style="font-size:2.1rem;margin:12px 0 6px"><?= t('sp_soon_h', $tk) ?></h2>
      <p class="soon-sub"><?= e($tk['brand']) ?> · <?= e($loc['state']) ?></p>
      <?php $photo = img_ok((string)$loc['photo']) ? '<img class="custom-pic" src="' . e($loc['photo']) . '" alt="' . e($loc['city']) . '">' : ''; echo $photo ?: building_scene(); ?>
      <?php if (trim((string)$loc['about']) !== ''): ?><p class="txt-soft" style="margin-top:14px"><?= nl2br(e($loc['about'])) ?></p><?php endif; ?>
      <p class="txt-soft" style="margin-top:10px"><?= tb('sp_soon_p', $tk) ?></p>
    </div>
    <div class="form-card soon reveal" id="apply" data-delay="150">
      <span class="tag tag-yellow"><?= t('sp_n_tag') ?></span>
      <h3 style="margin-top:10px"><?= t('sp_n_h') ?></h3>
      <p style="color:var(--muted);margin-bottom:18px"><?= t('sp_n_p', $tk) ?></p>
      <form class="ajax-form" data-type="notify">
        <input type="hidden" name="location_id" value="<?= (int)$loc['id'] ?>">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off">
        <label>Parent's Name*<input name="name" required></label>
        <label>Mobile Number*<input name="phone" required inputmode="tel" pattern="[0-9+\-\s]{10,15}"></label>
        <label>Email<input name="email" type="email"></label>
        <label>Child's Age<select name="child_age"><?= options_html('opt_age', 'Select age') ?></select></label>
        <button class="btn btn-yellow btn-block" type="submit"><?= t('sp_n_b') ?></button>
      </form>
      <div style="border-top:2px dashed #eee;margin-top:22px;padding-top:18px;text-align:center">
        <p style="font-weight:800;color:var(--heading)"><?= t('sp_fr', $tk) ?></p>
        <button class="btn btn-outline btn-sm" style="margin-top:8px" data-open="franchiseModal">Apply for Franchise</button>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="play-sec">
  <div class="container"><div class="sec-head"><h2 class="reveal"><?= t('sp_seo_h2', $tk) ?></h2><p class="reveal"><?= tb('sp_seo_p', $tk) ?></p></div></div>
  <?= playground($loc['brand']) ?>
</section>

<?php if ($media): ?>
<section class="sec" style="padding-top:0">
  <div class="container">
    <div class="sec-head"><span class="tag reveal">Photos &amp; Videos</span><h2 class="reveal">Inside Our <?= e($loc['city']) ?> School</h2></div>
    <?= gallery_block($media) ?>
  </div>
</section>
<?php endif; ?>

<?php if ($nearby): ?>
<section class="sec" style="padding-top:0">
  <div class="container">
    <div class="sec-head"><span class="tag reveal">Also in <?= e($loc['state']) ?></span><h2 class="reveal">Nearby Schools</h2></div>
    <div class="loc-grid"><?php foreach ($nearby as $i => $n) echo loc_card($n, $i * 100); ?></div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
