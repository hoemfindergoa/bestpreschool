<?php
/* =========================================================
   Original cartoon SVG artwork (no external images needed)
   ========================================================= */

/* ---------- Cute bee ---------- */
function bee_svg($cls = 'bee-svg', $w = 54): string {
    return '<svg class="' . $cls . '" width="' . $w . '" viewBox="0 0 64 52" aria-hidden="true">
      <g class="wing wing-l"><ellipse cx="24" cy="12" rx="10" ry="13" fill="#e8f6ff" stroke="#1d2a6b" stroke-width="2" opacity=".95"/></g>
      <g class="wing wing-r"><ellipse cx="38" cy="11" rx="9" ry="12" fill="#e8f6ff" stroke="#1d2a6b" stroke-width="2" opacity=".95"/></g>
      <path d="M8 32 L1 33 L8 36Z" fill="#1d2a6b"/>
      <ellipse cx="30" cy="32" rx="22" ry="15" fill="#ffd21f" stroke="#1d2a6b" stroke-width="2.5"/>
      <path d="M22 18.5 Q19 32 22 45.5" stroke="#1d2a6b" stroke-width="6" fill="none"/>
      <path d="M33 17.2 Q30 32 33 46.8" stroke="#1d2a6b" stroke-width="6" fill="none"/>
      <circle cx="50" cy="29" r="10" fill="#ffd21f" stroke="#1d2a6b" stroke-width="2.5"/>
      <circle cx="53" cy="27" r="2.6" fill="#1d2a6b"/><circle cx="54" cy="26" r=".9" fill="#fff"/>
      <circle cx="54" cy="33" r="2" fill="#ff8fab" opacity=".8"/>
      <path d="M48 34 Q51 37 55 35" stroke="#1d2a6b" stroke-width="1.6" fill="none" stroke-linecap="round"/>
      <path d="M47 20 Q46 12 42 9" stroke="#1d2a6b" stroke-width="2" fill="none"/><circle cx="42" cy="9" r="2.4" fill="#1d2a6b"/>
      <path d="M53 20 Q56 12 60 10" stroke="#1d2a6b" stroke-width="2" fill="none"/><circle cx="60" cy="10" r="2.4" fill="#1d2a6b"/>
    </svg>';
}

