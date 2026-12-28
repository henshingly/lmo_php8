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

/**
 * Change of the place of each tipster compared to the situation before the last
 * matchday with tips. Places are counted by points only, tipsters with equal points
 * share a place. Positive values mean a better place, negative a worse place.
 * Tipsters without tips before the last matchday get no entry.
 *
 * @param int   $anztipper          number of tipsters
 * @param array $spielegetippt      tipped games per tipster and matchday
 * @param array $tipppunkte         points per tipster and matchday
 * @param array $tipppunktegesamt   total points per tipster
 * @return array
 */
if (!function_exists('lmoTippTrend')) {
    function lmoTippTrend($anztipper, $spielegetippt, $tipppunkte, $tipppunktegesamt)
    {
        $trend = [];
        $lastRound = -1;
        for ($i = 0; $i < $anztipper; $i++) {
            foreach ((array)($spielegetippt[$i] ?? []) as $round => $games) {
                if ($games > 0 && $round > $lastRound) {
                    $lastRound = (int)$round;
                }
            }
        }
        if ($lastRound < 1) {
            return $trend;
        }
        $before = [];
        for ($i = 0; $i < $anztipper; $i++) {
            $played = 0;
            $points = 0;
            foreach ((array)($tipppunkte[$i] ?? []) as $round => $value) {
                if ($round < $lastRound) {
                    $points += (int)$value;
                }
            }
            foreach ((array)($spielegetippt[$i] ?? []) as $round => $games) {
                if ($round < $lastRound) {
                    $played += (int)$games;
                }
            }
            $before[$i] = $played > 0 ? $points : null;
        }
        for ($i = 0; $i < $anztipper; $i++) {
            if ($before[$i] === null) {
                continue;
            }
            $placeBefore = 1;
            $placeNow = 1;
            for ($j = 0; $j < $anztipper; $j++) {
                if ($before[$j] !== null && $before[$j] > $before[$i]) {
                    $placeBefore++;
                }
                if ($tipppunktegesamt[$j] > $tipppunktegesamt[$i]) {
                    $placeNow++;
                }
            }
            $trend[$i] = $placeBefore - $placeNow;
        }
        return $trend;
    }
}

//$endtab        = isset($_REQUEST['endtab'])        ? $_REQUEST['endtab']                : '';
$endtab = (int) $endtab; // an empty or non-numeric request value caused a TypeError in PHP 8
if ($endtab < 0) {
    $endtab = 0;
} elseif (isset($anzst) && $endtab > (int)$anzst) {
    $endtab = (int)$anzst;
}
if ($endtab == 0) {
    if (isset($anzst)) {
        $endtab = $anzst;
    }
    $tabdat = '';
    // Default: evaluate up to the current round of the league ("Actual"), not up to the last one
    if ((!isset($_REQUEST['all']) || $_REQUEST['all'] != 1) && isset($stx, $anzst) && (int) $stx > 0 && (int) $stx < (int) $anzst) {
        $endtab = (int) $stx;
        $tabdat = $endtab . '. ' . $text[2];
    }
} else {
    $tabdat = $endtab . '. ' . $text[2];
}
$all = isset($_REQUEST['all']) ? $_REQUEST['all'] : 0;
//  if ($stwertmodus=="bis" ) {$endtab=$anzst;}
if ($all == 1) {
    $endtab = 0;
    $tabdat = '';
    $anzst = 0;
} else {
    $st = $endtab;
}
$wertung = (isset($_REQUEST['wertung']) && in_array($_REQUEST['wertung'], ['einzel', 'team', 'verein', 'intern'], true)) ? $_REQUEST['wertung'] : 'einzel';
$gewicht = isset($_REQUEST['gewicht']) ? $_REQUEST['gewicht'] : 'absolut';
$stwertmodus = isset($_REQUEST['stwertmodus']) ? $_REQUEST['stwertmodus'] : 'bis';
//$tipp_anzseite1 = isset($_REQUEST['tipp_anzseite1']) ? intval($_REQUEST['tipp_anzseite1']) : $tipp_anzseite1;
$von = isset($_REQUEST['von']) ? intval($_REQUEST['von']) : 1;
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 1;
$eigpos = isset($_REQUEST['eigpos']) ? intval($_REQUEST['eigpos']) : 1;
$wertung = (isset($_REQUEST['wertung']) && in_array($_REQUEST['wertung'], ['einzel', 'team', 'verein', 'intern'], true)) ? $_REQUEST['wertung'] : 'einzel';

