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

// Den vom aufrufenden Script gesetzten Namen merken, bevor init.php die URL-Parameter in Variablen umwandelt.
// Sonst könnte jeder Besucher per ?multi=… eine andere Viewer-Konfiguration aufrufen.
$viewer_multi_aufrufer = isset($multi) && is_string($multi) ? $multi : null;
$viewer_league_aufrufer = isset($viewer_league) && is_string($viewer_league) ? $viewer_league : null;

require(__DIR__ . '/../../init.php');
require_once(PATH_TO_ADDONDIR . '/classlib/ini.php');

if (!defined('VIEWER_VERSION_NR')) {
    define('VIEWER_VERSION_NR', lmo_addon_version('viewer', '4.2.0'));
}
if (!defined('VIEWER_VERSION')) {
    define('VIEWER_VERSION', '[<abbr title="Viewer ' . VIEWER_VERSION_NR . ' © LMO-Group">©</abbr>]');
}

require_once(PATH_TO_ADDONDIR . '/viewer/viewer_functions.php');

// init.php wandelt URL-Parameter in Variablen um und könnte so die Sprachtexte ($text) überschreiben: neu laden
require(PATH_TO_LMO . '/lmo-langload.php');

if ($viewer_multi_aufrufer !== null) {
    $multi = $viewer_multi_aufrufer;
}
$viewer_league = $viewer_league_aufrufer;
$multi = viewer_sicherer_name(isset($multi) ? $multi : '');
if ($multi === '') {
    die(viewer_html($text['viewer'][55]));
}

// Load the cache-counter-file for viewers simple cache mechanism
$viewer_cache_counter_filename = PATH_TO_LMO . '/' . $diroutput . '/viewer_' . $multi . '_count.txt';

//counter for cache hits
$viewer_cache_counter = 0;

if (!file_exists($viewer_cache_counter_filename)) {
    @touch($viewer_cache_counter_filename);
}
$viewer_cache_counter_file = @fopen($viewer_cache_counter_filename, 'rb');
if ($viewer_cache_counter_file) {
    $viewer_cache_counter = intval(trim((string)fgets($viewer_cache_counter_file)));
    fclose($viewer_cache_counter_file);
}

if (!isset($cfgarray)) {
    $cfgarray = [];
}

$multi1 = PATH_TO_CONFIGDIR . '/viewer/' . $multi . '.view';

if (file_exists($multi1)) {
    // in Array lesen
    $multi_cfgarray = parse_ini_file($multi1);
    if (!is_array($multi_cfgarray)) {
        die(viewer_html($text['viewer'][55] . ': ' . $multi . '.view ' . $text['viewer'][56]));
    }
    // in Array lesen & mit Hauptscript zusammenlegen
    $multi_cfgarray += $main_cfgarray;
    // Variablen erstellen
    extract($multi_cfgarray);
} else {
    die(viewer_html($text['viewer'][55] . ': ' . $multi . '.view ' . $text['viewer'][56]));
}

if (empty($multi_cfgarray['liga1']) && $viewer_league !== null) {
    $multi_cfgarray['liga1'] = basename($viewer_league);
    $viewer_cache_counter = 0;
}

//check if one of the leagues is newer than the cache file
$viewer_cache_datei = PATH_TO_LMO . '/' . $diroutput . 'viewer_' . $multi . '.txt';
$i = 1;
while (isset($multi_cfgarray['liga' . $i])) {
    $multi_cfgarray['liga' . $i] = basename((string)$multi_cfgarray['liga' . $i]);
    $viewer_cache_zeit = @filemtime($viewer_cache_datei);
    $viewer_liga_zeit = @filemtime(PATH_TO_LMO . '/' . $dirliga . $multi_cfgarray['liga' . $i]);
    if ($viewer_cache_zeit === false || $viewer_liga_zeit === false || $viewer_cache_zeit < $viewer_liga_zeit) {
        $viewer_cache_counter = 0;
    }
    $i++;
}

