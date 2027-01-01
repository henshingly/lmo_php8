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

require_once(PATH_TO_LMO . '/lmo-admintest.php');
if (($action == 'admin') && ($todo == 'upload') && ($_SESSION['lmouserok'] == 2)) {
    $adda = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=';
    if (isset($_POST['upl']) && isset($_FILES['userfile'])) {
        $tempfilename = is_string($_FILES['userfile']['tmp_name']) ? $_FILES['userfile']['tmp_name'] : '';
        // Nur der Dateiname zählt, keine Pfade; Sonderzeichen werden entfernt
        $namefilename = is_string($_FILES['userfile']['name']) ? basename(str_replace('\\', '/', $_FILES['userfile']['name'])) : '';
        $namefilename = ltrim(preg_replace('~[^\p{L}\p{N}_.\- ]~u', '', $namefilename), '.');
        if (strtolower(substr($namefilename, -4)) != '.l98' || strlen($namefilename) <= 4) {
            echo getMessage($text[304], true);
            exit;
        }
        $i = 0;
        $ufile = $dirliga . $namefilename;
        while (file_exists(PATH_TO_LMO . '/' . $ufile)) {
            $i++;
            $ufile = $dirliga . $i . '_' . $namefilename;
        }
        if ($tempfilename !== '' && move_uploaded_file($tempfilename, PATH_TO_LMO . '/' . $ufile)) {
            echo getMessage($text[303] . ':<br>' . htmlspecialchars($ufile, ENT_QUOTES, 'UTF-8'));
        } else {
            echo getMessage($text[304], true);
        }
        @chmod(PATH_TO_LMO . '/' . $ufile, 0644);
    }?>
<table class="lmoMiddle" width="99%" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <td align="center"><h1><?php echo $text[299];?></h1></td>
  </tr>
  <tr>
    <td align="center">
      <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
          <tr>
            <td align="center"><abbr title="<?php echo $text[302] ?>"><?php echo $text[300]; ?>:</abbr></td>
          </tr>
          <tr>
            <td align="center">
              <input type="hidden" name="action" value="admin">
              <input type="hidden" name="todo" value="upload">
              <input type="hidden" name="upl" value="1">
              <input type="file" name="userfile">
            </td>
          </tr>
          <tr><td align="center"><input type="submit" value="<?php echo $text[301]; ?>"></td></tr>
        </table>
      </form>
    </td>
  </tr>
</table><?php
}?>