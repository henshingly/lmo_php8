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

require(__DIR__ . '/../../init.php');
require_once(PATH_TO_ADDONDIR . '/classlib/ini.php');
require_once(PATH_TO_ADDONDIR . '/viewer/viewer_functions.php');
?>
<script src="<?php echo URL_TO_JSDIR;?>/viewer.js" type="text/javascript"></script>
<?php
if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] == 2) {
    $verz = substr($dirliga, -1) == '/' ? opendir(substr(PATH_TO_LMO . '/' . $dirliga, 0, -1)) : opendir(PATH_TO_LMO . '/' . $dirliga);
    $tmpl_verz = substr($dirliga, -1) == '/' ? opendir(substr(PATH_TO_TEMPLATEDIR . '/viewer/', 0, -1)) : opendir(PATH_TO_TEMPLATEDIR . '/viewer/');
    $tmpl_counter = 0;
    while ($t_files = readdir($tmpl_verz)) {
        if (strtolower(substr($t_files, -8)) == '.tpl.php') {
            $tpl_files[$tmpl_counter++] = substr($t_files, 0, -8);
        }
    }
    $liga_counter = 0;
    $unbenannte_liga_counter = 0;
    $ligadatei = [];
    while ($files = readdir($verz)) {
        if (strtolower(substr($files, -4)) == '.l98') {
            $sekt = '';
            $datei = fopen(PATH_TO_LMO . '/' . $dirliga . $files, 'rb');
            if ($datei) {
                $ligadatei[$liga_counter]['file_date'] = filemtime(PATH_TO_LMO . '/' . $dirliga . $files); // Datum
                $ligadatei[$liga_counter]['file_name'] = $files;
                $ligadatei[$liga_counter]['liga_name'] = '';  // Liganame
                $ligadatei[$liga_counter]['anz_teams'] = '';  // Anzahl der Mannschaften
                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[2];  // Spieltag oder Pokalrunde
                while (!feof($datei)) {
                    $zeile = fgets($datei, 1000);
                    $zeile = trim($zeile);
                    if ((substr($zeile, 0, 1) == '[') && (substr($zeile, -1) == ']')) {  // Sektion
                        $sekt = substr($zeile, 1, -1);
                    } elseif ((str_contains($zeile, '=')) && (substr($zeile, 0, 1) != ';') && ($sekt == 'Options')) {  // Wert
                        //elseif ((strpos($zeile, '=') !== false) && (substr($zeile, 0, 1) != ';') && ($sekt == 'Options')) {  // Wert
                        $option = explode('=', $zeile, 2);
                        $option_name = $option[0];
                        $option_wert = isset($option[1]) ? $option[1] : '';
                        if ($option_name == 'Name') {
                            $ligadatei[$liga_counter]['liga_name'] = $option_wert;
                        }
                        if ($option_name == 'Teams') {
                            $ligadatei[$liga_counter]['anz_teams'] = $option_wert;
                        }
                        if ($option_name == 'Type') {
                            if ($option_wert == '1') {
                                $ligadatei[$liga_counter]['rundenbezeichnung'] = $text[370];
                            }
                        } // Alle benötigten Werte gefunden->Abbruch
                        if ($ligadatei[$liga_counter]['liga_name'] != '' && $ligadatei[$liga_counter]['anz_teams'] != '') {
                            break;
                        }
                    }
                }
                fclose($datei);
                if ($ligadatei[$liga_counter]['liga_name'] == '') {
                    $unbenannte_liga_counter++;
                    $ligadatei[$liga_counter]['liga_name'] = $text[507] . ' ' . $unbenannte_liga_counter;
                }
                $liga_counter++;
            }
        }
    }
    closedir($verz);

    // usort($ligadatei, 'cmp');

    isset($_POST['formular1']) ? $form1 = true : $form1 = false;  // Filled out form 1?
    isset($_POST['formular2']) ? $form2 = true : $form2 = false;  // Filled out form 2?
    isset($_POST['formular3']) ? $form3 = true : $form3 = false;  // Filled out form 3?
    // Hilfsfunktion: Einzelnen Konfigurationswert bereinigen (kein ';' wegen der Übergabe als Liste, keine Zeilenumbrüche/Steuerzeichen)
    $viewer_wert = function ($wert, $max = 100) {
        if (!is_string($wert)) {
            return '';
        }
        $wert = preg_replace('~[;\x00-\x1F\x7F]~', ' ', $wert);
        return trim(mb_substr($wert, 0, $max));
    };
    $viewer_post = function ($name) {
        return isset($_POST[$name]) && is_string($_POST[$name]) ? $_POST[$name] : '';
    };
    $viewer_ganzzahl = function ($name) use ($viewer_post) {
        $wert = trim($viewer_post($name));
        return $wert === '' ? '' : (string)max(0, min(3650, (int)$wert));
    };
    if ($form1) {
        $save_file_name = viewer_sicherer_name($viewer_post('dateiname'));
        if ($save_file_name === '') {
            $save_file_name = 'unbenannt';
        }
        $config_array = [];
        $config_array[2] = $viewer_post('modus') === '1' ? 'modus=1' : 'modus=2';
        $config_array[3] = 'anzahl_tage_plus=' . $viewer_ganzzahl('anzahl_tage_plus');
        $config_array[4] = 'anzahl_tage_minus=' . $viewer_ganzzahl('anzahl_tage_minus');
        $config_array[5] = 'anzahl_spieltage_vor=' . $viewer_ganzzahl('anzahl_spieltage_vor');
        $config_array[6] = 'anzahl_spieltage_zurueck=' . $viewer_ganzzahl('anzahl_spieltage_zurueck');
        $config_array[7] = 'datumsformat=' . ($viewer_wert($viewer_post('datumsformat'), 30) !== '' ? $viewer_wert($viewer_post('datumsformat'), 30) : 'd.m.Y');
        $config_array[8] = isset($_POST['heute_highlight']) ? 'heute_highlight=1' : 'heute_highlight=';
        $config_array[9] = isset($_POST['tabelle_verlinken']) ? 'tabelle_verlinken=1' : 'tabelle_verlinken=';
        $config_array[10] = isset($_POST['spielberichte_neues_fenster']) ? 'spielberichte_neues_fenster=1' : 'spielberichte_neues_fenster=';
        $config_array[11] = isset($_POST['mannschaftshomepages_verlinken']) ? 'mannschaftshomepages_verlinken=1' : 'mannschaftshomepages_verlinken=';
        $config_array[12] = 'mannschaftsnamen=' . (in_array($viewer_post('mannschaftsnamen'), ['0', '1', '2'], true) ? $viewer_post('mannschaftsnamen') : '0');
        $config_array[13] = 'titelzeile=' . $viewer_wert($viewer_post('titelzeile'), 200);
        $config_array[14] = 'anstosstermin=' . $viewer_wert($viewer_post('anstosstermin'), 50);
        $config_array[15] = 'template=' . (in_array($viewer_post('template'), isset($tpl_files) ? $tpl_files : [], true) ? $viewer_post('template') : 'standard');
        $config_array[16] = 'uhrzeitformat=' . ($viewer_wert($viewer_post('uhrzeitformat'), 30) !== '' ? $viewer_wert($viewer_post('uhrzeitformat'), 30) : 'H:i');
        $config_array[17] = 'tordummy=' . $viewer_wert($viewer_post('tordummy'), 5);
        $config_array[18] = 'tabellensymbol=' . ($viewer_wert(basename($viewer_post('tabellensymbol')), 60) !== '' ? $viewer_wert(basename($viewer_post('tabellensymbol')), 60) : 'tabelle.svg');
        $config_array[19] = 'spielberichtesymbol=' . ($viewer_wert(basename($viewer_post('spielberichtesymbol')), 60) !== '' ? $viewer_wert(basename($viewer_post('spielberichtesymbol')), 60) : 'bericht.svg');
        $config_array[20] = 'notizsymbol=' . ($viewer_wert(basename($viewer_post('notizsymbol')), 60) !== '' ? $viewer_wert(basename($viewer_post('notizsymbol')), 60) : 'notiz.svg');
        $config_array[21] = 'spieltagtext=' . $viewer_wert($viewer_post('spieltagtext'), 30);
        $config_array[22] = 'cache_refresh=' . $viewer_ganzzahl('cache_refresh');
        $config_array[23] = isset($_POST['favteam_highlight']) ? 'favteam_highlight=1' : 'favteam_highlight=';

        $save_config_array = implode(';', $config_array);
    }
    // Die in den Formularen 2 und 3 als Text weitergereichte Konfiguration erneut prüfen:
    // nur bekannte Schlüssel, Werte ohne Zeilenumbrüche und Steuerzeichen
    $viewer_config_pruefen = function ($roh) use ($viewer_wert) {
        $erlaubt = ['modus', 'anzahl_tage_plus', 'anzahl_tage_minus', 'anzahl_spieltage_vor', 'anzahl_spieltage_zurueck', 'datumsformat', 'heute_highlight', 'tabelle_verlinken', 'spielberichte_neues_fenster', 'mannschaftshomepages_verlinken', 'mannschaftsnamen', 'titelzeile', 'anstosstermin', 'template', 'uhrzeitformat', 'tordummy', 'tabellensymbol', 'spielberichtesymbol', 'notizsymbol', 'spieltagtext', 'cache_refresh', 'favteam_highlight'];
        $ergebnis = [];
        if (!is_string($roh)) {
            return $ergebnis;
        }
        foreach (explode(';', $roh) as $zeile) {
            $teile = explode('=', $zeile, 2);
            $schluessel = trim($teile[0]);
            if (in_array($schluessel, $erlaubt, true) && !isset($ergebnis[$schluessel])) {
                $ergebnis[$schluessel] = $schluessel . '=' . $viewer_wert(isset($teile[1]) ? $teile[1] : '', 200);
            }
        }
        return array_values($ergebnis);
    };

    $z = 1;
    foreach ($ligadatei as $liga) {
        $ligennamen[$z] = $liga['liga_name'];
        $ligenfile[$z] = $liga['file_name'];
        $ligenteams[$z] = $liga['anz_teams'];
        $z++;
    }

    if (isset($_POST['B2'])) {
        $save_file_name = viewer_sicherer_name($viewer_post('dateiname'));
        if ($save_file_name === '') {
            $save_file_name = 'unbenannt';
        }
        $config_array = $viewer_config_pruefen(isset($_POST['config_array']) ? $_POST['config_array'] : '');
        $save_config_array = implode(';', $config_array);
        $zz = 1;
        $z = max(0, min(10000, (int)$viewer_post('zaehler')));
        $ausgewaehlte_ligen_arr = [];
        for ($i = 1; $i < $z; $i++) {
            $h = 'c' . $i;
            if (isset($_POST[$h])) {
                $ausgewaehlte_ligen_arr[$zz++] = $i;
            }
            $ausgewaehlte_ligen = count($ausgewaehlte_ligen_arr);
        }
    }

    $z = 1;
    $error_dateiopen = false;
    $speicherflag = false;
    if ($form3) {
        $save_file_name = viewer_sicherer_name($viewer_post('dateiname'));
        $config_array = $viewer_config_pruefen(isset($_POST['config_array']) ? $_POST['config_array'] : '');
        $zz = 1;
        $anz_ligen = 0;
        $teamnr = 0;
        $flag = true;
        $save_array[1] = '[Viewer Ligen]';
        $doppelt_check = '';
        $z = max(0, min(100000, (int)$viewer_post('zaehler')));
        for ($i = 0; $i <= $z; $i++) {
            $h = 't' . $i;
            if (isset($_POST[$h]) && is_string($_POST[$h]) && strrpos($_POST[$h], '[') !== false) {
                $ldn = $_POST[$h];
                $ligen_datei = substr($ldn, 0, strrpos($ldn, '['));
                $team = substr($ldn, strrpos($ldn, '[') + 1);
                $team = substr($team, 0, (int)strrpos($team, ']'));
                if (!ctype_digit($team)) {
                    continue;
                }
                // Nur Ligadateien, die im Ligenordner wirklich vorhanden sind
                if (!in_array($ligen_datei, $ligenfile, true)) {
                    continue;
                }
                $liga1 = new liga();
                if ($liga1->loadFile(PATH_TO_LMO . '/' . $dirliga . $ligen_datei) == true) { // Ligenfile vorhanden?
                    if ($ligen_datei != $doppelt_check) {
                        $doppelt_check = $ligen_datei;
                        $zz++;
                        $anz_ligen++;
                        $save_array[$zz] = 'liga' . $anz_ligen . '=' . $ligen_datei;
                        $teamnr = 0;
                    }
                } else {
                    echo '3. Formular SAVE_FILE: ' . viewer_html($ligen_datei) . ' ' . $text['viewer'][42] . '<br>';
                }
                $zz++;
                $teamnr++;
                $save_array[$zz] = $ligen_datei . '_' . $teamnr . '=' . $team;
            }
        }
        $error_dateiopen = false;
        if ($save_file_name === '' || !is_dir(PATH_TO_CONFIGDIR . '/viewer') || !($fp = @fopen(PATH_TO_CONFIGDIR . '/viewer/' . $save_file_name . '.view', 'w'))) {
            $error_dateiopen = true;
            echo $text[567]; // Error
        } else {
            fwrite($fp, "[config]\n");
            foreach ($config_array as $w) {
                if (!$ok = fwrite($fp, $w . chr(10))) {
                    $error_dateiopen = true;
                }
            }
            foreach ($save_array as $w) {
                if (!$ok = fwrite($fp, $w . chr(10))) {
                    $error_dateiopen = true;
                }
            }
            fclose($fp);
        }
    }

    // FORMULARE
    if ($form3) {
        echo getMessage($text[138]);
        ?>
      <table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0" width="600">
        <tr>
          <th align="center"><h1><?php echo $text['viewer'][42];?></h1></th>
        </tr>
        <tr>
          <td class="nobr">
            <form action="#" onSubmit="return false;">
              <table class="lmoInner" cellspacing="0" cellpadding="0" border="0" width="100%">
                <tr>
                  <th colspan="2" align="center"><?php echo $text['viewer'][43];?></h1></th>
                </tr>
                <tr>
                  <td class="nobr">
                    <textarea rows="6" id="viewer_code" cols="80"><?php echo viewer_html(trim("\n<?php \n\$multi='" . $save_file_name . "';\ninclude('" . dirname(__FILE__) . "/viewer.php');\n?>"));?></textarea>
                  </td>
                </tr>
                <tr>
                  <td class="nobr"><h1><?php echo $text['viewer'][36];?></h1></td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
        <tr>
          <td class="lmoFooter"><?php echo $text['viewer'][100];?></td>
        </tr>
      </table><?php
    }
    if (!$form1 && !$form2 && !$form3) { // <!-- Hauptauswahl  -->
        ?>
      <table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0" width="600">
        <tr>
          <th align="center"><h1><?php echo $text['viewer'][21];?></h1></td>
        </tr>
        <tr>
          <td class="nobr">
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] . '?action=admin&todo=vieweroptions';?>">
              <table class="lmoInner" cellspacing="0" cellpadding="0" border="0" width="100%">
                <tr>
                  <th colspan="2" align="center"><?php echo $text['viewer'][0];?></th>
                </tr>
                <tr>
                  <td class="nobr" align="right">
<!--snipp ---------------------------------->
                    <table class="lmoInner" cellspacing="0" cellpadding="0" border="0" width="100%">
                      <tr>
                        <td class="nobr"  colspan="4"><?php echo $text['viewer'][1];?> <input class="lmo-formular-input" type="text" name="dateiname" size="20" value="unbenannt"> &nbsp;<?php echo $text['viewer'][2];?> </td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right" height="22"><input class="lmo-formular-input" type="radio" value="1" name="modus" checked  onClick="byDate(this);"></td>
                        <td class="nobr" align="left"> <?php echo $text['viewer'][3];?></td>
                        <td class="nobr" align="right"><input type="radio" value="2" name="modus" onClick="byDay(this);"></td>
                        <td class="nobr" align="left"><?php echo $text['viewer'][6];?></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right" height="22"><input class="lmo-formular-input"  type="text" name="anzahl_tage_plus" size="3" value="7"></td>
                        <td class="nobr" align="left"><?php echo $text['viewer'][4];?></td>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="text" name="anzahl_spieltage_vor" size="3" value="3" disabled> </td>
                        <td class="nobr" align="left"><?php echo $text['viewer'][7];?></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right" height="22"><input class="lmo-formular-input" type="text" name="anzahl_tage_minus" size="3" value="7"> </td>
                        <td class="nobr" align="left"> <?php echo $text['viewer'][5];?></td>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="text" name="anzahl_spieltage_zurueck" size="3" value="3" disabled></td>
                        <td class="nobr" align="left"> <?php echo $text['viewer'][8];?></td>
                      </tr>
                    </table><br>
                    <table class="lmoInner" cellspacing="0" cellpadding="0" border="0" width="100%">
                      <tr>
                        <td class="nobr"  colspan="4"></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="text" name="datumsformat" size="6" value="d.m.Y"></td>
                        <td class="nobr" align="left">&nbsp;<?php echo $text['viewer'][10];?></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][19];?></td>
                        <td class="nobr" align="left">
                          <select class="lmo-formular-input"  name="template" size="1" onchange="viewerVorschau(this.form);"><?php
                for ($tpl = 0; $tpl < $tmpl_counter; $tpl++) { ?>
                            <option><?php echo $tpl_files[$tpl] . '</option>' . chr(13);
                } ?>
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="text" name="uhrzeitformat" size="6" value="H:i"></td>
                        <td class="nobr" align="left">&nbsp;<?php echo $text['viewer'][28];?></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][27];?></td>
                        <td class="nobr" align="left">&nbsp;<input class="lmo-formular-input" type="text" name="titelzeile" size="20" value=""></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="checkbox" name="favteam_highlight" checked></td>
                        <td class="nobr" align="left">&nbsp;<?php echo $text['viewer'][54];?></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][16];?></td>
                        <td class="nobr" align="left">&nbsp;
                          <select class="lmo-formular-input"  name="mannschaftsnamen"  onChange="dolmoedit();">
                            <option value="0"><?php echo $text['viewer'][46];?></option>
                            <option value="1"><?php echo $text['viewer'][47];?></option>
                            <option value="2"><?php echo $text['viewer'][48];?></option>
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="checkbox" name="heute_highlight" checked></td>
                        <td class="nobr" align="left">&nbsp;<?php echo $text['viewer'][40];?></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][23];?></td>
                        <td class="nobr" align="left">&nbsp;<input class="lmo-formular-input" type="text" name="spielberichtesymbol" size="20" value="bericht.svg" onChange="document.getElementById('spielberichtesymbol').src='<?php echo URL_TO_IMGDIR;?>/viewer/'+this.value;">&nbsp;<img id="spielberichtesymbol" src="<?php echo URL_TO_IMGDIR;?>/viewer/bericht.svg" height="20" alt=""></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="checkbox" name="spielberichte_neues_fenster"></td>
                        <td class="nobr" align="left">&nbsp;<?php echo $text['viewer'][14];?></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][24];?></td>
                        <td class="nobr" align="left">&nbsp;<input class="lmo-formular-input" type="text" name="tabellensymbol" size="20" value="tabelle.svg" onChange="document.getElementById('tabellensymbol').src='<?php echo URL_TO_IMGDIR;?>/viewer/'+this.value;">&nbsp;<img id="tabellensymbol" src="<?php echo URL_TO_IMGDIR;?>/viewer/tabelle.svg" height="20" alt=""></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="checkbox" name="tabelle_verlinken"></td>
                        <td class="nobr" align="left">&nbsp;<?php echo $text['viewer'][13];?></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][25];?></td>
                        <td class="nobr" align="left">&nbsp;<input class="lmo-formular-input" type="text" name="notizsymbol" size="20" value="notiz.svg" onChange="document.getElementById('notizsymbol').src='<?php echo URL_TO_IMGDIR;?>/viewer/'+this.value;">&nbsp;<img id="notizsymbol" src="<?php echo URL_TO_IMGDIR;?>/viewer/notiz.svg" height="20" alt=""></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"> <input class="lmo-formular-input" type="checkbox" name="mannschaftshomepages_verlinken"> </td>
                        <td class="nobr" align="left">&nbsp; <?php echo $text['viewer'][15];?> </td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][26];?></td>
                        <td class="nobr" align="left">&nbsp;<input class="lmo-formular-input" type="text" name="spieltagtext" size="10" value="<?php echo $text[145];?>"></td>
                      </tr>
                      <tr>
                        <td class="nobr" align="right"><input class="lmo-formular-input" type="text" name="cache_refresh" size="3" value="0"></td>
                        <td class="nobr" align="left">&nbsp;<abbr title="<?php echo $text['viewer'][53];?>"><?php echo $text['viewer'][52];?></abbr></td>
                        <td class="nobr" align="right"><?php echo $text['viewer'][12];?></td>
                        <td class="nobr" align="left">&nbsp;<input class="lmo-formular-input" type="text" name="tordummy" size="1" value="_"></td>
                      </tr>
                    </table>
                    <table class="lmoInner" width="99%">
                      <tr>
                        <td class="nobr" align="left">
                          <strong><?php echo $text['viewer'][57];?></strong>
                          &nbsp;<label><input type="radio" name="vorschau_farbe" value="0" checked onclick="viewerVorschau(this.form);"> <?php echo $text['viewer'][58];?></label>
                          <label><input type="radio" name="vorschau_farbe" value="1" onclick="viewerVorschau(this.form);"> <?php echo $text['viewer'][59];?></label>
                          &nbsp;<a href="<?php echo URL_TO_ADDONDIR;?>/viewer/viewer_vorschau.php?alle=1" target="_blank" rel="noopener"><?php echo $text['viewer'][60];?></a>
                        </td>
                      </tr>
                      <tr>
                        <td align="left">
                          <iframe id="viewer_vorschau" name="viewer_vorschau" title="<?php echo $text['viewer'][57];?>" style="width:100%;height:380px;border:1px solid #888;background:#fff" data-basis="<?php echo URL_TO_ADDONDIR;?>/viewer/viewer_vorschau.php"></iframe>
                          <br><small><?php echo $text['viewer'][61];?></small>
                        </td>
                      </tr>
                    </table>
