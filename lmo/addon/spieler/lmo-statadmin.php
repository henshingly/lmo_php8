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
  */

require_once(__DIR__ . '/../../init.php');

/**
 * Bereinigt einen Wert, der in die Statistikdatei (Trenner '#') oder in die Konfiguration geschrieben wird:
 * nur Text, keine '#', Zeilenumbrüche oder Steuerzeichen, begrenzte Länge.
 */
if (!function_exists('spieler_feld')) {
    function spieler_feld($wert, $max = 100)
    {
        if (!is_string($wert)) {
            return '';
        }
        $wert = preg_replace('~[#\x00-\x1F\x7F]~', ' ', $wert);
        return trim(mb_substr($wert, 0, $max));
    }
}
/** Schreibt die Konfiguration der Spielerstatistik (.cfg) mit den aktuell geladenen Werten. */
if (!function_exists('spieler_config_schreiben')) {
    function spieler_config_schreiben($configfile)
    {
        global $text, $spieler_standard_sortierung, $spieler_standard_richtung, $spieler_adminbereich_standard_sortierung,
               $spieler_anzeige_pro_seite, $spieler_nullwerte_anzeigen, $spieler_foto_hoehe, $spieler_extra_sortierspalte,
               $spieler_vereinsweise_anzeigen, $spieler_adminbereich_hilfsadmin_zulassen, $spieler_adminbereich_hilfsadmin_fuer_spalten,
               $spieler_ligalink;
        $filepointer = @fopen($configfile, 'w+b');
        flock($filepointer, LOCK_EX);
        stream_set_write_buffer($filepointer, 0);
        fputs($filepointer, $text['spieler'][21] . '=' . $spieler_standard_sortierung . "\n");
        fputs($filepointer, $text['spieler'][13] . '=' . $spieler_standard_richtung . "\n");
        fputs($filepointer, $text['spieler'][40] . '=' . $spieler_adminbereich_standard_sortierung . "\n");
        fputs($filepointer, $text['spieler'][22] . '=' . $spieler_anzeige_pro_seite . "\n");
        fputs($filepointer, $text['spieler'][23] . '=' . $spieler_nullwerte_anzeigen . "\n");
        fputs($filepointer, $text['spieler'][60] . '=' . $spieler_foto_hoehe . "\n");
        fputs($filepointer, $text['spieler'][24] . '=' . $spieler_extra_sortierspalte . "\n");
        fputs($filepointer, $text['spieler'][50] . '=' . $spieler_vereinsweise_anzeigen . "\n");
        // Die Hilfsadmin-Rechte werden immer mitgeschrieben (nur der Voll-Admin kann sie ändern),
        // sonst gehen sie beim Speichern durch einen Hilfsadmin verloren.
        fputs($filepointer, $text['spieler'][31] . '=' . $spieler_adminbereich_hilfsadmin_zulassen . "\n");
        fputs($filepointer, $text['spieler'][46] . '=' . $spieler_adminbereich_hilfsadmin_fuer_spalten . "\n");
        fputs($filepointer, $text['spieler'][41] . '=' . $spieler_ligalink);
        flock($filepointer, LOCK_UN);
        fclose($filepointer);
    }
}

/** Gibt einen Wert für die Ausgabe in HTML (auch in Attributen) zurück. */
if (!function_exists('spieler_html')) {
    function spieler_html($wert)
    {
        return htmlspecialchars((string)$wert, ENT_QUOTES, 'UTF-8');
    }
}

if (isset($_REQUEST['sort_direction']) && $_REQUEST['sort_direction'] === 'desc') {
    $stats_sort_direction = 'desc';
} elseif (isset($_REQUEST['sort_direction'])) {
    $stats_sort_direction = 'asc';
} else {
    $stats_sort_direction = 'asc';
}

if (isset($_REQUEST['ligalink'])) {
    $spieler_ligalink = spieler_feld($_REQUEST['ligalink'], 60);
} else {
    $spieler_ligalink = $text['spieler'][18];
}

if (isset($_REQUEST['sort'])) {
    $spieler_sort = $_REQUEST['sort'];
} else {
    $spieler_sort = '';
}

if (isset($_REQUEST['statstart'])) {
    $statstart = max(0, is_scalar($_REQUEST['statstart']) ? (int)$_REQUEST['statstart'] : 0);
} else {
    $statstart = 0;
}

if (isset($_REQUEST['option']) && is_string($_REQUEST['option'])) {
    $spieler_option = $_REQUEST['option'];
} else {
    $spieler_option = '';
}

if (isset($_REQUEST['wert'])) {
    $wert = spieler_feld($_REQUEST['wert']);
} else {
    $wert = '';
}

