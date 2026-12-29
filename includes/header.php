<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/art.php';
$page_title = $page_title ?? site('name');
$meta_desc = $meta_desc ?? c('home_meta_desc');

/* Header menu rows -> [['item' => row, 'subs' => [rows]]] */
function menu_tree(): array {
    $tree = [];
    $rows = cr('menu_header');
    // ERP is always in the menu, after Franchise. (If the menu already has its own erp.php link, that one is used.)
    if (!array_filter($rows, fn($r) => ($r['url'] ?? '') === 'erp.php')) {
        $at = count($rows);
        foreach ($rows as $i => $r) if (($r['url'] ?? '') === 'franchise.php' && ($r['level'] ?? 'main') !== 'sub') {
            for ($at = $i + 1; $at < count($rows) && ($rows[$at]['level'] ?? 'main') === 'sub'; $at++);
            break;
        }
        array_splice($rows, $at, 0, [['label' => 'ERP', 'url' => 'erp.php', 'level' => 'main', 'show' => '1', 'tab' => '0']]);
    }
    foreach ($rows as $r) {
        if (($r['level'] ?? 'main') === 'sub' && $tree) $tree[count($tree) - 1]['subs'][] = $r;
        elseif (($r['level'] ?? 'main') !== 'sub') $tree[] = ['item' => $r, 'subs' => []];
    }
    $out = [];
    foreach ($tree as $m) {
        if (($m['item']['show'] ?? '1') !== '1') continue;
        $m['subs'] = array_values(array_filter($m['subs'], fn($s) => ($s['show'] ?? '1') === '1'));
        $out[] = $m;
    }
    return $out;
}
function menu_attr(array $r): string { return 'href="' . e(safe_url($r['url'] ?? '')) . '"' . (($r['tab'] ?? '0') === '1' ? ' target="_blank" rel="noopener"' : ''); }
function menu_is_active(array $m): bool {
    $now = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $now = ['school.php' => 'admissions.php', 'post.php' => 'blog.php'][$now] ?? $now;
    if (strpos($m['item']['url'] ?? '', '#') !== false) return false; // a link to one section is marked by main.js
    foreach (array_merge([$m['item']], $m['subs']) as $r) if (preg_replace('/[?#].*$/', '', $r['url'] ?? '') === $now) return true;
    return false;
}
function footer_links(string $k): string {
    $h = '';
    foreach (cr($k) as $r) if (($r['show'] ?? '1') === '1') $h .= '<li><a ' . menu_attr($r) . '>' . e($r['label'] ?? '') . '</a></li>';
    return $h;
}

function page_banner(string $title, string $sub = '', string $color = 'blue') {
    echo '<section class="page-banner banner-' . $color . '"><div class="night-stars"></div>
      <div class="pb-cloud pb-c1"></div><div class="pb-cloud pb-c2"></div>
      <span class="float-letter fl-a">A</span><span class="float-letter fl-b">B</span><span class="float-letter fl-c">C</span>
      <div class="container"><h1 class="reveal' . (mb_strlen($title) > 32 ? ' long' : '') . '">' . e($title) . '</h1>' . ($sub ? '<p class="reveal">' . e($sub) . '</p>' : '') . '
      <div class="crumbs reveal"><a href="index.php">Home</a> <span>›</span> ' . e($title) . '</div></div>' . wave('#fffdf6') . '</section>';
}
/* Top of a school's own page: its full name, city and the way back */
function school_banner(array $l, string $sub, bool $open, array $tk): void {
    echo '<section class="page-banner school-banner banner-' . ($open ? 'green' : 'yellow') . '"><div class="night-stars"></div><div class="pb-cloud pb-c1"></div><div class="pb-cloud pb-c2"></div>
      <div class="container"><div class="reveal">' . brand_logo($l['brand'], 'xl') . '</div>
      <h1 class="reveal">' . t('sp_seo_h1', $tk) . '</h1>
      <p class="sch-name reveal">' . e($tk['brand']) . '</p>
      <div class="sch-city reveal">📍 ' . e($l['city']) . ', ' . e($l['state']) . '</div><p class="reveal">' . e($sub) . '</p>
      <div class="crumbs reveal"><a href="index.php">Home</a> <span>›</span> <a href="admissions.php">All States</a> <span>›</span> <a href="admissions.php?state=' . rawurlencode($l['state']) . '">' . e($l['state']) . '</a> <span>›</span> ' . e($l['city']) . '</div></div>' . wave('#fffdf6') . '</section>';
}
$theme = c_raw('site_theme') === 'light' ? 'light' : 'dark';
$logo = ci('site_logo') ?: 'assets/img/logo.png';
$vars = '';
foreach (['pink' => '#ff4d8d', 'yellow' => '#ffd21f', 'blue' => '#3b5bdb', 'green' => '#22b07d', 'orange' => '#ff6b4a'] as $n => $def) {
    $v = color_ok((string)c_raw('site_c_' . $n), $def);
    if (strcasecmp($v, $def) !== 0) $vars .= "--$n:$v;";
}
$ga = preg_match('/^(G|UA|AW)-[A-Z0-9\-]{4,20}$/i', trim(c('site_ga'))) ? trim(c('site_ga')) : '';
?><!DOCTYPE html>
<html lang="en" data-theme="<?= $theme ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="dark light">
<meta name="theme-color" content="<?= $theme === 'dark' ? '#0d1233' : '#ffffff' ?>">
<script>/* apply the visitor's saved look before the page paints */
(function(){var t='<?= $theme ?>';try{t=localStorage.getItem('bp-theme')||t}catch(e){}document.documentElement.setAttribute('data-theme',t);})();</script>
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($meta_desc) ?>">
<?php if (c('site_gsv') !== ''): ?><meta name="google-site-verification" content="<?= t('site_gsv') ?>">
<?php endif; ?>
<?php if (!empty($canonical)): ?><link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?><?php if (!empty($json_ld)): ?><script type="application/ld+json"><?= json_encode($json_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?><link rel="icon" href="<?= e(ci('site_favicon') ?: 'assets/img/favicon.png') ?>">
<link rel="stylesheet" href="assets/css/style.css?v=12">
<?php if ($vars): ?><style>:root{<?= $vars ?>}</style>
<?php endif; ?>
<script>window.CSRF = "<?= csrf_token() ?>";
</script>
<?php if ($ga): ?><script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($ga) ?>');</script>
<?php endif; ?>
</head>
<body>
<div id="bee-layer" aria-hidden="true"></div>

<?php if (con('topbar_show') && cl('topbar_lines')): ?>
<div class="topbar">
  <div class="marquee"><div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++) foreach (cl('topbar_lines') as $line) echo '<span>' . e($line) . '</span>'; ?>
  </div></div>
