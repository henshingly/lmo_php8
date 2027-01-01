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
  */

require_once(PATH_TO_LMO . '/lmo-admintest.php');

if (!function_exists('lmo_fputs_line')) {
    /**
     * Schreibt genau eine Zeile in die Ligadatei. Zeilenumbrüche und Nullbytes innerhalb eines Wertes werden durch
     * Leerzeichen ersetzt, damit keine zusätzlichen Zeilen oder Abschnitte eingeschleust werden können.
     * Erlaubt bleibt nur eine führende Leerzeile vor einem Abschnitt ("\n[Teams]\n").
     *
     * @param   resource    $handle Dateizeiger
     * @param   string      $zeile  Zeile, die mit \n endet
     * @return  int|false
     */
    function lmo_fputs_line($handle, $zeile)
    {
        $zeile = (string)$zeile;
        $vorne = '';
        if (strncmp($zeile, "\n[", 2) === 0) {
            $vorne = "\n";
            $zeile = substr($zeile, 1);
        }
        $zeile = str_replace(["\r", "\n", "\0"], ' ', rtrim($zeile, "\n"));
        return fwrite($handle, $vorne . $zeile . "\n");
    }
}
if (($_SESSION['lmouserok'] == 2) || ($_SESSION['lmouserok'] == 1)) {
    if ($file != '') {
        if (substr($file, -4) == '.l98') {
            /*if ($einsavehtml==1) {
              include(PATH_TO_LMO."/lmo-savehtml.php");
              include(PATH_TO_LMO."/lmo-savehtml1.php");
            }*/
            if ($einzutore == 1 || $einzutoretab == 1 || $einzustats == 1) {
                include(PATH_TO_LMO . '/lmo-zustat.php');
            }

            $datei = fopen(PATH_TO_LMO . '/' . $dirliga . $file, 'wb');

            if ($datei) {
                echo getMessage($text[138]);
                flock($datei, LOCK_EX);
                lmo_fputs_line($datei, "[Options]\n");
                lmo_fputs_line($datei, 'Title=' . $text[54] . "\n");
                lmo_fputs_line($datei, 'Name=' . $titel . "\n");
                lmo_fputs_line($datei, 'Type=' . $lmtype . "\n");
                lmo_fputs_line($datei, 'Teams=' . $anzteams . "\n");
                lmo_fputs_line($datei, 'goalfaktor=' . $goalfaktor . "\n");
                lmo_fputs_line($datei, 'pointsfaktor=' . $pointsfaktor . "\n");
                lmo_fputs_line($datei, 'enableGameSort=' . $enablegamesort . "\n");
                if ($lmtype == 0) {
                    lmo_fputs_line($datei, 'Rounds=' . $anzst . "\n");
                    lmo_fputs_line($datei, 'Matches=' . $anzsp . "\n");
                }
                if ($st > 0) {
                    lmo_fputs_line($datei, 'Actual=' . $st . "\n");
                } else {
                    lmo_fputs_line($datei, 'Actual=' . $stx . "\n");
                }
                if ($lmtype == 0) {
                    lmo_fputs_line($datei, 'Kegel=' . $kegel . "\n");
                    lmo_fputs_line($datei, 'HandS=' . $hands . "\n");
                    lmo_fputs_line($datei, 'PointsForWin=' . $pns . "\n");
                    lmo_fputs_line($datei, 'PointsForDraw=' . $pnu . "\n");
                    lmo_fputs_line($datei, 'PointsForLost=' . $pnn . "\n");
                    lmo_fputs_line($datei, 'Spez=' . $spez . "\n");
                    lmo_fputs_line($datei, 'HideDraw=' . $hidr . "\n");
                    lmo_fputs_line($datei, 'OnRun=' . $onrun . "\n");
                    if ($spez == 1) {
                        lmo_fputs_line($datei, 'XtraS=' . $pxs . "\n");
                        lmo_fputs_line($datei, 'XtraU=' . $pxu . "\n");
                        lmo_fputs_line($datei, 'XtraV=' . $pxn . "\n");
                        lmo_fputs_line($datei, 'SpezS=' . $pps . "\n");
                        lmo_fputs_line($datei, 'SpezU=' . $ppu . "\n");
                        lmo_fputs_line($datei, 'SpezV=' . $ppn . "\n");
                    }
                    lmo_fputs_line($datei, 'MinusPoints=' . $minus . "\n");
                    lmo_fputs_line($datei, 'Direct=' . $direkt . "\n");
                    lmo_fputs_line($datei, 'Champ=' . $champ . "\n");
                    lmo_fputs_line($datei, 'CL=' . $anzcl . "\n");
                    lmo_fputs_line($datei, 'CK=' . $anzck . "\n");
                    lmo_fputs_line($datei, 'UC=' . $anzuc . "\n");
                    lmo_fputs_line($datei, 'EC=' . (int)($anzec ?? 0) . "\n");
                    lmo_fputs_line($datei, 'AR=' . $anzar . "\n");
                    lmo_fputs_line($datei, 'AB=' . $anzab . "\n");
                    if (!empty($tablegend)) {
                        lmo_fputs_line($datei, 'TabLegend=1' . "\n");
                    }
                    foreach (['Ch', 'CL', 'CK', 'UC', 'EC', 'AR', 'AB'] as $lmo_mk) {
                        $lmo_mn = trim(str_replace(["\r", "\n"], ' ', (string)($markname[$lmo_mk] ?? '')));
                        if ($lmo_mn !== '') {
                            lmo_fputs_line($datei, 'name' . $lmo_mk . '=' . $lmo_mn . "\n");
                        }
                    }
                    if (isset($namepkt)) {
                        lmo_fputs_line($datei, 'namePkt=' . $namepkt . "\n");
                    }
                    if (isset($nametor)) {
                        lmo_fputs_line($datei, 'nameTor=' . $nametor . "\n");
                    }
                    lmo_fputs_line($datei, 'tableHinRueck=' . $einhinrueck . "\n");
                    lmo_fputs_line($datei, 'tableHeimAusw=' . $einheimausw . "\n");
                } else {
                    lmo_fputs_line($datei, 'KlFin=' . $klfin . "\n");
                    lmo_fputs_line($datei, 'playdown=' . $playdown . "\n");
                    lmo_fputs_line($datei, 'playoffmode=' . $playoffmode . "\n");
                }
                lmo_fputs_line($datei, 'DatC=' . $datc . "\n");
                lmo_fputs_line($datei, 'DatS=' . $dats . "\n");
                lmo_fputs_line($datei, 'DatM=' . $datm . "\n");
                lmo_fputs_line($datei, 'DatF=' . $datf . "\n");
                lmo_fputs_line($datei, 'urlT=' . $urlt . "\n");
                lmo_fputs_line($datei, 'urlB=' . $urlb . "\n");
                lmo_fputs_line($datei, 'icsT=' . (isset($icst) ? $icst : 0) . "\n");
                lmo_fputs_line($datei, 'stats=' . (isset($stats) ? $stats : 0) . "\n");
                lmo_fputs_line($datei, 'Plan=' . $plan . "\n");
                lmo_fputs_line($datei, 'Ergebnis=' . $ergebnis . "\n");
                lmo_fputs_line($datei, 'mittore=' . $mittore . "\n");
                lmo_fputs_line($datei, 'favTeam=' . $favteam . "\n");
                lmo_fputs_line($datei, 'selTeam=' . $selteam . "\n");
                lmo_fputs_line($datei, 'ticker=' . $nticker . "\n");

                if ($lmtype == 0) {
                    lmo_fputs_line($datei, 'Graph=' . $kurve . "\n");
                    lmo_fputs_line($datei, 'Kreuz=' . $kreuz . "\n");
                    lmo_fputs_line($datei, 'Tabelle=' . $tabelle . "\n");
                    lmo_fputs_line($datei, 'Ligastats=' . $ligastats . "\n");
                    lmo_fputs_line($datei, 'kurve1=' . $stat1 . "\n");
                    lmo_fputs_line($datei, 'kurve2=' . $stat2 . "\n");
                }
                //if ($nticker==1) {
                lmo_fputs_line($datei, "\n[News]\n");
                if (isset($nlines)) {
                    lmo_fputs_line($datei, 'NC=' . count($nlines) . "\n");
                    for ($i = 0; $i < count($nlines); $i++) {
                        lmo_fputs_line($datei, 'N' . $i . '=' . $nlines[$i] . "\n");
                    }
                }
                //}
                lmo_fputs_line($datei, "\n[Teams]\n");
                for ($i = 1; $i <= $anzteams; $i++) {
                    lmo_fputs_line($datei, $i . '=' . $teams[$i] . "\n");
                }
                lmo_fputs_line($datei, "\n[Teamm]\n");
                for ($i = 1; $i <= $anzteams; $i++) {
                    lmo_fputs_line($datei, $i . '=' . $teamm[$i] . "\n");
                }
                lmo_fputs_line($datei, "\n[Teamk]\n");
                for ($i = 1; $i <= $anzteams; $i++) {
                    lmo_fputs_line($datei, $i . '=' . $teamk[$i] . "\n");
                }
                for ($i = 1; $i <= $anzteams; $i++) {
                    lmo_fputs_line($datei, "\n[Team" . $i . "]\n");
                    if ($lmtype == 0) {
                        lmo_fputs_line($datei, 'SP=' . $strafp[$i] . "\n");
                        if ($minus == 2) {
                            lmo_fputs_line($datei, 'SM=' . $strafm[$i] . "\n");
                        }
                        lmo_fputs_line($datei, 'TOR1=' . $torkorrektur1[$i] . "\n"); // Hack-Straftore
                        lmo_fputs_line($datei, 'TOR2=' . $torkorrektur2[$i] . "\n"); // Hack-Straftore
                        lmo_fputs_line($datei, 'STDA=' . $strafdat[$i] . "\n");      // Hack-Straftore
                    }
                    lmo_fputs_line($datei, 'URL=' . $teamu[$i] . "\n");
                    lmo_fputs_line($datei, 'NOT=' . $teamn[$i] . "\n");
                    if ($lmtype == 0 && !empty($teamann[$i])) {
                        lmo_fputs_line($datei, "ANN=1\n");
                    }
                }
                if ($lmtype != 0) {
                    $anzsp = $anzteams;
                }
                for ($i = 1; $i <= $anzst; $i++) {
                    lmo_fputs_line($datei, "\n[Round" . $i . "]\n");
                    if ($hands == 1) {
                        lmo_fputs_line($datei, 'HS=' . $handp[$i - 1] . "\n");
                    }
                    lmo_fputs_line($datei, 'D1=' . $datum1[$i - 1] . "\n");
                    lmo_fputs_line($datei, 'D2=' . $datum2[$i - 1] . "\n");
                    if ($lmtype != 0) {
                        lmo_fputs_line($datei, 'MO=' . $modus[$i - 1] . "\n");
                        if ($anzteams == 24) {
                            switch ($i) {
                                case 1:
                                case 2:
                                    $anzsp = 16;
                                    break;
                                case 3:
                                    $anzsp = 8;
                                    break;
                                case 4:
                                    $anzsp = 4;
                                    break;
                                case 5:
                                    $anzsp = 2;
                                    break;
                            }
                        }
                        $anzsp = $anzsp / 2;
                        if (($klfin == 1) && ($i == $anzst)) {
                            $anzsp = $anzsp + 1;
                        }
                    }
                    for ($j = 1; $j <= $anzsp; $j++) {
                        if (!isset($msieg[$i - 1][$j - 1])) {
                            $msieg[$i - 1][$j - 1] = 0;
                        }
                        lmo_fputs_line($datei, 'TA' . $j . '=' . $teama[$i - 1][$j - 1] . "\n");
                        lmo_fputs_line($datei, 'TB' . $j . '=' . $teamb[$i - 1][$j - 1] . "\n");
                        if ($lmtype == 0) {
                            if ($goala[$i - 1][$j - 1] == '_') {
                                lmo_fputs_line($datei, 'GA' . $j . "=-1\n");
                            } elseif ($msieg[$i - 1][$j - 1] == 1) {
                                lmo_fputs_line($datei, 'GA' . $j . "=-2\n");
                            } else {
                                lmo_fputs_line($datei, 'GA' . $j . '=' . $goala[$i - 1][$j - 1] . "\n");
                            }
                            if ($goalb[$i - 1][$j - 1] == '_') {
                                lmo_fputs_line($datei, 'GB' . $j . "=-1\n");
                            } elseif ($msieg[$i - 1][$j - 1] == 2) {
                                lmo_fputs_line($datei, 'GB' . $j . "=-2\n");
                            } else {
                                lmo_fputs_line($datei, 'GB' . $j . '=' . $goalb[$i - 1][$j - 1] . "\n");
                            }
                            if ($msieg[$i - 1][$j - 1] == 3) {
                                lmo_fputs_line($datei, 'ET' . $j . "=3\n");
                            }
                            if ($spez == 1) {
                                if ($mspez[$i - 1][$j - 1] == '_') {
                                    lmo_fputs_line($datei, 'SP' . $j . "=0\n");
                                } elseif ($mspez[$i - 1][$j - 1] == $text[0]) {
                                    lmo_fputs_line($datei, 'SP' . $j . "=2\n");
                                } elseif ($mspez[$i - 1][$j - 1] == $text[1]) {
                                    lmo_fputs_line($datei, 'SP' . $j . "=1\n");
                                }
                            }
                            lmo_fputs_line($datei, 'NT' . $j . '=' . $mnote[$i - 1][$j - 1] . "\n");
                            lmo_fputs_line($datei, 'BE' . $j . '=' . $mberi[$i - 1][$j - 1] . "\n");
                            lmo_fputs_line($datei, 'TI' . $j . '=' . $mtipp[$i - 1][$j - 1] . "\n");
                            lmo_fputs_line($datei, 'AT' . $j . '=' . $mterm[$i - 1][$j - 1] . "\n");
                        } else {
                            for ($n = 1; $n <= $modus[$i - 1]; $n++) {
                                if ($goala[$i - 1][$j - 1][$n - 1] == '_') {
                                    lmo_fputs_line($datei, 'GA' . $j . $n . "=-1\n");
                                } else {
                                    lmo_fputs_line($datei, 'GA' . $j . $n . '=' . $goala[$i - 1][$j - 1][$n - 1] . "\n");
                                }
                                if ($goalb[$i - 1][$j - 1][$n - 1] == '_') {
                                    lmo_fputs_line($datei, 'GB' . $j . $n . "=-1\n");
                                } else {
                                    lmo_fputs_line($datei, 'GB' . $j . $n . '=' . $goalb[$i - 1][$j - 1][$n - 1] . "\n");
                                }
                                if ($mspez[$i - 1][$j - 1][$n - 1] == '_') {
                                    lmo_fputs_line($datei, 'SP' . $j . $n . "=0\n");
                                } elseif ($mspez[$i - 1][$j - 1][$n - 1] == $text[0]) {
                                    lmo_fputs_line($datei, 'SP' . $j . $n . "=2\n");
                                } elseif ($mspez[$i - 1][$j - 1][$n - 1] == $text[1]) {
                                    lmo_fputs_line($datei, 'SP' . $j . $n . "=1\n");
                                }
                                lmo_fputs_line($datei, 'NT' . $j . $n . '=' . $mnote[$i - 1][$j - 1][$n - 1] . "\n");
                                lmo_fputs_line($datei, 'BE' . $j . $n . '=' . $mberi[$i - 1][$j - 1][$n - 1] . "\n");
                                lmo_fputs_line($datei, 'TI' . $j . $n . '=' . $mtipp[$i - 1][$j - 1][$n - 1] . "\n");
                                lmo_fputs_line($datei, 'AT' . $j . $n . '=' . $mterm[$i - 1][$j - 1][$n - 1] . "\n");
                            }
                        }
                    }
                }
                flock($datei, LOCK_UN);
                if (file_exists(PATH_TO_LMO . '/' . $diroutput . '/viewer_' . substr($file, 0, -4) . '_count.txt')) {
                    unlink(PATH_TO_LMO . '/' . $diroutput . '/viewer_' . substr($file, 0, -4) . '_count.txt');
                }
                fclose($datei);
                /* Vereinsplan-Addon */
                if (is_file(PATH_TO_ADDONDIR . '/vereinsplan/lmo-savefile.inc.php')) {
                    include(PATH_TO_ADDONDIR . '/vereinsplan/lmo-savefile.inc.php');
                }
                /* Vereinsplan-Addon */
            } else {
                echo getMessage($text[283], true);
            }
            clearstatcache();
        }
    }
}
