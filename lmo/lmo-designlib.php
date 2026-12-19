<?php
/** Liga Manager Online 4
  *
  * https://github.com/henshingly/lmo_php8/
  *
  * This program is free software; you can redistribute it and/or
  * modify it under the terms of the GNU General Public License as
  * published by the Free Software Foundation; either version 2 of
  * the License, or (at your option) any later version.
  *
  * This program is distributed in the hope that it will be useful,
  * but WITHOUT ANY WARRANTY; without even the implied warranty of
  * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
  * General Public License for more details.
  *
  * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
  *
  *
  * Gemeinsame Funktionen des Designeditors (lmo-admindesign.php) und der
  * Live-Vorschau (lmo-designcss.php): Feldliste, Standardwerte, Pruefung der
  * Eingaben, Sprachtexte, Liga-Auswahl und die klickbaren Bereiche der Vorschau.
  */

/** Standardwerte (entsprechen install/config/cfg.txt, damit der Designeditor
  * auch nach dem Loeschen des install-Ordners "Standardwerte" anbieten kann). */
function lmo_design_defaults()
{
    return array_merge(lmo_design_light_defaults(), lmo_design_dark_defaults());
}

/** Standardwerte der hellen Darstellung */
function lmo_design_light_defaults()
{
    return [
        'page_background1' => '',
        'main_background1' => '#dde0fF',
        'main_color1' => '#000',
        'main_border1' => '1px solid #000',
        'main_fontfamily1' => 'sans-serif',
        'main_fontsize1' => '13px',
        'main_background2' => '',
        'main_color2' => '#009',
        'main_fontfamily2' => 'Trebuchet MS,sans-serif',
        'main_fontsize2' => '115%',
        'main_background4' => '#009',
        'main_color4' => '#eee',
        'main_border4' => '',
        'main_background5' => '#009',
        'main_color5' => '#eee',
        'main_border5' => '',
        'main_background6' => '#eee',
        'main_color6' => '#009',
        'main_border6' => '',
        'main_background7' => '#eee',
        'main_color7' => '#009',
        'main_border7' => '',
        'middle_background1' => '#fff',
        'middle_color1' => '#000',
        'middle_border1' => '1px solid #000',
        'middle_fontfamily1' => 'sans-serif',
        'middle_fontsize1' => '94%',
        'middle_background2' => '#009',
        'middle_color2' => '#fff',
        'middle_fontfamily2' => 'Trebuchet MS,sans-serif',
        'middle_fontsize2' => '115%',
        'middle_background4' => '#009',
        'middle_color4' => '#fff',
        'middle_border4' => '',
        'middle_background5' => '#009',
        'middle_color5' => '#fff',
        'middle_border5' => '',
        'middle_background6' => '#fff',
        'middle_color6' => '#009',
        'middle_border6' => '',
        'middle_background7' => '#fff',
        'middle_color7' => '#009',
        'middle_border7' => '',
        'inner_background1' => '#f5f5ff',
        'inner_color1' => '#000',
        'inner_background2' => '#009',
        'inner_color2' => '#fff',
        'inner_background3' => '',
        'inner_color3' => '',
        'inner_border1' => '1px solid #003',
        'inner_fontfamily1' => 'sans-serif',
        'inner_fontsize1' => '98%',
        'tabelle_background1' => '#0c0',
        'tabelle_color1' => '#000',
        'tabelle_background2' => '#6e6',
        'tabelle_color2' => '#000',
        'tabelle_background3' => '#afa',
        'tabelle_color3' => '#000',
        'tabelle_background4' => '#cfc',
        'tabelle_color4' => '#000',
        'tabelle_background5' => '#fcb',
        'tabelle_color5' => '#000',
        'tabelle_background6' => '#e65',
        'tabelle_color6' => '#000',
        'tabelle_background7' => '#ccc',
        'tabelle_color7' => '#000',
        'tabelle_background8' => '#eee',
        'tabelle_color8' => '#000',
        'tabelle_background9' => '#8df',
        'tabelle_color9' => '#000',
        // Serien in der Ligastatistik (Gewonnen, Ungeschlagen, Unentschieden, Sieglos, Verloren)
        'serie_background1' => '#0c0',
        'serie_color1' => '#000',
        'serie_background2' => '#cfc',
        'serie_color2' => '#000',
        'serie_background3' => '',
        'serie_color3' => '',
        'serie_background4' => '#fcb',
        'serie_color4' => '#000',
        'serie_background5' => '#e65',
        'serie_color5' => '#000',
        'turnier_background1' => '#cfc',
        'turnier_color1' => '#000',
        'turnier_background2' => '#fcb',
        'turnier_color2' => '#000',
        'kreuzkal_background1' => '#ddf',
        'kreuzkal_background2' => '#eee',
        'fieber_color1' => '#900',
        'fieber_color2' => '#00C',
        'kreuzkal_color1' => '#d00',
        'kreuz_fontsize1' => '80%',
        'footer_fontsize1' => '80%',
        'main_underline1' => '',
        'middle_underline1' => '',
        'inner_underline1' => 'underline',
        'formular_background1' => '#eee',
        'formular_color1' => '#000',
        'formular_border1' => '2px inset #eee',
        'formular_background2' => '#eee',
        'formular_color2' => '#006',
        'formular_border2' => '2px outset #eee',
    ];
}