if (($tabdat != '' && $stwertmodus == 'nur') || $all == 1) {
    $tipp_showstsiege = 0;
}

if ($tipp_anzseite1 < 1) {
    $tipp_anzseite1 = 40;
}

// Previous ranking (before the last matchday); stays null if it is not calculated
$platz1 = null;
if ($endtab > 1 && $tabdat != '' && $stwertmodus != 'nur') {
    $endtab--;
    if ($wertung == 'einzel' || $wertung == 'intern') {
        require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwert.php');
    } else {
        require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwertteam.php');
    }
    if ($wertung == 'team' && isset($teamsanzahl)) {
        $anztipper = $teamsanzahl;
    }
    if (!isset($anztipper)) {
        $anztipper = 0;
    }
    $platz1 = [''];
    $platz1 = array_pad([], $anztipper + 1, '');
    for ($x = 0; $x < $anztipper; $x++) {
        $x3 = intval(substr($tab0[$x], -7));
        $platz1[$x3] = $x + 1;
    }
    $endtab++;
}
if ($wertung == 'einzel' || $wertung == 'intern') {
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwert.php');
} else {
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcalcwertteam.php');
}

if ($wertung == 'team' && isset($teamsanzahl)) {
    $anztipper = $teamsanzahl;
}
$platz0 = [''];
if (!isset($anztipper)) {
    $anztipper = 0;
}
$platz0 = array_pad([], $anztipper + 1, '');
for ($x = 0; $x < $anztipper; $x++) {
    $x3 = intval(substr($tab0[$x], -7));
    $platz0[$x3] = $x + 1;
}

// Overview of the whole season: show the change since the last matchday
$trendAktiv = false;
$trendDaten = [];
if ($tabdat == '' && $all != 1 && $stwertmodus == 'bis' && ($wertung == 'einzel' || $wertung == 'intern') && isset($tipppunkte, $spielegetippt, $tipppunktegesamt)) {
    $trendDaten = lmoTippTrend($anztipper, $spielegetippt, $tipppunkte, $tipppunktegesamt);
    $trendAktiv = true;
}

if ($tabdat == '') {
    $addt1 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;all=' . $all . '&amp;file=' . $file . '&amp;gewicht=' . $gewicht . '&amp;wertung=';
} else {
    $addt1 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;stwertmodus=' . $stwertmodus . '&amp;file=' . $file . '&amp;gewicht=' . $gewicht . '&amp;endtab=' . $endtab . '&amp;wertung=';
}
$addr = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;stwertmodus=' . $stwertmodus . '&amp;gewicht=' . $gewicht . '&amp;all=' . $all . '&amp;file=' . $file . '&amp;wertung=' . $wertung . '&amp;teamintern=' . str_replace(' ', '%20', $teamintern) . '&amp;endtab=';
if ($tabdat == '') {
    $addt3 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;stwertmodus=' . $stwertmodus . '&amp;gewicht=' . $gewicht . '&amp;all=' . $all . '&amp;file=' . $file . '&amp;wertung=' . $wertung . '&amp;teamintern=' . str_replace(' ', '%20', $teamintern) . '&amp;start=';
} else {
    $addt3 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;stwertmodus=' . $stwertmodus . '&amp;gewicht=' . $gewicht . '&amp;all=' . $all . '&amp;file=' . $file . '&amp;wertung=' . $wertung . '&amp;teamintern=' . str_replace(' ', '%20', $teamintern) . '&amp;endtab=' . $endtab . '&amp;start=';
}
$addt4 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;gewicht=' . $gewicht . '&amp;file=' . $file . '&amp;endtab=' . $endtab . '&amp;wertung=' . $wertung . '&amp;teamintern=' . str_replace(' ', '%20', $teamintern) . '&amp;stwertmodus=';
if ($tabdat == '') {
    $addt5 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;all=' . $all . '&amp;file=' . $file . '&amp;wertung=' . $wertung . '&amp;teamintern=' . str_replace(' ', '%20', $teamintern) . '&amp;gewicht=';
} else {
    $addt5 = $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo=wert&amp;stwertmodus=' . $stwertmodus . '&amp;file=' . $file . '&amp;endtab=' . $endtab . '&amp;wertung=' . $wertung . '&amp;teamintern=' . str_replace(' ', '%20', $teamintern) . '&amp;gewicht=';
}
?>

