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

$auswertfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . 'auswert/' . substr($file, 0, -4) . '.aus';
// PHP8-Fix: ohne Auswertungsdatei gibt es noch keine Tipper (sonst: Undefined variable $anztipper in lmo-tippfieber.php)
$anztipper = 0;
$tippernick = [];
if (!file_exists($auswertfile)) {
    echo getMessage($text['tipp'][17], true);
} else {
    $datei = fopen($auswertfile, 'rb');
    $anztipper = 0;

    if ($datei != false) {
        $tippdaten = [];
        $sekt = '';
        while (!feof($datei)) {
            $zeile = fgets($datei, 1000);
            $zeile = trim($zeile);
            if ((substr($zeile, 0, 1) == '[') && (substr($zeile, -1) == ']')) {
                $sekt = trim(substr($zeile, 1, -1));
                $anztipper++;
            } elseif ((str_contains($zeile, '=')) && (substr($zeile, 0, 1) != ';')) {
                //elseif ((strpos($zeile,"=")!=false) && (substr($zeile,0,1)!=";")) {
                $schl = trim(substr($zeile, 0, strpos($zeile, '=')));
                $wert = trim(substr($zeile, strpos($zeile, '=') + 1));
                array_push($tippdaten, $sekt . '|' . $schl . '|' . $wert . '|EOL');
            }
        }
        fclose($datei);
    }

    $tippernick = array_pad([], $anztipper + 1, '');

    $tipppunkte = array_pad([], $anztipper + 1, '');
    $spielegetippt = array_pad([], $anztipper + 1, '');
    if ($tipp_showzus == 1) {
        $punkte1 = array_pad([], $anztipper + 1, '');
        $punkte2 = array_pad([], $anztipper + 1, '');
        $punkte3 = array_pad([], $anztipper + 1, '');
        $punkte6 = array_pad([], $anztipper + 1, '');
    }
    if ($kurvenmodus == 2 || $kurvenmodus == 3) {
        $platz = array_pad([], $anztipper + 1, '');
    }
    if ($kurvenmodus > 2) {
        $platz1 = array_pad([], $anztipper + 1, '');
        $tipppunktegesamt = array_pad([], $anztipper + 1, '');
        $spielegetipptgesamt = array_pad([], $anztipper + 1, '');
        if ($tipp_showzus == 1) {
            $punkte1gesamt = array_pad([], $anztipper + 1, '');
            $punkte2gesamt = array_pad([], $anztipper + 1, '');
            $punkte3gesamt = array_pad([], $anztipper + 1, '');
            $punkte6gesamt = array_pad([], $anztipper + 1, '');
        }
    }
    for ($i = 0; $i < $anztipper; $i++) {
        $tipppunkte[$i] = array_pad([''], $anzst + 1, '');
        $spielegetippt[$i] = array_pad([''], $anzst + 1, '');
        if ($tipp_showzus == 1) {
            $punkte1[$i] = array_pad([''], $anzst + 1, '');
            $punkte2[$i] = array_pad([''], $anzst + 1, '');
            $punkte3[$i] = array_pad([''], $anzst + 1, '');
            $punkte6[$i] = array_pad([''], $anzst + 1, '');
        }
        if ($kurvenmodus == 2 || $kurvenmodus == 3) {
            $platz[$i] = array_pad([''], $anzst + 1, '');
        }
        if ($kurvenmodus > 2) {
            $platz1[$i] = array_pad([''], $anzst + 1, '');
            $tipppunktegesamt[$i] = array_pad([''], $anzst + 1, '');
            $spielegetipptgesamt[$i] = array_pad([''], $anzst + 1, '');
            if ($tipp_showzus == 1) {
                $punkte1gesamt[$i] = array_pad([''], $anzst + 1, '');
                $punkte2gesamt[$i] = array_pad([''], $anzst + 1, '');
                $punkte3gesamt[$i] = array_pad([''], $anzst + 1, '');
                $punkte6gesamt[$i] = array_pad([''], $anzst + 1, '');
            }
        }
    }
    if ($kurvenmodus == 2 || $kurvenmodus == 3) {
        $taba = array_pad([], $anzst + 1, '');
    }
    if ($kurvenmodus > 2) {
        $tabb = array_pad([], $anzst + 1, '');
    }

    if ($kurvenmodus > 1) {
        for ($i = 0; $i < $anzst; $i++) {
            if ($kurvenmodus == 2 || $kurvenmodus == 3) {
                $taba[$i] = [''];
            }
            if ($kurvenmodus > 2) {
                $tabb[$i] = [''];
            }
        }
    }

    $t = 0;
    if ($endtab < 1) {
        $endtab = $anzst;
    }
    for ($i = 1; $i <= count($tippdaten); $i++) {
        $dum = explode('|', $tippdaten[$i - 1]);
        $op1 = $dum[0];
        // Nick
        $op3 = (int)substr($dum[1], 2) - 1;
        // Spieltagsnummer
        $op4 = substr($dum[1], 0, 2);
        // TP
        if ($tippernick[$t] != $op1) {
            if ($tippernick[$t] != '') {
                $t++;
            }
            $tippernick[$t] = $op1;
            if ($fieber_stat1 == -1 && isset($_SESSION['lmotippername']) && $_SESSION['lmotippername'] == $tippernick[$t]) {
                $fieber_stat1 = $t;
            }
        }
        if ($op4 == 'TP') {
            $tipppunkte[$t][$op3] = $dum[2];
            if ($kurvenmodus > 2) {
                $tipppunktegesamt[$t][$op3] = $dum[2];
            }
        } elseif ($op4 == 'SG') {
            $spielegetippt[$t][$op3] = $dum[2];
            if ($kurvenmodus > 2) {
                $spielegetipptgesamt[$t][$op3] = $dum[2];
            }
        } elseif ($tipp_showzus == 1) {
            if ($op4 == 'P1') {
                $punkte1[$t][$op3] = $dum[2];
                if ($kurvenmodus > 2) {
                    $punkte1gesamt[$t][$op3] = $dum[2];
                }
            } elseif ($op4 == 'P2') {
                $punkte2[$t][$op3] = $dum[2];
                if ($kurvenmodus > 2) {
                    $punkte2gesamt[$t][$op3] = $dum[2];
                }
            } elseif ($op4 == 'P3') {
                $punkte3[$t][$op3] = $dum[2];
                if ($kurvenmodus > 2) {
                    $punkte3gesamt[$t][$op3] = $dum[2];
                }
            } elseif ($op4 == 'P6') {
                $punkte6[$t][$op3] = $dum[2];
                if ($kurvenmodus > 2) {
                    $punkte6gesamt[$t][$op3] = $dum[2];
                }
            }
        }
    }

    // Gewertete Spieltage (mindestens ein Tipper hat dort ein gewertetes Spiel getippt) und erster gewerteter Spieltag je Tipper:
    // Ab dort läuft die Kurve auch an Spieltagen ohne Tipp oder ohne Punkte durch (0 Punkte, Platzierung weiter hinten)
    $tag_gewertet = array_fill(0, max(1, (int)$anzst), false);
    $tipper_start = array_fill(0, $anztipper + 1, PHP_INT_MAX);
    for ($a = 0; $a < $anztipper; $a++) {
        for ($j = 0; $j < $anzst; $j++) {
            if ((int)$spielegetippt[$a][$j] > 0) {
                $tag_gewertet[$j] = true;
                if ($j < $tipper_start[$a]) {
                    $tipper_start[$a] = $j;
                }
            }
        }
    }

    if ($kurvenmodus > 1 && $tipp_showstsiege == 1 && ($tipp_krit1 == 6 || $tipp_krit2 == 6 || $tipp_krit3 == 6)) {
        // Spieltagssieger ermitteln
        $stsiege = array_pad([], $anztipper + 1, '');
        if ($kurvenmodus > 2) {
            $stsiegegesamt = array_pad([], $anztipper + 1, '');
        }
        for ($a = 0; $a < $anztipper; $a++) {
            $stsiege[$a] = array_pad([0], $anzst + 1, 0);
            if ($kurvenmodus > 2) {
                $stsiegegesamt[$a] = array_pad([0], $anzst + 1, 0);
            }
        }
        $tab = array_pad([], $endtab, '');
        for ($i = 0; $i < $anzst; $i++) {
            $tab[$i] = [''];
            for ($a = 0; $a < $anztipper; $a++) {
                $tt = 50000000 + (int)$tipppunkte[$a][$i];
                for ($k = 1; $k <= 3; $k++) {
                    if ($k == 1) {
                        $tipp_krit = $tipp_krit1;
                    } elseif ($k == 2) {
                        $tipp_krit = $tipp_krit2;
                    } elseif ($k == 3) {
                        $tipp_krit = $tipp_krit3;
                    }
                    if ($tipp_krit == -1) {
                        $tt .= 50000000;
                    } elseif ($tipp_krit == 0) {
                        $tt .= (50000000 - (int)$spielegetippt[$a][$i]);
                    } elseif ($tipp_krit == 1) {
                        $tt .= (50000000 + (int)$spielegetippt[$a][$i]);
                    } elseif ($tipp_showzus == 1) {
                        if ($tipp_krit == 2) {
                            $tt .= (50000000 + (int)$punkte1[$a][$i]);
                        } elseif ($tipp_krit == 3) {
                            $tt .= (50000000 + (int)$punkte2[$a][$i]);
                        } elseif ($tipp_krit == 4) {
                            $tt .= (50000000 + (int)$punkte3[$a][$i]);
                        } elseif ($tipp_krit == 5) {
                            $tt .= (50000000 + (int)$punkte6[$a][$i]);
                        }
                    }
                }
                $tt .= (50000000 + $a);
                array_push($tab[$i], $tt);
            }
            array_shift($tab[$i]);
            rsort($tab[$i], SORT_STRING);
            if ($anztipper > 0) {
                $laeng = strlen($tab[$i][0]);
            }
            for ($a = 0; $a < $anztipper; $a++) {
                $x = intval(substr($tab[$i][$a], -7));
                if ($tipppunkte[$x][$i] <= 0) {
                    break;
                }
                $stsiege[$x][$i]++;
                $poswechs = 1;
                for ($k = 0; $k <= $laeng - 24; $k += 8) {
                    if (intval(substr($tab[$i][$a], $k + 1, 7)) != intval(substr($tab[$i][$a + 1], $k + 1, 7))) {
                        break;
                    }
                    if ($k == $laeng - 24) {
                        $poswechs = 0;
                    }
                }
                if ($poswechs == 1) {
                    break;
                }
            }
        }
    }

    if ($kurvenmodus > 1 && $anztipper > 0) {
        for ($jyz = 0; $jyz < $anzst; $jyz++) {
            for ($a = 0; $a < $anztipper; $a++) {
                if ($kurvenmodus < 4) {
                    $tt = (int)50000000 + (int)$tipppunkte[$a][$jyz];
                    for ($k = 1; $k <= 3; $k++) {
                        if ($k == 1) {
                            $tipp_krit = $tipp_krit1;
                        } elseif ($k == 2) {
                            $tipp_krit = $tipp_krit2;
                        } elseif ($k == 3) {
                            $tipp_krit = $tipp_krit3;
                        }
                        if ($tipp_krit == -1) {
                            $tt .= 50000000;
                        } elseif ($tipp_krit == 0) {
                            $tt .= (50000000 - (int)$spielegetippt[$a][$jyz]);
                        } elseif ($tipp_krit == 1) {
                            $tt .= (50000000 + (int)$spielegetippt[$a][$jyz]);
                        } elseif ($tipp_krit == 6) {
                            if ($tipp_showstsiege == 1) {
                                $tt .= (50000000 + (int)$stsiege[$a][$jyz]);
                            }
                        } elseif ($tipp_showzus == 1) {
                            if ($tipp_krit == 2) {
                                $tt .= (50000000 + (int)$punkte1[$a][$jyz]);
                            } elseif ($tipp_krit == 3) {
                                $tt .= (50000000 + (int)$punkte2[$a][$jyz]);
                            } elseif ($tipp_krit == 4) {
                                $tt .= (50000000 + (int)$punkte3[$a][$jyz]);
                            } elseif ($tipp_krit == 5) {
                                $tt .= (50000000 + (int)$punkte6[$a][$jyz]);
                            }
                        }
                    }
                    $tt .= (50000000 + $a);
                    array_push($taba[$jyz], $tt);
                }
                if ($kurvenmodus > 2) {
                    if ($jyz > 0) {
                        $tipppunktegesamt[$a][$jyz] = (int)$tipppunktegesamt[$a][$jyz] + (int)$tipppunktegesamt[$a][$jyz - 1];
                        if ($tipp_showzus == 1) {
                            $punkte1gesamt[$a][$jyz] = (int)$punkte1gesamt[$a][$jyz] + (int)$punkte1gesamt[$a][$jyz - 1];
                            $punkte2gesamt[$a][$jyz] = (int)$punkte2gesamt[$a][$jyz] + (int)$punkte2gesamt[$a][$jyz - 1];
                            $punkte3gesamt[$a][$jyz] = (int)$punkte3gesamt[$a][$jyz] + (int)$punkte3gesamt[$a][$jyz - 1];
                            $punkte6gesamt[$a][$jyz] = (int)$punkte6gesamt[$a][$jyz] + (int)$punkte6gesamt[$a][$jyz - 1];
                        }
                        if ($kurvenmodus > 1 && $tipp_showstsiege == 1 && ($tipp_krit1 == 6 || $tipp_krit2 == 6 || $tipp_krit3 == 6)) {
                            $stsiegegesamt[$a][$jyz] = (int)$stsiegegesamt[$a][$jyz] + (int)$stsiegegesamt[$a][$jyz - 1];
                        }
                        $spielegetipptgesamt[$a][$jyz] = (int)$spielegetipptgesamt[$a][$jyz] + (int)$spielegetipptgesamt[$a][$jyz - 1];
                    }
                    $tt = 50000000 + (int)$tipppunktegesamt[$a][$jyz];
                    for ($k = 1; $k <= 3; $k++) {
                        if ($k == 1) {
                            $tipp_krit = $tipp_krit1;
                        } elseif ($k == 2) {
                            $tipp_krit = $tipp_krit2;
                        } elseif ($k == 3) {
                            $tipp_krit = $tipp_krit3;
                        }
                        if ($tipp_krit == -1) {
                            $tt .= 50000000;
                        } elseif ($tipp_krit == 0) {
                            $tt .= (50000000 - (int)$spielegetipptgesamt[$a][$jyz]);
                        } elseif ($tipp_krit == 1) {
                            $tt .= (50000000 + (int)$spielegetipptgesamt[$a][$jyz]);
                        } elseif ($tipp_krit == 6) {
                            if ($tipp_showstsiege == 1) {
                                $tt .= (50000000 + (int)$stsiegegesamt[$a][$jyz]);
                            }
                        } elseif ($tipp_showzus == 1) {
                            if ($tipp_krit == 2) {
                                $tt .= (50000000 + (int)$punkte1gesamt[$a][$jyz]);
                            } elseif ($tipp_krit == 3) {
                                $tt .= (50000000 + (int)$punkte2gesamt[$a][$jyz]);
                            } elseif ($tipp_krit == 4) {
                                $tt .= (50000000 + (int)$punkte3gesamt[$a][$jyz]);
                            } elseif ($tipp_krit == 5) {
                                $tt .= (50000000 + (int)$punkte6gesamt[$a][$jyz]);
                            }
                        }
                    }
                    $tt .= (50000000 + $a);
                    array_push($tabb[$jyz], $tt);
                }
            }
            if ($kurvenmodus < 4) {
                array_shift($taba[$jyz]);
                rsort($taba[$jyz], SORT_STRING);
                $laeng1 = strlen($taba[$jyz][0]);
            }

            if ($kurvenmodus > 2) {
                array_shift($tabb[$jyz]);
                rsort($tabb[$jyz], SORT_STRING);
                $laeng2 = strlen($tabb[$jyz][0]);
            }

            for ($x = 0; $x < $anztipper; $x++) {
                if ($kurvenmodus < 4) {
                    $x3 = intval(substr($taba[$jyz][$x], -7));
                    $y = $x;
                    if (!empty($tag_gewertet[$jyz]) && $jyz >= $tipper_start[$x3]) {
                        for (;
                            $y > 0;
                            $y--) {
                            $poswechs = 1;
                            for ($k = 0; $k <= $laeng1 - 24; $k += 8) {
                                if (intval(substr($taba[$jyz][$y], $k + 1, 7)) != intval(substr($taba[$jyz][$y - 1], $k + 1, 7))) {
                                    break;
                                }
                                if ($k == $laeng1 - 24) {
                                    $poswechs = 0;
                                }
                            }
                            if ($poswechs == 1) {
                                break;
                            }
                        }
                        $platz[$x3][$jyz] = $y + 1;
                    }
                }

                if ($kurvenmodus > 2) {
                    $x3 = intval(substr($tabb[$jyz][$x], -7));
                    $y = $x;
                    if (!empty($tag_gewertet[$jyz]) && $jyz >= $tipper_start[$x3]) {
                        for (;
                            $y > 0;
                            $y--) {
                            $poswechs = 1;
                            for ($k = 0; $k <= $laeng2 - 24; $k += 8) {
                                if (intval(substr($tabb[$jyz][$y], $k + 1, 7)) != intval(substr($tabb[$jyz][$y - 1], $k + 1, 7))) {
                                    break;
                                }
                                if ($k == $laeng2 - 24) {
                                    $poswechs = 0;
                                }
                            }
                            if ($poswechs == 1) {
                                break;
                            }
                        }
                        $platz1[$x3][$jyz] = $y + 1;
                    }
                }
            }
        }
    }
}