/** Standardwerte der dunklen Darstellung (Dark Mode, Templates mit der Klasse lmo-darkmode).
  * Die Tabellen- und Turnierfarben sind leer: dann gelten die Farben der hellen Darstellung. */
function lmo_design_dark_defaults()
{
    $d = [
        'dark_page_background1' => '',
        'dark_main_background1' => '#14171c',
        'dark_main_color1' => '#e2e5ea',
        'dark_line_color1' => '#3a4150',
        'dark_head_background1' => '#1f3a5f',
        'dark_head_color1' => '#f2f5fa',
        'dark_th_background1' => '#26324a',
        'dark_th_color1' => '#f2f5fa',
        'dark_link_color1' => '#8ab4f8',
        'dark_form_background1' => '#1d222b',
        'dark_form_color1' => '#e2e5ea',
        'dark_icon_background1' => '#f4f5f7',
    ];
    for ($i = 1; $i <= 9; $i++) {
        $d['dark_tabelle_background' . $i] = '';
        $d['dark_tabelle_color' . $i] = '';
    }
    for ($i = 1; $i <= 5; $i++) {
        $d['dark_serie_background' . $i] = '';
        $d['dark_serie_color' . $i] = '';
    }
    for ($i = 1; $i <= 2; $i++) {
        $d['dark_turnier_background' . $i] = '';
        $d['dark_turnier_color' . $i] = '';
    }
    return $d;
}

/** Stylesheet der dunklen Darstellung aus den Werten $lmo_dark_* (Designeditor, Reiter "Dunkel").
  * Gilt nur fuer Templates mit der Klasse lmo-darkmode am Element .lmoMain:
  * automatisch nach der Systemeinstellung (ausser bei lmo-theme-light) und erzwungen bei lmo-theme-dark. */
