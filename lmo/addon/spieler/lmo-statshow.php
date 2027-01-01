<?php
/* Liga Manager Online 4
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

require_once(__DIR__ . '/../../init.php');

//Konfiguration laden
require(PATH_TO_ADDONDIR . '/spieler/lmo-statloadconfig.php');

$sort = isset($_GET['sort']) ? $_GET['sort'] : $spieler_standard_sortierung;
$begin = isset($_GET['begin']) ? $_GET['begin'] : 0;
$direction = isset($_GET['direction']) ? $_GET['direction'] : $spieler_standard_richtung;
$team = !empty($_GET['team']) && is_string($_GET['team']) ? urldecode($_GET['team']) : '';

if (!isset($filename)) {
    $filename = $_GET['file'];
}

if (is_readable($filename) && $filepointer = fopen($filename, 'rb')) {
    $spalten = [];                                            // Spaltenbezeichnung
    $data = [];                                               // Daten
    $typ = [];                                                // Spaltentyp (true=String)
    $spalten = fgetcsv($filepointer, separator: '#', escape: '');  // Zeile mit Spaltenbezeichnern
    $formel = false;
    for ($i = 0; $i < count($spalten); $i++) {
        if (str_contains($spalten[$i], '*_*-*')) {
            $formel = true;
            $spalten[$i] = substr($spalten[$i], 0, strlen($spalten[$i]) - 5);
        }
        if (spieler_ist_vereinsspalte($spalten[$i])) {
            $vereinsspalte = $i;
        }
    }
    if ($formel) {
        fgetcsv($filepointer, separator: '#', escape: '');
    }  // Zeile mit Formeln

    $linkspalte = spieler_linkspalte_suchen($spalten);      // Linkunterstützung aktiviert?

    // Parameter aus der URL und der Konfiguration absichern (Spalte, Richtung, Startposition)
    $sort = (int)$sort;
    if ($sort < 0 || $sort >= count($spalten)) {
        $sort = 0;
    }
    $direction = ((int)$direction == 1) ? 1 : 0;
    $begin = max(0, (int)$begin);

    // Für Links und die Ausgabe aufbereitete Werte
    $file_url = rawurlencode((string)$file);
    $action_url = rawurlencode((string)$action);
    $team_url = rawurlencode($team);
    $spalten_h = array_map(function ($wert) {
        return htmlspecialchars((string)$wert, ENT_QUOTES, 'UTF-8', false);
    }, $spalten);
    $stat_h = function ($wert) {
        return htmlspecialchars((string)$wert, ENT_QUOTES, 'UTF-8', false);
    };
    // Spielerlinks nur relativ oder mit http:// bzw. https:// zulassen (kein javascript: o.ä.)
    $stat_url = function ($url) {
        $url = trim((string)$url);
        if (preg_match('~[\\x00-\\x1F\\x7F]~', $url) === 1 || (preg_match('~^[a-z][a-z0-9+.\\-]*:~i', $url) === 1 && preg_match('~^https?://~i', $url) !== 1)) {
            return '';
        }
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8', false);
    };

    $zeile = 0;
    while ($data[$zeile] = fgetcsv($filepointer, separator: '#', escape: '')) {

        if ((isset($vereinsspalte) && isset($data[$zeile][$vereinsspalte]) && $spieler_vereinsweise_anzeigen == 1 && $team == $data[$zeile][$vereinsspalte]) || $team == '') {
            for ($i = 0; $i < count($data[$zeile]); $i++) {
                if (!is_numeric($data[$zeile][$i])) {
                    $typ[$i] = true;
                }
            }
            $zeile++;
        } else {
            array_pop($data);
        }
    }
    array_pop($data);
    if ($spieler_nullwerte_anzeigen == 0 && !isset($typ[$sort])) {
        $data = array_filter($data, 'filterNullwerte');
    }  // Nullwerte ausfiltern
    if ($direction == 1) {
        if (!isset($typ[$sort])) {
            usort($data, 'cmpInt');
        } else {
            usort($data, 'cmpStr2');
        }
    } else {
        if (!isset($typ[$sort])) {
            usort($data, 'cmpInt2');
        } else {
            usort($data, 'cmpStr');
        }
    }

    $spaltenzahl = count($spalten);

    if ($begin >= $zeile) {
        $begin = 0;
    }
    if ($begin + $spieler_anzeige_pro_seite > $zeile) {
        $maxdisplay = $zeile - $begin;
    } else {
        $maxdisplay = $spieler_anzeige_pro_seite;
    }
    if ($spieler_anzeige_pro_seite <= 0) {
        $maxdisplay = $zeile;
        $begin = 0;
    }
    ?>

<table class="lmoMiddle lmo-stats">
  <tr>
<?php
        if ($spieler_vereinsweise_anzeigen == 1) { ?>
    <td valign="top" align="center">
      <table class="lmoMenu">
        <tr>
          <td align="right" class="nobr"><?php
            if ($team != '') { ?>
            <a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=0&amp;sort=$sort&amp;direction=$direction";?>"><?php
            }
            echo $text['spieler'][51];
            if ($team != '') { ?></a><?php
            }?>
          </td>
          <td align="right">333
          </td>
        </tr><?php
            //Vereinsspalte
            for ($i = 0; $i < count($teams) - 1; $i++) {
                $teams[$i] = stripslashes($teams[$i]);?>
        <tr>
          <td align="right" class="nobr"><?php
                if ($teams[$i] != $team) { ?>
            <a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=0&amp;sort=$sort&amp;direction=$direction&amp;team=" . rawurlencode($teams[$i]);?>"><?php
                }
                echo $teamk[$i];
                if ($teams[$i] != $team) { ?></a><?php
                }?>
          </td>
          <td align="right"><?php echo HTML_icon($teams[$i], 'teams', 'small', ' alt=""'); ?></td>
        </tr><?php
            }?>
      </table>
    </td><?php
        }?>
    <td valign="top" class="lmo-stats-main">
      <table id="stats" class="lmoInner" cellpadding="0" cellspacing="1" border="0">
        <thead>
          <tr>
            <th></th>
            <th></th>
<?php
        for ($i = 0; $i < $spaltenzahl; $i++) {
            if (!spieler_ist_linkspalte($spalten[$i])) {
                ?>
            <th class="nobr" align="center"><?php
                            if ($spieler_extra_sortierspalte == 0) {
                                ?><a href="<?php
                                echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=0&amp;sort=$i&amp;direction=1&amp;team=$team_url";?>" title="<?php echo $text['spieler'][36] . ' ' . $spalten_h[$i] . ' ' . $text['spieler'][48] . ' ' . $text['spieler'][37];?>"><img title="<?php echo $text['spieler'][48];?>" border="0" src="<?php echo URL_TO_IMGDIR . '/downsimple.png';?>" width="10" alt="&or;"></a><?php
                            } //Anfang der Suche nach Bildern für die Spaltenüberschriften
                $spaltenIcon = HTML_spielerSpaltenIcon($spalten[$i], $spalten_h[$i]);
                if ($spaltenIcon != '') {
                    echo '&nbsp;<abbr title="' . $spalten_h[$i] . '">' . trim($spaltenIcon) . '</abbr>&nbsp;';
                } else {
                    echo '&nbsp;' . $spalten_h[$i] . '&nbsp;';
                } //Ende der Suche nach Bildern für die Spaltenüberschriften
                if ($spieler_extra_sortierspalte == 0) {
                    ?><a href="<?php
                    echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=0&amp;sort=$i&amp;direction=0&amp;team=$team_url";?>" title="<?php echo $text['spieler'][36] . ' ' . $spalten_h[$i] . ' ' . $text['spieler'][47] . ' ' . $text['spieler'][37];?>"><img title="<?php echo $text['spieler'][47];?>" border="0" src="<?php echo URL_TO_IMGDIR . '/upsimple.svg';?>" width="10" alt="&and;"></a><?php
                }?></th>
<?php
            }
        }?>
          </tr>
        </thead>
<?php
        if ($spieler_anzeige_pro_seite > 0) { ?>
        <tfoot>
          <tr>
            <th colspan="<?php echo $spaltenzahl + 2;?>" align="center"><?php
            if ($begin == 0) {
            } elseif (($newbegin = $begin - $spieler_anzeige_pro_seite) >= 0) {
                ?><a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=$newbegin&amp;sort=$sort&amp;direction=$direction&amp;team=$team_url";?>">&lt;&lt;&nbsp;<?php echo $text['spieler'][16];?></a><?php
            } else {
                ?><a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=0&amp;sort=$sort&amp;direction=$direction&amp;team=$team_url";?>">&lt;&lt;&nbsp;<?php echo $text['spieler'][16];?></a><?php
            }
            $newbegin = 0;
            ?>&nbsp;|&nbsp;<a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=$newbegin&amp;sort=$sort&amp;direction=$direction&amp;team=$team_url";?>"><?php echo $text['spieler'][17];?>&nbsp;<?php echo $spieler_anzeige_pro_seite;?></a>&nbsp;|&nbsp;<?php
            if (($newbegin = $begin + $maxdisplay) < $zeile) {
                ?><a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=$newbegin&amp;sort=$sort&amp;direction=$direction&amp;team=$team_url";?>"><?php echo $text['spieler'][15];?>&nbsp;&gt;&gt;</a><?php
            }?></th>
          </tr>
        </tfoot>
<?php
        }?>
        <tbody><?php
        for ($j1 = $begin; $j1 < $begin + $maxdisplay; $j1++) { ?>

          <tr>
            <?php
            for ($j2 = 0; $j2 < $spaltenzahl; $j2++) {
                $data[$j1][$j2] = stripslashes($data[$j1][$j2]);
                if ($j2 == $sort) {
                    $stat_class = ' class="lmoBackMarkierung nobr"';
                } else {
                    $stat_class = ' class="nobr"';
                }
                if ($j2 == 0) {
                    ?><td align="right" class="lmoBackMarkierung"><strong><?php
                    if (!isset($data[$j1 - 1][$sort]) || $data[$j1][$sort] !== $data[$j1 - 1][$sort] && $j1 != $begin) {
                        echo ($j1 + 1) . '. ';
                    }

                    if ($j1 > 0 && $j1 == $begin) {
                        for ($x = $begin - 1; $x >= 0; $x--) {
                            if ($data[$x][$sort] != $data[$j1][$sort]) {
                                echo ($x + 2) . '. ';
                                break;
                            }
                            if ($x == 0) {
                                echo '1. ';
                            }
                        }
                    }?></strong></td>
            <td align="left" class="lmoBackMarkierung"><?php
                    //Spielerbild
                    $spielerFoto = HTML_spielerFoto($data[$j1][$j2], $spieler_foto_hoehe, $spielerFotoUrl);
                    if ($spielerFoto != '') {
                        // Klick auf das Foto: Vergrößerung im Overlay (ohne JavaScript öffnet der Link das Bild direkt)
                        $spielerFotoOverlay = true;
                        $spielerFotoName = htmlspecialchars($data[$j1][$j2], ENT_QUOTES, 'UTF-8');
                        $spielerFoto = '<a href="' . htmlspecialchars($spielerFotoUrl, ENT_QUOTES, 'UTF-8') . '" class="lmoSpielerFoto" data-name="' . $spielerFotoName . '" title="' . $spielerFotoName . '">' . trim($spielerFoto) . '</a>';
                    }
                    echo $spielerFoto . '</td>';
                }

                //Vereinslinks
                if (spieler_ist_vereinsspalte($spalten[$j2])) {
                    echo '
            <td' . $stat_class . ' align="left">';
                    $pos = array_search($data[$j1][$j2], $teamu);
                    // Gibt es ein Vereinslogo, wird nur das Logo gezeigt (der Vereinsname steht im Tooltip), sonst der Vereinsname
                    $vereinsname = $stat_h($data[$j1][$j2]);
                    $vereinslogo = trim(HTML_icon($data[$j1][$j2], 'teams', 'small'));
                    if ($vereinslogo != '') {
                        echo str_replace('<img ', '<img alt="' . $vereinsname . '" title="' . $vereinsname . '" ', $vereinslogo) . '&nbsp;</td>';
                    } else {
                        echo str_replace(' ', '&nbsp;', $vereinsname) . '&nbsp;</td>';
                    }
                    if (!empty($pos) && $teamu[$pos] != '' && $urlt == 1) {
                        echo '<a href="' . htmlspecialchars(lmo_team_url($teamu[$pos])) . '" target="_blank" title="' . $text[46] . '"><img border="0" width="11" src="' . URL_TO_IMGDIR . '/url.svg" alt="' . $spalten_h[$i] . '" title="' . $text[46] . '"></a></td>';
                    }

                    //Spielerlinks
                } elseif ($j2 == 0 && !is_null($linkspalte) && $linkspalte !== false && $data[$j1][$linkspalte] != $text['spieler'][43]) {
                    echo '
            <td' . $stat_class . ' align="left">&nbsp;' . $stat_h($data[$j1][$j2]);
                    if ($stat_url($data[$j1][$linkspalte]) !== '') {
                        echo '<a href="' . $stat_url($data[$j1][$linkspalte]) . '" title="' . $text['spieler'][34] . '"><img border="0" width="11" src="' . URL_TO_IMGDIR . '/url.svg" alt="' . $text[564] . '"></a>';
                    }
                    echo '</td>';

                    //sonst. Spalten
                } elseif (!spieler_ist_linkspalte($spalten[$j2])) {
                    if (is_numeric($data[$j1][$j2])) {
                        echo '
            <td' . $stat_class . ' align="center">';
                    } else {
                        echo '
            <td' . $stat_class . ' align="left">';
                    }
                    echo '&nbsp;' . str_replace(' ', '&nbsp;', $stat_h($data[$j1][$j2])) . '&nbsp;</td>';
                }
            }
            ?>
          </tr><?php
        }?>

        </tbody>
      </table>
    </td>
<?php
        if ($spieler_extra_sortierspalte == 1) { ?>
    <td valign="top" align="center">
      <table class="lmoMenu">
        <tr>
          <td class="lmost4"><?php echo $text['spieler'][13];?></td>
        </tr>
<?php
            for ($i = 0;$i < $spaltenzahl;$i++) { ?>
        <tr>
          <td class="nobr"><a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=$begin&amp;sort=$i&amp;direction=1&amp;team=$team_url";?>">
              <img title="<?php echo $text['spieler'][48];?>" border="0" src="<?php echo URL_TO_IMGDIR . '/downsimple.svg';?>" alt="&or;" width="10"></a>
                 <?php echo $spalten_h[$i] . "\n";?>
              <a href="<?php echo $_SERVER['PHP_SELF'] . "?file=$file_url&amp;action=$action_url&amp;begin=$begin&amp;sort=$i&amp;direction=0&amp;team=$team_url";?>">
              <img title="<?php echo $text['spieler'][47];?>" border="0" src="<?php echo URL_TO_IMGDIR . '/upsimple.svg';?>" alt="&and;" width="10"></a>
          </td>
        </tr>
<?php
            }?>
      </table>
    </td>
<?php
        }?>
  </tr>
</table>
<table width="99%">
  <tr>
    <td align="center">
      <a href="<?php echo URL_TO_ADDONDIR . "/spieler/lmo-statprint.php?file=$file_url&amp;begin=$begin&amp;sort=$sort&amp;direction=$direction&amp;team=$team_url";?>"><?php echo $text['spieler'][56];?></a>
    </td><?php
        if ($spieler_anzeige_pro_seite != 0) { ?>
    <td align="center">
      <a href="<?php echo URL_TO_ADDONDIR . "/spieler/lmo-statprint.php?file=$file_url&amp;sort=$sort&amp;direction=$direction&amp;team=$team_url";?>"><?php echo $text['spieler'][57];?></a>
    </td>
<?php
        }?>
  </tr>
</table><?php
    if (!empty($spielerFotoOverlay)) { ?>

<style>
.lmoSpielerFoto { cursor: zoom-in; }
.lmoSpielerFotoOverlay { position: fixed; inset: 0; z-index: 10000; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.6em; padding: 1em; box-sizing: border-box; background: rgba(0, 0, 0, 0.85); cursor: zoom-out; }
.lmoSpielerFotoOverlay img { max-width: 92vw; max-height: 80vh; width: auto; height: auto; border-radius: 4px; box-shadow: 0 0 24px rgba(0, 0, 0, 0.6); }
.lmoSpielerFotoOverlay span { font-family: Arial, Helvetica, sans-serif; color: #fff; font-size: 1.3em; font-weight: bold; text-align: center; }
.lmoSpielerFotoOverlay button { position: absolute; top: 0.4em; right: 0.6em; border: 0; background: none; color: #fff; font-size: 2em; line-height: 1; cursor: pointer; }
</style>
<script>
(function () {
    var overlay = null;
    function close() {
        if (overlay) {
            overlay.parentNode.removeChild(overlay);
            overlay = null;
        }
    }
    document.addEventListener('click', function (event) {
        var link = event.target.closest ? event.target.closest('a.lmoSpielerFoto') : null;
        if (!link) {
            return;
        }
        event.preventDefault();
        close();
        overlay = document.createElement('div');
        overlay.className = 'lmoSpielerFotoOverlay';
        var image = document.createElement('img');
        image.src = link.href;
        image.alt = link.getAttribute('data-name');
        var name = document.createElement('span');
        name.textContent = link.getAttribute('data-name');
        var button = document.createElement('button');
        button.type = 'button';
        button.innerHTML = '&times;';
        overlay.appendChild(button);
        overlay.appendChild(image);
        overlay.appendChild(name);
        overlay.addEventListener('click', close);
        document.body.appendChild(overlay);
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            close();
        }
    });
})();
</script><?php
    }
} else {
    echo getMessage($text['spieler'][14], true);
}

function cmpInt($a1, $a2)
{
    global $sort;
    if ($a2[$sort] == $a1[$sort]) {
        return 0;
    }
    return ($a1[$sort] > $a2[$sort]) ? -1 : 1;
}

function cmpStr($a2, $a1)
{
    global $sort;
    $a1[$sort] = strtr($a1[$sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
    $a2[$sort] = strtr($a2[$sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
    $c = strnatcasecmp($a2[$sort], $a1[$sort]);
    return $c;
}

function cmpInt2($a1, $a2)
{
    global $sort;
    if ($a2[$sort] == $a1[$sort]) {
        return 0;
    }
    return ($a1[$sort] > $a2[$sort]) ? 1 : -1;
}

function cmpStr2($a2, $a1)
{
    global $sort;
    $a1[$sort] = strtr($a1[$sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
    $a2[$sort] = strtr($a2[$sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
    $c = strnatcasecmp($a2[$sort], $a1[$sort]);
    return -1 * $c;
}

function filterNullwerte($a)
{
    global $sort, $zeile;
    if ($a[$sort] == 0) {
        $zeile--;
    }
    return ($a[$sort] != 0);
}
?>
