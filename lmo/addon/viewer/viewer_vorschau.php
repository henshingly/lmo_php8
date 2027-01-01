<?php
/** Liga Manager Online 4
  *
  * https://github.com/liga-manager-online/lmo_core/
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
  */

/**
 * Vorschau der Viewer-Templates mit Beispieldaten (nur für den Administrator).
 *
 * Aufruf:
 *   viewer_vorschau.php?template=standard            Vorschau eines Templates
 *   viewer_vorschau.php?template=standard&dunkel=1   dasselbe in der dunklen Darstellung
 *   viewer_vorschau.php?alle=1                       Übersicht aller Templates
 */

require(__DIR__ . '/../../init.php');
require_once(PATH_TO_ADDONDIR . '/classlib/ini.php');

if (!defined('VIEWER_VERSION_NR')) {
    define('VIEWER_VERSION_NR', lmo_addon_version('viewer', '4.2.0'));
}
if (!defined('VIEWER_VERSION')) {
    define('VIEWER_VERSION', '[<abbr title="Viewer ' . VIEWER_VERSION_NR . ' © LMO-Group">©</abbr>]');
}

require_once(PATH_TO_ADDONDIR . '/viewer/viewer_functions.php');

if (!isset($_SESSION['lmouserok']) || $_SESSION['lmouserok'] != 2) {
    http_response_code(403);
    exit;
}

$viewer_dunkel = isset($_GET['dunkel']) && $_GET['dunkel'] === '1';

// Vorhandene Templates
$viewer_templates = [];
foreach ((array)glob(PATH_TO_TEMPLATEDIR . '/viewer/*.tpl.php') as $viewer_datei) {
    $viewer_templates[] = substr(basename($viewer_datei), 0, -8);
}
sort($viewer_templates);

/**
 * Einfaches Platzhalter-Wappen als SVG (Anfangsbuchstabe auf farbigem Kreis).
 */
function viewer_vorschau_wappen($buchstabe, $farbe, $groesse)
{
    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $groesse . '" height="' . $groesse . '" viewBox="0 0 40 40" role="img" aria-label="' . viewer_html($buchstabe) . '">'
        . '<circle cx="20" cy="20" r="19" fill="' . $farbe . '"/>'
        . '<text x="20" y="26" font-family="Arial, sans-serif" font-size="18" font-weight="bold" text-anchor="middle" fill="#fff">' . viewer_html($buchstabe) . '</text></svg>';
}

if (isset($_GET['alle'])) {
    // Übersicht: jedes Template in einem eigenen Rahmen
    ?><!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo viewer_html($text['viewer'][60]); ?></title>
<style type="text/css">
body { margin: 0; padding: 1em; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: <?php echo $viewer_dunkel ? '#14171a' : '#f4f5f7'; ?>; color: <?php echo $viewer_dunkel ? '#e8eaed' : '#1b1f24'; ?>; }
h1 { font-size: 1.2em; }
.steuerung a { margin-right: 1em; color: inherit; }
.raster { display: grid; grid-template-columns: repeat(auto-fill, minmax(420px, 1fr)); gap: 1em; }
.rahmen { border: 1px solid rgba(128, 128, 128, 0.4); border-radius: 8px; padding: 0.5em; background: <?php echo $viewer_dunkel ? '#14171a' : '#fff'; ?>; }
.rahmen h2 { font-size: 1em; margin: 0 0 0.4em 0; }
iframe { width: 100%; height: 420px; border: 0; }
</style>
</head>
<body>
<h1><?php echo viewer_html($text['viewer'][60]); ?></h1>
<p class="steuerung">
  <a href="?alle=1"><?php echo viewer_html($text['viewer'][58]); ?></a>
  <a href="?alle=1&amp;dunkel=1"><?php echo viewer_html($text['viewer'][59]); ?></a>
  <small><?php echo viewer_html($text['viewer'][61]); ?></small>
</p>
<div class="raster">
<?php foreach ($viewer_templates as $viewer_name) { ?>
  <div class="rahmen">
    <h2><?php echo viewer_html($viewer_name); ?></h2>
    <iframe src="?template=<?php echo rawurlencode($viewer_name) . ($viewer_dunkel ? '&amp;dunkel=1' : ''); ?>" title="<?php echo viewer_html($viewer_name); ?>"></iframe>
  </div>
<?php } ?>
</div>
</body>
</html>
<?php
    exit;
}