function lmo_design_dark_css()
{
    $d = lmo_design_dark_defaults();
    $v = function ($k) use ($d) {
        $x = $GLOBALS['lmo_' . $k] ?? null;
        return is_string($x) && lmo_design_valid($k, $x) ? $x : $d[$k];
    };
    $bg = $v('dark_main_background1');
    $fg = $v('dark_main_color1');
    $line = $v('dark_line_color1');
    $link = $v('dark_link_color1');
    $block = function ($s) use ($v, $bg, $fg, $line, $link) {
        $o = "$s,\n$s .lmoMiddle,\n$s .lmoMenu,\n$s .lmoSubmenu,\n$s .lmoInner,\n$s .lmoFooter {\n  background: $bg;\n  color: $fg;\n  border-color: $line;\n}\n";
        $o .= "$s h1,\n$s .lmoMiddle h1 {\n  background: " . $v('dark_head_background1') . ";\n  color: " . $v('dark_head_color1') . ";\n}\n";
        $o .= "$s .lmoInner th,\n$s .lmoInner th a,\n$s .lmoInner caption {\n  background: " . $v('dark_th_background1') . ";\n  color: " . $v('dark_th_color1') . ";\n}\n";
        $o .= "$s a,\n$s .lmoMiddle a,\n$s .lmoMenu a,\n$s .lmoSubmenu a,\n$s .lmoInner a,\n$s .lmoFooter a {\n  background: transparent;\n  color: $link;\n}\n";
        $o .= "$s a:hover,\n$s .lmoMiddle a:hover,\n$s .lmoMenu a:hover,\n$s .lmoSubmenu a:hover,\n$s .lmoInner a:hover,\n$s .lmoFooter a:hover {\n  background: $link;\n  color: $bg;\n}\n";
        $o .= "/* coloured table rows keep their own colours and link colour */\n";
        $o .= "$s [class^=\"lmoTabelle\"] a,\n$s [class^=\"lmoTurnier\"] a,\n$s .lmoBackMarkierung a {\n  background: transparent;\n  color: inherit;\n}\n";
        $o .= "$s .lmoKreuz td,\n$s .lmoKreuz th,\n$s .lmoKalender td,\n$s .lmoKalender th {\n  border-color: $line;\n}\n";
        $o .= "$s .lmo-formular-input,\n$s input,\n$s select,\n$s textarea {\n  background: " . $v('dark_form_background1') . ";\n  color: " . $v('dark_form_color1') . ";\n  border: 1px solid $line;\n}\n";
        $o .= "/* black team icons / charts stay readable on the dark background */\n";
        $o .= "$s .lmoInner img,\n$s canvas {\n  background: " . $v('dark_icon_background1') . ";\n  border-radius: 3px;\n}\n";
        $o .= "/* position arrows reach the corners of the icon: no rounded background that cuts the tips */\n";
        $o .= "$s .lmoInner img[src*=\"lmo-tab\"] {\n  background: transparent;\n  border-radius: 0;\n  filter: drop-shadow(0 0 0.5px $fg);\n}\n";
        $rows = [];
        $cls = [1 => 'Meister', 2 => 'Cleague', 3 => 'Cleaguequali', 4 => 'Uefa', 5 => 'Relegation', 6 => 'Absteiger', 7 => 'Heimbilanz', 8 => 'Gastbilanz', 9 => 'Conference'];
        foreach ($cls as $i => $c) {
            $rows['.lmoTabelle' . $c] = ['dark_tabelle_background' . $i, 'dark_tabelle_color' . $i];
        }
        foreach (['Gewonnen', 'Ungeschlagen', 'Unentschieden', 'Sieglos', 'Verloren'] as $i => $c) {
            $rows['.lmoSerie' . $c] = ['dark_serie_background' . ($i + 1), 'dark_serie_color' . ($i + 1)];
        }
        $rows['.lmoTurnierSieger'] = ['dark_turnier_background1', 'dark_turnier_color1'];
        $rows['.lmoTurnierVerlierer'] = ['dark_turnier_background2', 'dark_turnier_color2'];
        foreach ($rows as $sel => $keys) {
            $b = $v($keys[0]);
            $c = $v($keys[1]);
            if ($b !== '' || $c !== '') {
                $o .= "$s $sel {\n" . ($b !== '' ? "  background: $b;\n" : '') . ($c !== '' ? "  color: $c;\n" : '') . "}\n";
            }
        }
        return $o;
    };
    $css = "\n/* Dark mode colours (design editor, tab Dark) */\n";
    $css .= "@media (prefers-color-scheme: dark) {\n" . preg_replace('/^(?=.)/m', '  ', $block('.lmo-darkmode.lmoMain:not(.lmo-theme-light)')) . "}\n";
    $css .= "/* forced dark, independent of the system setting */\n" . $block('.lmo-darkmode.lmoMain.lmo-theme-dark');
    // Seitenhintergrund: ohne eigene dunkle Farbe gilt der dunkle Außenbereich, sobald eine helle Farbe gesetzt ist
    $page = $v('dark_page_background1');
    if ($page === '' && !empty($GLOBALS['lmo_page_background1'])) {
        $page = $bg;
    }
    if ($page !== '') {
        $css .= "@media (prefers-color-scheme: dark) {\n  body.lmo-page:has(> .lmo-darkmode.lmoMain:not(.lmo-theme-light)) {\n    background: $page;\n  }\n}\n";
        $css .= "body.lmo-page:has(> .lmo-darkmode.lmoMain.lmo-theme-dark) {\n  background: $page;\n}\n";
    }
    return $css;
}