/* ---------- Cartoon kid (group content, 120 x 200 box) ---------- */
function kid(array $o = []): string {
    $o += ['skin' => '#f6c9a0', 'hair' => '#3b2416', 'style' => 'short', 'shirt' => '#ff6b4a',
           'bottom' => '#3b5bdb', 'pose' => 'wave', 'skirt' => false, 'hold' => '', 'holdColor' => '#ff4d8d'];
    $s = $o['skin']; $h = $o['hair']; $sh = $o['shirt']; $b = $o['bottom'];
    $hair = '';
    switch ($o['style']) {
        case 'pigtails':
            $hair = '<circle cx="26" cy="44" r="13" fill="' . $h . '"/><circle cx="94" cy="44" r="13" fill="' . $h . '"/>
                     <circle cx="30" cy="36" r="4" fill="#ff4d8d"/><circle cx="90" cy="36" r="4" fill="#ff4d8d"/>';
            $top = '<path d="M29 50 Q30 18 60 18 Q90 18 91 50 Q80 32 60 34 Q40 32 29 50Z" fill="' . $h . '"/>';
            break;
        case 'curly':
            $hair = '';
            $top = '<g fill="' . $h . '"><circle cx="34" cy="38" r="10"/><circle cx="46" cy="26" r="11"/><circle cx="60" cy="22" r="11"/>
                    <circle cx="74" cy="26" r="11"/><circle cx="86" cy="38" r="10"/><circle cx="31" cy="50" r="7"/><circle cx="89" cy="50" r="7"/></g>';
            break;
        case 'long':
            $hair = '<path d="M28 50 Q24 92 36 98 L44 70Z M92 50 Q96 92 84 98 L76 70Z" fill="' . $h . '"/>';
            $top = '<path d="M29 54 Q26 18 60 18 Q94 18 91 54 Q86 36 70 34 Q62 42 44 40 Q34 42 29 54Z" fill="' . $h . '"/>
                    <path d="M76 26 q8 -6 14 0 q-6 6 -14 0z" fill="#ffd21f"/>';
            break;
        case 'cap':
            $top = '<path d="M30 46 Q30 18 60 18 Q90 18 90 46Z" fill="' . $o['holdColor'] . '"/><path d="M84 44 Q104 44 108 50 L84 50Z" fill="' . $o['holdColor'] . '"/>
                    <circle cx="60" cy="19" r="4" fill="#ffd21f"/><path d="M32 46 Q36 52 40 46" fill="' . $h . '"/>';
            break;
        default: // short
            $top = '<path d="M29 50 Q28 18 60 18 Q92 18 91 50 Q86 34 74 32 Q70 40 58 36 Q46 40 40 34 Q32 38 29 50Z" fill="' . $h . '"/>';
    }

    $armL = '<path d="M42 94 Q30 110 28 128" stroke="' . $sh . '" stroke-width="12" stroke-linecap="round" fill="none"/><circle cx="28" cy="131" r="7" fill="' . $s . '"/>';
    $armR = '<path d="M78 94 Q90 110 92 128" stroke="' . $sh . '" stroke-width="12" stroke-linecap="round" fill="none"/><circle cx="92" cy="131" r="7" fill="' . $s . '"/>';
    if ($o['pose'] === 'wave' || $o['pose'] === 'up') {
        $armR = '<g><path d="M78 94 Q96 84 102 64" stroke="' . $sh . '" stroke-width="12" stroke-linecap="round" fill="none"/><circle cx="103" cy="58" r="7.5" fill="' . $s . '"/>
                 <animateTransform attributeName="transform" type="rotate" values="-8 78 94;14 78 94;-8 78 94" dur="1.1s" repeatCount="indefinite"/></g>';
    }
    if ($o['pose'] === 'up') {
        $armL = '<g><path d="M42 94 Q24 84 18 64" stroke="' . $sh . '" stroke-width="12" stroke-linecap="round" fill="none"/><circle cx="17" cy="58" r="7.5" fill="' . $s . '"/>
                 <animateTransform attributeName="transform" type="rotate" values="8 42 94;-14 42 94;8 42 94" dur="1.1s" repeatCount="indefinite"/></g>';
    }
    $hold = '';
    if ($o['hold'] === 'balloon') {
        $hold = '<g><path d="M28 131 Q20 90 30 40" stroke="#555" stroke-width="1.5" fill="none"/>
                 <ellipse cx="30" cy="22" rx="16" ry="20" fill="' . $o['holdColor'] . '"/><path d="M27 42 L33 42 L30 38Z" fill="' . $o['holdColor'] . '"/>
                 <ellipse cx="24" cy="14" rx="4" ry="7" fill="#fff" opacity=".45"/>
                 <animateTransform attributeName="transform" type="rotate" values="-4 28 131;4 28 131;-4 28 131" dur="3s" repeatCount="indefinite"/></g>';
    } elseif ($o['hold'] === 'book') {
        $hold = '<g transform="translate(70 112) rotate(-8)"><rect width="30" height="22" rx="3" fill="' . $o['holdColor'] . '"/><rect x="14" width="2" height="22" fill="#fff" opacity=".6"/><rect x="4" y="5" width="7" height="2" fill="#fff"/><rect x="19" y="5" width="7" height="2" fill="#fff"/></g>';
    } elseif ($o['hold'] === 'star') {
        $hold = '<path transform="translate(92 40)" d="M11 0 L14 8 L22 8 L16 13 L18 21 L11 16 L4 21 L6 13 L0 8 L8 8Z" fill="#ffd21f" stroke="#e8a400" stroke-width="1.5"><animateTransform attributeName="transform" type="rotate" additive="sum" values="0 11 11;360 11 11" dur="6s" repeatCount="indefinite"/></path>';
    }

    $bottom = $o['skirt']
        ? '<path d="M36 128 L84 128 L94 154 L26 154Z" fill="' . $b . '"/>'
        : '<rect x="38" y="126" width="44" height="26" rx="8" fill="' . $b . '"/><rect x="58" y="136" width="4" height="16" fill="#000" opacity=".12"/>';

    return '<g class="kid">
      <ellipse cx="60" cy="194" rx="34" ry="6" fill="#000" opacity=".12"/>
      <rect x="45" y="148" width="11" height="36" rx="5" fill="' . $s . '"/><rect x="64" y="148" width="11" height="36" rx="5" fill="' . $s . '"/>
      <ellipse cx="48" cy="187" rx="12" ry="7" fill="#1d2a6b"/><ellipse cx="72" cy="187" rx="12" ry="7" fill="#1d2a6b"/>
      ' . $bottom . '
      <path d="M38 96 Q38 84 52 82 L68 82 Q82 84 82 96 L84 134 L36 134Z" fill="' . $sh . '"/>
      <path d="M50 82 Q60 92 70 82" fill="#fff" opacity=".6"/>
      <circle cx="60" cy="104" r="5" fill="#fff" opacity=".55"/>
      ' . $armL . $armR . $hair . '
      <circle cx="30" cy="56" r="7" fill="' . $s . '"/><circle cx="90" cy="56" r="7" fill="' . $s . '"/>
      <circle cx="60" cy="52" r="31" fill="' . $s . '"/>
      ' . $top . '
      <g class="eyes"><ellipse cx="48" cy="55" rx="4" ry="5" fill="#1d1d2b"/><ellipse cx="72" cy="55" rx="4" ry="5" fill="#1d1d2b"/>
      <circle cx="49.5" cy="53" r="1.5" fill="#fff"/><circle cx="73.5" cy="53" r="1.5" fill="#fff"/>
      <animate attributeName="opacity" values="1;1;0;1;1" keyTimes="0;.92;.95;.98;1" dur="4s" repeatCount="indefinite"/></g>
      <circle cx="41" cy="65" r="5.5" fill="#ff8fab" opacity=".55"/><circle cx="79" cy="65" r="5.5" fill="#ff8fab" opacity=".55"/>
      <path d="M50 66 Q60 78 70 66Z" fill="#d6334f"/><path d="M54 71 Q60 76 66 71" fill="#ff8fa3"/>
      ' . $hold . '
    </g>';
}

function kid_svg(array $o = [], string $cls = 'kid-svg'): string {
    return '<svg class="' . $cls . '" viewBox="-10 -10 140 214" aria-hidden="true">' . kid($o) . '</svg>';
}