$multi_cfgarray['cache_refresh'] = isset($multi_cfgarray['cache_refresh']) ? max(0, (int)$multi_cfgarray['cache_refresh']) : 0;
$multi_cfgarray['modus'] = isset($multi_cfgarray['modus']) && $multi_cfgarray['modus'] == 1 ? 1 : 2;
foreach (['anzahl_tage_plus', 'anzahl_tage_minus', 'anzahl_spieltage_vor', 'anzahl_spieltage_zurueck'] as $viewer_zahl) {
    $multi_cfgarray[$viewer_zahl] = isset($multi_cfgarray[$viewer_zahl]) ? max(0, min(3650, (int)$multi_cfgarray[$viewer_zahl])) : 0;
}
foreach (['tabellensymbol', 'spielberichtesymbol', 'notizsymbol'] as $viewer_symbol) {
    $multi_cfgarray[$viewer_symbol] = isset($multi_cfgarray[$viewer_symbol]) ? basename((string)$multi_cfgarray[$viewer_symbol]) : '';
}
foreach (['tabelle_verlinken', 'spielberichte_neues_fenster', 'mannschaftshomepages_verlinken', 'heute_highlight', 'favteam_highlight'] as $viewer_schalter) {
    $multi_cfgarray[$viewer_schalter] = isset($multi_cfgarray[$viewer_schalter]) && $multi_cfgarray[$viewer_schalter] == 1 ? 1 : 0;
}
$multi_cfgarray['mannschaftsnamen'] = isset($multi_cfgarray['mannschaftsnamen']) ? (int)$multi_cfgarray['mannschaftsnamen'] : 0;
foreach (['datumsformat' => 'd.m.Y', 'uhrzeitformat' => 'H:i', 'tordummy' => '_', 'spieltagtext' => ''] as $viewer_schluessel => $viewer_standard) {
    $multi_cfgarray[$viewer_schluessel] = isset($multi_cfgarray[$viewer_schluessel]) ? (string)$multi_cfgarray[$viewer_schluessel] : $viewer_standard;
}

if ($viewer_cache_counter == 0 || $viewer_cache_counter > $multi_cfgarray['cache_refresh']) {
    //not cached or cache limit reached->generate new view

    $i = 1;
    $output = '';
    $fav_liga = [];
    $fav_team = [];
    while (isset($multi_cfgarray['liga' . $i])) {
        $fav_liga[$i] = $multi_cfgarray['liga' . $i];
        $ii = 1;
        //all teams if no fav teams selected
        if (!isset($multi_cfgarray[$multi_cfgarray['liga' . $i] . '_' . $ii])) {
            $all_teams = true;
        } else {
            $all_teams = false;
        }
        while (isset($multi_cfgarray[$multi_cfgarray['liga' . $i] . '_' . $ii])) {
            $fav_team[$i][$ii] = $multi_cfgarray[$multi_cfgarray['liga' . $i] . '_' . $ii];
            $ii++;
        }
        $i++;
    }
    $anzahl_ligen = --$i;

    $template_file = viewer_sicherer_name(isset($multi_cfgarray['template']) ? $multi_cfgarray['template'] : '');
    if ($template_file === '' || !is_file(PATH_TO_TEMPLATEDIR . '/viewer/' . $template_file . '.tpl.php')) {
        $template_file = 'standard';
    }
    $template = new HTML_Template_IT(PATH_TO_TEMPLATEDIR . '/viewer'); // Template Object
    $template->loadTemplatefile($template_file . '.tpl.php');
    // Template laden
    if (isset($multi_cfgarray['titelzeile'])) {
        $template->setVariable('Titelzeile', $multi_cfgarray['titelzeile']);
    }

    if ($multi_cfgarray['modus'] == 2) {
        include(PATH_TO_ADDONDIR . '/viewer/viewer_spieltag.php');
    } else {
        include(PATH_TO_ADDONDIR . '/viewer/viewer_datum.php');
    }

    $viewer_output = $template->get();

    //save cache file
    if ($viewer_cache_file = @fopen(PATH_TO_LMO . '/' . $diroutput . '/viewer_' . $multi . '.txt', 'wb')) {
        fwrite($viewer_cache_file, $viewer_output);
        fclose($viewer_cache_file);
    }
    //reset cache counter
    if ($viewer_cache_counter_file = @fopen(PATH_TO_LMO . '/' . $diroutput . '/viewer_' . $multi . '_count.txt', 'wb')) {
        fwrite($viewer_cache_counter_file, '1');
        fclose($viewer_cache_counter_file);
    }
    echo $viewer_output;
} else {
    //get cache

    if ($viewer_cache_file = fopen(PATH_TO_LMO . '/' . $diroutput . '/viewer_' . $multi . '.txt', 'rb')) {
        fpassthru($viewer_cache_file);
        fclose($viewer_cache_file);
    }
    //increment cache counter

    if ($viewer_cache_counter_file = @fopen(PATH_TO_LMO . '/' . $diroutput . '/viewer_' . $multi . '_count.txt', 'wb')) {
        fwrite($viewer_cache_counter_file, ++$viewer_cache_counter);
        fclose($viewer_cache_counter_file);
    }
}