/** Namen aller Designvariablen (ohne Praefix "lmo_") */
function lmo_design_keys()
{
    return array_keys(lmo_design_defaults());
}

/** Variablen, die als Haekchen ("underline" oder leer) gespeichert werden */
function lmo_design_is_flag($key)
{
    return substr($key, -10) === 'underline1';
}

/** Prueft einen Wert anhand des Variablentyps. Gibt true zurueck, wenn er
  * bedenkenlos in die cfg.txt und in das Stylesheet geschrieben werden darf. */
function lmo_design_valid($key, $value)
{
    if (!is_string($value) || strlen($value) > 60) {
        return false;
    }
    if (preg_match('/_(background|color|fontfamily|fontsize|border)[0-9]+$/', $key, $m) !== 1) {
        return false;
    }
    switch ($m[1]) {
        case 'background':
        case 'color':
            return preg_match('/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]{3,20})?$/', $value) === 1;
        case 'border':
            return preg_match('/^[0-9a-zA-Z#%.,() -]{0,40}$/', $value) === 1;
        case 'fontfamily':
            return preg_match('/^[0-9a-zA-Z ,\'-]{0,60}$/', $value) === 1;
        case 'fontsize':
            return preg_match('/^([0-9]{1,3}(\.[0-9]{1,2})?(px|pt|pc|em|rem|ex|%|cm|mm|in)?)?$/', $value) === 1;
    }
    return false;
}

/** Uebernimmt gueltige Werte aus $src (z.B. $_POST, Feldnamen mit $prefix) in die
  * globalen Variablen $lmo_<name>. Ungueltige oder fehlende Werte bleiben unveraendert.
  * Die Unterstreichen-Haekchen werden immer ausgewertet (nicht angehakt = leer). */
function lmo_design_apply($src, $prefix = 'xlmo_')
{
    foreach (lmo_design_keys() as $key) {
        if (lmo_design_is_flag($key)) {
            $GLOBALS['lmo_' . $key] = isset($src[$prefix . $key]) ? 'underline' : '';
        } elseif (isset($src[$prefix . $key]) && lmo_design_valid($key, $src[$prefix . $key])) {
            $GLOBALS['lmo_' . $key] = $src[$prefix . $key];
        }
    }
}

/** Alle Ligadateien (.l98) unterhalb des Ligaverzeichnisses als Liste
  * "relativer Pfad" => Anzeigename (Pfad ohne Endung). */
function lmo_design_leagues()
{
    global $dirliga;
    $base = PATH_TO_LMO . '/' . (isset($dirliga) && $dirliga != '' ? $dirliga : 'ligen/');
    $base = rtrim($base, '/\\') . '/';
    $list = [];
    if (!is_dir($base)) {
        return $list;
    }
    try {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            if ($f->isFile() && strtolower($f->getExtension()) === 'l98') {
                $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($base)));
                $list[$rel] = substr($rel, 0, -4);
            }
        }
    } catch (Exception $e) {
        return $list;
    }
    natcasesort($list);
    return $list;
}