// Datei auslesen
if (isset($file) && $file != '') {
    // Konfiguration auslesen
    require(PATH_TO_ADDONDIR . '/spieler/lmo-statloadconfig.php');

    // Adminkontrolle
    if ($_SESSION['lmouserok'] == 2 || ($_SESSION['lmouserok'] == 1 && $spieler_adminbereich_hilfsadmin_zulassen == 1)) {
        // zu speichernde Konfiguration
        if (isset($_REQUEST['standard_sortierung']) && is_scalar($_REQUEST['standard_sortierung'])) {
            $spieler_standard_sortierung = max(0, (int)$_REQUEST['standard_sortierung']);
        }
        if (isset($_REQUEST['standard_richtung']) && is_scalar($_REQUEST['standard_richtung'])) {
            $spieler_standard_richtung = (int)$_REQUEST['standard_richtung'] == 1 ? 1 : 0;
        }
        if (isset($_REQUEST['adminbereich_standard_sortierung']) && is_scalar($_REQUEST['adminbereich_standard_sortierung'])) {
            $spieler_adminbereich_standard_sortierung = max(0, (int)$_REQUEST['adminbereich_standard_sortierung']);
        }
        if (isset($_REQUEST['ligalink'])) {
            $spieler_ligalink = spieler_feld($_REQUEST['ligalink'], 60);
        }
        if (isset($_REQUEST['anzeige_pro_seite']) && is_scalar($_REQUEST['anzeige_pro_seite'])) {
            $spieler_anzeige_pro_seite = max(0, min(1000, (int)$_REQUEST['anzeige_pro_seite']));
        }
        if (isset($_REQUEST['foto_hoehe']) && is_scalar($_REQUEST['foto_hoehe'])) {
            $spieler_foto_hoehe = max(0, min(500, (int)$_REQUEST['foto_hoehe']));
        }
        if (isset($_REQUEST['nullwerte_anzeigen'])) {
            $spieler_nullwerte_anzeigen = 1;
        } else {
            if ($spieler_option == 'saveconfig') {
                $spieler_nullwerte_anzeigen = 0;
            }
        }
        if (isset($_REQUEST['vereinsweise_anzeigen'])) {
            $spieler_vereinsweise_anzeigen = 1;
        } else {
            if ($spieler_option == 'saveconfig') {
                $spieler_vereinsweise_anzeigen = 0;
            }
        }
        if (isset($_REQUEST['extra_sortierspalte'])) {
            $spieler_extra_sortierspalte = 1;
        } else {
            if ($spieler_option == 'saveconfig') {
                $spieler_extra_sortierspalte = 0;
            }
        }
        if ($_SESSION['lmouserok'] == 2) {
            if (isset($_REQUEST['adminbereich_hilfsadmin_zulassen'])) {
                $spieler_adminbereich_hilfsadmin_zulassen = 1;
            } else {
                if ($spieler_option == 'saveconfig') {
                    $spieler_adminbereich_hilfsadmin_zulassen = 0;
                }
            }
            if (isset($_REQUEST['adminbereich_hilfsadmin_fuer_spalten'])) {
                $spieler_adminbereich_hilfsadmin_fuer_spalten = 1;
            } else {
                if ($spieler_option == 'saveconfig') {
                    $spieler_adminbereich_hilfsadmin_fuer_spalten = 0;
                }
            }
        }
        if ($spieler_sort == '') {
            $spieler_sort = intval($spieler_adminbereich_standard_sortierung);
        }
        if (file_exists($filename)) {
            $filepointer = fopen($filename, 'r+b');
        } else {
            $filepointer = fopen($filename, 'w+b');
        }
        $spalten = [];
        $data = [];
        $spalten = fgetcsv($filepointer, separator: '#', escape: '');   // Zeile mit Spaltenbezeichnern
        $typ = [];                                                 // Spaltentyp (true = String)
        $zeile = 0;
        if ($spalten == false) {                                        // Datei war leer
            $spalten = [];
            $spalten[0] = $text['spieler'][2];                          // Name der ersten Spalte
            stream_set_write_buffer($filepointer, 0);
            fwrite($filepointer, $spalten[0] . "\n");                   // Erste Zeile/Spalte in Datei schreiben
        }
        // Wenn in einer Spalte eine Formel steht, wurde am Namen *_*-* angehängt
        $formel_ges = 0;
        $speicher_spalten = $spalten;
        $formel = [];
        for ($i = 0; $i < count($spalten); $i++) {
            $formel[$i] = false;
            if (str_contains($spalten[$i], '*_*-*')) {
                $formel_ges++;
                $formel[$i] = true;
                $spalten[$i] = substr($spalten[$i], 0, strlen($spalten[$i]) - 5);
            }
        }
        if ($formel_ges > 0) {
            $formel_str = [];
            $formel_str = fgetcsv($filepointer, separator: '#', escape: '');  // Zeile mit Spaltenbezeichnern
        }
        while ($data[$zeile] = fgetcsv($filepointer, separator: '#', escape: '')) {
            for ($i = 0; $i < count($data[$zeile]); $i++) {
                if (!is_numeric($data[$zeile][$i])) {
                    $typ[$i] = true;
                }
            }
            $zeile++;
        }
        array_pop($data);
        // Sortierspalte absichern (ungültige Werte aus URL oder Konfiguration -> erste Spalte)
        $spieler_sort = (int)$spieler_sort;
        if ($spieler_sort < 0 || $spieler_sort >= count($spalten)) {
            $spieler_sort = 0;
        }
        if ($spieler_option != 'statupdate') {
            if (!isset($typ[intval($spieler_sort) ])) {
                usort($data, 'cmpInt');
            } else {
                usort($data, 'cmpStr');
            }
        }
        $spaltenzahl = count($spalten);
        fclose($filepointer);

        // Spalten anlegen/löschen: Voll-Admin immer, Hilfsadmin nur mit dem Recht "Hilfsadmin (Spalten)"
        // (wird hier serverseitig geprüft, nicht nur beim Anzeigen der Schaltflächen)
        $spieler_spalten_erlaubt = ($_SESSION['lmouserok'] == 2 || ($_SESSION['lmouserok'] == 1 && $spieler_adminbereich_hilfsadmin_zulassen == 1 && $spieler_adminbereich_hilfsadmin_fuer_spalten == 1));

        switch ($spieler_option) {
            case 'addplayer':  // Spieler hinzufügen
                if ($wert != '') {
                    $filepointer = @fopen($filename, 'w+b');
                    stream_set_write_buffer($filepointer, 0);
                    fputs($filepointer, join('#', $speicher_spalten) . "\n");
                    if ($formel_ges > 0) {
                        fputs($filepointer, join('#', $formel_str) . "\n");
                        formel_berechnen($formel, $formel_str, $spalten);
                    }
                    $data[$zeile][0] = $wert;
                    for ($i1 = 0; $i1 < $zeile; $i1++) {
                        fputs($filepointer, join('#', $data[$i1]) . "\n");
                    }
                    $newplayer = $wert;
                    $data[$zeile][0] = $wert;
                    for ($i = 1; $i < $spaltenzahl; $i++) {
                        if ($zeile == 0) {
                            if (spieler_ist_vereinsspalte($spalten[$i]) || spieler_ist_linkspalte($spalten[$i])) {
                                $data[0][$i] = $text['spieler'][43];
                                $newplayer .= '#' . $text['spieler'][43];
                            } else {
                                $data[0][$i] = '0';
                                $newplayer .= '#0';
                            }
                        } else {
                            if (is_numeric($data[$zeile - 1][$i])) {
                                $data[$zeile][$i] = '0';
                                $newplayer .= '#0';
                            } else {
                                $data[$zeile][$i] = $text['spieler'][43];
                                $newplayer .= '#' . $text['spieler'][43];
                            }
                        }
                    }
                    fputs($filepointer, $newplayer . "\n");
                    $zeile++;
                    fclose($filepointer);
                    $statstart = $zeile;
                    if ($statstart < 0) {
                        $statstart = 0;
                    }
                    @touch(PATH_TO_LMO . '/' . $dirliga . $file);
                } else {
                    echo $text['spieler'][4];
                }
                break;
            case 'delplayer':  // Spieler löschen
                if ($wert != '') {
                    $filepointer = @fopen($filename, 'w+b');
                    stream_set_write_buffer($filepointer, 0);
                    fputs($filepointer, join('#', $speicher_spalten) . "\n");
                    if ($formel_ges > 0) {
                        fputs($filepointer, join('#', $formel_str) . "\n");
                    }
                    for ($i1 = 0; $i1 < $zeile; $i1++) {
                        if ($i1 != $wert) {
                            fputs($filepointer, join('#', $data[$i1]) . "\n");
                        }
                    }
                    $zeile = 0;
                    fclose($filepointer);
                    $filepointer = fopen($filename, 'rb');
                    $spalten = fgetcsv($filepointer, separator: '#', escape: '');  // Zeile mit Spaltenbezeichnern
                    if ($formel_ges > 0) {
                        fgetcsv($filepointer, separator: '#', escape: '');  // Zeile mit Formeln übergehen
                    }
                    while ($data[$zeile] = fgetcsv($filepointer, separator: '#', escape: '')) {
                        $zeile++;
                    }
                    $spaltenzahl = count($spalten);
                    fclose($filepointer);
                    @touch(PATH_TO_LMO . '/' . $dirliga . $file);
                }
                break;
            case 'addcolumn':  // Spalte hinzufügen
                if ($wert != '' && $spieler_spalten_erlaubt) {
                    // Spaltentyp: Formel (F), Text oder Zahl
                    $val = '0';
                    if (isset($_REQUEST['type']) && in_array($_REQUEST['type'], ['F', '0', $text['spieler'][43]], true)) {
                        $val = $_REQUEST['type'];
                    }
                    if (spieler_ist_vereinsspalte($wert)) {
                        $val = $text['spieler'][43];
                    }
                    if (spieler_ist_linkspalte($wert)) {
                        $val = $text['spieler'][43];
                    }
                    $filepointer = @fopen($filename, 'w+b');
                    stream_set_write_buffer($filepointer, 0);
                    $spalten[$spaltenzahl] = $wert;
                    $speicher_spalten[$spaltenzahl] = $wert;
                    if ($val == 'F') {
                        if ($formel_ges == 0) {
                            for ($i = 0; $i < $spaltenzahl; $i++) {
                                $formel_str[$i] = '0';
                            }
                        }
                        $formel_ges++;
                        $speicher_spalten[$spaltenzahl] .= '*_*-*';
                        $val = '0';
                        $formel[$spaltenzahl] = true;
                    } else {
                        $formel[$spaltenzahl] = false;
                    }
                    $formel_str[$spaltenzahl] = '0';
                    fputs($filepointer, join('#', $speicher_spalten) . "\n");  // Spaltenbezeichner schreiben
                    for ($i = 0; $i < $zeile; $i++) { // Spalte nullen
                        $data[$i][$spaltenzahl] = $val;
                    }
                    if ($formel_ges > 0) {
                        fputs($filepointer, join('#', $formel_str) . "\n");
                        formel_berechnen($formel, $formel_str, $spalten);
                    }
                    for ($i = 0; $i < $zeile; $i++) {
                        fputs($filepointer, join('#', $data[$i]) . "\n");
                    }
                    $spaltenzahl++;
                    fclose($filepointer);
                    @touch(PATH_TO_LMO . '/' . $dirliga . $file);
                } else {
                    echo $text['spieler'][3];
                }
                break;
            case 'delcolumn':
                if (is_numeric($wert) && (int)$wert > 0 && (int)$wert < count($spalten) && $spieler_spalten_erlaubt) {
                    $wert = (int)$wert;
                    $filepointer = @fopen($filename, 'w+b');
                    stream_set_write_buffer($filepointer, 0);
                    if ($formel[$wert]) {
                        $formel_ges--;
                    }
                    array_splice($spalten, $wert, 1);
                    array_splice($speicher_spalten, $wert, 1);
                    array_splice($formel, $wert, 1);
                    $spaltenzahl--;
                    fputs($filepointer, join('#', $speicher_spalten) . "\n");  // Spaltenbezeichner schreiben
                    for ($i = 0; $i < $zeile; $i++) {
                        array_splice($data[$i], $wert, 1);
                    }
                    if ($formel_ges > 0) {
                        array_splice($formel_str, $wert, 1);
                        fputs($filepointer, join('#', $formel_str) . "\n");
                        formel_berechnen($formel, $formel_str, $spalten);
                    }
                    for ($i = 0; $i < $zeile; $i++) {
                        fputs($filepointer, join('#', $data[$i]) . "\n");
                    }
                    fclose($filepointer);
                    @touch(PATH_TO_LMO . '/' . $dirliga . $file);
                }
                break;
            case 'movecolumn':  // Spalte verschieben (die erste Spalte "Name" bleibt immer vorne)
                $spalte_von = (isset($_REQUEST['von']) && is_scalar($_REQUEST['von'])) ? (int)$_REQUEST['von'] : 0;
                $spalte_nach = (isset($_REQUEST['nach']) && is_scalar($_REQUEST['nach'])) ? (int)$_REQUEST['nach'] : 0;
                if ($spieler_spalten_erlaubt && $spalte_von >= 1 && $spalte_nach >= 1 && $spalte_von < $spaltenzahl
                    && $spalte_nach < $spaltenzahl && $spalte_von != $spalte_nach) {
                    $spalte_verschieben = function ($liste) use ($spalte_von, $spalte_nach) {
                        $liste = array_values($liste);
                        $element = array_splice($liste, $spalte_von, 1);
                        array_splice($liste, $spalte_nach, 0, $element);
                        return $liste;
                    };
                    // neue Nummer einer Spalte (für die gespeicherten Sortierspalten)
                    $spalte_neu = function ($nummer) use ($spalte_von, $spalte_nach) {
                        if ($nummer == $spalte_von) {
                            return $spalte_nach;
                        }
                        if ($spalte_von < $spalte_nach && $nummer > $spalte_von && $nummer <= $spalte_nach) {
                            return $nummer - 1;
                        }
                        if ($spalte_von > $spalte_nach && $nummer >= $spalte_nach && $nummer < $spalte_von) {
                            return $nummer + 1;
                        }
                        return $nummer;
                    };
                    $spalten = $spalte_verschieben($spalten);
                    $speicher_spalten = $spalte_verschieben($speicher_spalten);
                    $formel = $spalte_verschieben($formel);
                    if ($formel_ges > 0) {
                        $formel_str = $spalte_verschieben($formel_str);
                    }
                    for ($i = 0; $i < $zeile; $i++) {
                        $data[$i] = $spalte_verschieben(array_pad($data[$i], $spaltenzahl, '0'));
                    }
                    $filepointer = @fopen($filename, 'w+b');
                    stream_set_write_buffer($filepointer, 0);
                    fputs($filepointer, join('#', $speicher_spalten) . "\n");  // Spaltenbezeichner schreiben
                    if ($formel_ges > 0) {
                        fputs($filepointer, join('#', $formel_str) . "\n");
                        formel_berechnen($formel, $formel_str, $spalten);
                    }
                    for ($i = 0; $i < $zeile; $i++) {
                        fputs($filepointer, join('#', $data[$i]) . "\n");
                    }
                    fclose($filepointer);
                    @touch(PATH_TO_LMO . '/' . $dirliga . $file);
                    // gespeicherte Sortierspalten und die aktuelle Sortierung mit verschieben
                    $spieler_sort = $spalte_neu((int)$spieler_sort);
                    $standard_alt = [$spieler_standard_sortierung, $spieler_adminbereich_standard_sortierung];
                    $spieler_standard_sortierung = $spalte_neu((int)$spieler_standard_sortierung);
                    $spieler_adminbereich_standard_sortierung = $spalte_neu((int)$spieler_adminbereich_standard_sortierung);
                    if ($standard_alt != [$spieler_standard_sortierung, $spieler_adminbereich_standard_sortierung]) {
                        spieler_config_schreiben($configfile);
                    }
                }
                break;
            case 'sortieren':
                $filepointer = @fopen($filename, 'w+b');
                stream_set_write_buffer($filepointer, 0);
                fputs($filepointer, join('#', $speicher_spalten) . "\n");
                if ($formel_ges > 0) {
                    fputs($filepointer, join('#', $formel_str) . "\n");
                }
                for ($i1 = 0; $i1 < $zeile; $i1++) {
                    fputs($filepointer, join('#', $data[$i1]) . "\n");
                }
                fclose($filepointer);
                break;
            case 'statupdate':  // Statistik aktualisieren
                $filepointer = @fopen($filename, 'w+b');
                stream_set_write_buffer($filepointer, 0);
                for ($i0 = 0; $i0 < $spaltenzahl; $i0++) {
                    if (isset($_REQUEST['spalten' . $i0]) && spieler_feld($_REQUEST['spalten' . $i0]) !== '') {
                        $spalten[$i0] = spieler_feld($_REQUEST['spalten' . $i0]);
                        if ($formel[$i0]) {
                            $speicher_spalten[$i0] = $spalten[$i0] . '*_*-*';
                        } else {
                            $speicher_spalten[$i0] = $spalten[$i0];
                        }
                    }
                    if (isset($_REQUEST['formel_str' . $i0]) && is_string($_REQUEST['formel_str' . $i0])) {
                        $formel_str[$i0] = spieler_feld($_REQUEST['formel_str' . $i0], 200);
                    }
                }
                fputs($filepointer, join('#', $speicher_spalten) . "\n");
                for ($i1 = 0; $i1 < $zeile; $i1++) {
                    for ($i2 = 0; $i2 < $spaltenzahl; $i2++) {
                        if (isset($_REQUEST['data' . $i1 . '|' . $i2]) && is_string($_REQUEST['data' . $i1 . '|' . $i2])) {
                            $data[$i1][$i2] = spieler_feld($_REQUEST['data' . $i1 . '|' . $i2]);
                        }
                    }
                }
                if ($formel_ges > 0) {
                    fputs($filepointer, join('#', $formel_str) . "\n");
                    formel_berechnen($formel, $formel_str, $spalten);
                }
                for ($i1 = 0; $i1 < $zeile; $i1++) {
                    fputs($filepointer, join('#', $data[$i1]) . "\n");
                }
                fclose($filepointer);
                @touch(PATH_TO_LMO . '/' . $dirliga . $file);
                break;
            case 'saveconfig':  // Konfiguration sichern
                spieler_config_schreiben($configfile);
                break;
        }
        $addr = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=edit&amp;file=' . $file . '&amp;st=';
        $addb = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=tabs&amp;file=' . $file . '&amp;st=';
        include(PATH_TO_LMO . '/lmo-adminsubnavi.php');
        if ($stats_sort_direction == 'desc') {
            $data = array_reverse($data);
        }
        ?>
      <style>
        #stats th[data-spalte] .lmoStatDrag { display: inline-block; cursor: grab; touch-action: none; user-select: none; -webkit-user-select: none; padding: 0 0.4em; margin-right: 0.2em; font-weight: bold; font-size: 1.2em; line-height: 1; color: #fff; background: rgba(255, 255, 255, 0.2); border-radius: 3px; }
        #stats th.lmoStatDragging { opacity: 0.5; }
        #stats th.lmoStatDropLinks { box-shadow: inset 4px 0 0 #ffd400; }
        #stats th.lmoStatDropRechts { box-shadow: inset -4px 0 0 #ffd400; }
      </style>
      <script type="text/javascript">
        // Spalten verschieben: Griff (&harr;) im Spaltenkopf mit Maus oder Finger ziehen und an der neuen Stelle loslassen
        document.addEventListener('DOMContentLoaded', function () {
          var tabelle = document.getElementById('stats');
          if (!tabelle) {
            return;
          }
          var koepfe = tabelle.querySelectorAll('thead th');
          var zug = null;
          function zielSpalte(x) {
            var ziel = 1;
            for (var i = 1; i < koepfe.length; i++) {
              if (x >= koepfe[i].getBoundingClientRect().left) {
                ziel = i;
              }
            }
            return ziel;
          }
          function markierungen(ziel) {
            for (var i = 0; i < koepfe.length; i++) {
              koepfe[i].classList.remove('lmoStatDropLinks', 'lmoStatDropRechts');
            }
            if (zug && ziel !== zug.von) {
              koepfe[ziel].classList.add(ziel < zug.von ? 'lmoStatDropLinks' : 'lmoStatDropRechts');
            }
          }
          function senden(von, nach) {
            if (typeof chklmolink === 'function' && !chklmolink()) {
              return;
            }
            var formular = document.createElement('form');
            formular.method = 'post';
            formular.action = <?php echo json_encode($_SERVER['PHP_SELF']);?>;
            var felder = {option: 'movecolumn', von: von, nach: nach, todo: 'edit', st: <?php echo json_encode((string)(int)$st);?>, sort: <?php echo json_encode((string)$spieler_sort);?>, file: <?php echo json_encode((string)$file);?>};
            for (var name in felder) {
              var feld = document.createElement('input');
              feld.type = 'hidden';
              feld.name = name;
              feld.value = felder[name];
              formular.appendChild(feld);
            }
            document.body.appendChild(formular);
            formular.submit();
          }
          tabelle.querySelectorAll('.lmoStatDrag').forEach(function (griff) {
            griff.addEventListener('pointerdown', function (event) {
              var kopf = griff.closest('th');
              zug = {von: parseInt(kopf.getAttribute('data-spalte'), 10), kopf: kopf, ziel: null};
              kopf.classList.add('lmoStatDragging');
              griff.setPointerCapture(event.pointerId);
              event.preventDefault();
            });
            griff.addEventListener('pointermove', function (event) {
              if (zug) {
                zug.ziel = zielSpalte(event.clientX);
                markierungen(zug.ziel);
              }
            });
            griff.addEventListener('pointerup', function (event) {
              if (!zug) {
                return;
              }
              var von = zug.von;
              var nach = zielSpalte(event.clientX);
              zug.kopf.classList.remove('lmoStatDragging');
              markierungen(von);
              zug = null;
              if (nach !== von) {
                senden(von, nach);
              }
            });
            griff.addEventListener('pointercancel', function () {
              if (zug) {
                zug.kopf.classList.remove('lmoStatDragging');
                markierungen(zug.von);
                zug = null;
              }
            });
          });
        });
        function change(op,x) {
          var el=document.getElementsByName(x)[0];
          var a=el.value;
          if (!isNaN(a)) {
            a=parseInt(a);
            document.getElementsByName(x)[0].value=eval(a+op+"1");
          }
          lmotest=false;
          mark(el);
          return false;
        }
        function sel(x) {
          document.getElementsByName(x)[0].select();
        }
        function mark(el) {
          el.className="lmoTabelleMeister";
        }
      </script>
      <table class="lmoMiddle">
        <tr>
          <th align="center"><h1><?php echo $text['spieler'][18];?></h1></th>
        </tr>
        <tr>
          <td>
            <table class="lmoInner">
              <tr>
                <th align="left" colspan="2"><?php echo $text['spieler'][6];?></th>
              </tr>
              <tr>
                <td class="nobr" align="right">
                  <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                    <acronym title="<?php echo $text['spieler'][9];?>"><input type="text" name="wert"></acronym>&nbsp;<input class="lmo-formular-button" type="submit" value=" + ">
                    <input type="hidden" name="option" value="addplayer">
                    <input type="hidden" name="sort" value="<?php echo $spieler_sort;?>">
                    <input type="hidden" name="todo" value="edit">
                    <input type="hidden" name="st" value="<?php echo (int)$st;?>">
                    <input type="hidden" name="file" value="<?php echo spieler_html($file);?>">
                  </form>
                </td>
                <td class="nobr" align="left">
                  <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                    <acronym title="<?php echo $text['spieler'][10];?>">
                      <select name="wert" size="1">
<?php
                for ($x = 0; $x < $zeile; $x++) {?>
                        <option value="<?php echo $x;?>"><?php echo htmlentities(stripslashes($data[$x][0]), ENT_COMPAT);?></option>
<?php
                }?>
                      </select>
                    </acronym>
                    <input class="lmo-formular-button" type="submit" value=" &minus; ">
                    <input type="hidden" name="option" value="delplayer">
                    <input type="hidden" name="todo" value="edit">
                    <input type="hidden" name="sort" value="<?php echo $spieler_sort;?>">
                    <input type="hidden" name="st" value="<?php echo (int)$st;?>">
                    <input type="hidden" name="file" value="<?php echo spieler_html($file);?>">
                  </form>
                </td>
              </tr>
<?php
                if ($spieler_spalten_erlaubt) {?>
              <tr>
                <th align="left" colspan="2"><?php echo $text['spieler'][5];?></th>
              </tr>
              <tr>
                <td class="nobr" align="right">
                  <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" name="spalten">
                    <acronym title="<?php echo $text['spieler'][7];?>"><input type="text" name="wert"></acronym>
                    <input class="lmo-formular-button" type="submit" value=" + "><br>
                    <acronym title="<?php echo $text['spieler'][30];?>"><?php echo $text['spieler'][38];?>:</acronym>
                    <input type="radio" name="type" value="0" checked>&nbsp;<?php echo $text['spieler'][52];?>
                    <input type="radio" name="type" value="<?php echo $text['spieler'][43];?>">&nbsp;<?php echo $text['spieler'][53];?>
                    <input type="radio" name="type" value="F">&nbsp;<?php echo $text['spieler'][54];?>
                    <input type="hidden" name="option" value="addcolumn">
                    <input type="hidden" name="sort" value="<?php echo $spieler_sort;?>">
                    <input type="hidden" name="todo" value="edit">
                    <input type="hidden" name="st" value="<?php echo (int)$st;?>">
                    <input type="hidden" name="file" value="<?php echo spieler_html($file);?>">
                  </form>
                </td>
                <td class="nobr" align="left" valign="top">
                  <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" name="spieler">
                    <acronym title="<?php echo $text['spieler'][8];?>">
                      <select name="wert" size="1">
<?php
                    for ($x = 0; $x < $spaltenzahl; $x++) {?>
                        <option value="<?php echo $x;?>"<?php if ($x == 0) {?> disabled<?php } if ($x == 1) {?> selected<?php }?>><?php echo htmlentities(stripslashes($spalten[$x]), ENT_COMPAT);?></option>
<?php
                    }?>
                      </select></acronym>&nbsp;<input class="lmo-formular-button" type="submit" value=" &minus; ">
                    <input type="hidden" name="option" value="delcolumn">
                    <input type="hidden" name="todo" value="edit">
                    <input type="hidden" name="st" value="<?php echo (int)$st;?>">
                    <input type="hidden" name="sort" value="<?php echo $spieler_sort;?>">
                    <input type="hidden" name="file" value="<?php echo spieler_html($file);?>">
                  </form>
                </td>
              </tr>
<?php
                }?>
            </table>
          </td>
        </tr>
        <tr>
          <th align="center"><h1><?php echo $text['spieler'][1];?></h1></th>
        </tr>
        <tr>
          <td>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
              <table id="stats" class="lmoInner" >
                <thead>
                  <tr>
<?php
                for ($i = 0; $i < $spaltenzahl; $i++) {
                    $stat_sort = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=edit&amp;st=-4&amp;sort=' . $i . '&amp;file=' . rawurlencode($file) . '&amp;sort_direction=';?>
                    <th colspan="2" class="nobr" align="center"<?php if ($spieler_spalten_erlaubt && $i >= 1) { ?> data-spalte="<?php echo $i;?>"<?php } ?>>
<?php
                    if ($spieler_spalten_erlaubt && $i >= 1) { ?>
                      <span class="lmoStatDrag" title="<?php echo spieler_html($text['spieler'][61]);?>">&harr;</span>
<?php
                    } ?>
                      <a href="<?php echo $stat_sort;?>asc" title="<?php echo $text[527] . ' ' . $text[526];?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR;?>/upsimple.svg" width="10" border="0" alt="&and;"></a>
                      <input type="text" name="spalten<?php echo $i;?>" onChange="mark(this)" value="<?php echo spieler_html($spalten[$i]);?>" size="<?php echo max(1, mb_strlen($spalten[$i]));?>">
                      <a href="<?php echo $stat_sort;?>desc" title="<?php echo $text[528] . ' ' . $text[526];?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR;?>/downsimple.svg" width="10" border="0" alt="&or;"></a>
                    </th>
<?php
                }?>
                  </tr>
                </thead>
                <tfoot>
<?php
                if ($formel_ges > 0) {?>
                  <tr>
<?php
                    for ($i = 0; $i < $spaltenzahl; $i++) {?>
                    <th colspan="2" align="center"><?php
                        if ($formel[$i]) {?><input type="text" onClick="sel('formel_str<?php echo $i;?>')" onChange="mark(this)" name="formel_str<?php echo $i;?>" value="<?php echo spieler_html($formel_str[$i]);?>" size="<?php echo max(1, mb_strlen($formel_str[$i]));?>"><?php
                        } elseif ($i == 0) {
                            echo '<strong>' . $text['spieler'][54] . ':</strong>';
                        } else {
                            echo '&nbsp;';
                        }?></th>
<?php
                    }?>
                  </tr>
<?php
                }?>
                  <tr>
                    <td align="center" colspan="<?php echo $spaltenzahl * 2;?>">
                      <input type="hidden" name="option" value="statupdate">
                      <input type="hidden" name="todo" value="edit">
                      <input type="hidden" name="st" value="<?php echo (int)$st;?>">
                      <input type="hidden" name="sort" value="<?php echo $spieler_sort;?>">
                      <input type="hidden" name="file" value="<?php echo spieler_html($file);?>">
                      <input class="lmo-formular-button" type="submit" value="<?php echo $text['spieler'][59];?>">
                    </td>
                  </tr>
                </tfoot>
                <tbody>
<?php
                $display = $zeile;
        $statstart = 0;
        if ($display > $zeile) {
            $display = $zeile;
        }
        for ($j1 = $statstart; $j1 < $display; $j1++) {?>
                  <tr>
<?php
            for ($j2 = 0; $j2 < $spaltenzahl; $j2++) {
                $data[$j1][$j2] = htmlentities(stripslashes($data[$j1][$j2]), ENT_COMPAT);
                if (isset($formel[$j2]) && $formel[$j2] == 1) {?>
                    <td colspan="2" align="center">
                      <input type="text" name="data<?php echo $j1 . '|' . $j2;?>" value="<?php echo $data[$j1][$j2];?>" size="<?php echo strlen($data[$j1][$j2]);?>" disabled>
                    </td>
<?php
                } elseif (is_numeric($data[$j1][$j2])) {?>
                    <td align="right">
                      <input type="text" name="data<?php echo $j1 . '|' . $j2;?>" value="<?php echo $data[$j1][$j2];?>" size="<?php echo strlen($data[$j1][$j2]);?>">
                    </td>
                    <td align="left">
                      <table cellpadding="0" cellspacing="0">
                        <tr>
                          <td><script type="text/javascript">document.write('<a href="#" class="lmo-icon lmo-icon-up" onclick="return change(\'+\',\'data<?php echo $j1;?>|<?php echo $j2;?>\');" title="<?php echo $text[120];?>"><\/a>')</script></td>
                        </tr>
                        <tr>
                          <td><script type="text/javascript">document.write('<a href="#" class="lmo-icon lmo-icon-down" onclick="return change(\'-\',\'data<?php echo $j1;?>|<?php echo $j2;?>\');" title="<?php echo $text[120];?>"><\/a>')</script></td>
                        </tr>
                      </table>
                    </td>
<?php
                } else {
                    if (spieler_ist_vereinsspalte($spalten[$j2])) {?>
                    <td colspan="2" align="left">
                      <select name="data<?php echo $j1 . '|' . $j2;?>" size="1">
<?php
                        for ($j = 0; $j <= $anzteams; $j++) {?>
                        <option<?php if (htmlentities($teams[$j]) == $data[$j1][$j2]) {
                            echo ' selected';
                        }?>><?php echo htmlentities($teams[$j]);?></option>
<?php
                        }?>
                      </select>
                    </td>
<?php
                    } else {?>
                    <td colspan="2" align="left">
                      <input type="text" name="data<?php echo $j1 . '|' . $j2;?>" value="<?php echo $data[$j1][$j2];?>" size="<?php echo strlen($data[$j1][$j2]);?>">
                    </td>
<?php
                    }
                }
            }?>
                  </tr>
<?php
        }?>
                </tbody>
              </table>
            </form>
          </td>
        </tr>
        <tr>
          <th align="center"><h1><?php echo $text['spieler'][39];?></h1></th>
        </tr>
        <tr>
          <td>
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" name="form1">
              <input type="hidden" name="option" value="saveconfig">
              <input type="hidden" name="todo" value="edit">
              <input type="hidden" name="st" value="<?php echo (int)$st;?>">
              <input type="hidden" name="file" value="<?php echo spieler_html($file);?>">
              <table class="lmoInner">
                <tr>
                  <th colspan="3"><?php echo $text['spieler'][44];?></th>
                  <th colspan="2"><?php echo $text['spieler'][45];?></th>
                </tr>
                <tr>
                  <td class="nobr"><?php echo $text['spieler'][22];?>: </td>
                  <td align="right">
                    <input type="text" name="anzeige_pro_seite" value="<?php echo (int)$spieler_anzeige_pro_seite;?>" size="<?php echo strlen((string)(int)$spieler_anzeige_pro_seite);?>">
                  </td>
                  <td align="left">
                    <table cellpadding="0" cellspacing="0" border="0">
                      <tr>
                        <td><script type="text/javascript">document.write('<a href="#" class="lmo-icon lmo-icon-up" onclick="return change(\'+\',\'anzeige_pro_seite\');" title="<?php echo $text[120];?>"><\/a>')</script></td>
                      </tr>
                      <tr>
                        <td><script type="text/javascript">document.write('<a href="#" class="lmo-icon lmo-icon-down" onclick="return change(\'-\',\'anzeige_pro_seite\');" title="<?php echo $text[120];?>"><\/a>')</script></td>
                      </tr>
                    </table>
                  </td>
                  <td align="left" class="nobr"><?php echo $text['spieler'][40];?>: </td>
                  <td align="left">
                    <select name="adminbereich_standard_sortierung" onChange="mark(this)" size="1">
<?php
        for ($x = 0; $x < $spaltenzahl; $x++) {?>
                      <option value="<?php echo $x;?>"<?php if ($x == $spieler_adminbereich_standard_sortierung) {
                          echo ' selected';
                      }?>><?php echo spieler_html($spalten[$x]);?></option>
<?php
        }?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td align="left" class="nobr"><?php echo $text['spieler'][21];?>: </td>
                  <td align="left" colspan="2">
                    <select name="standard_sortierung" onChange="mark(this)" size="1">
<?php
        for ($x = 0; $x < $spaltenzahl; $x++) {?>
                      <option value="<?php echo $x;?>"<?php if ($x == $spieler_standard_sortierung) {
                          echo ' selected';
                      }?>><?php echo spieler_html($spalten[$x]);?></option>
<?php
        }?>
                    </select>
                  </td>
<?php
        if ($_SESSION['lmouserok'] == 2) {?>
                  <td align="left" class="nobr"><?php echo $text['spieler'][31];?>: </td>
                  <td align="left"><input type="checkbox" name="adminbereich_hilfsadmin_zulassen" onChange="mark(this)" value="<?php echo $spieler_adminbereich_hilfsadmin_zulassen;?>"<?php if ($spieler_adminbereich_hilfsadmin_zulassen == 1) {
                      echo ' checked';
                  }?> onClick="if (this.checked==true) document.form1.adminbereich_hilfsadmin_fuer_spalten.disabled=false; else {document.form1.adminbereich_hilfsadmin_fuer_spalten.disabled=true;document.form1.adminbereich_hilfsadmin_fuer_spalten.checked=false;}"></td>
<?php
        }?>
                </tr>
                <tr>
                  <td align="left" class="nobr" rowspan="2"><?php echo $text['spieler'][13];?>: </td>
                  <td align="left" class="nobr" colspan="2"><input type="radio" name="standard_richtung" onClick="mark(this)" value="1"<?php if ($spieler_standard_richtung == 1) {
                      echo ' checked';
                  }?>> <?php echo $text['spieler'][48];?></td>
<?php
        if ($_SESSION['lmouserok'] == 2) {?>
                  <td align="left" class="nobr"><?php echo $text['spieler'][46];?>: </td>
                  <td align="left"><input<?php if ($spieler_adminbereich_hilfsadmin_fuer_spalten != 1) {
                      echo ' disabled';
                  }?> type="checkbox" onChange="mark(this)" name="adminbereich_hilfsadmin_fuer_spalten" value="<?php echo $spieler_adminbereich_hilfsadmin_fuer_spalten;?>"<?php if ($spieler_adminbereich_hilfsadmin_fuer_spalten == 1) {
                      echo ' checked';
                  }?>></td>
<?php
        }?>
                </tr>
                <tr>
                  <td align="left" colspan="2" class="nobr"><input type="radio" name="standard_richtung" onClick="mark(this)" value="0"<?php if ($spieler_standard_richtung == 0) {
                      echo ' checked';
                  }?>> <?php echo $text['spieler'][47];?></td>
                  <td colspan="2" rowspan="4">&nbsp;</td>
                </tr>
                <tr>
                  <td align="left" class="nobr"><?php echo $text['spieler'][41];?>: </td>
                  <td colspan="2" align="left"><input type="text" name="ligalink" onChange="mark(this)" value="<?php echo spieler_html($spieler_ligalink);?>" size="<?php echo max(1, mb_strlen($spieler_ligalink));?>"></td>
                </tr>
                <tr>
                  <td align="left" class="nobr"><?php echo $text['spieler'][24];?>: </td>
                  <td colspan="2" align="left"><input type="checkbox" name="extra_sortierspalte" onClick="mark(this)" value="<?php echo $spieler_extra_sortierspalte;?>"<?php if ($spieler_extra_sortierspalte == 1) {
                      echo ' checked';
                  }?>></td>
                </tr>
                <tr>
                  <td align="left" class="nobr"><?php echo $text['spieler'][50];?>: </td>
                  <td colspan="2" align="left"><input type="checkbox" name="vereinsweise_anzeigen" onClick="mark(this)" value="<?php echo $spieler_vereinsweise_anzeigen;?>"<?php if ($spieler_vereinsweise_anzeigen == 1) {
                      echo ' checked';
                  } if (spieler_vereinsspalte_suchen($spalten) === false) {
                      echo ' disabled';
                  } ?>></td>
                </tr>
                <tr>
                  <td class="nobr"><?php echo $text['spieler'][60];?>: </td>
                  <td colspan="2" align="left"><input type="text" name="foto_hoehe" value="<?php echo (int)$spieler_foto_hoehe;?>" size="4"></td>
                </tr>
                <tr>
                  <td class="nobr"><?php echo $text['spieler'][23];?>: </td>
                  <td colspan="2" align="left"><input type="checkbox" name="nullwerte_anzeigen" onClick="mark(this)" value="<?php echo $spieler_nullwerte_anzeigen;?>"<?php if ($spieler_nullwerte_anzeigen == 1) {
                      echo ' checked';
                  }?>></td>
                </tr>
                <tr>
                  <td colspan="5" align="center"><input class="lmo-formular-button" type="submit" value="<?php echo $text['spieler'][58];?>"></td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
      </table><?php
    } else {
        echo $text['spieler'][33];
    }  // Hilfsadmin
}  // Datei existiert