<table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
  <caption><?php if ($_SESSION['lmotipperok'] == 5) {
      echo $_SESSION['lmotippername'];
      if ($_SESSION['lmotipperverein'] != '') {
          echo ' - ' . $_SESSION['lmotipperverein'];
      }
  } else {
      echo $text['tipp'][158];
  } ?></caption><?php if ($tipp_tipperimteam >= 0) {?>
  <tr>
    <td align="center">
      <table class="lmoMenu" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <th class="nobr"><?php
  if ($wertung == 'einzel') {
      echo $text['tipp'][61];
  } else {
      echo '<a href="' . $addt1 . 'einzel" title="' . $text['tipp'][59] . '">' . $text['tipp'][61] . '</a>';
  }?>
          </th>
          <th class="nobr"><?php
  if ($wertung == 'team') {
      echo $text['tipp'][62];
  } else {
      echo '<a href="' . $addt1 . 'team" title="' . $text['tipp'][60] . '">' . $text['tipp'][62] . '</a>';
  }?>
          </th><?php
  if ($_SESSION['lmotipperverein'] != '' || $wertung == 'intern') {?>
          <th class="nobr"><?php
    if ($wertung == 'intern') {
        echo $text['tipp'][144];
    } else {
        echo '<a href="' . $addt1 . 'intern&amp;teamintern=' . rawurlencode($_SESSION['lmotipperverein']) . '" title="' . $text['tipp'][144] . '">' . $text['tipp'][144] . '</a>';
    }?>
          </th><?php
  }?>
        </tr>
      </table>
    </td>
  </tr><?php }
  //if ($all!=1) {?>
  <tr>
    <td align="center"><?php include(PATH_TO_LMO . '/lmo-spieltagsmenu.php');?></td>
  </tr><?php //} //if ($all!=1)

  $dummy = ' align="right"';

if ($wertung == 'intern') {
    $start = 1;
    $tipp_anzseite1 = $anztipper;
}
if ($tipp_anzseite1 > 0) {
    $tipp_anzseiten = $anztipper / $tipp_anzseite1;
} else {
    $tipp_anzseiten = 0;
}
if ($tipp_anzseiten > 1) {
    ?> 
  <tr>
    <td align="center">
      <table class="lmoSubmenu" cellspacing="0" cellpadding="0" border="0">
        <tr><?php
      echo '<td class="nobr">' . $text['tipp'][205] . '&nbsp;</td>';
    for ($i = 0; $i < $tipp_anzseiten; $i++) {
        $von = ($i * $tipp_anzseite1) + 1;
        $bis = ($i + 1) * $tipp_anzseite1;
        if ($bis > $anztipper) {
            $bis = $anztipper;
        }
        if ($von != $start) {
            echo "<td class='nobr'><a href=\"" . $addt3 . $von . '">';
        } else {
            echo '<td class="nobr">';
        }
        echo $von . '-' . $bis;
        if ($von != $start) {
            echo '</a>';
        }
        echo '&nbsp;</td>';
    }?>
        </tr>
      </table>
    </td>
  </tr><?php
} /* ende if ($tipp_anzseiten>1) */?>
  <tr>
    <td align="center">
      <style>
        .lmoTippwert {
          border-collapse: collapse;
        }
        .lmoTippwert th {
          background: color-mix(in srgb, currentColor 6%, transparent);
          color: inherit;
          font-weight: normal;
          padding-top: 8px;
          padding-bottom: 8px;
          border: 0;
        }
        .lmoTippwert th a,
        .lmoTippwert th acronym {
          background: none;
          color: inherit;
        }
        .lmoTippwert td {
          padding-top: 7px;
          padding-bottom: 7px;
          border-bottom: 1px solid color-mix(in srgb, currentColor 10%, transparent);
        }
        .lmoTippwert .lmoBalken {
          display: flex;
          align-items: center;
          gap: 8px;
          min-width: 110px;
        }
        .lmoTippwert .lmoBalkenSpur {
          flex: 1;
          height: 6px;
          border-radius: 3px;
          background: color-mix(in srgb, currentColor 12%, transparent);
        }
        .lmoTippwert .lmoBalkenFuell {
          height: 6px;
          border-radius: 3px;
          background: #5dcaa5;
        }
        .lmoTippwert .lmoBalkenFuell.lmoBalkenTop {
          background: #1d9e75;
        }
        .lmoTippwertBox {
          max-width: 100%;
          overflow-x: auto;
        }
        @media (max-width: 40em) {
          .lmoTippwertBox {
            max-width: calc(100vw - 4.5rem);
          }
          .lmoTippwert .lmoBalken {
            min-width: 0;
            justify-content: flex-end;
          }
          .lmoTippwert .lmoBalkenSpur {
            display: none;
          }
        }
      </style>
