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
  */

require_once(PATH_TO_LMO . '/lmo-admintest.php');
require_once(PATH_TO_LMO . '/includes/lmo-teamtable.class.php');
if (!isset($teamfile)) {
    $teamfile = [];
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
                fputs($datei, "[Options]\n");
                fputs($datei, 'Title=' . $text[54] . "\n");
                fputs($datei, 'Name=' . $titel . "\n");
                fputs($datei, 'Type=' . $lmtype . "\n");
                fputs($datei, 'Teams=' . $anzteams . "\n");
                fputs($datei, 'goalfaktor=' . $goalfaktor . "\n");
                fputs($datei, 'pointsfaktor=' . $pointsfaktor . "\n");
                fputs($datei, 'enableGameSort=' . $enablegamesort . "\n");
                if ($lmtype == 0) {
                    fputs($datei, 'Rounds=' . $anzst . "\n");
                    fputs($datei, 'Matches=' . $anzsp . "\n");
                }
                if ($st > 0) {
                    fputs($datei, 'Actual=' . $st . "\n");
                } else {
                    fputs($datei, 'Actual=' . $stx . "\n");
                }
                if ($lmtype == 0) {
                    fputs($datei, 'Kegel=' . $kegel . "\n");
                    fputs($datei, 'HandS=' . $hands . "\n");
                    fputs($datei, 'PointsForWin=' . $pns . "\n");
                    fputs($datei, 'PointsForDraw=' . $pnu . "\n");
                    fputs($datei, 'PointsForLost=' . $pnn . "\n");
                    fputs($datei, 'Spez=' . $spez . "\n");
                    fputs($datei, 'HideDraw=' . $hidr . "\n");
                    fputs($datei, 'OnRun=' . $onrun . "\n");
                    if ($spez == 1) {
                        fputs($datei, 'XtraS=' . $pxs . "\n");
                        fputs($datei, 'XtraU=' . $pxu . "\n");
                        fputs($datei, 'XtraV=' . $pxn . "\n");
                        fputs($datei, 'SpezS=' . $pps . "\n");
                        fputs($datei, 'SpezU=' . $ppu . "\n");
                        fputs($datei, 'SpezV=' . $ppn . "\n");
                    }
                    fputs($datei, 'MinusPoints=' . $minus . "\n");
                    fputs($datei, 'Direct=' . $direkt . "\n");
                    fputs($datei, 'Champ=' . $champ . "\n");
                    fputs($datei, 'CL=' . $anzcl . "\n");
                    fputs($datei, 'CK=' . $anzck . "\n");
                    fputs($datei, 'UC=' . $anzuc . "\n");
                    fputs($datei, 'EC=' . (int)($anzec ?? 0) . "\n");
                    fputs($datei, 'AR=' . $anzar . "\n");
                    fputs($datei, 'AB=' . $anzab . "\n");
                    if (!empty($tablegend)) {
                        fputs($datei, 'TabLegend=1' . "\n");
                    }
                    foreach (['Ch', 'CL', 'CK', 'UC', 'EC', 'AR', 'AB'] as $lmo_mk) {
                        $lmo_mn = trim(str_replace(["\r", "\n"], ' ', (string)($markname[$lmo_mk] ?? '')));
                        if ($lmo_mn !== '') {
                            fputs($datei, 'name' . $lmo_mk . '=' . $lmo_mn . "\n");
                        }
                    }
                    if (isset($namepkt)) {
                        fputs($datei, 'namePkt=' . $namepkt . "\n");
                    }
                    if (isset($nametor)) {
                        fputs($datei, 'nameTor=' . $nametor . "\n");
                    }
                    fputs($datei, 'tableHinRueck=' . $einhinrueck . "\n");
                    fputs($datei, 'tableHeimAusw=' . $einheimausw . "\n");
                } else {
                    fputs($datei, 'KlFin=' . $klfin . "\n");
                    fputs($datei, 'playdown=' . $playdown . "\n");
                    fputs($datei, 'playoffmode=' . $playoffmode . "\n");
                }
                fputs($datei, 'DatC=' . $datc . "\n");
                fputs($datei, 'DatS=' . $dats . "\n");
                fputs($datei, 'DatM=' . $datm . "\n");
                fputs($datei, 'DatF=' . $datf . "\n");
                fputs($datei, 'urlT=' . $urlt . "\n");
                fputs($datei, 'urlB=' . $urlb . "\n");
                fputs($datei, 'icsT=' . (isset($icst) ? $icst : 0) . "\n");
                fputs($datei, 'stats=' . (isset($stats) ? $stats : 0) . "\n");
                fputs($datei, 'Plan=' . $plan . "\n");
                fputs($datei, 'Ergebnis=' . $ergebnis . "\n");
                fputs($datei, 'mittore=' . $mittore . "\n");
                fputs($datei, 'favTeam=' . $favteam . "\n");
                fputs($datei, 'selTeam=' . $selteam . "\n");
                fputs($datei, 'ticker=' . $nticker . "\n");

                if ($lmtype == 0) {
                    fputs($datei, 'Graph=' . $kurve . "\n");
                    fputs($datei, 'Kreuz=' . $kreuz . "\n");
                    fputs($datei, 'Tabelle=' . $tabelle . "\n");
                    fputs($datei, 'Ligastats=' . $ligastats . "\n");
                    fputs($datei, 'kurve1=' . $stat1 . "\n");
                    fputs($datei, 'kurve2=' . $stat2 . "\n");
                }
                //if ($nticker==1) {
                fputs($datei, "\n[News]\n");
                if (isset($nlines)) {
                    fputs($datei, 'NC=' . count($nlines) . "\n");
                    for ($i = 0; $i < count($nlines); $i++) {
                        fputs($datei, 'N' . $i . '=' . $nlines[$i] . "\n");
                    }
                }
                //}
                fputs($datei, "\n[Teams]\n");
                for ($i = 1; $i <= $anzteams; $i++) {
                    fputs($datei, $i . '=' . lmo_teamname_for_file($teams, $teamfile, 'teams', $i) . "\n");
                }
                fputs($datei, "\n[Teamm]\n");
                for ($i = 1; $i <= $anzteams; $i++) {
                    fputs($datei, $i . '=' . lmo_teamname_for_file($teamm, $teamfile, 'teamm', $i) . "\n");
                }
                fputs($datei, "\n[Teamk]\n");
                for ($i = 1; $i <= $anzteams; $i++) {
                    fputs($datei, $i . '=' . lmo_teamname_for_file($teamk, $teamfile, 'teamk', $i) . "\n");
                }
                for ($i = 1; $i <= $anzteams; $i++) {
                    fputs($datei, "\n[Team" . $i . "]\n");
                    if ($lmtype == 0) {
                        fputs($datei, 'SP=' . $strafp[$i] . "\n");
                        if ($minus == 2) {
                            fputs($datei, 'SM=' . $strafm[$i] . "\n");
                        }
                        fputs($datei, 'TOR1=' . $torkorrektur1[$i] . "\n"); // Hack-Straftore
                        fputs($datei, 'TOR2=' . $torkorrektur2[$i] . "\n"); // Hack-Straftore
                        fputs($datei, 'STDA=' . $strafdat[$i] . "\n");      // Hack-Straftore
                    }
                    fputs($datei, 'URL=' . $teamu[$i] . "\n");
                    fputs($datei, 'NOT=' . $teamn[$i] . "\n");
                    $teamidfile = lmo_teamid_for_file($teams, $teamfile, $i);
                    if ($teamidfile !== '') {
                        fputs($datei, 'ID=' . $teamidfile . "\n");
                    }
                }
                if ($lmtype != 0) {
                    $anzsp = $anzteams;
                }
                for ($i = 1; $i <= $anzst; $i++) {
                    fputs($datei, "\n[Round" . $i . "]\n");
                    if ($hands == 1) {
                        fputs($datei, 'HS=' . $handp[$i - 1] . "\n");
                    }
                    fputs($datei, 'D1=' . $datum1[$i - 1] . "\n");
                    fputs($datei, 'D2=' . $datum2[$i - 1] . "\n");
                    if ($lmtype != 0) {
                        fputs($datei, 'MO=' . $modus[$i - 1] . "\n");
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
                        fputs($datei, 'TA' . $j . '=' . $teama[$i - 1][$j - 1] . "\n");
                        fputs($datei, 'TB' . $j . '=' . $teamb[$i - 1][$j - 1] . "\n");
                        if ($lmtype == 0) {
                            if ($goala[$i - 1][$j - 1] == '_') {
                                fputs($datei, 'GA' . $j . "=-1\n");
                            } elseif ($msieg[$i - 1][$j - 1] == 1) {
                                fputs($datei, 'GA' . $j . "=-2\n");
                            } else {
                                fputs($datei, 'GA' . $j . '=' . $goala[$i - 1][$j - 1] . "\n");
                            }
                            if ($goalb[$i - 1][$j - 1] == '_') {
                                fputs($datei, 'GB' . $j . "=-1\n");
                            } elseif ($msieg[$i - 1][$j - 1] == 2) {
                                fputs($datei, 'GB' . $j . "=-2\n");
                            } else {
                                fputs($datei, 'GB' . $j . '=' . $goalb[$i - 1][$j - 1] . "\n");
                            }
                            if ($msieg[$i - 1][$j - 1] == 3) {
                                fputs($datei, 'ET' . $j . "=3\n");
                            }
                            if ($spez == 1) {
                                if ($mspez[$i - 1][$j - 1] == '_') {
                                    fputs($datei, 'SP' . $j . "=0\n");
                                } elseif ($mspez[$i - 1][$j - 1] == $text[0]) {
                                    fputs($datei, 'SP' . $j . "=2\n");
                                } elseif ($mspez[$i - 1][$j - 1] == $text[1]) {
                                    fputs($datei, 'SP' . $j . "=1\n");
                                }
                            }
                            fputs($datei, 'NT' . $j . '=' . $mnote[$i - 1][$j - 1] . "\n");
                            fputs($datei, 'BE' . $j . '=' . $mberi[$i - 1][$j - 1] . "\n");
                            fputs($datei, 'TI' . $j . '=' . $mtipp[$i - 1][$j - 1] . "\n");
                            fputs($datei, 'AT' . $j . '=' . $mterm[$i - 1][$j - 1] . "\n");
                        } else {
                            for ($n = 1; $n <= $modus[$i - 1]; $n++) {
                                if ($goala[$i - 1][$j - 1][$n - 1] == '_') {
                                    fputs($datei, 'GA' . $j . $n . "=-1\n");
                                } else {
                                    fputs($datei, 'GA' . $j . $n . '=' . $goala[$i - 1][$j - 1][$n - 1] . "\n");
                                }
                                if ($goalb[$i - 1][$j - 1][$n - 1] == '_') {
                                    fputs($datei, 'GB' . $j . $n . "=-1\n");
                                } else {
                                    fputs($datei, 'GB' . $j . $n . '=' . $goalb[$i - 1][$j - 1][$n - 1] . "\n");
                                }
                                if ($mspez[$i - 1][$j - 1][$n - 1] == '_') {
                                    fputs($datei, 'SP' . $j . $n . "=0\n");
                                } elseif ($mspez[$i - 1][$j - 1][$n - 1] == $text[0]) {
                                    fputs($datei, 'SP' . $j . $n . "=2\n");
                                } elseif ($mspez[$i - 1][$j - 1][$n - 1] == $text[1]) {
                                    fputs($datei, 'SP' . $j . $n . "=1\n");
                                }
                                fputs($datei, 'NT' . $j . $n . '=' . $mnote[$i - 1][$j - 1][$n - 1] . "\n");
                                fputs($datei, 'BE' . $j . $n . '=' . $mberi[$i - 1][$j - 1][$n - 1] . "\n");
                                fputs($datei, 'TI' . $j . $n . '=' . $mtipp[$i - 1][$j - 1][$n - 1] . "\n");
                                fputs($datei, 'AT' . $j . $n . '=' . $mterm[$i - 1][$j - 1][$n - 1] . "\n");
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