</div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a href="index.php" class="brand"><img src="<?= e($logo) ?>" alt="<?= t('site_name') ?>"></a>
    <nav class="main-nav" id="mainNav">
      <?php foreach (menu_tree() as $m): $cls = menu_is_active($m) ? 'active' : ''; ?>
      <?php if ($m['subs']): ?>
      <div class="dd">
        <a class="<?= $cls ?>" <?= menu_attr($m['item']) ?>><?= e($m['item']['label']) ?> <i class="chev"></i></a>
        <div class="dd-menu"><?php foreach ($m['subs'] as $s) echo '<a ' . menu_attr($s) . '>' . e($s['label']) . '</a>'; ?></div>
      </div>
      <?php else: ?>
      <a class="<?= $cls ?>" <?= menu_attr($m['item']) ?>><?= e($m['item']['label']) ?></a>
      <?php endif; endforeach; ?>
      <div class="nav-cta-mobile">
        <?php if (con('hdr_ad_show')): ?><a class="btn btn-pink" href="admissions.php"><?= t('hdr_m_ad') ?></a><?php endif; ?>
        <?php if (con('hdr_fr_show')): ?><button class="btn btn-yellow" data-open="franchiseModal"><?= t('hdr_m_fr') ?></button><?php endif; ?>
        <?php if (con('hdr_erp_show')): ?><a class="btn btn-erp" href="<?= e(safe_url(c('hdr_erp_url'))) ?>" target="_blank" rel="noopener">🔐 <?= t('hdr_erp_text') ?></a><?php endif; ?>
      </div>
    </nav>
    <div class="header-cta">
      <button class="theme-toggle" id="themeToggle" type="button" aria-label="Switch between dark and light mode" title="Dark / Light mode">
        <span class="tt-ico tt-sun">☀️</span><span class="tt-ico tt-moon">🌙</span><i class="tt-knob"></i>
      </button>
      <?php if (con('hdr_fr_show')): ?><button class="btn btn-yellow btn-sm wiggle-hover" data-open="franchiseModal"><span>🤝</span> <?= t('hdr_fr_text') ?></button><?php endif; ?>
      <?php if (con('hdr_ad_show')): ?><a class="btn btn-pink btn-sm pulse" href="admissions.php"><span>🎒</span> <?= t('hdr_ad_text') ?></a><?php endif; ?>
      <?php if (con('hdr_erp_show')): ?><a class="btn btn-erp btn-sm" href="<?= e(safe_url(c('hdr_erp_url'))) ?>" target="_blank" rel="noopener" aria-label="<?= t('hdr_erp_text') ?>" title="<?= t('hdr_erp_text') ?>"><span>🔐</span><em><?= t('hdr_erp_text') ?></em></a><?php endif; ?>
      <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>
<main>