<?php
// größte Punktzahl: Bezugswert für die Länge der Balken
$lmo_maxpunkte = 1;
foreach ($tipppunktegesamt as $lmo_punkte) {
    if (is_numeric($lmo_punkte) && (int)$lmo_punkte > $lmo_maxpunkte) {
        $lmo_maxpunkte = (int)$lmo_punkte;
    }
}
?>
      <div class="lmoTippwertBox">
      <table class="lmoInner lmoTippwert" cellspacing="0" cellpadding="0" border="0"><?php
if ($all == 0) { ?>
        <caption class="nobr"><?php
  if ($stwertmodus == 'nur') {
      echo $text['tipp'][202];
  } else {
      echo '<a href="' . $addt4 . 'nur" title="' . $text['tipp'][202] . '">' . $text['tipp'][202] . '</a>';
  }
    echo '&nbsp;';
    if ($stwertmodus == 'bis') {
        echo $text['tipp'][203];
    } else {
        echo '<a href="' . $addt4 . 'bis" title="' . $text['tipp'][203] . '">' . $text['tipp'][203] . '</a>';
    }?>
</caption><?php
}?>
        <tr>
          <th class="nobr" colspan="3"> <?php
if (isset($lmtype) && $lmtype == 1 && $tabdat != '') {
    if ($st == $anzst) {
        $j = $text[374];
    } elseif ($st == $anzst - 1) {
        $j = $text[373];
    } elseif ($st == $anzst - 2) {
        $j = $text[372];
    } elseif ($st == $anzst - 3) {
        $j = $text[371];
    } else {
        $j = $st . '. ' . $text[370];
    }
    echo $j;
} else {
    echo $tabdat;
}?>       </th><?php
if ($wertung == 'einzel' || $wertung == 'intern') {
    if ($tipp_tipperimteam >= 0) {?>
          <th class="nobr"> <?php echo $text['tipp'][27]; /* Team */?> </th><?php
    }
} else { /* Teamwertung*/?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][120]?>"><?php echo $text['tipp'][26]; /* Anzahl Tipper*/ ?></acronym>&nbsp;</th>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][208]?>"><?php echo $text['tipp'][26] . 'Ø'; /* Anzahl Tipper Durchschnitt*/ ?></acronym>&nbsp;</th><?php }?>
          <th class="nobr" <?php echo $dummy; ?>>&nbsp;<acronym title="<?php echo $text['tipp'][117]?>"><?php if ($gewicht != 'spiele') {
              echo '<a href="' . $addt5 . 'spiele">';
          }
echo $text['tipp'][123]; // Spiele getippt
if ($gewicht != 'spiele') {
    echo '</a>';
}         ?></acronym>&nbsp;
          </th><?php
