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
if (($action == 'admin') && ($todo == 'delete') && ($_SESSION['lmouserok'] == 2)) {
    $adda = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=';
    if (!isset($del)) {
        $del = 0;
    }
    if ($del == 1 && !lmo_csrf_check($_GET['token'] ?? null)) {
        echo getMessage($text[5076], true);
    } elseif ($del == 1) {
        // Nur Ligadateien (.l98) direkt im Ligaverzeichnis dürfen gelöscht werden, keine Pfade und keine anderen Dateien
        $dfile = isset($dfile) && is_string($dfile) ? str_replace('\\', '/', $dfile) : '';
        $dname = basename($dfile);
        $dfile_ok = $dname !== '' && strtolower(substr($dname, -4)) == '.l98' && $dfile === $dirliga . $dname;
        $dfile_h = htmlspecialchars($dname, ENT_QUOTES, 'UTF-8');
        if ($dfile_ok && is_file(PATH_TO_LMO . '/' . $dfile) && @unlink(PATH_TO_LMO . '/' . $dfile)) {
            echo getMessage($dfile_h . ' ' . $text[297]);
        } else {
            echo getMessage($dfile_h . ' ' . $text[298], true);
        }
    }
    ?>
      <table class="lmoMiddle" width="99%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center"><h1><?php echo $text[295]; ?></h1></td>
        </tr>
        <tr>
          <td align="center">
            <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
              <tr>
                <td class="nobr" align="left">
<?php
        $ftype = '.l98';
    require(PATH_TO_LMO . '/lmo-admindeldir.php');
    ?>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table><?php
}