$viewer_vorlage = viewer_sicherer_name(isset($_GET['template']) ? $_GET['template'] : '');
if ($viewer_vorlage === '' || !in_array($viewer_vorlage, $viewer_templates, true)) {
    $viewer_vorlage = 'standard';
}

$template = new HTML_Template_IT(PATH_TO_TEMPLATEDIR . '/viewer');
$template->loadTemplatefile($viewer_vorlage . '.tpl.php');
$viewer_spieltagmodus = str_contains((string)file_get_contents(PATH_TO_TEMPLATEDIR . '/viewer/' . $viewer_vorlage . '.tpl.php'), 'BEGIN Spieltag');

// Beispielmannschaften: Name, mittel, kurz, Farbe
$viewer_teams = [
    ['FC Beispielstadt', 'Beispielstadt', 'BEI', '#c0392b'],
    ['SV Musterhausen', 'Musterhausen', 'MUS', '#2471a3'],
    ['TSV Testdorf', 'Testdorf', 'TES', '#1e8449'],
    ['SG Demoburg', 'Demoburg', 'DEM', '#7d3c98'],
    ['VfB Probeheim', 'Probeheim', 'PRO', '#d68910'],
    ['FSV Vorschau', 'Vorschau', 'VOR', '#117a65'],
];

// Beispielspiele: Spieltag, Tage ab heute, Uhrzeit, Heim, Gast, Tore (null = noch nicht gespielt)
$viewer_spiele = [
    [11, -9, '15:30', 0, 1, [2, 1]],
    [11, -9, '15:30', 2, 3, [0, 0]],
    [11, -8, '17:30', 4, 5, [3, 2]],
    [12, -2, '20:30', 1, 0, [1, 4]],
    [12, -1, '15:30', 3, 2, [2, 2]],
    [12, 0, '18:00', 5, 4, null],
    [13, 6, '15:30', 0, 2, null],
    [13, 7, '15:30', 1, 4, null],
    [13, 7, '17:30', 3, 5, null],
];

$template->setVariable('Titelzeile', 'Beispiel-Anzeige');
$template->setVariable('Spieltageminus', 1);
$template->setVariable('Spieltageplus', 1);
$viewer_datumformat = 'd.m.Y';
$template->setVariable('Anfangsdatum', date($viewer_datumformat, strtotime('-9 days')));
$template->setVariable('Enddatum', date($viewer_datumformat, strtotime('+7 days')));
$template->setVariable('Anfangsspieltag', 11);
$template->setVariable('Endespieltag', 13);

$viewer_symbol = function ($datei, $titel) {
    return '<a href="#" onclick="return false" title="' . viewer_html($titel) . '"><img src="' . viewer_html(URL_TO_IMGDIR . '/viewer/' . $datei) . '" height="20" border="0" alt="#"></a>';
};

$template->setCurrentBlock('Liga');
$template->setVariable('Liganame', 'Beispiel-Liga 2026/27');
$template->setVariable('Ligadatum', date('d.m.Y'));
$template->setVariable('ErgebnisLink', '#');