/* ---------- Hero illustration ---------- */
function hero_scene(): string {
    $k1 = kid(['skin' => '#f6c9a0', 'hair' => '#2b1a10', 'style' => 'pigtails', 'shirt' => '#ff4d8d', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'down', 'hold' => 'balloon', 'holdColor' => '#3b5bdb']);
    $k2 = kid(['skin' => '#c98b5e', 'hair' => '#1a1a1a', 'style' => 'cap', 'shirt' => '#22b07d', 'bottom' => '#3b5bdb', 'pose' => 'up', 'holdColor' => '#ff6b4a']);
    $k3 = kid(['skin' => '#e8b48a', 'hair' => '#5a3418', 'style' => 'curly', 'shirt' => '#ffb020', 'bottom' => '#7048e8', 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#ff4d8d']);
    return '<svg class="hero-scene" viewBox="0 0 640 500" aria-hidden="true">
      <defs>
        <linearGradient id="hillA" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8ee06b"/><stop offset="1" stop-color="#4cbf4a"/></linearGradient>
        <linearGradient id="hillB" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b6ef8a"/><stop offset="1" stop-color="#76d35a"/></linearGradient>
      </defs>
      <!-- rainbow -->
      <g class="rainbow" fill="none" stroke-linecap="round" opacity=".9">
        <path d="M120 330 A200 200 0 0 1 520 330" stroke="#ff6b6b" stroke-width="18"/>
        <path d="M138 330 A182 182 0 0 1 502 330" stroke="#ffb020" stroke-width="18"/>
        <path d="M156 330 A164 164 0 0 1 484 330" stroke="#ffe34d" stroke-width="18"/>
        <path d="M174 330 A146 146 0 0 1 466 330" stroke="#5fd068" stroke-width="18"/>
        <path d="M192 330 A128 128 0 0 1 448 330" stroke="#4dabf7" stroke-width="18"/>
        <path d="M210 330 A110 110 0 0 1 430 330" stroke="#9775fa" stroke-width="18"/>
      </g>
      <!-- sun -->
      <g transform="translate(560 70)">
        <g class="sun-rays" fill="#ffd21f">' . implode('', array_map(fn($a) => '<rect x="-4" y="-66" width="8" height="20" rx="4" transform="rotate(' . $a . ')"/>', range(0, 330, 30))) . '</g>
        <circle r="40" fill="#ffd21f" stroke="#ffb020" stroke-width="4"/>
        <circle cx="-13" cy="-6" r="4" fill="#1d2a6b"/><circle cx="13" cy="-6" r="4" fill="#1d2a6b"/>
        <path d="M-14 10 Q0 24 14 10" stroke="#1d2a6b" stroke-width="4" fill="none" stroke-linecap="round"/>
        <circle cx="-22" cy="8" r="5" fill="#ff8fab" opacity=".6"/><circle cx="22" cy="8" r="5" fill="#ff8fab" opacity=".6"/>
      </g>
      <!-- clouds -->
      <g class="cloud c1" fill="#fff"><circle cx="90" cy="80" r="26"/><circle cx="120" cy="70" r="32"/><circle cx="152" cy="82" r="24"/><rect x="66" y="80" width="110" height="26" rx="13"/></g>
      <g class="cloud c2" fill="#fff" opacity=".9"><circle cx="380" cy="50" r="18"/><circle cx="402" cy="42" r="24"/><circle cx="426" cy="52" r="17"/><rect x="362" y="52" width="82" height="18" rx="9"/></g>
      <!-- hills -->
      <path d="M0 360 Q160 280 330 350 T640 330 L640 500 L0 500Z" fill="url(#hillB)"/>
      <!-- school house -->
      <g class="school" transform="translate(410 210)">
        <rect x="0" y="60" width="170" height="120" rx="8" fill="#ff6b4a"/>
        <path d="M-14 66 L85 0 L184 66Z" fill="#3b5bdb"/>
        <rect x="68" y="16" width="34" height="34" rx="17" fill="#fff"/><circle cx="85" cy="33" r="13" fill="#ffd21f"/>
        <path d="M85 33 L85 24 M85 33 L92 36" stroke="#1d2a6b" stroke-width="3" stroke-linecap="round"/>
        <rect x="64" y="120" width="42" height="60" rx="21" fill="#ffd21f"/><circle cx="96" cy="152" r="3" fill="#1d2a6b"/>
        <rect x="16" y="84" width="36" height="32" rx="6" fill="#bde3ff" stroke="#fff" stroke-width="4"/>
        <rect x="118" y="84" width="36" height="32" rx="6" fill="#bde3ff" stroke="#fff" stroke-width="4"/>
        <rect x="83" y="-44" width="4" height="46" fill="#1d2a6b"/>
        <path class="flag" d="M87 -44 Q100 -50 112 -42 Q124 -34 112 -28 Q100 -22 87 -28Z" fill="#ff4d8d"/>
        <text x="85" y="78" text-anchor="middle" font-family="Fredoka, sans-serif" font-weight="700" font-size="13" fill="#fff">PRESCHOOL</text>
      </g>
      <!-- tree -->
      <g transform="translate(40 230)"><rect x="34" y="70" width="18" height="70" rx="6" fill="#a0612b"/>
        <g class="tree-top"><circle cx="43" cy="56" r="40" fill="#3fb950"/><circle cx="18" cy="70" r="26" fill="#3fb950"/><circle cx="70" cy="70" r="26" fill="#2ea043"/>
        <circle cx="30" cy="40" r="5" fill="#ff6b6b"/><circle cx="60" cy="52" r="5" fill="#ff6b6b"/><circle cx="40" cy="74" r="5" fill="#ff6b6b"/></g></g>
      <path d="M0 410 Q200 350 400 420 T640 400 L640 500 L0 500Z" fill="url(#hillA)"/>
      <!-- flowers -->
      ' . implode('', array_map(fn($p) => '<g class="flower" transform="translate(' . $p[0] . ' ' . $p[1] . ')"><rect x="-1.5" y="0" width="3" height="18" fill="#2ea043"/><g fill="' . $p[2] . '"><circle cx="0" cy="-6" r="5"/><circle cx="6" cy="0" r="5"/><circle cx="0" cy="6" r="5"/><circle cx="-6" cy="0" r="5"/></g><circle r="4" fill="#ffd21f"/></g>',
            [[30, 440, '#ff4d8d'], [600, 430, '#9775fa'], [360, 470, '#ff6b4a'], [250, 450, '#4dabf7'], [520, 470, '#ff4d8d']])) . '
      <!-- ABC blocks -->
      <g transform="translate(300 400)" font-family="Fredoka, sans-serif" font-weight="700" font-size="26" text-anchor="middle">
        <g class="block b1"><rect width="40" height="40" rx="6" fill="#ff6b4a"/><text x="20" y="30" fill="#fff">A</text></g>
        <g class="block b2" transform="translate(44 0)"><rect width="40" height="40" rx="6" fill="#3b5bdb"/><text x="20" y="30" fill="#fff">B</text></g>
        <g class="block b3" transform="translate(22 -44)"><rect width="40" height="40" rx="6" fill="#22b07d"/><text x="20" y="30" fill="#fff">C</text></g>
      </g>
      <!-- kids -->
      <g transform="translate(110 262) scale(1.05)">' . $k1 . '</g>
      <g transform="translate(205 248) scale(1.12)"><g class="jump">' . $k2 . '</g></g>
      <g transform="translate(400 300) scale(.9)">' . $k3 . '</g>
    </svg>';
}

