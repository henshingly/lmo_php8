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

require_once(PATH_TO_LMO . '/lmo-admintest.php');
// Array-Werte in den Formularfeldern sind nicht vorgesehen und würden die Verarbeitung abbrechen
foreach ($_POST as $lmo_post_key => $lmo_post_val) {
    if (is_array($lmo_post_val)) {
        unset($_POST[$lmo_post_key]);
    }
}
if ($file != '' && ($_SESSION['lmouserok'] == 2 || $_SESSION['lmouserokerweitert'] == 1)) {
    //require_once(PATH_TO_LMO."/lmo-adminopenfile.php");
    require_once(PATH_TO_LMO . '/lmo-openfile.php');
    if (!isset($team)) {
        $team = '';
    }
    if (!isset($save)) {
        $save = 0;
    }
    if ($save == 1) {
        for ($i = 1; $i <= $anzteams; $i++) {
            if ($_POST['xteams' . $i] != '') {
                $teams[$i] = isset($_POST['xteams' . $i]) ? trim($_POST['xteams' . $i]) : '';
            }
            $teamm[$i] = isset($_POST['xteamm' . $i]) ? ($_POST['xteamm' . $i]) : '';
            if ($teamm[$i] == '') { //search longest name part an take this as middle name
                $parts = preg_split('%[ |/]%', $teams[$i]);
                foreach ($parts as $part) {
                    if (strlen($part) >= strlen($teamm[$i])) {
                        $teamm[$i] = trim(substr($part, 0, 12));
                    }
                }
            }
            $teamk[$i] = isset($_POST['xteamk' . $i]) ? trim($_POST['xteamk' . $i]) : '';
            if ($teamk[$i] == '') {
                $teamk[$i] = trim(substr($teamm[$i], 0, 5));
            }
            $teamu[$i] = isset($_POST['xteamu' . $i]) ? lmo_team_url($_POST['xteamu' . $i]) : '';
            // Notiz: eine Zeile in der Ligadatei, Zeilenumbrüche werden zu Leerzeichen, höchstens 1000 Zeichen
            $teamn[$i] = isset($_POST['xteamn' . $i]) ? mb_substr(trim(preg_replace('/\s*[\r\n]+\s*/', ' ', $_POST['xteamn' . $i])), 0, 1000) : '';
            $teamann[$i] = ($lmtype == 0 && !empty($_POST['xteamann' . $i])) ? 1 : 0;
            if ($lmtype == 0) {
                $strafp[$i] = (-1) * intval($_POST['xstrafp' . $i]);
                if ($minus == 2) {
                    $strafm[$i] = (-1) * intval($_POST['xstrafm' . $i]);
                }
                /** Hack-Straftore */
                $torkorrektur1[$i] = (-1) * intval($_POST['xtorkorrektur1' . $i]);
                $torkorrektur2[$i] = (-1) * intval($_POST['xtorkorrektur2' . $i]);
                $strafdat[$i] = intval($_POST['xstrafdat' . $i]);
            }
        }
        require(PATH_TO_LMO . '/lmo-savefile.php');
    } elseif ($team != '') {
        if ($team >= 1 && $team <= $anzteams) {
            if ($anzteams > 4) {
                for ($i = 0; $i < $anzst; $i++) {
                    for ($j = 0; $j < $anzsp; $j++) {
                        if (($teama[$i][$j] == $team) || ($teamb[$i][$j] == $team)) {
                            $teama[$i][$j] = 0;
                            $teamb[$i][$j] = 0;
                            $goala[$i][$j] = -1;
                            $goalb[$i][$j] = -1;
                            $msieg[$i][$j] = 0;
                            $mterm[$i][$j] = '';
                            $mnote[$i][$j] = '';
                            $mberi[$i][$j] = '';
                            if ($spez == 1) {
                                $mspez[$i][$j] = '_';
                            }
                        }
                    }
                    for ($j = $anzsp - 2; $j >= 0; $j--) {
                        if (($teama[$i][$j] == 0) && ($teamb[$i][$j] == 0) && ($goala[$i][$j] == -1) && ($goalb[$i][$j] == -1)) {
                            for ($k = $j + 1; $k < $anzsp; $k++) {
                                $teama[$i][$k - 1] = $teama[$i][$k];
                                $teamb[$i][$k - 1] = $teamb[$i][$k];
                                $goala[$i][$k - 1] = $goala[$i][$k];
                                $goalb[$i][$k - 1] = $goalb[$i][$k];
                                $msieg[$i][$k - 1] = $msieg[$i][$k];
                                $mterm[$i][$k - 1] = $mterm[$i][$k];
                                $mnote[$i][$k - 1] = $mnote[$i][$k];
                                $mberi[$i][$k - 1] = $mberi[$i][$k];
                                if ($spez == 1) {
                                    $mspez[$i][$k - 1] = $mspez[$i][$k];
                                }
                            }
                            $teama[$i][$anzsp - 1] = 0;
                            $teamb[$i][$anzsp - 1] = 0;
                            $goala[$i][$anzsp - 1] = -1;
                            $goalb[$i][$anzsp - 1] = -1;
                            $msieg[$i][$anzsp - 1] = 0;
                            $mterm[$i][$anzsp - 1] = '';
                            $mnote[$i][$anzsp - 1] = '';
                            $mberi[$i][$anzsp - 1] = '';
                            if ($spez == 1) {
                                $mspez[$i][$anzsp - 1] = '_';
                            }
                        }
                    }
                    for ($j = 0; $j < $anzsp; $j++) {
                        if ($teama[$i][$j] > $team) {
                            $teama[$i][$j]--;
                        }
                        if ($teamb[$i][$j] > $team) {
                            $teamb[$i][$j]--;
                        }
                    }
                }
                if ($favteam == $team) {
                    $favteam = 0;
                } elseif ($favteam > $team) {
                    $favteam--;
                }
                if ($selteam == $team) {
                    $selteam = 0;
                } elseif ($selteam > $team) {
                    $selteam--;
                }
                if ($stat1 == $team) {
                    $stat1 = $stat2;
                    $stat2 = $team;
                } elseif ($stat1 > $team) {
                    $stat1--;
                }
                if ($stat2 == $team) {
                    $stat2 = 0;
                } elseif ($stat2 > $team) {
                    $stat2--;
                }
                for ($i = $team + 1; $i <= $anzteams; $i++) {
                    $teams[$i - 1] = $teams[$i];
                    $teamm[$i - 1] = $teamm[$i];
                    $teamk[$i - 1] = $teamk[$i];
                    $teamu[$i - 1] = $teamu[$i];
                    $teamn[$i - 1] = $teamn[$i];
                    $teamann[$i - 1] = $teamann[$i] ?? 0;
                    $strafp[$i - 1] = $strafp[$i];
                    if ($minus == 2) {
                        $strafm[$i - 1] = $strafm[$i];
                    }
                }
                $teams[$anzteams] = '';
                $teamm[$anzteams] = '';
                $teamk[$anzteams] = '';
                $teamu[$anzteams] = '';
                $teamn[$anzteams] = '';
                $teamann[$anzteams] = 0;
                $strafp[$anzteams] = 0;
                if ($minus == 2) {
                    $strafm[$anzteams] = 0;
                }
                $anzteams--;
                require(PATH_TO_LMO . '/lmo-savefile.php');
            }
        } elseif ($team == -1) {
            if ($anzteams < 40) {
                $anzteams++;
                $teams[$anzteams] = 'Neue Mannschaft';
                $teamm[$anzteams] = '';
                $teamk[$anzteams] = '';
                $teamu[$anzteams] = '';
                $teamn[$anzteams] = '';
                $teamann[$anzteams] = 0;
                $strafp[$anzteams] = 0;
                if ($minus == 2) {
                    $strafm[$anzteams] = 0;
                }
                require(PATH_TO_LMO . '/lmo-savefile.php');
            }
        }
    }
    if ($lmtype == 0) {
        $breite = 4;
    } else {
        $breite = 2;
    }
    $addr = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=edit&amp;file=' . lmo_url_path($file) . '&amp;st=';
    $addb = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=tabs&amp;file=' . lmo_url_path($file) . '&amp;st=';
    $addz = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=edit&amp;file=' . lmo_url_path($file) . '&amp;st=-2&amp;team=';
    include(PATH_TO_LMO . '/lmo-adminsubnavi.php');
    ?>

<table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <td align="center"><h1><?php echo $titel?></h1></td>
  </tr>
  <tr>
    <td align="center">
      <form name="lmoedit" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onSubmit="return chklmopass()">
        <input type="hidden" name="action" value="admin">
        <input type="hidden" name="todo" value="edit">
        <input type="hidden" name="save" value="1">
        <input type="hidden" name="file" value="<?php echo $file; ?>">
        <input type="hidden" name="st" value="<?php echo $st; ?>">
        <style type="text/css">
          .lmo-switch { position: relative; display: inline-block; width: 36px; height: 18px; vertical-align: middle; }
          .lmo-switch input { opacity: 0; width: 0; height: 0; }
          .lmo-switch span { position: absolute; cursor: pointer; top: 0; right: 0; bottom: 0; left: 0; background: #bbb; border-radius: 18px; transition: background 0.2s; }
          .lmo-switch span:before { content: ""; position: absolute; width: 14px; height: 14px; left: 2px; top: 2px; background: #fff; border-radius: 50%; transition: transform 0.2s; }
          .lmo-switch input:checked + span { background: #c00; }
          .lmo-switch input:checked + span:before { transform: translateX(18px); }
          .lmo-switch input:focus + span { box-shadow: 0 0 0 2px #888; }
        </style>
        <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
          <tr>
            <th class="nobr" align="left"><acronym title="<?php echo $text[125] . ', ' . $text[572] . ', ' . $text[126]?>"><?php echo $text[127]; ?></acronym>&nbsp;</th>
<?php
      if ($lmtype == 0) {
          ?>
            <th class="nobr" colspan="2" align="center"><acronym title="<?php echo $text[131] ?>"><?php echo $text[542] . '/' . $text[543]; ?></acronym>&nbsp;</th>
            <th class="nobr" align="center"><acronym title="<?php echo $text[523] ?>"><?php echo $text[524]; ?></acronym>&nbsp;</th>
<?php
      }
    ?>
<!-- Hack-Straftore Ende -->
<?php
      if ($lmtype == 0) {
          /** Titel Annullierung */
          ?>
            <th class="nobr" align="center"><acronym title="<?php echo $text[5070]; ?>"><img src="<?php echo URL_TO_IMGDIR;?>/annulliert.svg" height="20" alt="<?php echo $text[5071]; ?>"></acronym></th>
<?php
          /** Titel Notiz */
          ?>
            <th class="nobr" align="center"><acronym title="<?php echo $text[405] ?>"><img src="<?php echo URL_TO_IMGDIR;?>/notiz.svg" height="20" alt="<?php echo $text[404]; ?>"></acronym></th>
<?php
      }
    /** Titel Homepage */  ?>
            <th class="nobr" align="center"><acronym title="<?php echo $text[130] ?>"><img src="<?php echo URL_TO_IMGDIR;?>/spielbericht.svg" height="20" alt="<?php echo $text[129]; ?>"></acronym></th>
            <th class="nobr" colspan="<?php echo $breite; ?>" align="center">&nbsp;</th>
          </tr>
<?php
    /** Mannschftsnamen */
      for ($i = 1;$i <= $anzteams;$i++) {
          ?>
          <tr>
            <td class="nobr">
              <input class="lmo-formular-input" type="text" name="xteams<?php echo $i; ?>" size="32" maxlength="64" value="<?php echo htmlspecialchars($teams[$i]); ?>" onChange="dolmoedit()">
              <input class="lmo-formular-input" type="text" name="xteamm<?php echo $i; ?>" size="12" maxlength="12" value="<?php echo htmlspecialchars($teamm[$i]); ?>" onChange="dolmoedit()">
              <input class="lmo-formular-input" type="text" name="xteamk<?php echo $i; ?>" size="5" maxlength="5" value="<?php echo htmlspecialchars($teamk[$i]); ?>" onChange="dolmoedit()">
              &nbsp;
            </td>
<?php
            if ($lmtype == 0) {
                ?>
            <td class="lmoBackMarkierung nobr" align="center">
              <input class="lmo-formular-input" type="text" name="xstrafp<?php echo $i; ?>" size="1" maxlength="4" value="<?php echo (-1) * $strafp[$i]; ?>" onChange="dolmoedit()">
<?php
                    if ($minus == 2) {
                        ?>
              : <input class="lmo-formular-input" type="text" name="xstrafm<?php echo $i; ?>" size="1" maxlength="4" value="<?php echo (-1) * $strafm[$i]; ?>" onChange="dolmoedit()">
<?php
                    }
                echo $namepkt;
                ?>
            </td>

            <td class="nobr" align="center">
                <input class="lmo-formular-input" type="text" name="xtorkorrektur1<?php echo $i; ?>" size="1" maxlength="4" value="<?php echo (-1) * $torkorrektur1[$i]; ?>" onChange="dolmoedit()">
              : <input class="lmo-formular-input" type="text" name="xtorkorrektur2<?php echo $i; ?>" size="1" maxlength="4" value="<?php echo (-1) * $torkorrektur2[$i]; ?>" onChange="dolmoedit()">
              <?php echo $nametor;?>
            </td>
            <td class="nobr" align="center">

                <input class="lmo-formular-input" type="text" name="xstrafdat<?php echo $i; ?>" size="2" maxlength="2" value="<?php echo $strafdat[$i]; ?>" onChange="dolmoedit()">
              &nbsp;
            </td>

<?php
            }
          if ($lmtype == 0) {
              ?>
            <td class="nobr" align="center">
              <label class="lmo-switch" title="<?php echo $text[5070]; ?>"><input type="checkbox" name="xteamann<?php echo $i; ?>" value="1"<?php echo !empty($teamann[$i]) ? ' checked' : ''; ?> onChange="dolmoedit()"><span></span></label>
            </td>
            <td class="nobr" align="center">
              <textarea id="n<?php echo $i?>" class="lmo-formular-input" name="xteamn<?php echo $i; ?>" tabindex="<?php echo $i;?>13" cols="20" rows="3" maxlength="1000" onChange="dolmoedit()"><?php echo htmlspecialchars($teamn[$i]); ?></textarea>
<?php
                    if (trim($teamn[$i]) == '') {
                        ?>
              <script type="text/javascript">document.getElementById('n<?php echo $i?>').style.display='none';document.write('<a href="#" onClick="this.style.display=\'none\';document.getElementById(\'n<?php echo $i?>\').style.display=\'inline\';return false;">+</a>');</script>
<?php
                    }
              ?>
            </td>
<?php
          }
          /** Mannschafts URL/Homepage */
          ?>
            <td class="nobr" align="center">
              <input id="h<?php echo $i?>" class="lmo-formular-input" type="text" name="xteamu<?php echo $i; ?>" tabindex="<?php echo $i;?>14" size="30" maxlength="255" value="<?php echo htmlentities($teamu[$i]); ?>" onChange="dolmoedit()">
<?php
                if (trim($teamu[$i]) == '') {
                    ?>
              <script type="text/javascript">document.getElementById('h<?php echo $i?>').style.display='none';document.write('<a href="#" onClick="this.style.display=\'none\';document.getElementById(\'h<?php echo $i?>\').style.display=\'inline\';return false;">+</a>');</script>
<?php
                }
          ?>
            </td>
<?php
              if ($lmtype == 0) {
                  /** Mannschaft löschen */
                  ?>
            <td class="nobr">
              <a href='<?php echo $addz . $i; ?>' onclick="return dteamlmolink(this.href,'<?php echo $teams[$i]; ?>');" title="<?php echo $text[334]; ?>">
                <img src="<?php echo URL_TO_IMGDIR . '/delete.svg'?>" height="18" alt="<?php $text[333];?>" border="0">
              </a>
            </td>
<?php
              }
          /** Mannschaftswappen */
          ?>
            <td class="nobr"><?php echo HTML_icon($teams[$i], 'teams', 'small', " alt=''");?></td>
            <td class="nobr"><?php echo HTML_icon($teams[$i], 'teams', 'big', " alt=''");?></td>
          </tr>
<?php
      }
    ?>
          <tr>
            <td class="nobr" colspan="<?php echo $breite; ?>" align="right">
              <input title="<?php echo $text[114] ?>" class="lmo-formular-button" type="submit" name="best" value="<?php echo $text[132]; ?>">
            </td>
<?php
        if ($lmtype == 0) {
            ?>
            <td class="nobr" colspan="<?php echo $breite; ?>">
              <a href='<?php echo $addz; ?>-1' onclick="return ateamlmolink(this.href);" title="<?php echo $text[337]; ?>"><?php echo $text[336]; ?></a>
            </td>
<?php
        }
    ?>
          </tr>
        </table>
      </form>
    </td>
  </tr>
<?php
        if ($lmtype == 0) {
            if ($team != '') {
                ?>
  <tr>
    <td class="nobr">
      <a href="<?php echo $addr?>-3" onclick="return chklmolink();" title="<?php echo $text[339]?>"><?php echo $text[338]?></a>
    </td>
  </tr>
<?php
            }
        }
    ?>
</table>
<?php
}
?>