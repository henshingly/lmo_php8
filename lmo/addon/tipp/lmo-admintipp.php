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

$save = isset($_REQUEST['save']) && is_scalar($_REQUEST['save']) ? (int)$_REQUEST['save'] : 0;
// Liganame: nur Text ohne Pfadanteile (wird in Dateinamen verwendet)
$liga = isset($_REQUEST['liga']) && is_string($_REQUEST['liga']) ? $_REQUEST['liga'] : '';
if ($liga !== '' && (strlen($liga) > 100 || preg_match('~[/\\\\\x00-\x1F]|\.\.~', $liga) === 1)) {
    $liga = '';
}

// Automatische Sicherung vor der Auswertung (Einstellung im Sicherungsmanager)
if ($save == 2 || $save == 4) {
    require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tippbackup.php');
    lmo_tipp_backup_auto();
}

if ($save == 2) {
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippsavewert.php');
}

if ($save == 3) {
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippsaveeinsicht.php');
}

if ($save == 4) {
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippsavewertgesamt.php');
}

include(PATH_TO_ADDONDIR . '/tipp/lmo-admintippmenu.php');
?>

<table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <th style="text-align:center"><h1><?php echo $text['tipp'][63];?></h1></th>
  </tr>
  <tr>
    <td align="center">
      <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <th align="left" colspan="3"><?php echo $text['tipp'][64];?></th>
        </tr>
<?php
$ftype = '.l98';
$iptype = 'auswert';
require(PATH_TO_ADDONDIR . '/tipp/lmo-tippnewdir.php');
if ($tipp_gesamt == 1) {?>
        <tr>
          <td width="20">&nbsp;</td>
          <td align="left"><strong><?php echo $text['tipp'][56];?></strong></td>
          <td align="right">
            <form name="lmoedit" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
              <input type="hidden" name="action" value="admin">
              <input type="hidden" name="todo" value="tipp">
              <input type="hidden" name="save" value="4">
              <input class="lmo-formular-button" type="submit" name="best" value="<?php echo $text['tipp'][236];?>">
            </form>
          </td>
        </tr>
<?php }?>
        <tr>
          <th align="left" colspan="3"><?php echo $text['tipp'][155];?></th>
        </tr>
<?php
$ftype = '.l98';
$iptype = 'einsicht';
require(PATH_TO_ADDONDIR . '/tipp/lmo-tippnewdir.php');?>
      </table>
    </td>
  </tr>
</table>