if ($tipp_showzus == 1) {
    if ($tipp_tippmodus == 1) {
        if ($tipp_rergebnis > 0) { ?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][34] . ': ' . $tipp_rergebnis . ' ' . $text['tipp'][38]?>"><?php echo $text['tipp'][221]; /* RE */?></acronym>&nbsp;</th><?php    }
        if ($tipp_rtendenzdiff > $tipp_rtendenz) { ?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][35] . ': ' . $tipp_rtendenzdiff . ' ' . $text['tipp'][38]?>"><?php echo $text['tipp'][222]; /* RTD */?></acronym>&nbsp;</th><?php    }
        if ($tipp_rtendenz > 0) { ?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][36] . ': ' . $tipp_rtendenz . ' ' . $text['tipp'][38]?>"><?php echo $text['tipp'][223]; /* RT */?></acronym>&nbsp;</th><?php    }
        if ($tipp_rtor > 0) { ?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][37] . ': ' . $tipp_rtor . ' ' . $text['tipp'][38]?>"><?php echo $text['tipp'][224]; /* RG */?></acronym>&nbsp;</th><?php    }
    } // ende if ($tipp_tippmodus==1)
    if ($tipp_rremis > 0) { ?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][192] . ': ' . $tipp_rremis . ' ' . $text['tipp'][38]?>"><?php echo $text['tipp'][225]; /* UB */?></acronym>&nbsp;</th><?php  }
    if ($tipp_jokertipp == 1) { ?>
          <th class="nobr" align="right">&nbsp;<acronym title="<?php echo $text['tipp'][227]?>"><?php echo $text['tipp'][226]; /* JP */?></acronym>&nbsp;</th><?php  }
} // ende if ($tipp_showzus==1)
if ($tipp_showstsiege == 1) { ?>
          <th class="nobr" align="right" style="padding-left:12px;border-left:1px solid rgba(255,255,255,0.4)">&nbsp;<acronym title="<?php echo $text['tipp'][271]?>"><?php echo $text['tipp'][90]; /* GS */?></acronym>&nbsp;</th><?php }?>
          <th class="nobr" align="right" style="padding-left:12px;border-left:1px solid rgba(255,255,255,0.4)">&nbsp;<acronym title="<?php if ($tipp_tippmodus == 1) {
              echo $text['tipp'][124];
          } else {
              echo $text['tipp'][125];
          }?>"><?php if ($gewicht != 'relativ') {
              echo '<a href="' . $addt5 . 'relativ">';
          }
if ($tipp_tippmodus == 1) {
    echo $text['tipp'][123] . 'Ø';
} else {
    echo $text['tipp'][123] . '%';
}
if ($gewicht != 'relativ') {
    echo '</a>';
}         ?></acronym>&nbsp;
          </th>
          <th class="nobr" align="right" style="padding-left:12px;border-left:1px solid rgba(255,255,255,0.4)">&nbsp;<acronym title="<?php echo $text['tipp'][38]?>"><?php if ($gewicht != 'absolut') {
              echo '<a href="' . $addt5 . 'absolut" title="' . $text['tipp'][149] . '">';
          }
if ($tipp_tippmodus == 1) {
    echo $text[37];
} else {
    echo $text['tipp'][122];
}
if ($gewicht != 'absolut') {
    echo '</a>';
}       ?></acronym>&nbsp;</th>
        </tr><?php