$viewer_aktuell = null;
foreach ($viewer_spiele as $viewer_nr => $viewer_spiel) {
    list($viewer_tag, $viewer_offset, $viewer_zeit, $viewer_h, $viewer_g, $viewer_tore) = $viewer_spiel;
    if ($viewer_spieltagmodus && $viewer_aktuell !== $viewer_tag) {
        if ($viewer_aktuell !== null) {
            $template->parse('Spieltag');
        }
        $viewer_aktuell = $viewer_tag;
        $template->setCurrentBlock('Spieltag');
        $template->setVariable('AktSpieltag', $viewer_tag);
        $template->setVariable('AktSpieltagLink', '#');
    }
    $template->setCurrentBlock('Inhalt');
    $heim = $viewer_teams[$viewer_h];
    $gast = $viewer_teams[$viewer_g];
    $zeitstempel = strtotime(($viewer_offset >= 0 ? '+' : '') . $viewer_offset . ' days');
    $template->setVariable('Liganame', 'Beispiel-Liga 2026/27');
    $template->setVariable('Spieltag', 'ST ' . $viewer_tag);
    $template->setVariable('Datum', date($viewer_datumformat, $zeitstempel));
    $template->setVariable('Uhrzeit', $viewer_zeit);
    $template->setVariable('ToreHeim', $viewer_tore === null ? '_' : $viewer_tore[0]);
    $template->setVariable('ToreGast', $viewer_tore === null ? '_' : $viewer_tore[1]);
    $template->setVariable('Tore', ($viewer_tore === null ? '_ : _' : $viewer_tore[0] . ' : ' . $viewer_tore[1]));
    foreach (['heim' => $heim, 'gast' => $gast] as $viewer_seite => $viewer_team) {
        $viewer_s = ucfirst($viewer_seite);
        $template->setVariable('Icon' . $viewer_seite, viewer_vorschau_wappen(mb_substr($viewer_team[1], 0, 1), $viewer_team[3], 20));
        $template->setVariable('IconMiddle' . $viewer_seite, viewer_vorschau_wappen(mb_substr($viewer_team[1], 0, 1), $viewer_team[3], 28));
        $template->setVariable('IconBig' . $viewer_seite, viewer_vorschau_wappen(mb_substr($viewer_team[1], 0, 1), $viewer_team[3], 44));
        $template->setVariable($viewer_s . 'Kurz', viewer_html($viewer_team[2]));
        $template->setVariable($viewer_s . 'Mittel', viewer_html($viewer_team[1]));
        $template->setVariable($viewer_s . 'Lang', viewer_html($viewer_team[0]));
        $template->setVariable($viewer_s, viewer_html($viewer_team[1]));
    }
    $template->setVariable('Tabellenlink', $viewer_symbol('tabelle.svg', $text['viewer'][35]));
    $template->setVariable('SpieltagLink', '#');
    if ($viewer_tore !== null && $viewer_nr % 2 === 0) {
        $template->setVariable('Spielbericht', $viewer_symbol('bericht.svg', $text['viewer'][38]));
    }
    if ($viewer_nr === 3) {
        $template->setVariable('Notiz', $viewer_symbol('notiz.svg', $text[22]));
    }
    $template->setVariable('Zeilenklasse', $viewer_offset === 0 ? 'vRowHighlight' : 'vRow');
    $template->parseCurrentBlock();
}
if ($viewer_spieltagmodus) {
    $template->parse('Spieltag');
}
$template->setVariable('VERSION', VIEWER_VERSION);
$template->parse('Liga');

$viewer_ausgabe = $template->get();
if ($viewer_dunkel) {
    // Dunkle Darstellung erzwingen: die Medienabfrage des Templates gilt dann immer
    $viewer_ausgabe = str_replace('@media (prefers-color-scheme: dark)', '@media all', $viewer_ausgabe);
}
?><!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo viewer_html($viewer_vorlage); ?></title>
<style type="text/css">
body { margin: 0.6em; background: <?php echo $viewer_dunkel ? '#14171a' : '#ffffff'; ?>; color: <?php echo $viewer_dunkel ? '#e8eaed' : '#1b1f24'; ?>; font-family: Arial, sans-serif; }
</style>
</head>
<body>
<?php echo $viewer_ausgabe; ?>
</body>
</html>
