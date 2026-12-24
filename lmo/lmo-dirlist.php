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

$todo = isset($_GET['todo']) && $_GET['todo'] != '' ? $_GET['todo'] : (isset($_GET['file']) && $_GET['file'] != '' ? 'edit' : '');
$addi = $_SERVER['PHP_SELF'] . '?todo=' . $todo . '&amp;file=';

// Nur bekannte Sortierungen zulassen (Anfrage-Werte können sonst Arrays oder beliebige Texte sein)
$valid_liga_sort = ['liga_name', 'file_name', 'file_date'];
$valid_liga_sort_direction = ['asc', 'desc'];
$_SESSION['liga_sort'] = (isset($_REQUEST['liga_sort']) && in_array($_REQUEST['liga_sort'], $valid_liga_sort, true))
    ? $_REQUEST['liga_sort']
    : (in_array($liga_sort, $valid_liga_sort, true) ? $liga_sort : 'liga_name');
$_SESSION['liga_sort_direction'] = (isset($_REQUEST['liga_sort_direction']) && in_array($_REQUEST['liga_sort_direction'], $valid_liga_sort_direction, true))
    ? $_REQUEST['liga_sort_direction']
    : (in_array($liga_sort_direction, $valid_liga_sort_direction, true) ? $liga_sort_direction : 'asc');
$subdir = lmo_clean_subdir($subdir);
$verz = substr($dirliga . $subdir, -1) == '/' ? @opendir(substr(PATH_TO_LMO . '/' . $dirliga . $subdir, 0, -1)) : @opendir(PATH_TO_LMO . '/' . $dirliga . $subdir);
if ($verz === false) {
    // Unterverzeichnis existiert nicht (z.B. manipulierter Aufruf): statt Warnung/Fehler einfach das Hauptverzeichnis der Ligen anzeigen.
    $subdir = '';
    $verz = @opendir(substr($dirliga, -1) == '/' ? substr(PATH_TO_LMO . '/' . $dirliga, 0, -1) : PATH_TO_LMO . '/' . $dirliga);
    if ($verz === false) {
        // Ligaverzeichnis aus der cfg.txt gibt es nicht: Hinweis statt Fehlermeldung
        echo '<p class="error">' . htmlspecialchars($text[5074] . ' ' . $dirliga) . '</p>';
    }
}
$liga_counter = 0;
$unbenannte_liga_counter = 0;
$ligadatei = [];
while ($verz !== false && ($files = readdir($verz))) {
    if (strtolower(substr($files, -4)) == '.l98') {
        $sekt = '';
        $datei = fopen(PATH_TO_LMO . '/' . $dirliga . $subdir . $files, 'rb');
        if ($datei && check_hilfsadmin($files)) {
            $ligadatei[$liga_counter]['file_date'] = filemtime(PATH_TO_LMO . '/' . $dirliga . $subdir . $files);  //Datum
            $ligadatei[$liga_counter]['file_name'] = $files;
            $ligadatei[$liga_counter]['liga_name'] = '';                //Liganame
            $ligadatei[$liga_counter]['aktueller_spieltag'] = '';       //Aktueller Spieltag
            $ligadatei[$liga_counter]['anz_teams'] = '';                //Anzahl der Mannschaften
            $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[2];  //Spieltag oder Pokalrunde
            while (!feof($datei)) {
                $zeile = fgets($datei, 1000);
                $zeile = trim($zeile);
                if ((substr($zeile, 0, 1) == '[') && (substr($zeile, -1) == ']')) {  //Sektion
                    $sekt = substr($zeile, 1, -1);
                } elseif ((strpos($zeile, '=') !== false) && (substr($zeile, 0, 1) != ';') && ($sekt == 'Options')) {  //Wert
                    $option = explode('=', $zeile, 2);
                    $option_name = $option[0];
                    $option_wert = isset($option[1]) ? $option[1] : '';
                    if ($option_name == 'Name') {
                        $ligadatei[$liga_counter]['liga_name'] = $option_wert;
                    }
                    if ($option_name == 'Actual') {
                        $ligadatei[$liga_counter]['aktueller_spieltag'] = $option_wert;
                    }
                    if ($option_name == 'Teams') {
                        $ligadatei[$liga_counter]['anz_teams'] = $option_wert;
                    }
                    if ($option_name == 'Type') {
                        if ($option_wert == '1') {
                            $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[370];
                        }
                    }
                    //Alle benötigten Werte gefunden -> Abbruch
                    if ($ligadatei[$liga_counter]['liga_name'] != '' && $ligadatei[$liga_counter]['aktueller_spieltag'] != '' && $ligadatei[$liga_counter]['anz_teams'] != '') {
                        break;
                    }
                }
            }
            fclose($datei);
            if ($ligadatei[$liga_counter]['liga_name'] == '') {
                $unbenannte_liga_counter++;
                $ligadatei[$liga_counter]['liga_name'] = $text[507] . ' ' . $unbenannte_liga_counter;
            }
            if ($ligadatei[$liga_counter]['aktueller_spieltag'] != '') {
                if ($ligadatei[$liga_counter]['rundenbezeichnung'] != $text[2]) {  //Pokal
                    $t5 = strlen(decbin($ligadatei[$liga_counter]['anz_teams']));
                    $Number_of_teams = $ligadatei[$liga_counter]['anz_teams'];
                    switch ($ligadatei[$liga_counter]['aktueller_spieltag']) {
                        case ($t5):
                            if ($Number_of_teams == 24) {  // Falls das KO-Turnier mit 24 Mannschaften erstellt wurde - Finale
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[374];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            }
                            break;
                        case ($t5 - 1):
                            if ($Number_of_teams == 24) {  // Falls das KO-Turnier mit 24 Mannschaften erstellt wurde - vierte Runde (Halbfinale)
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[373];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            } else {
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[374];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            }
                            break;
                        case ($t5 - 2):
                            if ($Number_of_teams == 24) {  // Falls das KO-Turnier mit 24 Mannschaften erstellt wurde - dritte Runde (Viertelfinale)
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[372];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            } else {
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[373];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            }
                            break;
                        case ($t5 - 3):
                            if ($Number_of_teams == 24) {  // Falls das KO-Turnier mit 24 Mannschaften erstellt wurde - zweite Runde (Achtelfinale)
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[371];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            } else {
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[372];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            }
                            break;
                        case ($t5 - 4):
                            if ($Number_of_teams == 24) {  // Falls das KO-Turnier mit 24 Mannschaften erstellt wurde - erste Runde (Runde 1)
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[370];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '1';
                            } else {
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[371];
                                $ligadatei[$liga_counter]['aktueller_spieltag'] = '';
                            }
                            break;
                    }
                }
            } else {
                $ligadatei[$liga_counter]['rundenbezeichnung'] = '';
            }
            $liga_counter++;
        }
    }
}
if ($verz !== false) {
    closedir($verz);
}