/* ---------- Simple icon set (64x64) ---------- */
function icon(string $name, string $c = '#3b5bdb'): string {
    $p = [
      'school' => '<path d="M8 28 L32 12 L56 28Z" fill="' . $c . '"/><rect x="12" y="28" width="40" height="26" rx="3" fill="' . $c . '" opacity=".75"/><rect x="27" y="38" width="10" height="16" rx="5" fill="#fff"/><circle cx="32" cy="24" r="4" fill="#fff"/>',
      'megaphone' => '<path d="M10 26 L36 14 L36 50 L10 38Z" fill="' . $c . '"/><rect x="36" y="22" width="8" height="20" rx="3" fill="' . $c . '" opacity=".7"/><path d="M14 38 L18 52 L26 52 L22 40" fill="' . $c . '" opacity=".8"/><path d="M48 24 Q54 32 48 40" stroke="' . $c . '" stroke-width="3" fill="none" stroke-linecap="round"/><path d="M52 18 Q62 32 52 46" stroke="' . $c . '" stroke-width="3" fill="none" stroke-linecap="round"/>',
      'target' => '<circle cx="30" cy="34" r="22" fill="' . $c . '" opacity=".25"/><circle cx="30" cy="34" r="15" fill="' . $c . '" opacity=".55"/><circle cx="30" cy="34" r="7" fill="' . $c . '"/><path d="M30 34 L54 10" stroke="#1d2a6b" stroke-width="3"/><path d="M48 8 L56 8 L56 16" stroke="#1d2a6b" stroke-width="3" fill="none"/>',
      'handshake' => '<path d="M6 30 L18 20 L30 26 L22 34Z" fill="' . $c . '"/><path d="M58 30 L46 20 L32 26 L42 38 Q40 44 34 42 L24 34" fill="' . $c . '" opacity=".75"/><path d="M22 34 L32 44 Q36 46 38 42" stroke="#1d2a6b" stroke-width="3" fill="none" stroke-linecap="round"/>',
      'rocket' => '<path d="M32 6 Q46 18 44 40 L20 40 Q18 18 32 6Z" fill="' . $c . '"/><circle cx="32" cy="24" r="6" fill="#fff"/><path d="M20 32 L10 44 L20 42Z M44 32 L54 44 L44 42Z" fill="' . $c . '" opacity=".7"/><path d="M26 42 Q32 60 38 42Z" fill="#ffb020"/>',
      'chart' => '<rect x="10" y="34" width="10" height="20" rx="3" fill="' . $c . '" opacity=".5"/><rect x="26" y="24" width="10" height="30" rx="3" fill="' . $c . '" opacity=".75"/><rect x="42" y="12" width="10" height="42" rx="3" fill="' . $c . '"/><path d="M8 28 L24 18 L36 22 L54 6" stroke="#1d2a6b" stroke-width="3" fill="none" stroke-linecap="round"/>',
      'shield' => '<path d="M32 6 L54 14 Q54 42 32 58 Q10 42 10 14Z" fill="' . $c . '"/><path d="M22 32 L30 40 L44 24" stroke="#fff" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>',
      'people' => '<circle cx="22" cy="22" r="9" fill="' . $c . '"/><circle cx="42" cy="22" r="9" fill="' . $c . '" opacity=".7"/><path d="M6 52 Q6 34 22 34 Q38 34 38 52Z" fill="' . $c . '"/><path d="M28 52 Q28 34 42 34 Q58 34 58 52Z" fill="' . $c . '" opacity=".7"/>',
      'globe' => '<circle cx="32" cy="32" r="24" fill="' . $c . '"/><path d="M8 32 H56 M32 8 Q18 32 32 56 Q46 32 32 8" stroke="#fff" stroke-width="3" fill="none"/>',
      'heart' => '<path d="M32 54 Q6 36 10 20 Q16 6 32 18 Q48 6 54 20 Q58 36 32 54Z" fill="' . $c . '"/>',
      'star' => '<path d="M32 6 L39 24 L58 24 L43 36 L49 56 L32 44 L15 56 L21 36 L6 24 L25 24Z" fill="' . $c . '"/>',
      'support' => '<path d="M12 34 Q12 12 32 12 Q52 12 52 34" stroke="' . $c . '" stroke-width="5" fill="none"/><rect x="8" y="32" width="12" height="18" rx="5" fill="' . $c . '"/><rect x="44" y="32" width="12" height="18" rx="5" fill="' . $c . '"/><path d="M50 50 Q50 58 38 58" stroke="' . $c . '" stroke-width="3" fill="none"/>',
      'bag' => '<rect x="10" y="20" width="44" height="36" rx="8" fill="' . $c . '"/><path d="M22 20 Q22 8 32 8 Q42 8 42 20" stroke="' . $c . '" stroke-width="4" fill="none"/><circle cx="24" cy="30" r="3" fill="#fff"/><circle cx="40" cy="30" r="3" fill="#fff"/>',
      'pin' => '<path d="M32 58 Q12 34 12 24 A20 20 0 0 1 52 24 Q52 34 32 58Z" fill="' . $c . '"/><circle cx="32" cy="24" r="8" fill="#fff"/>',
      'phone' => '<path d="M18 8 L26 8 L30 20 L24 24 Q28 36 40 40 L44 34 L56 38 L56 46 Q56 56 46 56 Q12 52 8 18 Q8 8 18 8Z" fill="' . $c . '"/>',
      'mail' => '<rect x="8" y="14" width="48" height="36" rx="6" fill="' . $c . '"/><path d="M10 18 L32 34 L54 18" stroke="#fff" stroke-width="3" fill="none"/>',
      'clock' => '<circle cx="32" cy="32" r="24" fill="' . $c . '"/><path d="M32 18 V32 L42 38" stroke="#fff" stroke-width="4" fill="none" stroke-linecap="round"/>',
      'blocks' => '<rect x="8" y="30" width="22" height="22" rx="4" fill="' . $c . '"/><rect x="34" y="30" width="22" height="22" rx="4" fill="' . $c . '" opacity=".7"/><rect x="21" y="6" width="22" height="22" rx="4" fill="' . $c . '" opacity=".85"/>',
      'bulb' => '<path d="M32 6 A18 18 0 0 1 42 40 L42 46 L22 46 L22 40 A18 18 0 0 1 32 6Z" fill="' . $c . '"/><rect x="24" y="48" width="16" height="6" rx="3" fill="#1d2a6b"/>',
    ];
    return '<svg viewBox="0 0 64 64" class="ico" aria-hidden="true">' . ($p[$name] ?? $p['star']) . '</svg>';
}

