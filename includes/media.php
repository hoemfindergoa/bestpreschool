<?php
/* Photos, videos and blog */
function table_ready(string $t): bool {
    static $ok = [];
    if (!isset($ok[$t])) { try { db()->query("SELECT 1 FROM $t LIMIT 1"); $ok[$t] = true; } catch (PDOException $ex) { $ok[$t] = false; } }
    return $ok[$t];
}
/* YouTube id from any kind of YouTube link */
function yt_id(string $u): string {
    return preg_match('#^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:[^\s]*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])#i', trim($u), $m) ? $m[1] : '';
}
function video_file_ok(string $p): bool { return (bool)preg_match('#^uploads/[A-Za-z0-9_\-/]+\.(mp4|webm)$#i', $p); }

function gallery_items(array $f = []): array {
    if (!table_ready('gallery')) return [];
    $w = ['visible=1']; $a = [];
    if (!empty($f['home'])) $w[] = 'on_home=1';
    if (!empty($f['kind'])) { $w[] = 'kind=?'; $a[] = $f['kind']; }
    if (!empty($f['school'])) { $w[] = 'location_id=?'; $a[] = (int)$f['school']; }
    $st = db()->prepare('SELECT * FROM gallery WHERE ' . implode(' AND ', $w) . ' ORDER BY sort_order, id DESC' . (!empty($f['limit']) ? ' LIMIT ' . (int)$f['limit'] : ''));
    $st->execute($a);
    return $st->fetchAll();
}
function gallery_thumb(array $g, string $prefix = ''): string {
    if (img_ok((string)$g['image'])) return (preg_match('#^https://#i', $g['image']) ? '' : $prefix) . $g['image'];
    $id = yt_id((string)$g['video']);
    return $id !== '' ? 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg' : '';
}
function gallery_tile(array $g): string {
    $vid = $g['kind'] === 'video'; $yt = $vid ? yt_id((string)$g['video']) : ''; $th = gallery_thumb($g);
    if ($vid ? ($yt === '' && !video_file_ok((string)$g['video'])) : $th === '') return '';
    $pic = $th !== '' ? '<img src="' . e($th) . '" alt="' . e($g['title']) . '" loading="lazy">' : '<video src="' . e($g['video']) . '#t=0.5" preload="metadata" muted playsinline></video>';
    return '<button type="button" class="g-tile" data-kind="' . ($vid ? 'video' : 'photo') . '" data-src="' . e($yt ?: ($vid ? $g['video'] : $th)) . '" data-type="' . ($yt !== '' ? 'yt' : ($vid ? 'file' : 'img')) . '" data-title="' . e($g['title']) . '" aria-label="' . e(($vid ? 'Play video: ' : 'Open photo: ') . $g['title']) . '">' .
        $pic . ($vid ? '<span class="g-play" aria-hidden="true">▶</span>' : '') . ($g['title'] !== '' && $g['title'] !== null ? '<span class="g-cap">' . e($g['title']) . '</span>' : '') . '</button>';
}
function gallery_block(array $items): string {
    $p = count(array_filter($items, fn($g) => $g['kind'] !== 'video')); $v = count($items) - $p;
    $h = '<div class="g-wrap" data-gallery>';
    if ($p && $v) $h .= '<div class="loc-tabs"><button type="button" class="loc-tab on" data-g="all">All</button><button type="button" class="loc-tab" data-g="photo">📷 Photos</button><button type="button" class="loc-tab" data-g="video">🎬 Videos</button></div>';
    return $h . '<div class="g-grid">' . implode('', array_map('gallery_tile', $items)) . '</div></div>';
}

/* ---------- blog ---------- */
function blog_list(int $limit = 0, int $offset = 0, string $cat = ''): array {
    if (!table_ready('blog_posts')) return [];
    $st = db()->prepare('SELECT * FROM blog_posts WHERE visible=1 AND created_at<=?' . ($cat !== '' ? ' AND category=?' : '') . ' ORDER BY created_at DESC, id DESC' . ($limit ? " LIMIT $limit OFFSET $offset" : ''));
    $st->execute($cat !== '' ? [now(), $cat] : [now()]);
    return $st->fetchAll();
}
function blog_art(array $p): string {
    if (img_ok((string)$p['image'])) return '<img class="kb-pic" src="' . e($p['image']) . '" alt="" loading="lazy">';
    $k = [['style' => 'pigtails', 'shirt' => '#ff4d8d', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'wave'], ['style' => 'cap', 'shirt' => '#3b5bdb', 'bottom' => '#22b07d', 'pose' => 'up', 'holdColor' => '#ffb020'],
          ['style' => 'curly', 'shirt' => '#22b07d', 'bottom' => '#9775fa', 'pose' => 'down', 'hold' => 'balloon', 'holdColor' => '#ff6b4a'], ['style' => 'short', 'shirt' => '#ffb020', 'bottom' => '#3b5bdb', 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#ff4d8d']];
    return kid_svg($k[(int)$p['id'] % 4]);
}
function blog_card(array $p, int $i = 0): string {
    return '<a class="kb-card reveal" data-delay="' . ($i % 3) * 100 . '" href="post.php?slug=' . rawurlencode($p['slug']) . '"><div class="kb-art" style="background:' . ['#ffe3ef', '#e7f3ff', '#e3f9ec', '#fff4c7'][(int)$p['id'] % 4] . '">' . blog_art($p) . '</div>
      <div class="kb-body"><span class="kb-meta">' . e($p['category']) . '</span><h3>' . e($p['title']) . '</h3><p>' . e($p['summary']) . '</p><span class="kb-more">Read more →</span></div></a>';
}
/* Plain text to HTML: empty line = new paragraph, "## " = heading, "- " = list */
function blog_html(string $s): string {
    $h = '';
    foreach (preg_split('/\n\s*\n/', trim(str_replace("\r", '', $s))) as $b) {
        $buf = []; $list = [];
        $flush = function () use (&$h, &$buf, &$list) {
            if ($buf) $h .= '<p>' . implode('<br>', array_map('e', $buf)) . '</p>';
            if ($list) $h .= '<ul class="check-list">' . implode('', array_map(fn($x) => '<li>' . e($x) . '</li>', $list)) . '</ul>';
            $buf = $list = [];
        };
        foreach (explode("\n", $b) as $l) {
            $l = trim($l);
            if (preg_match('/^#{1,3}\s+(.+)$/', $l, $m)) { $flush(); $h .= '<h2>' . e($m[1]) . '</h2>'; }
            elseif (preg_match('/^[-•*]\s+(.+)$/u', $l, $m)) { if ($buf) $flush(); $list[] = $m[1]; }
            elseif ($l !== '') { if ($list) $flush(); $buf[] = $l; }
        }
        $flush();
    }
    return $h;
}
