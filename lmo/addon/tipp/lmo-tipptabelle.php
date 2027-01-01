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

// Without loaded league data (league file not found, empty or being written, so $anzteams is missing) there is no table to show.
// Leave the whole file, the blocks further down use the same variables.
// Ist die Tipp-Tabelle abgeschaltet (tipptabelle1=0) oder ist es ein Turnier (lmtype != 0, dort gibt es keine Tabelle),
// wird auch bei direktem Aufruf nichts angezeigt
if ($file == '' || !isset($anzteams) || $tipp_tipptabelle1 != 1 || (isset($lmtype) && $lmtype != 0)) {
    return;
}

if ($file != '' && $tipp_tipptabelle1 == 1) {
    $endtab = $st;
    if ($endtab == 0) {
        $endtab = $anzst;
        $tabdat = '';
    } else {
        $tabdat = $endtab . '. ' . $text[2];
    }
    // Tabellenart aus der URL: nur 0 bis 4 erlaubt, sonst 0 (z.B. ?tabtype=1%22%3E...)
    if (!isset($tabtype) || !is_scalar($tabtype) || !in_array((string)$tabtype, ['0', '1', '2', '3', '4'], true)) {
        $tabtype = 0;
    }
    $tabtype = (int)$tabtype;
    // Tippername aus der URL: nur Text, keine Pfad- und Steuerzeichen (er wird in den Dateinamen der Tippdatei eingesetzt)
    if (isset($nick) && (!is_string($nick) || strpos($nick, '..') !== false || preg_match('/[\x00-\x1f\/\\\\:*?"<>|]/', $nick))) {
        unset($nick);  // z.B. ?nick[]=1 oder ?nick=../../x
    }
    if (!isset($nick)) {
        $nick = $_SESSION['lmotippername'];
    }
    if ($tipp_einsichterst == 1) {
        require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tippaenderbar.php');
    }
    if ($file != '') {
        if ($nick != '') {
            $m = 0;
            $tippfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . substr($file, 0, -4) . '_' . $nick . '.tip';
            require(PATH_TO_ADDONDIR . '/tipp/lmo-tippopenfileall.php');
            $anztipper = 1;
            if (($endtab > 1) && ($tabtype == 0) && ($tabdat != '')) {
                $endtab--;
                require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalctable.php');
                $endtab++;
                $platz1 = [''];
                $platz1 = array_pad([], $anzteams + 1, '');
                for ($x = 0; $x < $anzteams; $x++) {
                    $x3 = intval(substr($tab0[$x], 42));
                    $platz1[$x3] = $x + 1;
                }
            }
            require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalctable.php');
        } elseif ($tipp_tipptabelle == 1) {
            // alle Tipper
            $tabdat = '';
            $verz = opendir(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp);
            $dummy = [];
            $liga = substr($file, 0, -4);
            while ($files = readdir($verz)) {
                if (strtolower(substr($files, 0, strrpos($files, '_'))) == strtolower($liga) && strtolower(substr($files, -4)) == '.tip') {
                    array_push($dummy, $files);
                }
            }
            closedir($verz);
            $anztipper = count($dummy);
            for ($m = 0; $m < $anztipper; $m++) {
                $nick = substr(substr($dummy[$m], strrpos($dummy[$m], '_') + 1), 0, -4);
                //echo $nick;
                $tippfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . $liga . '_' . $nick . '.tip';
                require(PATH_TO_ADDONDIR . '/tipp/lmo-tippopenfileall.php');
                require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalctable.php');
            }
            $nick = '';
            //Keine Tipper
            if ($m == 0) {
                echo getMessage($text['tipp'][17], true);
            }
        }
    }
    // PHP8-Fix:
    // $tab0 (und die davon abgeleiteten Team-Statistik-Arrays wie $spiele, $siege, $punkte usw.) wird nur gesetzt, wenn oben entweder ein
    // konkreter Tipper ($nick != '') oder "alle Tipper" ($tipp_tipptabelle == 1) ausgewertet wurde. Ist beides nicht der Fall
    // (z.B. kein eingeloggter Tipper und die Option "alle Tipper anzeigen" ist aus), gibt es schlicht keine Tabelle zum Anzeigen.
    // Bisher lief der Code trotzdem weiter und griff auf das nicht existierende $tab0 zu, was zu einer Kaskade von
    // "Undefined variable/array key"-Warnungen und einer sinnlosen Nullen-Tabelle führte. Jetzt wird die Tabelle in diesem Fall einfach ausgelassen.
    if (isset($tab0)) {
        $platz0 = [''];
        $platz0 = array_pad([], $anzteams + 1, '');
        for ($x = 0; $x < $anzteams; $x++) {
            $x3 = intval(substr($tab0[$x], 42));
            $platz0[$x3] = $x + 1;
        }
        if ($tabdat == '') {
            $addt1 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=tabelle&amp;file=' . $file . '&amp;nick=' . rawurlencode($nick) . '&amp;tabtype=';
        } else {
            $addt1 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=tabelle&amp;file=' . $file . '&amp;endtab=' . $endtab . '&amp;nick=' . rawurlencode($nick) . '&amp;tabtype=';
        }
        $addr = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=tabelle&amp;file=' . $file . '&amp;tabtype=' . $tabtype . '&amp;nick=' . rawurlencode($nick) . '&amp;st=';
        $addt = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=tabelle&amp;file=' . $file . '&amp;endtab=&amp;nick=';
        if ($minus == 2) {
            $dummy = ' colspan="3" align="center"';
        } else {
            $dummy = ' align="right"';
        } ?>
<table class="lmoInner" cellspacing='0' cellpadding='0' border='0'>
<?php
        if ($nick != '') { ?>
  <caption><?php if ($_SESSION['lmotipperok'] == 5) {
      echo $_SESSION['lmotippername'];
      if ($_SESSION['lmotipperverein'] != '') {
          echo ' - ' . $_SESSION['lmotipperverein'];
      }
  } else {
      echo $text['tipp'][158];
  } ?></caption>
<?php
            $hoy1 = 1;
            //  if ($tabtype == 3) {$hoy1 = ($anzst / 2 + 1);}
            if ($tabtype != 3 && $tabtype != 4) { ?>
  <tr>
    <td align="center"><?php include(PATH_TO_LMO . '/lmo-spieltagsmenu.php'); ?></td>
  </tr>
<?php
            }
        } /* ende if ($nick != '') */
        ?>
  <tr>
    <th class="nobr" align="center"><?php if ($nick == $_SESSION['lmotippername'] && $nick != '') {
        echo $text['tipp'][173];
    } elseif ($nick != '') {
        echo $text['tipp'][181] . ' ' . htmlspecialchars($nick, ENT_QUOTES, 'UTF-8');
    } else {
        echo $text['tipp'][184];
    } ?></th>
  </tr>
  <tr>
    <td align="center">
      <table class="lmoInner" cellspacing='0' cellpadding='0' border='0'><?php
        if ($nick != '') { ?>
            <caption><?php
            if ($tabtype != '0') { ?><a href="<?php echo $addt1 . '0'?>" title="<?php echo $text[27]; ?>"><?php echo $text[16]; ?></a><?php } else {
                echo $text[16];
            } ?>&nbsp;<?php
            if ($tabtype != '1') { ?><a href="<?php echo $addt1 . '1'?>" title="<?php echo $text[28]; ?>"><?php echo $text[41]; ?></a><?php } else {
                echo $text[41];
            } ?>&nbsp;<?php
            if ($tabtype != '2') { ?><a href="<?php echo $addt1 . '2'?>" title="<?php echo $text[29]; ?>"><?php echo $text[42]; ?></a><?php } else {
                echo $text[42];
            } ?>&nbsp;<?php
            if ($einhinrueck == 1) {
                if ($tabtype != '4') { ?><a href="<?php echo $addt1 . '4'?>" title="<?php echo $text[4003]; ?>"><?php echo $text[4003]; ?></a><?php } else {
                    echo $text[4003];
                } ?>&nbsp;<?php
                if ($tabtype != '3') { ?><a href="<?php echo $addt1 . '3'?>" title="<?php echo $text[4002]; ?>"><?php echo $text[4002]; ?></a><?php } else {
                    echo $text[4002];
                }
            } ?></caption>
    <?php
        } /* ende if ($nick != '')*/
        ?>
        <tr>
          <th align="left" colspan="6"> <?php echo $tabdat; ?>&nbsp;</th>
          <th>&nbsp;</th>
          <th class="nobr" align="right"> <?php echo $text[33]; ?>&nbsp;</th>
          <th class="nobr" align="right"> <?php echo $text[34]; ?>&nbsp;</th><?php
                if ($hidr != 1) { ?>
          <th class="nobr" align="right"> <?php echo $text[35]; ?>&nbsp;</th><?php
                } ?>
          <th class="nobr" align="right"> <?php echo $text[36]; ?>&nbsp;</th><?php
                if ($tabpkt == 0) { ?>
          <th>&nbsp;</th>
          <th class="nobr" <?php echo $dummy; ?>> <?php echo $text[37]; ?>&nbsp;</th><?php
                }
        if ($tipp_tippmodus == 1) { ?>
          <th>&nbsp;</th>
          <th class="nobr" colspan='3' align="center"> <?php echo $text[38]; ?> </th>
          <th class="nobr" align="right"> <?php echo $text[39]; ?> </th><?php
        }
        if ($tabpkt == 1) { ?>
          <th>&nbsp;</th>
          <th class="nobr" <?php echo $dummy; ?>><?php echo $text[37]; ?> </th><?php
        } ?>
          <th class="nobr" align="right"><?php echo $text[37] . '/' . $text[33]; ?></th>
        </tr><?php
        $j = 1;
        for ($x = 1; $x <= $anzteams; $x++) {
            $i = intval(substr($tab0[$x - 1], 42));
            if ($i == $favteam) {
                $dummy = '<strong>';
                $dumm2 = '</strong>';
            } else {
                $dummy = '';
                $dumm2 = '';
            }
            $lmo_tabelle_class = 'nobr';
            if ($tabtype == 0) {
                if (($x == 1) && ($champ != 0)) {
                    $lmo_tabelle_class = 'lmoTabelleMeister nobr';
                    $j = 2;
                }
                if (($x >= $j) && ($x < $j + $anzcl) && ($anzcl > 0)) {
                    $lmo_tabelle_class = 'lmoTabelleCleague nobr';
                }
                if (($x >= $j + $anzcl) && ($x < $j + $anzcl + $anzck) && ($anzck > 0)) {
                    $lmo_tabelle_class = 'lmoTabelleCleaguequali nobr';
                }
                if (($x >= $j + $anzcl + $anzck) && ($x < $j + $anzcl + $anzck + $anzuc) && ($anzuc > 0)) {
                    $lmo_tabelle_class = 'lmoTabelleUefa nobr';
                }
                if (isset($anzec) && ($x >= $j + $anzcl + $anzck + $anzuc) && ($x < $j + $anzcl + $anzck + $anzuc + $anzec) && ($anzec > 0)) {
                    $lmo_tabelle_class = 'lmoTabelleConference nobr';
                }
                if (($x <= $anzteams) && ($x > $anzteams - $anzab) && ($anzab > 0)) {
                    $lmo_tabelle_class = 'lmoTabelleAbsteiger nobr';
                }
                if (($x <= $anzteams - $anzab) && ($x > $anzteams - $anzab - $anzar) && ($anzar > 0)) {
                    $lmo_tabelle_class = 'lmoTabelleRelegation nobr';
                }
            } ?>
        <tr>
          <td class="<?php echo $lmo_tabelle_class; ?> nobr" align="right"> <?php echo $dummy . $x . $dumm2; ?> </td>
<?php
            $y = 0;
            if (($endtab > 1) && ($tabtype == 0) && ($tabdat != '')) {
                if ($platz0[$i] < $platz1[$i]) {
                    $y = 1;
                } elseif ($platz0[$i] > $platz1[$i]) {
                    $y = 2;
                }
            }
            if ($tabdat != '') {
                echo           '<td class="' . $lmo_tabelle_class . '"';
                if ($tabtype == 0) {
                    echo '><img src="' . URL_TO_IMGDIR . '/lmo-tab' . $y . '.svg" width="9" height="9" border="0" alt="">';
                } else {
                    echo ' width="2">&nbsp;';
                }
                echo '</td>';
            } else {
                echo '          <td class="' . $lmo_tabelle_class . '">&nbsp;</td>';
            } ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="center"><?php echo HTML_icon($teams[$i], 'teams', 'small', ' alt=""'); ?>&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?> nobr" align="left"> <?php
            echo $dummy . $teams[$i] . $dumm2;
            if (($teamu[$i] != '') && ($urlt == 1)) {
                echo ' <a href="' . htmlspecialchars(lmo_team_url($teamu[$i])) . '" target="_blank" title="' . $text[46] . '"><img border="0" width="11" src="' . URL_TO_IMGDIR . '/url.svg" alt="' . $text[564] . '" title="' . $text[46] . '"></a> ';
            } ?></td>
          <td class="<?php echo $lmo_tabelle_class; ?>">&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="center"><?php
            if ($teamn[$i] != '' || $strafp[$i] != 0 || $strafm[$i] != 0 || $torkorrektur1[$i] != 0 || $torkorrektur2[$i] != 0) {
                /** Notizen anzeigen
                *
                * Achtung: Da beim Speichern Strafpunkte/-tore positiv sind und Bonuspunkte negativ (altes System des LMO)
                * muss mit -1 multipliziert werden, um die Punkte/Tore richtig anzuzeigen
                */

                $lmo_tabellennotiz = ' <strong>' . HTML_icon($teams[$i], 'teams', 'small', ' alt=""') . $teams[$i] . '</strong>';
                //Straf-/Bonuspunkte
                if ($strafp[$i] != 0 || $strafm[$i] != 0) {

                    $lmo_tabellennotiz .= '<strong>' . $text[128] . ':</strong>';
                    //Punkte
                    $lmo_tabellennotiz .= $strafp[$i] < 0 ? '+' . ((-1) * applyFactor($strafp[$i], $pointsfaktor)) : ((-1) * applyFactor($strafp[$i], $pointsfaktor));
                    //Minuspunkte
                    if ($minus == 2) {
                        $lmo_tabellennotiz .= ':' . ($strafm[$i] < 0 ? '+' . ((-1) * applyFactor($strafm[$i], $pointsfaktor)) : ((-1) * applyFactor($strafm[$i], $pointsfaktor)));
                    }
                    //Ab Spieltag
                    if ($strafdat[$i] != 0) {
                        $lmo_tabellennotiz .= '<br>' . $text[524] . '&nbsp;' . $text[2] . '&nbsp;' . $strafdat[$i] . '<br>';
                    }
                }
                //Straf-/Bonustore
                if ($torkorrektur1[$i] != 0 || $torkorrektur2[$i] != 0) {
                    $lmo_tabellennotiz .= '<br>';
                    $lmo_tabellennotiz .= '<strong>' . $text[522] . ':</strong>';
                    //Tore
                    $lmo_tabellennotiz .= $torkorrektur1[$i] < 0 ? '+' . ((-1) * applyFactor($torkorrektur1[$i], $goalfaktor)) . ':' : ((-1) * applyFactor($torkorrektur1[$i], $goalfaktor)) . ':';
                    //Gegentore
                    $lmo_tabellennotiz .= $torkorrektur2[$i] < 0 ? '+' . ((-1) * applyFactor($torkorrektur2[$i], $goalfaktor)) : ((-1) * applyFactor($torkorrektur2[$i], $goalfaktor));
                    //Ab Spieltag
                    if ($strafdat[$i] != 0) {
                        $lmo_tabellennotiz .= '<br>' . $text[524] . '&nbsp;' . $text[2] . '&nbsp;' . $strafdat[$i] . '<br>';
                    }
                }
                //Teamnotizen
                if ($teamn[$i] != '') {
                    $lmo_tabellennotiz .= '<br>';
                    $lmo_tabellennotiz .= '<strong>' . $text[22] . ':</strong>' . $teamn[$i];
                }
                //Ausgabe als neutrales Element (kein Link)
                echo '
              <span onmouseover="showLMOTooltip(this)" onmouseout="hideLMOTooltip()" data-info="' . htmlspecialchars(nl2br($lmo_tabellennotiz)) . '" class="tooltip-trigger"><img src="' . URL_TO_IMGDIR . '/lmo-st2.svg" height="15" class="svg-no-style" alt=""></span>';
                $lmo_tabellennotiz = '';
            } else {
                echo '&nbsp;';
            } ?>
          </td>
          <td class="<?php echo $lmo_tabelle_class; ?>" width='2'>&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"> <?php echo $dummy . $spiele[$i] . $dumm2; ?> &nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"> <?php echo $dummy . $siege[$i] . $dumm2; ?> &nbsp;</td><?php
            if ($hidr != 1) { ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"> <?php echo $dummy . $unent[$i] . $dumm2; ?> &nbsp;</td><?php
            } ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"> <?php echo $dummy . $nieder[$i] . $dumm2; ?> &nbsp;</td><?php
            if ($tabpkt == 0) {
                echo '          <td class="' . $lmo_tabelle_class . '" width="2">&nbsp;</td><td class="' . $lmo_tabelle_class . '" align="right">' . applyFactor($punkte[$i], $pointsfaktor) . '</td>';
                if ($minus == 2) {
                    echo '          <td class="' . $lmo_tabelle_class . '" align="center" width="4">:</td>';
                    echo '          <td class="' . $lmo_tabelle_class . '">' . applyFactor($negativ[$i], $pointsfaktor) . '</td>';
                }
            }
            if ($tipp_tippmodus == 1) { ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" width='2'>&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><?php echo $dummy . applyFactor($etore[$i], $goalfaktor) . $dumm2; ?></td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="center" width='4'><?php echo $dummy; ?>:<?php echo $dumm2; ?></td>
          <td class="<?php echo $lmo_tabelle_class; ?>"><?php echo $dummy . applyFactor($atore[$i], $goalfaktor) . $dumm2; ?></td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><?php echo $dummy . applyFactor($dtore[$i], $goalfaktor) . $dumm2; ?></td>
<?php
            }
            if ($tabpkt == 1) {
                echo '          <td class="' . $lmo_tabelle_class . '" width="2">&nbsp;</td><td class="' . $lmo_tabelle_class . '" align="right">' . applyFactor($punkte[$i], $pointsfaktor) . '</td>';
                if ($minus == 2) {
                    echo '          <td class="' . $lmo_tabelle_class . '" align="center" width="4">:</td>';
                    echo '          <td class="' . $lmo_tabelle_class . '">' . applyFactor($negativ[$i], $pointsfaktor) . '</td>';
                }
            } ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><strong><?php echo $dummy . number_format($quote[$i] / 100, 2, '.', ',') . $dumm2; ?></strong></td>
        </tr>
<?php
        } ?>
      </table>
<?php
        if ($tabtype == 0 && !empty($tablegend)) {
            // Legende der Markierungen (wie in der Ligatabelle): nur die in dieser Liga verwendeten
            $lmo_legende = [
                ['Ch', 'lmoTabelleMeister', $champ != 0 ? 1 : 0, 451],
                ['CL', 'lmoTabelleCleague', $anzcl, 452],
                ['CK', 'lmoTabelleCleaguequali', $anzck, 453],
                ['UC', 'lmoTabelleUefa', $anzuc, 454],
                ['EC', 'lmoTabelleConference', $anzec ?? 0, 5036],
                ['AR', 'lmoTabelleRelegation', $anzar, 455],
                ['AB', 'lmoTabelleAbsteiger', $anzab, 456],
            ];
            $lmo_legende_html = '';
            foreach ($lmo_legende as $lmo_l) {
                if ($lmo_l[2] > 0) {
                    $lmo_legende_name = (isset($markname[$lmo_l[0]]) && $markname[$lmo_l[0]] !== '') ? $markname[$lmo_l[0]] : $text[$lmo_l[3]];
                    $lmo_legende_html .= '<span class="' . $lmo_l[1] . '" style="display:block;padding:1px 8px;margin:2px 6px;white-space:nowrap">' . htmlspecialchars($lmo_legende_name, ENT_QUOTES, 'UTF-8') . '</span>';
                }
            }
            if ($lmo_legende_html !== '') { ?>
      <div class="lmoFooter" style="text-align:left"><div style="display:inline-block"><?php echo $lmo_legende_html; ?></div></div>
<?php
            }
        } ?>
    </td>
  </tr>
</table>
<?php
    } // ende if (isset($tab0)) - PHP8-Fix
}
if ($tabdat != '') { ?>
      <table width="100%" cellspacing='0' cellpadding='0' border='0'>
        <tr>
<?php
   $st0 = $st - 1;
    if ($st > 1) { ?>
          <td align="left">&nbsp;<a href="<?php echo $addr . $st0; ?>" title="<?php echo $text[6]; ?>"><?php echo $text[5]; ?> <?php echo $text[6]; ?></a>&nbsp;</td>
<?php
    }
    $st0 = $st + 1;
    if ($st < $anzst) { ?>
          <td align="right">&nbsp;<a href="<?php echo $addr . $st0; ?>" title="<?php echo $text[8]; ?>"><?php echo $text[8]; ?> <?php echo $text[7]; ?></a>&nbsp;</td>
<?php
    } ?>
        </tr>
      </table>
<?php
}
if ($tipp_wertverein == 1 && $tabtype == 0) { ?>
<p>&nbsp;</p>
<table class="lmoInner" cellspacing='0' cellpadding='0' border='0'>
  <tr>
    <th align="center"><?php echo $text['tipp'][261]; ?></th>
  </tr>
<?php
    $st = $endtab;
    if ($nick != '') {
        $m = 0;
        $auswertfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . 'auswert/vereine/' . substr($file, 0, -4) . '_' . $nick . '.ver';
        if (($endtab > 1) && ($tabtype == 0) && ($tabdat != '')) {
            $endtab--;
            require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwertverein.php');

            $platz1 = [''];
            $platz1 = array_pad([], $anzteams + 1, '');
            for ($x = 0; $x < $anzteams; $x++) {
                $x3 = intval(substr($tab0[$x], 25));
                $platz1[$x3] = $x + 1;
            }
            $endtab++;
        }
        require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwertverein.php');
    } elseif ($tipp_tipptabelle == 1) {      // alle Tipper
        $tabdat = '';
        $verz = opendir(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . 'auswert/vereine/');
        $dummy = [];
        $liga = substr($file, 0, -4);
        while ($files = readdir($verz)) {
            if (strtolower(substr($files, 0, strrpos($files, '_'))) == strtolower($liga) && strtolower(substr($files, -4)) == '.ver') {
                array_push($dummy, $files);
            }
        }
        closedir($verz);
        $anztipper = count($dummy);
        for ($m = 0; $m < $anztipper; $m++) {
            $nick = substr(substr($dummy[$m], strrpos($dummy[$m], '_') + 1), 0, -4);
            $auswertfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . 'auswert/vereine/' . substr($file, 0, -4) . '_' . $nick . '.ver';
            require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwertverein.php');
        }
        $nick = '';
    }

    // PHP8-Fix: siehe Kommentar weiter oben - auch hier (Vereinstabelle) wird $tab0 nur gesetzt, wenn ein Tipper bzw. "alle Tipper" ausgewertet wurde;
    // andernfalls gibt es nichts anzuzeigen.
    if (isset($tab0)) {
        $platz0 = [''];
        if (!isset($anzteams)) {
            $anzteams = 0;
        }
        $platz0 = array_pad([], $anzteams + 1, '');
        for ($x = 0; $x < $anzteams; $x++) {
            $x3 = intval(substr($tab0[$x], 25));
            $platz0[$x3] = $x + 1;
        } ?>
  <tr>
    <td align="center">
      <table class="lmoInner" cellspacing='0' cellpadding='0' border='0'>
        <tr>
          <th colspan='3'><?php $dummy = ' align="right"';
        echo $tabdat; ?></th>
          <th width='2'>&nbsp;</th>
          <th class="nobr" <?php echo $dummy; ?>><?php echo $text[33]; /* Spiele getippt*/ ?></th>
          <th width='2'>&nbsp;</th>
          <th class="nobr" <?php echo $dummy; ?>><?php if ($tipp_tippmodus == 1) {
              echo $text[37];
          } else {
              echo $text['tipp'][122];
          } ?></th>
          <th width='2'>&nbsp;</th>
          <th class="nobr" <?php echo $dummy; ?>><strong><?php if ($tipp_tippmodus == 1) {
              echo $text[37] . '/' . $text[33];
          } else {
              echo $text['tipp'][123] . '%';
          } ?></strong></th>
        </tr>
<?php
        $j = 1;
        $spv = -1;
        $ppv = -1;
        for ($x = 1; $x <= $anzteams; $x++) {
            if (!isset($team) || !is_array($team)) {
                break;
            }
            $i = intval(substr($tab0[$x - 1], 25));
            if ($team[$i] == $favteam) {
                // favteam
                $dummy = '<strong>';
                $dumm2 = '</strong>';
            } else {
                $dummy = '';
                $dumm2 = '';
            }
            $lmo_tabelle_class = 'nobr'; ?>
        <tr>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><?php echo $dummy . $x . $dumm2; ?>&nbsp;</td>
<?php
            $y = 0;
            if (($endtab > 1) && ($tabdat != '') && $tipppunktegesamt[intval(substr($tab0[0], 25))] > 0) {
                if ($platz0[$i] < $platz1[$i]) {
                    $y = 1;
                } elseif ($platz0[$i] > $platz1[$i]) {
                    $y = 2;
                }
            }
            if ($tabdat != '') {
                echo '          <td class="' . $lmo_tabelle_class . '"';
                echo '><img src="' . URL_TO_IMGDIR . '/lmo-tab' . $y . '.svg" width="9" height="9" border="0" alt="">&nbsp;';
                echo '</td>';
            } else {
                echo '<td class="' . $lmo_tabelle_class . '">&nbsp;</td>';
            } ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="left"><?php echo $dummy . $teams[$team[$i]] . $dumm2; ?></td>
          <td class="<?php echo $lmo_tabelle_class; ?>">&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><?php echo $dummy . $spielegetippt[$i] . $dumm2; ?></td>
          <td class="<?php echo $lmo_tabelle_class; ?>">&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><?php echo $dummy . $tipppunktegesamt[$i] . $dumm2; ?></td>
<?php
            $quote = 0;
            if ($spielegetippt[$i] != 0) {
                if ($tipp_tippmodus == 1) {
                    $quote = number_format($tipppunktegesamt[$i] / $spielegetippt[$i], 2, '.', ',');
                }
                if ($tipp_tippmodus == 0) {
                    $quote = number_format($tipppunktegesamt[$i] / $spielegetippt[$i] * 100, 2, '.', ',');
                }
            } ?>
          <td class="<?php echo $lmo_tabelle_class; ?>" width='2'>&nbsp;</td>
          <td class="<?php echo $lmo_tabelle_class; ?>" align="right"><?php echo $dummy; ?><strong><?php echo $quote; ?></strong><?php echo $dumm2; ?></td>
<?php
            $spv = $spielegetippt[$i]; // merken
            $ppv = $tipppunktegesamt[$i]; ?>
        </tr>
<?php
        } /* ende for ($x = 1; $x <= $anzteams; $x++)*/?>
      </table>
    </td>
  </tr>
  <tr>
    <td class="lmoFooter" align="center"><?php
        if ($nick != $_SESSION['lmotippername'] && $_SESSION['lmotippername'] != '') {
            echo '<a href="' . $addt . rawurlencode($_SESSION['lmotippername']) . '" title="' . $text['tipp'][173] . '">' . $text['tipp'][182] . '</a>';
        }
        echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        if ($nick != '' && $tipp_tipptabelle == 1) {
            echo '<a href="' . $addt . '" title="' . $text['tipp'][184] . '">' . $text['tipp'][183] . '</a>';
        } ?>
    </td>
  </tr>
</table>
<?php
    } // ende if (isset($tab0)) - PHP8-Fix
}
?>