/* ---------- Small decorative bits ---------- */
function bee_divider(): string {
    return '<div class="bee-divider"><svg viewBox="0 0 160 30" aria-hidden="true"><path d="M5 22 Q50 2 80 16 T155 10" stroke="#1d2a6b" stroke-width="1.6" stroke-dasharray="4 5" fill="none" opacity=".45"/></svg>' . bee_svg('bee-svg mini', 30) . '</div>';
}

function wave($color = '#fff', $cls = '') : string {
    return '<svg class="wave ' . $cls . '" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40 Q120 0 240 40 T480 40 T720 40 T960 40 T1200 40 T1440 40 L1440 80 L0 80Z" fill="' . $color . '"/></svg>';
}

/* Construction scene for "Opening Shortly" pages */
function building_scene(): string {
    return '<svg class="build-scene" viewBox="0 0 360 260" aria-hidden="true">
      <rect x="0" y="220" width="360" height="40" rx="10" fill="#76d35a"/>
      <g class="crane"><rect x="270" y="40" width="10" height="182" fill="#ffb020"/><rect x="150" y="34" width="190" height="10" fill="#ffb020"/>
        <path d="M200 44 L200 90" stroke="#1d2a6b" stroke-width="2"><animate attributeName="d" values="M200 44 L200 90;M200 44 L200 120;M200 44 L200 90" dur="4s" repeatCount="indefinite"/></path>
        <rect x="186" y="90" width="28" height="22" rx="4" fill="#ff4d8d"><animate attributeName="y" values="90;120;90" dur="4s" repeatCount="indefinite"/></rect></g>
      <g font-family="Fredoka, sans-serif" font-weight="700" font-size="24" text-anchor="middle">
        <g class="stack s1"><rect x="60" y="180" width="42" height="42" rx="6" fill="#3b5bdb"/><text x="81" y="210" fill="#fff">S</text></g>
        <g class="stack s2"><rect x="106" y="180" width="42" height="42" rx="6" fill="#ff6b4a"/><text x="127" y="210" fill="#fff">O</text></g>
        <g class="stack s3"><rect x="83" y="134" width="42" height="42" rx="6" fill="#22b07d"/><text x="104" y="164" fill="#fff">O</text></g>
        <g class="stack s4"><rect x="152" y="180" width="42" height="42" rx="6" fill="#9775fa"/><text x="173" y="210" fill="#fff">N</text></g>
      </g>
      <g transform="translate(18 120) scale(.5)">' . kid(['style' => 'cap', 'shirt' => '#ffb020', 'bottom' => '#3b5bdb', 'pose' => 'wave', 'holdColor' => '#ffd21f']) . '</g>
    </svg>';
}

/* ---------- Location card (used on home + admissions page) ---------- */
function loc_card(array $l, int $delay = 0): string {
    $open = $l['status'] === 'open';
    $search = mb_strtolower($l['city'] . ' ' . $l['state'] . ' ' . $l['address'] . ' ' . brand_full($l['brand']));
    $tel = first_phone((string)$l['phone']);
    return '<article class="lcard reveal ' . ($open ? 'open' : 'soon') . '" data-delay="' . $delay . '" data-status="' . e($l['status']) . '" data-brand="' . e($l['brand']) . '" data-state="' . e($l['state']) . '" data-search="' . e($search) . '">
      ' . brand_mark($l['brand'], 'card') . '<div class="lc-top">' .
      ($open ? '<span class="status-badge open"><i class="dot"></i>Admission Open</span>' : '<span class="status-badge soon"><i class="dot"></i>Opening Shortly</span>') . '</div>
      <h4><a href="' . e(school_url((int)$l['id'])) . '">' . e($l['city']) . '</a></h4>
      <div class="state">' . icon('pin', '#ff4d8d') . e($l['state']) . '</div>
      <p class="addr">' . ($open ? e($l['address']) : 'This new school is opening shortly. Open its page to register your interest.') . '</p>' .
      (!$open ? '<span class="soon-art">🏗️</span>' : '') . '
      <div class="lc-actions">' .
        '<a class="btn ' . ($open ? 'btn-pink' : 'btn-yellow') . ' lc-main" href="' . e(school_url((int)$l['id'])) . '">View School →</a>' .
        ($open && $tel ? '<a class="btn btn-green" style="flex:0 0 46px;padding:10px" href="tel:' . e($tel) . '" aria-label="Call">📞</a>' : '') . '
      </div></article>';
}

