<?php
/* LigaManager Online 3.02
 * Copyright (C) 1997-2002 by Frank Hollwitz
 * webmaster@hollwitz.de / http://php.hollwitz.de
 *
 * Spielerstatistik-Addon 1.1
 * Copyright (C) 2002 by Rene Marth
 * marth@tsvschlieben.de / http://www.tsvschlieben.de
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

//Datei auslesen
$filename = basename($file);
$configfile = PATH_TO_ADDONDIR . '/spieler/stats/' . substr($filename, 0, strlen($filename) - 4) . '.cfg';
$filename = PATH_TO_ADDONDIR . '/spieler/stats/' . substr($filename, 0, strlen($filename) - 4) . '.stat';
$spieler_ligalink = $text['spieler'][18];
// Höhe der Spielerfotos in Pixel (0 = Originalgröße), Standard 64
$spieler_foto_hoehe = 64;
if (is_readable($configfile) && $config = file($configfile)) {
    // Die Schlüssel der .cfg-Dateien sind die Texte der jeweiligen Sprache. Damit Dateien auch nach einem
    // Sprachwechsel gelesen werden, gelten zusätzlich immer die deutschen Schlüssel.
    $spieler_cfgkeys_de = array(21 => 'Vorsortierung User', 13 => 'Sortierung', 50 => 'Vereinsweise anzeigen', 22 => 'Anzeige pro Seite', 23 => 'Nullwerte einblenden', 24 => 'Extra Sortierspalte', 31 => 'Hilfsadmin', 46 => 'Hilfsadmin (Spalten)', 40 => 'Vorsortierung Admin', 41 => 'Linkbezeichnung', 60 => 'Höhe der Spielerfotos (Pixel, 0: Originalgröße)');
    $spieler_cfgmap = array();
    foreach ($spieler_cfgkeys_de as $spieler_cfgnr => $spieler_cfgkey) {
        $spieler_cfgmap[$spieler_cfgkey] = $spieler_cfgnr;
    }
    foreach ($spieler_cfgkeys_de as $spieler_cfgnr => $spieler_cfgkey) {
        $spieler_cfgmap[$text['spieler'][$spieler_cfgnr]] = $spieler_cfgnr;
    }
    for ($i = 0; $i < count($config); $i++) {
        $row = explode('=', $config[$i], 2);
        if (!isset($row[1]) || !isset($spieler_cfgmap[$row[0]])) {
            continue;
        }
        switch ($spieler_cfgmap[$row[0]]) {
            case 21: $spieler_standard_sortierung = (int)$row[1];
                break;
            case 13: $spieler_standard_richtung = (int)$row[1];
                break;
            case 50: $spieler_vereinsweise_anzeigen = (int)$row[1];
                break;
            case 22: $spieler_anzeige_pro_seite = (int)$row[1];
                break;
            case 23: $spieler_nullwerte_anzeigen = (int)$row[1];
                break;
            case 24: $spieler_extra_sortierspalte = (int)$row[1];
                break;
            case 31: $spieler_adminbereich_hilfsadmin_zulassen = (int)$row[1];
                break;
            case 46: $spieler_adminbereich_hilfsadmin_fuer_spalten = (int)$row[1];
                break;
            case 40: $spieler_adminbereich_standard_sortierung = $row[1];
                break;
            case 41: $spieler_ligalink = $row[1];
                break;
            case 60: $spieler_foto_hoehe = max(0, min(500, (int)$row[1]));
                break;
        }
    }
}