/** Turnierligen (Type=1) aus der Liste von lmo_design_leagues(). Der Reiter "Turnierbereich"
  * braucht eine solche Liga, nur dort kommen die Farben für Sieger und Verlierer vor. */
function lmo_design_ko_leagues($leagues)
{
    global $dirliga;
    $base = rtrim(PATH_TO_LMO . '/' . (isset($dirliga) && $dirliga != '' ? $dirliga : 'ligen/'), '/\\') . '/';
    $list = [];
    foreach (array_keys($leagues) as $rel) {
        $head = (string)@file_get_contents($base . $rel, false, null, 0, 2048);
        if (preg_match('/^Type=1\s*$/m', $head) === 1) {
            $list[] = (string)$rel;
        }
    }
    return $list;
}

/** Aufbau des Editors: Reiter => Ueberschrift und Zeilen.
  * Zeilentypen: h = Zwischenueberschrift, c = Farben (Liste von Variablen),
  * t = Textfeld (Variable, Laenge, Breite), f = Haekchen */
function lmo_design_groups()
{
    global $text;
    $bgfg = '<acronym title="' . $text[425] . '">' . $text[424] . '</acronym>,&nbsp;<acronym title="' . $text[433] . '">' . $text[442] . '</acronym>';
    $bg = '<acronym title="' . $text[425] . '">' . $text[424] . '</acronym>';
    $fg = '<acronym title="' . $text[433] . '">' . $text[442] . '</acronym>';
    $border = '<acronym title="' . $text[427] . '">' . $text[426] . '</acronym>';
    $font = '<acronym title="' . $text[429] . '">' . $text[428] . '</acronym>';
    $size = $text[430];
    $g = [];
    foreach (['main' => 423, 'middle' => 436] as $p => $title) {
        $g[$p] = ['title' => $text[$title], 'rows' => [
            ['h', $text[536]],
            ['c', [$p . '_background1', $p . '_color1'], $bgfg],
            ['t', $p . '_border1', 25, 25, $border],
            ['t', $p . '_fontfamily1', 50, 25, $font],
            ['t', $p . '_fontsize1', 6, 6, $size],
            ['h', $text[537]],
            ['c', [$p . '_background2', $p . '_color2'], $bgfg],
            ['t', $p . '_fontfamily2', 50, 25, $font],
            ['t', $p . '_fontsize2', 6, 6, $size],
            ['h', $text[539] . ' (' . $text[536] . ')'],
            ['c', [$p . '_background4', $p . '_color4'], $bgfg],
            ['t', $p . '_border4', 25, 25, $border],
            ['h', $text[539] . ' (' . $text[541] . ')'],
            ['c', [$p . '_background5', $p . '_color5'], $bgfg],
            ['t', $p . '_border5', 25, 25, $border],
            ['h', $text[540] . ' (' . $text[536] . ')'],
            ['c', [$p . '_background6', $p . '_color6'], $bgfg],
            ['t', $p . '_border6', 25, 25, $border],
            ['h', $text[540] . ' (' . $text[541] . ')'],
            ['c', [$p . '_background7', $p . '_color7'], $bgfg],
            ['t', $p . '_border7', 25, 25, $border],
        ]];
    }
    $g['inner'] = ['title' => $text[441], 'rows' => [
        ['c', ['inner_background1', 'inner_color1'], $bgfg],
        ['c', ['inner_background2', 'inner_color2'], '<acronym title="' . $text[443] . '">' . $text[503] . '</acronym>: ' . $bgfg],
        ['c', ['inner_background3', 'inner_color3'], '<acronym title="' . $text[445] . '">' . $text[541] . '</acronym>: ' . $bgfg],
        ['t', 'inner_border1', 25, 25, $border],
        ['t', 'inner_fontfamily1', 50, 25, $font],
        ['t', 'inner_fontsize1', 6, 6, '<acronym title="' . $text[438] . '">' . $text[437] . '</acronym>'],
    ]];
    array_unshift(
        $g['main']['rows'],
        ['h', $text['design'][72]],
        ['c', ['page_background1'], $bg . ' (' . $text['design'][73] . ')']
    );
    $rows = [];
    foreach ([1 => 451, 2 => 452, 3 => 453, 4 => 454, 5 => 455, 6 => 456, 7 => 457, 8 => 458, 9 => 5036] as $i => $t) {
        $rows[] = ['c', ['tabelle_background' . $i, 'tabelle_color' . $i], $text[$t]];
    }
    $rows[] = ['h', $text[5037]];
    foreach ([1 => 4028, 2 => 4029, 3 => 200, 4 => 4031, 5 => 4032] as $i => $t) {
        $rows[] = ['c', ['serie_background' . $i, 'serie_color' . $i], $text[$t]];
    }
    $g['tabelle'] = ['title' => $text[16], 'rows' => $rows];
    $g['turnier'] = ['title' => $text[459], 'rows' => [
        ['c', ['turnier_background1', 'turnier_color1'], $text[460]],
        ['c', ['turnier_background2', 'turnier_color2'], $text[461]],
    ]];
    $g['misc'] = ['title' => $text[236], 'rows' => [
        ['h', $text[14] . ' / ' . $text[464]],
        ['c', ['kreuzkal_background1'], $text[503] . ': ' . $bg],
        ['c', ['kreuzkal_background2'], $text[463] . ': ' . $bg],
        ['c', ['kreuzkal_color1'], $text[466] . ': ' . $fg],
        ['t', 'kreuz_fontsize1', 6, 6, '<acronym title="' . $text[438] . '">' . $text[14] . ': ' . $text[437] . '</acronym>'],
        ['h', $text[133]],
        ['c', ['fieber_color1'], $text[281] . ' 1: ' . $fg],
        ['c', ['fieber_color2'], $text[281] . ' 2: ' . $fg],
        ['h', $text[538]],
        ['t', 'footer_fontsize1', 6, 6, '<acronym title="' . $text[435] . '">' . $text[430] . '</acronym>'],
        ['h', $text[563]],
        ['f', 'main_underline1', $text[423]],
        ['f', 'middle_underline1', $text[436]],
        ['f', 'inner_underline1', $text[441]],
    ]];
    $g['formular'] = ['title' => $text[462], 'rows' => [
        ['c', ['formular_background1', 'formular_color1'], $text[448] . ': ' . $bgfg],
        ['t', 'formular_border1', 25, 25, $text[448] . ': ' . $border],
        ['c', ['formular_background2', 'formular_color2'], $text[449] . ': ' . $bgfg],
        ['t', 'formular_border2', 25, 25, $text[449] . ': ' . $border],
    ]];
    $dk = $text['design'];
    $g['dark'] = ['title' => $dk[60], 'rows' => [
        ['h', $dk[61]],
        ['c', ['dark_page_background1'], $dk[72] . ': ' . $bg . ' (' . $dk[74] . ')'],
        ['c', ['dark_main_background1', 'dark_main_color1'], $dk[62] . ': ' . $bgfg],
        ['c', ['dark_line_color1'], $dk[63] . ': ' . $fg],
        ['c', ['dark_head_background1', 'dark_head_color1'], $dk[64] . ': ' . $bgfg],
        ['c', ['dark_th_background1', 'dark_th_color1'], $dk[65] . ': ' . $bgfg],
        ['c', ['dark_link_color1'], $dk[66] . ': ' . $fg],
        ['c', ['dark_form_background1', 'dark_form_color1'], $text[462] . ': ' . $bgfg],
        ['c', ['dark_icon_background1'], $dk[67] . ': ' . $bg],
        ['h', $dk[68]],
    ]];
    foreach ([1 => 451, 2 => 452, 3 => 453, 4 => 454, 5 => 455, 6 => 456, 7 => 457, 8 => 458, 9 => 5036] as $i => $t) {
        $g['dark']['rows'][] = ['c', ['dark_tabelle_background' . $i, 'dark_tabelle_color' . $i], $text[$t]];
    }
    $g['dark']['rows'][] = ['h', $text[5037]];
    foreach ([1 => 4028, 2 => 4029, 3 => 200, 4 => 4031, 5 => 4032] as $i => $t) {
        $g['dark']['rows'][] = ['c', ['dark_serie_background' . $i, 'dark_serie_color' . $i], $text[$t]];
    }
    $g['dark']['rows'][] = ['c', ['dark_turnier_background1', 'dark_turnier_color1'], $text[459] . ': ' . $text[460]];
    $g['dark']['rows'][] = ['c', ['dark_turnier_background2', 'dark_turnier_color2'], $text[459] . ': ' . $text[461]];
    return $g;
}

