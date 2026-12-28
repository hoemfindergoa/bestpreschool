<?php
$status = in_array($_GET['status'] ?? '', ['open', 'soon']) ? $_GET['status'] : 'all';
$brand = in_array($_GET['brand'] ?? '', ['Cambridge', 'Motherhood']) ? $_GET['brand'] : 'all';
require_once __DIR__ . '/includes/db.php';
page_meta('admissions');
$every = all_locations();
$state = is_string($_GET['state'] ?? null) ? $_GET['state'] : '';
if (!in_array($state, array_column($every, 'state'), true)) $state = '';
if ($status !== 'all') $page_title = c('adm_' . $status . '_title');
if ($state !== '') {
    $page_title = c('adm_state_h', ['state' => $state]) . ' | ' . site('name');
    $meta_desc = c('adm_state_p', ['state' => $state]);
}
require __DIR__ . '/includes/header.php';
$locs = array_values(array_filter($every, fn($l) => ($state === '' || $l['state'] === $state) && ($status === 'all' || $l['status'] === $status) && ($brand === 'all' || $l['brand'] === $brand)));
if ($state !== '') page_banner(c('adm_state_h', ['state' => $state]), c('adm_state_p', ['state' => $state]), 'green');
else page_banner(c('adm_' . $status . '_h'), c('adm_' . $status . '_p'), ['all' => 'pink', 'open' => 'green', 'soon' => 'yellow'][$status]);
?>

<section class="sec" style="padding-top:40px">
  <?php $first = $state === '' && $status === 'all'; // the landing page asks for the state before listing schools
  $keep = $brand !== 'all' ? '&brand=' . $brand : ''; ?>
  <div class="container" data-locgrid<?= $first ? ' data-first' : '' ?>>
    <?php if ($brand !== 'all'): ?><div class="brand-head"><?= brand_mark($brand, 'big') ?><a class="btn btn-outline btn-sm" href="admissions.php<?= $state !== '' ? '?state=' . rawurlencode($state) : '' ?>">Show both preschools</a></div><?php endif; ?>
    <?php if ($state !== ''): ?><a class="back-states" href="admissions.php<?= $brand !== 'all' ? '?brand=' . $brand : '' ?>">← All states</a><?php endif; ?>
    <?php if ($state === ''): ?>
    <h2 class="choose-h">Choose Your State</h2>
    <?= state_chips($locs, '', $keep) ?>
    <?= loc_search($locs) ?>
    <?php endif; ?>
    <div data-results<?= $first ? ' hidden' : '' ?>><?= loc_groups($locs) ?></div>
    <?php if ($state !== ''): ?><h2 class="choose-h" style="margin-top:64px">See Another State</h2><?= state_chips(array_filter($every, fn($l) => $brand === 'all' || $l['brand'] === $brand), $state, $keep) ?><?php endif; ?>
    <div class="empty-state" data-empty hidden>No schools match your search. Try another city or state 🐝</div>
  </div>
</section>

<section class="sec" style="padding-top:0">
  <div class="container">
    <div class="grow reveal">
      <span class="star" style="left:6%;top:14%">★</span><span class="star" style="right:8%;top:20%;animation-delay:.6s">★</span>
      <div class="split">
        <div class="on-dark">
          <span class="tag tag-yellow"><?= t('adm_g_tag') ?></span>
          <h2 style="font-size:2.3rem;margin:14px 0 10px"><?= t('adm_g_h') ?></h2>
          <p><?= t('adm_g_p') ?></p>
          <div class="hero-actions"><button class="btn btn-yellow" data-open="franchiseModal"><?= t('adm_g_b1') ?></button><a class="btn btn-white" href="franchise.php"><?= t('adm_g_b2') ?></a></div>
        </div>
        <div style="max-width:300px;margin:auto"><?= building_scene() ?></div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
