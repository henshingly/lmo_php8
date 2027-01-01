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

require_once(PATH_TO_LMO . '/lmo-admintest.php');
$addi = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=delete&amp;del=1&amp;token=' . lmo_csrf_token() . '&amp;dfile=';
if ($ftype != '') {
    $verz = opendir(substr($dirliga, 0, -1));
    $dummy = [''];
    while ($files = readdir($verz)) {
        if (strtolower(substr($files, -4)) == $ftype) {
            array_push($dummy, $files);
        }
    }
    closedir($verz);
    array_shift($dummy);
    sort($dummy);
    $i = 0;
    $j = 0;
    ?>
                  <ul>
<?php
        for ($k = 0; $k < count($dummy); $k++) {
            $files = $dummy[$k];
            $sekt = '';
            $t0 = '';
            $datei = fopen($dirliga . $files, 'rb');
            if ($datei) {
                while (!feof($datei)) {
                    $zeile = fgets($datei, 1000);
                    $zeile = chop($zeile);
                    $zeile = trim($zeile);
                    if ((substr($zeile, 0, 1) == '[') && (substr($zeile, -1) == ']')) {
                        $sekt = substr($zeile, 1, -1);
                    } elseif ((str_contains($zeile, '=')) && (substr($zeile, 0, 1) != ';') && ($sekt == 'Options')) {
                        //elseif ((strpos($zeile, "=") != false) && (substr($zeile, 0, 1) != ";") && ($sekt == "Options")) {
                        $schl = substr($zeile, 0, strpos($zeile, '='));
                        $wert = substr($zeile, strpos($zeile, '=') + 1);
                        if ($schl == 'Name') {
                            $t0 = $wert;
                            break;
                        }
                    }
                }
            }
            fclose($datei);
            $i++;
            if ($t0 == '') {
                $j++;
                $t0 = $text[507] . " $j";
            }?>
                    <li><a href="<?php echo $addi . lmo_url_path($dirliga . $files); ?>" onclick="return dellmolink(this.href, <?php echo htmlspecialchars(json_encode($t0, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8'); ?>);"><?php echo htmlspecialchars($t0, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false); ?></a></li>
<?php
        }
    if ($i == 0) {?>
                    <li>[<?php echo $text[223]; ?>]</li>
<?php
    }?>
                  </ul>
<?php
}