usort($ligadatei, 'cmp');
if (isset($_SESSION['liga_sort_direction']) && $_SESSION['liga_sort_direction'] == 'desc') {
    $ligadatei = array_reverse($ligadatei);
} ?>

<script type="text/javascript" src="<?php echo URL_TO_LMO; ?>/js/sortable/sortabletable.js"></script>
<script type="text/javascript" src="<?php echo URL_TO_LMO; ?>/js/sortable/limSortFunctions.js"></script>
<table id="ligaliste" class="lmoInner" cellspacing="0" width="99%">
  <thead>
    <tr>
      <th></th>
      <th class="nobr" align="left" title="<?php echo $text[525] . ' ' . $text[529] . ' ' . $text[526]; ?>">
        <noscript><a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=liga_name&amp;liga_sort_direction=asc" title="<?php echo $text[527] . ' ' . $text[525] . ' ' . $text[529] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="8" height="7" border="0" alt="&and;"></a> <?php echo $text[529]; ?> <a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=liga_name&amp;liga_sort_direction=desc" title="<?php echo $text[528] . ' ' . $text[525] . ' ' . $text[529] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="8" height="7" border="0" alt="&or;"></a></noscript>
        <script type="text/javascript">document.write('<?php echo $text[529]; ?>');</script>
      </th>
<?php
if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] > 0) { ?>
      <th class="nobr" align="left" title="<?php echo $text[525] . ' ' . $text[531] . ' ' . $text[526] ?>">
        <noscript><a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=file_name&amp;liga_sort_direction=asc" title="<?php echo $text[527] . ' ' . $text[525] . ' ' . $text[531] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="8" height="7" border="0" alt="&and;"></a> <?php echo $text[531]; ?> <a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=file_name&amp;liga_sort_direction=desc" title="<?php echo $text[528] . ' ' . $text[525] . ' ' . $text[531] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="8" height="7" border="0" alt="&or;"></a></noscript>
        <script type="text/javascript">document.write('<?php echo $text[531]; ?>');</script>
      </th>
<?php
} ?>
      <th class="nobr" align="left" title="<?php echo $text[525] . ' ' . $text[2] . '/' . $text[370] . ' ' . $text[526]; ?>">
        <noscript><a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=aktueller_spieltag&amp;liga_sort_direction=asc" title="<?php echo $text[527] . ' ' . $text[525] . ' ' . $text[2] . '/' . $text[370] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="8" height="7" border="0" alt="&and;"></a> <?php echo $text[2] . '/' . $text[370]; ?> <a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=aktueller_spieltag&amp;liga_sort_direction=desc" title="<?php echo $text[528] . ' ' . $text[525] . ' ' . $text[2] . '/' . $text[370] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="8" height="7" border="0" alt="&or;"></a></noscript>
        <script type="text/javascript">document.write('<?php echo $text[2] . '/' . $text[370]; ?>');</script>
      </th>
      <th class="nobr" align="left" title="<?php echo $text[525] . ' ' . $text[530] . ' ' . $text[526]; ?>">
        <noscript><a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=file_date&amp;liga_sort_direction=asc" title="<?php echo $text[527] . ' ' . $text[525] . ' ' . $text[530] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="8" height="7" border="0" alt="&and;"></a> <?php echo $text[530]; ?> <a href="<?php echo $_SERVER['PHP_SELF']; ?>?liga_sort=file_date&amp;liga_sort_direction=desc" title="<?php echo $text[528] . ' ' . $text[525] . ' ' . $text[530] . ' ' . $text[526]; ?>"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="8" height="7" border="0" alt="&or;"></a></noscript>
        <script type="text/javascript">document.write('<?php echo $text[530]; ?>');</script>
      </th>
    </tr>
  </thead>
  <tbody>