$eigplatz = $anztipper + 2;
$j = 1;
$ende = $start + $tipp_anzseite1 - 1;
if ($ende > $anztipper) {
    $ende = $anztipper;
}
if (!isset($lx)) {
    $lx = 1;
}
if (!isset($lax)) {
    $lax = 0;
}
if ($anztipper > 0) {
    $laeng = strlen($tab0[0]);
}
for ($x = 1; $x <= $anztipper; $x++) {
    $i = intval(substr($tab0[$x - 1], -7));
    if (($x >= $start && $x <= $ende) /*|| $i == $eigpos*/) {

        $poswechs = 1;
        if ($x > 1) {
            for ($k = 0; $k <= $laeng - 24; $k += 8) {
                if (intval(substr($tab0[$x - 1], $k + 1, 7)) != intval(substr($tab0[$x - 2], $k + 1, 7))) {
                    break;
                }
                if ($k == $laeng - 24) {
                    $poswechs = 0;
                }
            }
        }
        if ($x == 1 || $poswechs == 1) {
            $lx = $x;
        }

        if ($wertung != 'intern' || $teamintern == $tipperteam[$i]) {
            if ($lx == $x) {
                $lax = $x;
            }
            if ($i == $eigpos) {
                $eigplatz = $x;
            }
            if (($x == $start && $eigplatz < $x - 1) || ($x == $eigplatz && $x > $ende + 1)) {?>
        <tr>
          <td align="right">...&nbsp;</td>
        </tr><?php
            }

            if ((($wertung == 'einzel' || $wertung == 'intern') && $_SESSION['lmotippername'] == $tippernick[$i]) || ($wertung == 'team' && $_SESSION['lmotipperverein'] == $team[$i])) {
                $dummy = '<strong>';
                $dumm2 = '</strong>';
            } else {
                $dummy = '';
                $dumm2 = '';
            }

            $dumm1 = 'nobr';
            if ((($wertung != 'intern' && $lax == 1) || ($wertung == 'intern' && $lx == 1)) && $tipppunktegesamt[$i] > 0) {
                $dumm1 = 'lmoTabelleMeister nobr';
            }
            if ((($wertung != 'intern' && $lax == 2) || ($wertung == 'intern' && $lx == 2)) && $tipppunktegesamt[$i] > 0) {
                $dumm1 = 'lmoTabelleCleague nobr';
            }
            if ((($wertung != 'intern' && $lax == 3) || ($wertung == 'intern' && $lx == 3)) && $tipppunktegesamt[$i] > 0) {
                $dumm1 = 'lmoTabelleCleaguequali nobr';
            }

            if ($wertung == 'team' || $tippernick[$i] != '') {?>
        <tr>
          <td class="<?php echo $dumm1; ?>" align="right"><?php
              if ($lax == $x) {
                  echo $dummy . $x . $dumm2;
              } elseif ($wertung == 'intern' && $lax != $lx) {
                  echo $dummy . $lx . $dumm2;
                  $lax = $lx;
              } else {
                  echo '&nbsp;';
              }?>
          &nbsp;</td><?php
              $y = 0;
                if (is_array($platz1) && ($endtab > 1) && ($tabdat != '') && $tipppunktegesamt[intval(substr($tab0[0], -7))] > 0 && $stwertmodus != 'nur') {
                    if ($platz0[$i] < $platz1[$i]) {
                        $y = 1;
                    } elseif ($platz0[$i] > $platz1[$i]) {
                        $y = 2;
                    }
                }
                if ($trendAktiv) {
                    if (isset($trendDaten[$i]) && $trendDaten[$i] > 0) {
                        $y = 1;
                    } elseif (isset($trendDaten[$i]) && $trendDaten[$i] < 0) {
                        $y = 2;
                    }
                }
                if (($tabdat != '' && $stwertmodus != 'nur') || $trendAktiv) {
                    echo '<td class="' . $dumm1 . '"';
                    echo "><img src='" . URL_TO_IMGDIR . '/lmo-tab' . $y . ".svg' width=\"9\" height=\"9\" border=\"0\" alt=''>";
                    echo '</td>';
                } else {
                    echo '<td class="' . $dumm1 . '">&nbsp;</td>';
                }

                if ($wertung == 'einzel' || $wertung == 'intern') {?>
          <td class="<?php echo $dumm1; ?>" align="left">&nbsp;<?php
                  echo $dummy;
                    if ($tipp_showname == 1) {
                        if ($tipp_showemail == 1 && !empty($tipperemail[$i])) {
                            echo "<a href='mailto:" . $tipperemail[$i] . "'>";
                        }
                        echo $tippername[$i];
                        if ($tipp_showemail == 1 && !empty($tipperemail[$i])) {
                            echo '</a>';
                        }
                    }
                    if ($tipp_shownick == 1 || ($tipp_showemail == 0 && $tipp_showname == 0)) {
                        if ($tipp_showname == 1) {
                            echo ' (';
                        }
                        if ($tipp_showname == 0 && $tipp_showemail == 1) {
                            echo "<a href='mailto:" . $tipperemail[$i] . "'>";
                        }
                        echo $tippernick[$i];
                        if ($tipp_showname == 0 && $tipp_showemail == 1) {
                            echo '</a>';
                        }
                        if ($tipp_showname == 1) {
                            echo ')';
                        }
                    } elseif ($tipp_showemail == 1 && $tipp_showname == 0) {
                        echo "<a href='mailto:" . $tipperemail[$i] . "'>" . $tipperemail[$i] . '</a>';
                    }
                    echo $dumm2;?>
          &nbsp;</td><?php
                } else {?>
          <td class="<?php echo $dumm1; ?>" align="left"><?php if ($wertung != 'intern' && $team[$i] != ' ') {
              echo '<a href="' . $addt1 . 'intern&amp;teamintern=' . str_replace(' ', '%20', $team[$i]) . '" title="' . $text['tipp'][144] . '">';
          } echo $dummy . $team[$i] . $dumm2;
                    if ($wertung != 'intern' && $team[$i] != ' ') {
                        echo '</a>';
                    } ?>&nbsp;</td><?php
                }

                if ($tipp_tipperimteam >= 0) {
                    if ($wertung == 'einzel' || $wertung == 'intern') {
                        if ($tipperteam[$i] == '') {
                            $tipperteam[$i] = '&nbsp;';
                        }?>
          
          <td class="<?php echo $dumm1; ?>"><?php if ($wertung != 'intern' && $tipperteam[$i] != '&nbsp;') {
              echo '<a href="' . $addt1 . 'intern&amp;teamintern=' . str_replace(' ', '%20', $tipperteam[$i]) . '" title="' . $text['tipp'][144] . '">';
          } echo $dummy . $tipperteam[$i] . $dumm2;
                        if ($wertung != 'intern' && $tipperteam[$i] != '&nbsp;') {
                            echo '</a>';
                        } ?></td><?php
                    } else {?>
          
          <td class="<?php echo $dumm1; ?>" align="right">&nbsp;<?php echo $dummy . $tipp_tipperimteam[$i] . $dumm2; ?> &nbsp;</td>
          
          <td class="<?php echo $dumm1; ?>" align="right">&nbsp;<?php echo $dummy . number_format($tipppunktegesamt[$i] / $tipp_tipperimteam[$i], 2, '.', ',') . $dumm2; ?>&nbsp;</td><?php
                    }
                }
                echo '<td class="' . $dumm1 . '" align="right">';
                if ($gewicht == 'spiele') {
                    echo '<strong>';
                } else {
                    echo $dummy;
                }
                echo $spielegetipptgesamt[$i];
                if ($gewicht == 'spiele') {
                    echo '</strong>';
                } else {
                    echo $dumm2;
                }
                echo '&nbsp;</td>';

                if ($tipp_showzus == 1) {
                    if ($tipp_tippmodus == 1) {

                        if ($tipp_rergebnis > 0) {
                            if ($punkte1gesamt[$i] == '') {
                                $punkte1gesamt[$i] = '&nbsp;';
                            }?>
          
          <td class="<?php echo $dumm1; ?>" align="right"><?php echo $dummy . $punkte1gesamt[$i] . $dumm2; ?>&nbsp;</td><?php          }

                        if ($tipp_rtendenzdiff > $tipp_rtendenz) {
                            if ($punkte2gesamt[$i] == '') {
                                $punkte2gesamt[$i] = '&nbsp;';
                            }?>
          
          <td class="<?php echo $dumm1; ?>" align="right"><?php echo $dummy . $punkte2gesamt[$i] . $dumm2; ?>&nbsp;</td><?php          } else {
              $punkte3gesamt[$i] += $punkte2gesamt[$i];
          }

                        if ($tipp_rtendenz > 0) {
                            if ($punkte3gesamt[$i] == '') {
                                $punkte3gesamt[$i] = '&nbsp;';
                            }?>
          
          <td class="<?php echo $dumm1; ?>" align="right"><?php echo $dummy . $punkte3gesamt[$i] . $dumm2; ?>&nbsp;</td><?php          }

                        if ($tipp_rtor > 0) {
                            if ($punkte4gesamt[$i] == '') {
                                $punkte4gesamt[$i] = '&nbsp;';
                            }?>
          
          <td class="<?php echo $dumm1; ?>" align="right"><?php echo $dummy . $punkte4gesamt[$i] . $dumm2; ?>&nbsp;</td><?php          }
                    } // ende if ($tipp_tippmodus==1)

                    if ($tipp_rremis > 0) {
                        if ($punkte5gesamt[$i] == '') {
                            $punkte5gesamt[$i] = '&nbsp;';
                        }?>
          
          <td class="<?php echo $dumm1; ?>" align="right"><?php echo $dummy . $punkte5gesamt[$i] . $dumm2; ?>&nbsp;</td><?php        }

                    if ($tipp_jokertipp == 1) {
                        if ($punkte6gesamt[$i] == '') {
                            $punkte6gesamt[$i] = '&nbsp;';
                        }?>
          
          <td class="<?php echo $dumm1; ?>" align="right"><?php echo $dummy . $punkte6gesamt[$i] . $dumm2; ?>&nbsp;</td><?php        }
                } // ende if ($tipp_showzus==1)

                if ($tipp_showstsiege == 1) {
                    if ($stsiege[$i] == '') {
                        $stsiege[$i] = '&nbsp;';
                    }?>
          
          <td class="<?php echo $dumm1; ?>" align="right" style="padding-left:12px;border-left:1px solid rgba(0,0,0,0.2)"><?php echo $dummy . $stsiege[$i] . $dumm2; ?>&nbsp;</td><?php      }

                $quotegesamt[$i] = number_format($quotegesamt[$i] / 100, 2, '.', ',');
                echo '<td class="' . $dumm1 . '" align="right" style="padding-left:12px;border-left:1px solid rgba(0,0,0,0.2)">';
                if ($gewicht == 'relativ') {
                    echo '<strong>';
                } else {
                    echo $dummy;
                }
                echo $quotegesamt[$i];
                if ($tipp_tippmodus == 0) {
                    echo '&nbsp;%'; // im Tippmodus Tendenz ist die Quote ein Prozentwert (im Ergebnis-Modus: Punkte pro Spiel)
                }
                if ($gewicht == 'relativ') {
                    echo '</strong>';
                } else {
                    echo $dumm2;
                }
                echo '&nbsp;</td>';

                // Punkte mit Balken (Länge im Verhältnis zur höchsten Punktzahl)
                $lmo_balkenbreite = round((int)$tipppunktegesamt[$i] / $lmo_maxpunkte * 100);
                echo '<td class="' . $dumm1 . '" align="right" style="padding-left:12px;border-left:1px solid rgba(0,0,0,0.2)">';
                echo '<div class="lmoBalken"><div class="lmoBalkenSpur"><div class="lmoBalkenFuell' . ($x <= 3 ? ' lmoBalkenTop' : '') . '" style="width:' . $lmo_balkenbreite . '%"></div></div><span>';
                if ($gewicht == 'absolut') {
                    echo '<strong>';
                } else {
                    echo $dummy;
                }
                echo $tipppunktegesamt[$i];
                if ($gewicht == 'absolut') {
                    echo '</strong>';
                } else {
                    echo $dumm2;
                }
                echo '</span></div></td>';
            } /* ende if ($wertung!="intern" || $teamintern==$tipperteam[$i])*/
        } /* ende   if ($wertung=="team" || $tippernick[$i] != '')*/
    } /* ende   if (($x>=$start && $x<=$ende) || $i==$eigpos)*/
} /* ende for ($x=1;$x<=$anztipper;$x++)*/?>
        </tr>
      </table>
      </div>
    </td>
  </tr><?php if ($tipp_anzseiten > 1) { ?> 
  <tr>
    <td align="center">
      <table class="lmoSubmenu" cellspacing="0" cellpadding="0" border="0">
        <tr><?php
  echo '<td class="nobr">' . $text['tipp'][205] . '&nbsp;</td>';
      for ($i = 0; $i < $tipp_anzseiten; $i++) {
          $von = ($i * $tipp_anzseite1) + 1;
          $bis = ($i + 1) * $tipp_anzseite1;
          if ($bis > $anztipper) {
              $bis = $anztipper;
          }
          if ($von != $start) {
              echo "<td class='nobr'><a href=\"" . $addt3 . $von . '">';
          } else {
              echo '<td class="nobr">';
          }
          echo $von . '-' . $bis;
          if ($von != $start) {
              echo '</a>';
          }
          echo '&nbsp;</td>';
      }?>
        </tr>
      </table>
    </td>
  </tr><?php } // ende if ($tipp_anzseiten>1)?>
</table><?php
if ($tabdat != '') { ?>
  <tr>
    <td>
      <table width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr><?php
      $st0 = $endtab - 1;
    if ($endtab > 1) {?>
          <td align="left"><a href="<?php echo $addr . $st0?>" title="<?php echo $text[43]?>"><?php echo $text[5]?> <?php echo $text[6]?></a></td><?php
    }
    $st0 = $endtab + 1;
    if ($endtab < $anzst) {?>
          <td align="right"><a href="<?php echo $addr . $st0?>" title="<?php echo $text[44]?>"><?php echo $text[8]?> <?php echo $text[7]?></a></td><?php
    }?>
        </tr>
      </table>
    </td>
  </tr><?php }?>