/* Every state with its counts; a click opens that state's own page */
function state_chips(array $locs, string $current = '', string $extra = ''): string {
    $n = [];
    foreach ($locs as $l) { $n[$l['state']] = $n[$l['state']] ?? ['open' => 0, 'soon' => 0]; $n[$l['state']][$l['status'] === 'open' ? 'open' : 'soon']++; }
    ksort($n);
    $h = '<div class="state-box reveal"><div class="state-legend"><span class="o">Admission Open</span><span class="s">Opening Shortly</span></div><div class="state-chips">';
    foreach ($n as $st => $x) $h .= '<a href="admissions.php?state=' . rawurlencode($st) . e($extra) . '"' . ($st === $current ? ' class="on" aria-current="page"' : '') . '><span>📍 ' . e($st) . '</span>' .
        ($x['open'] ? '<b class="o" title="Admission Open">' . $x['open'] . '</b>' : '') . ($x['soon'] ? '<b class="s" title="Opening Shortly">' . $x['soon'] . '</b>' : '') . '</a>';
    return $h . '</div></div>';
}
/* Franchise forms: pick the preschool; its investment is shown and saved with the application */
function brand_choice(): string {
    $h = '<fieldset class="bpick"><legend>Choose your brand*</legend>';
    foreach (['Cambridge' => 'fr_cam_inv', 'Motherhood' => 'fr_mom_inv'] as $b => $k)
        $h .= '<label class="' . ($b === 'Motherhood' ? 'mom' : 'cam') . '"><input type="radio" name="brand" value="' . $b . '" required><span><strong>' . e(brand_full($b)) . '</strong><em><small>Investment</small> ' . t($k) . '</em></span></label>';
    return $h . '</fieldset>';
}
/* The two lists, Admission Open first. $limit = cards shown per list (0 = all). */
function loc_groups(array $locs, int $limit = 0): string {
    $h = '';
    foreach (['open' => 'Admission Open', 'soon' => 'Opening Shortly'] as $st => $name) {
        $list = array_values(array_filter($locs, fn($l) => $l['status'] === $st));
        if (!$list) continue;
        $h .= '<div class="loc-group ' . $st . '" id="' . $st . '" data-group><div class="lg-head"><span class="lg-num">' . count($list) . '</span><h3>' . $name . '</h3>' .
            ($limit ? '<a href="admissions.php?status=' . $st . '">See all →</a>' : '') . '</div><div class="loc-grid">';
        foreach ($limit ? array_slice($list, 0, $limit) : $list as $i => $l) $h .= loc_card($l, ($i % 3) * 80);
        $h .= '</div></div>';
    }
    return $h;
}
function loc_search(array $locs): string {
    $states = array_values(array_unique(array_column($locs, 'state'))); sort($states);
    $h = '<div class="filter-bar"><input type="search" data-f="q" placeholder="🔍 Search by city, area or pincode…" aria-label="Search schools"><select data-f="state" aria-label="State"><option value="all">All States</option>';
    foreach ($states as $s) $h .= '<option>' . e($s) . '</option>';
    return $h . '</select></div>';
}

/* Children on a green hill: the picture of the home page banner */
function hero_band(): string {
    $k = [['style' => 'short', 'shirt' => '#3b5bdb', 'bottom' => '#ffb020', 'pose' => 'wave', 'hold' => 'book', 'holdColor' => '#ff4d8d'], ['style' => 'pigtails', 'shirt' => '#ff4d8d', 'bottom' => '#ffd21f', 'skirt' => true, 'pose' => 'wave', 'hold' => 'balloon', 'holdColor' => '#3b5bdb'],
          ['style' => 'cap', 'skin' => '#c98b5e', 'shirt' => '#22b07d', 'bottom' => '#3b5bdb', 'pose' => 'up', 'holdColor' => '#ff6b4a'], ['style' => 'long', 'skin' => '#e8b48a', 'hair' => '#2b1a10', 'shirt' => '#9775fa', 'bottom' => '#ff6b4a', 'skirt' => true, 'pose' => 'up'],
          ['style' => 'curly', 'skin' => '#a86b45', 'hair' => '#1a1a1a', 'shirt' => '#ffb020', 'bottom' => '#22b07d', 'pose' => 'down', 'hold' => 'balloon', 'holdColor' => '#ff4d8d']];
    return '<div class="hero-band" aria-hidden="true"><svg class="hb-hill" viewBox="0 0 1200 150" preserveAspectRatio="none"><path d="M0 70 Q300 0 620 50 T1200 40 V150 H0Z" fill="#a6e36f"/><path d="M0 105 Q330 50 700 95 T1200 80 V150 H0Z" fill="#6cc94f"/></svg><div class="hb-kids">' . implode('', array_map(fn($x) => kid_svg($x), $k)) . '</div></div>';
}
/* *words* in the main line become coloured */
function hi_text(string $s): string {
    $i = 0;
    return nl2br(preg_replace_callback('/\*([^*]+)\*/', function ($m) use (&$i) { return '<em class="hi' . ($i++ % 3) . '">' . $m[1] . '</em>'; }, e($s)));
}

/* The same line, split into words that pop in one after another */
function hi_words(string $s): string {
    $n = 0; $i = 0; $h = '';
    $wrap = function (string $txt) use (&$n) { return preg_replace_callback('/[^\s]+/u', function ($m) use (&$n) { return '<span class="w" style="--i:' . $n++ . '">' . e($m[0]) . '</span>'; }, $txt); };
    foreach (preg_split('/(\*[^*]+\*)/', $s, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY) as $p)
        $h .= preg_match('/^\*([^*]+)\*$/', $p, $m) ? '<em class="hi' . ($i++ % 3) . '">' . $wrap($m[1]) . '</em>' : $wrap($p);
    return nl2br($h);
}