<?php
foreach ($ligadatei as $liga) { ?>
    <tr onMouseOver="this.className='lmoBackMarkierung';" onMouseOut="this.className=''">
      <td class="nobr" align="center"><?php echo HTML_icon(strBeforChar(basename($liga['file_name']), '.'), 'liga', 'small', 'alt=""', '');?></td>
      <td class="nobr" align="left"><a href="<?php echo $addi . lmo_url_path($subdir . $liga['file_name']); ?>"><?php echo htmlspecialchars($liga['liga_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false); ?></a></td>
<?php
    if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] > 0) { ?>
      <td class="nobr" align="left"><?php echo $liga['file_name']; ?> &nbsp;</td>
<?php
    } ?>
      <td class="nobr" align="left"><?php echo $liga['rundenbezeichnung'] . ' ' . $liga['aktueller_spieltag'];?> &nbsp;</td>
      <td class="nobr" align="left"><!--<?php echo filemtime(PATH_TO_LMO . '/' . $dirliga . $subdir . $liga['file_name']); ?>--><?php echo date($defdateformat, filemtime(PATH_TO_LMO . '/' . $dirliga . $subdir . $liga['file_name'])); ?></td>
    </tr>
<?php
}
if ($liga_counter == 0) {
    echo '<td colspan="5">[' . $text[223] . ']</td>';
} ?>

</tbody>
</table>
<script type="text/javascript">
  var ligaTable = new SortableTable(document.getElementById("ligaliste"),<?php
if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] > 0) {
    $sortprojection = ['liga_name' => 1, 'file_name' => 2, 'aktueller_spieltag' => 3, 'file_date' => 4, 'asc' => 0, 'desc' => 1];?>
                  ["None", "CaseInsensitiveString", "CaseInsensitiveString", "RoundSort", "timeStamp"]);<?php
} else {
    $sortprojection = ['liga_name' => 1, 'file_name' => -1, 'aktueller_spieltag' => 2, 'file_date' => 3, 'asc' => 0, 'desc' => 1];?>
                  ["None", "CaseInsensitiveString", "RoundSort", "timeStamp"]);<?php
}

if (isset($_SESSION['liga_sort']) && isset($_SESSION['liga_sort_direction'])) {
    if (isset($sortprojection[$_SESSION['liga_sort']], $sortprojection[$_SESSION['liga_sort_direction']]) && $sortprojection[$_SESSION['liga_sort']] >= 0) {
        echo 'ligaTable.sort(' . $sortprojection[$_SESSION['liga_sort']] . ',' . $sortprojection[$_SESSION['liga_sort_direction']] . ');';
    }
} else {
    if (isset($sortprojection[$lmo_liga_sort], $sortprojection[$lmo_liga_sort_direction]) && $sortprojection[$lmo_liga_sort] >= 0) {
        echo 'ligaTable.sort(' . $sortprojection[$lmo_liga_sort] . ', ' . $sortprojection[$lmo_liga_sort_direction] . ');';
    }
} ?>
</script>
<?php
function cmp($a1, $a2)
{
    // PHP8-Fix: Schluessel in BEIDEN Eintraegen pruefen, fehlende Werte als '' behandeln
    $sort = (isset($_SESSION['liga_sort']) && isset($a1[$_SESSION['liga_sort']]) && isset($a2[$_SESSION['liga_sort']])) ? $_SESSION['liga_sort'] : 'liga_name';
    $a1[$sort] = $a1[$sort] ?? '';
    $a2[$sort] = $a2[$sort] ?? '';
    if (is_numeric($a1[$sort]) && is_numeric($a2[$sort])) {  //Numerischer Vergleich
        if ($a2[$sort] == $a1[$sort]) {
            return 0;
        }
        return ($a1[$sort] > $a2[$sort]) ? 1 : -1;
    } else { //Stringvergleich
        $a1[$sort] = strtr($a1[$sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
        $a2[$sort] = strtr($a2[$sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
        return strnatcasecmp($a1[$sort], $a2[$sort]);
    }
}
?>