/** Klickbare Bereiche der Vorschau. Reihenfolge = Prioritaet (innen vor aussen).
  * [CSS-Selektor, Reiter, Feld das fokussiert wird, Beschriftung] */
function lmo_design_hotspots()
{
    global $text;
    $h = [];
    $names = [1 => 451, 2 => 452, 3 => 453, 4 => 454, 5 => 455, 6 => 456, 7 => 457, 8 => 458, 9 => 5036];
    $cls = [1 => 'Meister', 2 => 'Cleague', 3 => 'Cleaguequali', 4 => 'Uefa', 5 => 'Relegation', 6 => 'Absteiger', 7 => 'Heimbilanz', 8 => 'Gastbilanz', 9 => 'Conference'];
    foreach ($cls as $i => $c) {
        $h[] = ['.lmoTabelle' . $c, 'tabelle', 'tabelle_background' . $i, $text[16] . ': ' . $text[$names[$i]]];
    }
    foreach (['Gewonnen' => 4028, 'Ungeschlagen' => 4029, 'Unentschieden' => 200, 'Sieglos' => 4031, 'Verloren' => 4032] as $c => $t) {
        $i = array_search($c, ['Gewonnen', 'Ungeschlagen', 'Unentschieden', 'Sieglos', 'Verloren'], true) + 1;
        $h[] = ['.lmoSerie' . $c, 'tabelle', 'serie_background' . $i, $text[5037] . ': ' . $text[$t]];
    }
    $h[] = ['.lmoTurnierSieger', 'turnier', 'turnier_background1', $text[459] . ': ' . $text[460]];
    $h[] = ['.lmoTurnierVerlierer', 'turnier', 'turnier_background2', $text[459] . ': ' . $text[461]];
    $h[] = ['.lmo-formular-button', 'formular', 'formular_background2', $text[462] . ': ' . $text[449]];
    $h[] = ['.lmo-formular-input', 'formular', 'formular_background1', $text[462] . ': ' . $text[448]];
    $h[] = ['.lmoFrontMarkierung', 'misc', 'kreuzkal_color1', $text[236] . ': ' . $text[466]];
    $h[] = ['.lmoBackMarkierung', 'misc', 'kreuzkal_background1', $text[236] . ': ' . $text[503]];
    $h[] = ['.lmoLeer', 'misc', 'kreuzkal_background2', $text[236] . ': ' . $text[463]];
    $h[] = ['.lmoKreuz td, .lmoKreuz th, .lmoKalender td, .lmoKalender th', 'misc', 'kreuzkal_background2', $text[236] . ': ' . $text[14]];
    $h[] = ['.lmoInner th, .lmoInner caption, .lmoInner .lmoFooter', 'inner', 'inner_background2', $text[441] . ': ' . $text[503]];
    $h[] = ['.lmoInner a', 'inner', 'inner_background3', $text[441] . ': ' . $text[541]];
    $h[] = ['.lmoInner', 'inner', 'inner_background1', $text[441]];
    foreach (['middle' => 436, 'main' => 423] as $p => $t) {
        $q = '.lmo' . ucfirst($p);
        $h[] = [$q . ' h1', $p, $p . '_background2', $text[$t] . ': ' . $text[537]];
        $h[] = [$q . ' .lmoSubmenu a', $p, $p . '_background7', $text[$t] . ': ' . $text[540] . ' (' . $text[541] . ')'];
        $h[] = [$q . ' .lmoSubmenu', $p, $p . '_background6', $text[$t] . ': ' . $text[540]];
        $h[] = [$q . ' .lmoMenu a', $p, $p . '_background5', $text[$t] . ': ' . $text[539] . ' (' . $text[541] . ')'];
        $h[] = [$q . ' .lmoMenu', $p, $p . '_background4', $text[$t] . ': ' . $text[539]];
        $h[] = [$q, $p, $p . '_background1', $text[$t]];
    }
    $h[] = ['html, body', 'main', 'page_background1', $text['design'][72]];
    return $h;
}