function cmpInt($a1, $a2)
{
    global $spieler_sort;
    if ($a2[$spieler_sort] == $a1[$spieler_sort]) {
        return 0;
    }
    return ($a1[$spieler_sort] > $a2[$spieler_sort]) ? -1 : 1;
}

function cmpStr($a2, $a1)
{
    global $spieler_sort;
    $a1[$spieler_sort] = strtr($a1[$spieler_sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
    $a2[$spieler_sort] = strtr($a2[$spieler_sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
    $c = strnatcasecmp($a2[$spieler_sort], $a1[$spieler_sort]);
    if (!$c) {
        $c = strnatcasecmp($a1[$spieler_sort], $a2[$spieler_sort]);
    }
    return $c;
}

function cmpstrlength($a, $b)
{
    if (strlen($a) == strlen($b)) {
        return 0;
    }
    return (strlen($a) > strlen($b)) ? -1 : 1;
}

function formel_berechnen($formel, $formel_str, $spalten)
{
    global $data;
    uasort($spalten, 'cmpstrlength');
    for ($i = 0; $i < count($spalten); $i++) {
        if ($formel[$i]) {
            $formel_str[$i] = strtoupper($formel_str[$i]);
            $help_str = $formel_str[$i];
            foreach ($spalten as $key => $value) {
                if ($i != $key) {
                    $help_str = str_replace(strtoupper($value), '', $help_str);
                    $formel_str[$i] = str_replace(strtoupper($value), "\$data[\$j][$key]", $formel_str[$i]);
                }
            }
            $help_str = strtr($help_str, '+-*/0123456789.(),', '                  ');
            if (strlen(trim($help_str)) == 0 || trim($help_str) == 'MAX' || trim($help_str) == 'MIN') {
                $formel_str[$i] = '$help2 = round(' . $formel_str[$i] . ', 2);';
            } else {
                $formel_str[$i] = '$help2 = "' . $text['spieler'][55] . '";';
            }
        }
    }
    for ($i = 0; $i < count($spalten); $i++) {
        if ($formel[$i]) {
            for ($j = 0; $j < count($data); $j++) {
                $help2 = 0.0;
                try {
                    @eval($formel_str[$i]);
                } catch (\DivisionByZeroError $e) {
                    $help2 = 0.0;
                } catch (\Throwable $e) {
                    // ungültige Formel (z.B. Syntaxfehler): Ergebnis 0
                    $help2 = 0.0;
                }
                $data[$j][$i] = $help2;
            }
        }
    }
}
?>