/* A sitting child for the swing, see-saw and slide. (0,0) = the seat */
function sit_kid(string $shirt, string $hair, string $skin = '#f6c9a0', bool $tails = false): string {
    return '<path d="M0 -6 L18 0 L20 22" fill="none" stroke="' . $skin . '" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/><ellipse cx="23" cy="25" rx="8" ry="5" fill="#14206b"/>
      <path d="M-12 2 Q-13 -34 0 -36 Q13 -34 11 2Z" fill="' . $shirt . '"/><path d="M4 -26 L20 -16" stroke="' . $skin . '" stroke-width="6" stroke-linecap="round"/>'
      . ($tails ? '<circle cx="-20" cy="-52" r="7" fill="' . $hair . '"/><circle cx="20" cy="-52" r="7" fill="' . $hair . '"/>' : '') .
      '<circle cx="0" cy="-51" r="18" fill="' . $skin . '"/><path d="M-19 -50 Q-19 -72 0 -72 Q19 -72 19 -50 Q10 -61 0 -60 Q-10 -61 -19 -50Z" fill="' . $hair . '"/>
      <circle cx="-6" cy="-49" r="2.3" fill="#1d2340"/><circle cx="7" cy="-49" r="2.3" fill="#1d2340"/><path d="M-5 -42 Q1 -36 7 -42" fill="none" stroke="#d6246b" stroke-width="2.4" stroke-linecap="round"/>';
}
/* Moving playground for the school pages: swing, see-saw, kite, slide, ball and the school bus */
function playground(string $brand): string {
    $roof = $brand === 'Motherhood' ? '#d6336c' : '#3b5bdb';
    $kid = fn($x, $y, $sc, $o, $cls = '') => '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $sc . ')"><g class="' . $cls . '">' . kid($o) . '</g></g>';
    $rays = ''; for ($i = 0; $i < 12; $i++) $rays .= '<rect x="-4" y="-66" width="8" height="18" rx="4" transform="rotate(' . $i * 30 . ')"/>';
    $fence = ''; foreach (['#ff8a5c', '#ffd21f', '#ff7aa8', '#6db3ff', '#b78bff', '#ffd21f', '#ff7aa8', '#6db3ff'] as $i => $c) $fence .= '<path d="M' . $i * 24 . ' 60 V12 L' . ($i * 24 + 8) . ' 2 L' . ($i * 24 + 16) . ' 12 V60Z" fill="' . $c . '"/>';
    $flowers = ''; foreach ([[90, 385, '#ff4d8d'], [430, 392, '#fff'], [760, 398, '#ffd21f'], [1010, 388, '#ff4d8d'], [1330, 392, '#fff'], [1530, 380, '#ffd21f']] as $i => [$x, $y, $c]) {
        $flowers .= '<g transform="translate(' . $x . ' ' . $y . ')"><g class="pg-flower" style="animation-delay:-' . $i * .5 . 's"><path d="M0 0 V-22" stroke="#2f8f3e" stroke-width="4"/>';
        for ($k = 0; $k < 5; $k++) $flowers .= '<circle cx="0" cy="-32" r="6" fill="' . $c . '" transform="rotate(' . $k * 72 . ' 0 -25)"/>';
        $flowers .= '<circle cx="0" cy="-25" r="5" fill="#ff9f1c"/></g></g>';
    }
    $wheel = fn($x) => '<g transform="translate(' . $x . ' 78)"><circle r="17" fill="#1d2340"/><g class="pg-wheel"><circle r="8" fill="#dfe5ff"/><path d="M-8 0 H8 M0 -8 V8" stroke="#7a86c0" stroke-width="2.5"/></g></g>';
    return '<div class="playground"><svg viewBox="0 0 1600 480" preserveAspectRatio="xMidYMax slice" role="img" aria-label="Children playing in the school playground">
    <g transform="translate(1180 80)"><g class="pg-spin" fill="#ffb020">' . $rays . '</g><circle r="40" fill="#ffd21f"/><circle cx="-13" cy="-6" r="4" fill="#1d2340"/><circle cx="13" cy="-6" r="4" fill="#1d2340"/><path d="M-14 9 Q0 23 14 9" fill="none" stroke="#1d2340" stroke-width="4" stroke-linecap="round"/></g>
    <g class="pg-cloud" fill="#fff"><path d="M120 110 a26 26 0 0 1 24 -36 a36 36 0 0 1 68 -6 a28 28 0 0 1 32 42Z"/></g><g class="pg-cloud pg-c2" fill="#fff"><path d="M880 100 a22 22 0 0 1 20 -30 a32 32 0 0 1 60 -6 a24 24 0 0 1 28 36Z"/></g>
    <g class="pg-bird" fill="none" stroke="#6b7bb8" stroke-width="4" stroke-linecap="round"><path d="M0 90 q10 -12 20 0 q10 -12 20 0"/><path d="M64 118 q8 -10 16 0 q8 -10 16 0"/></g>
    <path d="M0 270 Q260 190 560 262 T1130 236 T1600 262 V480 H0Z" fill="#b9e986"/><path d="M0 330 Q380 268 800 320 T1600 304 V480 H0Z" fill="#86d05b"/>
    <g transform="translate(56 125) scale(1.12)"><path d="M118 -28 V22" stroke="#14206b" stroke-width="5"/><path class="pg-flag" d="M120 -28 q26 -9 40 7 q-16 10 -40 7Z" fill="#ff4d8d"/><rect x="14" y="66" width="212" height="126" rx="8" fill="#fff6e0"/><path d="M0 74 L120 6 L240 74Z" fill="' . $roof . '"/>
      <path d="M46 60 V74 M194 60 V74" stroke="#14206b" stroke-width="3" stroke-linecap="round"/><rect x="26" y="70" width="188" height="47" rx="8" fill="#fff" stroke="' . $roof . '" stroke-width="2.5"/><image href="' . e(brand_logo_src($brand)) . '" x="34" y="74" width="172" height="39" preserveAspectRatio="xMidYMid meet"/>
      <g fill="#a9dcff" stroke="#fff" stroke-width="5"><rect x="34" y="124" width="40" height="36" rx="6"/><rect x="166" y="124" width="40" height="36" rx="6"/></g><path d="M94 192 V150 a26 26 0 0 1 52 0 V192Z" fill="#ff6b4a"/><circle cx="137" cy="168" r="4" fill="#ffd21f"/></g>
    <g transform="translate(1390 262)"><rect x="-6" y="22" width="200" height="8" rx="4" fill="#fff"/>' . $fence . '</g>
    <g transform="translate(330 0)"><g stroke="#ff4d8d" stroke-width="11" stroke-linecap="round"><path d="M52 168 L18 352 M52 168 L86 352 M232 168 L198 352 M232 168 L266 352"/></g><path d="M44 168 H240" stroke="#c92a6b" stroke-width="13" stroke-linecap="round"/>
      <g transform="translate(142 168)"><g class="pg-swing"><path d="M-15 0 V126 M17 0 V126" stroke="#55608f" stroke-width="3.5"/><rect x="-24" y="124" width="50" height="8" rx="4" fill="#ffd21f"/><g transform="translate(0 126)">' . sit_kid('#9775fa', '#2b1a10', '#e8b48a', true) . '</g></g></g></g>
    <g transform="translate(735 340)"><path d="M-22 20 L0 -26 L22 20Z" fill="#9775fa"/><g transform="translate(0 -26)"><g class="pg-saw"><rect x="-122" y="-6" width="244" height="12" rx="6" fill="#ffb020"/><g transform="translate(-96 -6)">' . sit_kid('#3b5bdb', '#3b2416') . '</g><g transform="translate(96 -6) scale(-1 1)">' . sit_kid('#22b07d', '#1a1a1a', '#a86b45', true) . '</g></g></g></g>
    ' . $kid(890, 214, .72, ['style' => 'cap', 'skin' => '#c98b5e', 'shirt' => '#ff6b4a', 'bottom' => '#14206b', 'pose' => 'wave', 'holdColor' => '#3b5bdb']) . '
    <g transform="translate(964 272)"><g class="pg-kite"><path d="M0 0 Q36 -50 84 -150" fill="none" stroke="#55608f" stroke-width="2.5"/><g transform="translate(84 -152) rotate(24)"><path d="M0 -40 L28 0 L0 46 L-28 0Z" fill="#ff4d8d"/><path d="M0 -40 L28 0 H-28Z" fill="#ffd21f"/><path d="M0 46 q12 14 0 26 q-12 12 0 26" fill="none" stroke="#3b5bdb" stroke-width="4"/></g></g></g>
    <g transform="translate(1060 0)"><path d="M30 214 V356 M66 214 V356" stroke="#3b5bdb" stroke-width="9" stroke-linecap="round"/><path d="M30 246 H66 M30 280 H66 M30 314 H66" stroke="#6db3ff" stroke-width="7"/><path d="M62 214 Q102 218 132 272 T216 348 H246" fill="none" stroke="#ffb020" stroke-width="18" stroke-linecap="round"/><g class="pg-slide">' . sit_kid('#ff4d8d', '#5b3317') . '</g></g>
    ' . $kid(1300, 226, .72, ['style' => 'pigtails', 'shirt' => '#ffb020', 'bottom' => '#3b5bdb', 'skirt' => true, 'pose' => 'up'], 'pg-jump') . '
    <g transform="translate(1343 214)"><g class="pg-ball"><circle r="17" fill="#ff4d8d"/><path d="M-17 0 Q0 -12 17 0 M0 -17 Q12 0 0 17" fill="none" stroke="#fff" stroke-width="3.5"/></g></g>
    <path d="M0 418 H1600 V480 H0Z" fill="#8b93b8"/><path d="M0 449 H1600" stroke="#fff" stroke-width="5" stroke-dasharray="44 34"/>' . $flowers . '
    <g class="pg-bus"><g transform="translate(0 366)"><rect width="232" height="76" rx="18" fill="#ffd21f"/><path d="M0 46 H232" stroke="#14206b" stroke-width="3"/><path d="M196 14 H214 Q230 16 230 40 H196Z" fill="#bfe6ff"/>
      <g fill="#bfe6ff"><rect x="16" y="12" width="48" height="28" rx="6"/><rect x="74" y="12" width="48" height="28" rx="6"/><rect x="132" y="12" width="48" height="28" rx="6"/></g><g><circle cx="40" cy="30" r="10" fill="#f6c9a0"/><path d="M30 28 Q40 12 50 28Z" fill="#3b2416"/><circle cx="98" cy="30" r="10" fill="#c98b5e"/><path d="M88 28 Q98 12 108 28Z" fill="#1a1a1a"/><circle cx="156" cy="30" r="10" fill="#e8b48a"/><path d="M146 28 Q156 12 166 28Z" fill="#5b3317"/></g>
      <text x="14" y="60" textLength="204" lengthAdjust="spacingAndGlyphs" font-family="Fredoka,sans-serif" font-weight="700" font-size="12" fill="#14206b">BEST PRESCHOOL AND DAYCARE</text>' . $wheel(48) . $wheel(186) . '</g></g>
    </svg></div>';
}