/** Klickbare Bereiche der Vorschau in der dunklen Ansicht (Reiter "Dunkel") */
function lmo_design_dark_hotspots()
{
    global $text;
    $dk = $text['design'];
    $h = [];
    $names = [1 => 451, 2 => 452, 3 => 453, 4 => 454, 5 => 455, 6 => 456, 7 => 457, 8 => 458, 9 => 5036];
    $cls = [1 => 'Meister', 2 => 'Cleague', 3 => 'Cleaguequali', 4 => 'Uefa', 5 => 'Relegation', 6 => 'Absteiger', 7 => 'Heimbilanz', 8 => 'Gastbilanz', 9 => 'Conference'];
    foreach ($cls as $i => $c) {
        $h[] = ['.lmoTabelle' . $c, 'dark', 'dark_tabelle_background' . $i, $dk[60] . ': ' . $text[$names[$i]]];
    }
    foreach (['Gewonnen' => 4028, 'Ungeschlagen' => 4029, 'Unentschieden' => 200, 'Sieglos' => 4031, 'Verloren' => 4032] as $c => $t) {
        $i = array_search($c, ['Gewonnen', 'Ungeschlagen', 'Unentschieden', 'Sieglos', 'Verloren'], true) + 1;
        $h[] = ['.lmoSerie' . $c, 'dark', 'dark_serie_background' . $i, $dk[60] . ': ' . $text[$t]];
    }
    $h[] = ['.lmoTurnierSieger', 'dark', 'dark_turnier_background1', $dk[60] . ': ' . $text[460]];
    $h[] = ['.lmoTurnierVerlierer', 'dark', 'dark_turnier_background2', $dk[60] . ': ' . $text[461]];
    $h[] = ['.lmo-formular-button, .lmo-formular-input, input, select, textarea', 'dark', 'dark_form_background1', $dk[60] . ': ' . $text[462]];
    $h[] = ['.lmoInner img, canvas', 'dark', 'dark_icon_background1', $dk[60] . ': ' . $dk[67]];
    $h[] = ['.lmoInner th, .lmoInner caption', 'dark', 'dark_th_background1', $dk[60] . ': ' . $dk[65]];
    $h[] = ['.lmoMain a', 'dark', 'dark_link_color1', $dk[60] . ': ' . $dk[66]];
    $h[] = ['h1', 'dark', 'dark_head_background1', $dk[60] . ': ' . $dk[64]];
    $h[] = ['.lmoMain', 'dark', 'dark_main_background1', $dk[60] . ': ' . $dk[62]];
    $h[] = ['html, body', 'dark', 'dark_page_background1', $dk[60] . ': ' . $dk[72]];
    return $h;
}