<!--snipp ---------------------------------->
                  </td>
                </tr>
                <tr>
                  <td class="nobr" align="right">
                    <input type="submit" class="lmo-formular-button" value="<?php echo $text['viewer'][22];?> >>" name="B1">
                    <input type="hidden" name="action" value="admin">
                    <input type="hidden" name="formular1" value="1">
                  </td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
        <tr>
          <td class="lmoFooter"><?php echo $text['viewer'][100];?></td>
        </tr>
      </table><?php
    }
    if (!$form2 && $form1 && !$form3) {  // <!-- Bei  ersten Aufruf Ligendateien anzeigen -->
        ?>
      <table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0" width="600">
        <tr>
          <th align="center"><h1><?php echo $text['viewer'][21];?></h1></th>
        </tr>
        <tr>
          <td class="nobr">
            <form name="B2" method="POST" action="<?php echo $_SERVER['PHP_SELF'] . '?action=admin&todo=vieweroptions';?>">
              <table class="lmoInner" cellspacing="0" cellpadding="0" border="0" width="100%">
                <tr>
                  <th colspan="2" align="center"><?php echo $text['viewer'][30];?></th>
                </tr>
                <tr>
                  <td class="nobr">
                    <table class="lmoInner" width="99%">
                      <tr>
                        <td class="nobr"  align="left"><?php
                foreach ($ligadatei as $liga) { ?>
                          <input type="checkbox" name="<?php echo 'c' . $z;?>" value="<?php echo 'c' . $z;?>"> <?php echo $liga['liga_name'] . '<br>';?>
<?php
                    echo chr(13);
                    $z++;
                }
        ?>
                        </td>
                      </tr>
                      <tr>
                        <td align="left">
                          <script type="text/javascript">
                            document.writeln ('<input type=button value="<?php echo $text['viewer'][43];?>" onClick="checkAll(this)"\>');
                            document.writeln ('<input type=button value="<?php echo $text['viewer'][44];?>" onClick="uncheckAll(this)"\>');
                            document.writeln ('<input type=button value="<?php echo $text['viewer'][45];?>" onClick="switchAll(this)"\>');</script>
                        </td>
                      </tr>
                      <tr>
                        <td><div style="max-width: 36em; white-space: normal;"><?php echo getMessage($text['viewer'][51], true);?></div></td>
                      </tr>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td class="nobr" align="right">
                    <input type="hidden" name="action" value="admin">
                    <input type="hidden" name="formular2" value="1">
                    <input type="hidden" name="dateinameok" value="1">
                    <input type="hidden" name="dateiname" value="<?php echo viewer_html($save_file_name);?>">
                    <input type="hidden" name="config_array" value="<?php echo viewer_html($save_config_array);?>">
                    <input type="hidden" name="zaehler" value="<?php echo $z;?>">
                    <input type="submit" class="lmo-formular-button" value="<?php echo $text['viewer'][22];?> >>" name="B2">
                  </td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
        <tr>
          <td class="lmoFooter"><?php echo $text['viewer'][100];?></td>
        </tr>
      </table><?php
    }
    if (!$form3 && $form2) {   // <!-- Jetzt kommt die Auswahl der Mannschaften  -->
        ?>
      <table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0" width="600">
        <tr>
          <th align="center"><h1><?php echo $text['viewer'][21];?> </h1></th>
        </tr>
        <tr>
          <td class="nobr">
            <form method="POST" action="<?php echo $_SERVER['PHP_SELF'] . '?action=admin&todo=vieweroptions';?>" name="B3">
              <table class="lmoInner" cellspacing="0" cellpadding="0" border="0" width="100%">
                <tr>
                  <th colspan="2" align="center"><?php echo $text['viewer'][31];?></h1></th>
                </tr>
                <tr>
                  <td class="nobr"><?php
                $ges_teams = 0;
        for ($ai = 1; $ai <= $ausgewaehlte_ligen; $ai++) {
            // Nummer der angehakten Liga aus Schritt 2 (nicht die laufende Nummer der Auswahl)
            $i = $ausgewaehlte_ligen_arr[$ai];
            $liga1 = new liga();
            if ($liga1->loadFile(PATH_TO_LMO . '/' . $dirliga . $ligenfile[$i]) == true) { // Ligenfile vorhanden??>
                    <table class=lmoInner cellspacing="0" cellpadding="0" border="0" width="100%">
                      <tr>
                        <td class="nobr"  colspan="3" align="center"><h1><?php echo $ligennamen[$i];?></h1></td>
                      </tr><?php
                $ii = 1;
                $spalte = 1;
                $max = count($liga1->teams);
                foreach ($liga1->teams as $mannschaft) {
                    if ($ii > $max) {
                        break;
                    }
                    if ($spalte == 1) {
                        echo '<tr>' . chr(13) . '<td class="nobr"  align="left">';
                    }
                    if ($spalte == 2) {
                        echo '<td class="nobr"  align="left">';
                    }
                    if ($spalte == 3) {
                        echo '<td class="nobr"  align="left">';
                    }
                    echo '<input type="checkbox" name="t' . $ges_teams . '" value="' . viewer_html($ligenfile[$i]) . '[' . $ii . ']' . '">' . $mannschaft->name;
                    if ($spalte == 1) {
                        echo '</td>' . chr(13);
                    }
                    if ($spalte == 2) {
                        echo '</td>' . chr(13);
                    }
                    if ($spalte == 3) {
                        echo '</td>' . chr(13) . '</tr>' . chr(13);
                    }
                    $ii++;
                    $spalte++;
                    if ($spalte > 3) {
                        $spalte = 1;
                    } $ges_teams++;
                }
                if ($spalte < 3) {
                    echo '</tr>';
                }
                ?>
                    </table>
<?php
            } else {
                echo '[' . viewer_html($ligenfile[$i]) . '] ' . $text['viewer'][50] . '<br>';
            }
        }?>
                  </td>
                </tr>
                <tr>
                  <td align="left">
                    <script type="text/javascript">
                      document.writeln ('<input type=button value="<?php echo $text['viewer'][43];?>" onClick="checkAll(this)"\>');
                      document.writeln ('<input type=button value="<?php echo $text['viewer'][44];?>" onClick="uncheckAll(this)"\>');
                      document.writeln ('<input type=button value="<?php echo $text['viewer'][45];?>" onClick="switchAll(this)"\>');
                    </script>
                  </td>
                </tr>
                <tr>
                  <td align="right">
                    <input type="hidden" name="action" value="admin">
                    <input type="hidden" name="formular3" value="1">
                    <input type="hidden" name="ausgewaehlte_ligen" value="<?php echo $ausgewaehlte_ligen; ?>">
                    <input type="hidden" name="zaehler" value="<?php echo $ges_teams;?>">
                    <input type="hidden" name="dateiname" value="<?php echo viewer_html($save_file_name);?>">
                    <input type="hidden" name="config_array" value="<?php echo viewer_html($save_config_array);?>">
                    <input type="hidden" name="zaehler" value="<?php echo $ges_teams;?>">
                    <input type="submit" class="lmo-formular-button" value="<?php echo $text['viewer'][32];?> >>" name="B3"></p>
                  </td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
        <tr>
          <td class="lmoFooter"><?php echo $text['viewer'][100];?></td>
        </tr>
      </table><?php
    }
}
?>
