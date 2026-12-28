<?php
/* Editable website content.
   content_schema.php lists every text, list, picture and menu with its starting value.
   Only what has been changed in the admin is stored (table site_content). */

function content_schema(): array {
    static $s = null;
    return $s ?? ($s = require __DIR__ . '/content_schema.php');
}
/* key => field, for all pages */
function content_fields(): array {
    static $f = null;
    if ($f === null) {
        $f = [];
        foreach (content_schema() as $page) foreach ($page['groups'] as $fields) foreach ($fields as $fd) $f[$fd[0]] = $fd;
    }
    return $f;
}
function content_saved(): array {
    if (!isset($GLOBALS['__content'])) $GLOBALS['__content'] = db()->query('SELECT k,v FROM site_content')->fetchAll(PDO::FETCH_KEY_PAIR);
    return $GLOBALS['__content'];
}
/* The database keeps the short codes Cambridge / Motherhood; visitors and admins always see the full name. */
function brand_parts(string $b): array {
    $k = ['Cambridge' => 'cam', 'Motherhood' => 'mom'][$b] ?? '';
    return $k === '' ? [$b, ''] : [trim(c_raw("site_{$k}_a")), trim(c_raw("site_{$k}_b"))];
}
function brand_full(string $b): string { return trim(implode(' ', brand_parts($b))); }
/* The town of a location: "Mohalla Nanaksar, Tarn Taran" -> "Tarn Taran" */
function town_of(string $city): string {
    $p = array_values(array_filter(array_map('trim', explode(',', $city)), fn($x) => $x !== '' && !preg_match('/^(near|opp|opposite|behind|phase|sector|sec|block)\b/i', $x)));
    return $p ? end($p) : $city;
}
function brand_logo_src(string $b): string {
    $k = $b === 'Motherhood' ? 'mom' : 'cam';
    return ci("site_{$k}_logo") ?: 'assets/img/logo-' . ($k === 'mom' ? 'motherhood' : 'cambridge') . '.png';
}
/* The preschool's own logo picture */
function brand_logo(string $b, string $cls = ''): string {
    return '<span class="blogo ' . $cls . '"><img src="' . e(brand_logo_src($b)) . '" alt="' . e(brand_full($b)) . '"></span>';
}
/* Logo + full name */
function brand_mark(string $b, string $cls = ''): string {
    // the real logo with the full name written out below it
    return '<span class="bmark ' . ($b === 'Motherhood' ? 'mom ' : 'cam ') . $cls . '">' . brand_logo($b) . '<strong>' . e(brand_full($b)) . '</strong></span>';
}

/* Raw value: saved text or the starting value */
function c_raw(string $k) {
    $f = content_fields()[$k] ?? null;
    if (!$f) return '';
    $saved = content_saved();
    if (!array_key_exists($k, $saved)) return $f[3];
    if ($f[2] === 'rows') { $r = json_decode((string)$saved[$k], true); return is_array($r) ? $r : $f[3]; }
    return (string)$saved[$k];
}
function save_content(string $k, ?string $v, string $by = ''): void {
    $pdo = db();
    $pdo->prepare('DELETE FROM site_content WHERE k=?')->execute([$k]);
    if ($v !== null) $pdo->prepare('INSERT INTO site_content (k,v,updated_by,updated_at) VALUES (?,?,?,?)')->execute([$k, $v, $by, now()]);
    unset($GLOBALS['__content']);
}

/* {open} {soon} {total} {states} {session} {site} {phone} {email} + extra ones such as {city} */
function c_tokens(string $s, array $extra = []): string {
    if (strpos($s, '{') === false) return $s;
    static $base = null;
    if ($base === null) {
        $l = all_locations();
        $open = count(array_filter($l, fn($x) => $x['status'] === 'open'));
        $base = ['{open}' => $open, '{soon}' => count($l) - $open, '{total}' => count($l), '{states}' => count(array_unique(array_column($l, 'state'))),
            '{cambridge}' => brand_full('Cambridge'), '{motherhood}' => brand_full('Motherhood'),
            '{session}' => c_raw('site_session'), '{site}' => c_raw('site_name'), '{phone}' => c_raw('site_phone'), '{email}' => c_raw('site_email')];
    }
    foreach ($extra as $k => $v) $base2['{' . $k . '}'] = $v;
    return strtr($s, ($base2 ?? []) + $base);
}

function c(string $k, array $extra = []): string { return c_tokens((string)c_raw($k), $extra); }                 // plain text
function t(string $k, array $extra = []): string { return e(c($k, $extra)); }                                     // safe for HTML
function tb(string $k, array $extra = []): string { return nl2br(e(c($k, $extra))); }                             // with line breaks
function con(string $k): bool { return c_raw($k) === '1'; }                                                       // on / off
function cl(string $k): array { return array_values(array_filter(array_map('trim', explode("\n", c($k))), 'strlen')); } // one per line
function cr(string $k): array {                                                                                    // repeating rows
    return array_map(fn($r) => array_map(fn($v) => c_tokens((string)$v), $r), (array)c_raw($k));
}
function site(string $k): string { return c('site_' . $k); }

/* Picture path that is safe to print: uploaded / built-in file or an https address. $prefix = '../' inside the admin. */
function img_ok(string $p): bool {
    return (bool)preg_match('#^(uploads|assets)/[A-Za-z0-9_\-/]+\.(png|jpe?g|webp|gif|svg)$#i', $p) || (bool)preg_match('#^https://[^\s"\'<>]+$#i', $p);
}
function ci(string $k): string { $p = trim((string)c_raw($k)); return $p !== '' && img_ok($p) ? $p : ''; }
function pic(string $k, string $fallbackHtml, string $cls = 'custom-pic', string $alt = ''): string {
    $p = ci($k);
    return $p !== '' ? '<img class="' . $cls . '" src="' . e($p) . '" alt="' . e($alt) . '" loading="lazy">' : $fallbackHtml;
}
function color_ok(string $c, string $def): string { return preg_match('/^#[0-9a-f]{6}$/i', $c) ? $c : $def; }
function options_html(string $k, string $first = ''): string {
    $h = $first !== '' ? '<option value="">' . e($first) . '</option>' : '';
    foreach (cl($k) as $o) $h .= '<option>' . e($o) . '</option>';
    return $h;
}
/* Page <title> and description for the header */
function page_meta(string $page): void {
    $GLOBALS['page_title'] = c($page . '_meta_title');
    $GLOBALS['meta_desc'] = c($page . '_meta_desc');
}
