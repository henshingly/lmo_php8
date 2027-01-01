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

// nur innerhalb des LMO aufrufbar (nicht direkt per URL)
if (!defined('PATH_TO_ADDONDIR')) {
    exit;
}
require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tipptest.php');
require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tippreset.php');

// Seite zum Festlegen eines neuen Passworts über den Link aus der E-Mail (todo=resetpass)
$lmo_reset_nick = (isset($_REQUEST['xtippername2']) && is_string($_REQUEST['xtippername2'])) ? $_REQUEST['xtippername2'] : '';
$lmo_reset_token = (isset($_REQUEST['xtippertoken']) && is_string($_REQUEST['xtippertoken'])) ? $_REQUEST['xtippertoken'] : '';
$lmo_reset_pass1 = (isset($_POST['xtipperpassneu']) && is_string($_POST['xtipperpassneu'])) ? trim($_POST['xtipperpassneu']) : '';
$lmo_reset_pass2 = (isset($_POST['xtipperpassneuw']) && is_string($_POST['xtipperpassneuw'])) ? trim($_POST['xtipperpassneuw']) : '';
$lmo_reset_post = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newpage']));
$lmo_reset_fertig = false;
$lmo_reset_gueltig = lmo_tipp_reset_pruefen($lmo_reset_nick, $lmo_reset_token);

if ($lmo_reset_gueltig && $lmo_reset_post) {
    if ($lmo_reset_pass1 == '') {
        echo getMessage($text['tipp'][69], true);
    } elseif (strlen($lmo_reset_pass1) < 3) {
        echo getMessage($text['tipp'][73], true);
    } elseif ($lmo_reset_pass1 != $lmo_reset_pass2) {
        echo getMessage($text['tipp'][70], true);
    } elseif (lmo_tipp_reset_anwenden($lmo_reset_nick, $lmo_reset_token, $lmo_reset_pass1)) {
        $lmo_reset_fertig = true;
        $lmo_reset_gueltig = false;
    } else {
        $lmo_reset_gueltig = false;
    }
}
$_SESSION['lmotipperok'] = 0;
?>
<table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
  <caption><?php echo $text['tipp'][396]; ?></caption>
<?php
if ($lmo_reset_fertig) { ?>
  <tr>
    <td align="center"><?php echo getMessage($text['tipp'][398]); ?></td>
  </tr>
<?php
} elseif (!$lmo_reset_gueltig) { ?>
  <tr>
    <td align="center"><?php echo getMessage($text['tipp'][397], true); ?></td>
  </tr>
<?php
} else { ?>
  <tr>
    <td align="center">
      <form name="lmotippedit" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <input type="hidden" name="action" value="tipp">
        <input type="hidden" name="todo" value="resetpass">
        <input type="hidden" name="newpage" value="1">
        <input type="hidden" name="xtippername2" value="<?php echo htmlspecialchars($lmo_reset_nick); ?>">
        <input type="hidden" name="xtippertoken" value="<?php echo htmlspecialchars($lmo_reset_token); ?>">
        <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
          <tr>
            <td class="nobr" align="right"><?php echo '&nbsp;' . $text['tipp'][23]; ?> &nbsp;</td>
            <td class="nobr"><b><?php echo htmlspecialchars($lmo_reset_nick); ?></b></td>
          </tr>
          <tr>
            <td class="nobr" align="right"><?php echo '&nbsp;' . $text['tipp'][139]; ?> &nbsp;</td>
            <td class="nobr"><input class="lmo-formular-input" type="password" name="xtipperpassneu" size="16" maxlength="32" value="" autocomplete="new-password"></td>
          </tr>
          <tr>
            <td class="nobr" align="right"><?php echo '&nbsp;' . $text['tipp'][139] . '&nbsp;' . $text['tipp'][19]; ?>&nbsp;</td>
            <td class="nobr"><input class="lmo-formular-input" type="password" name="xtipperpassneuw" size="16" maxlength="32" value="" autocomplete="new-password"></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input class="lmo-formular-button" type="submit" name="xtippersub" value="<?php echo $text[329]; ?>"></td>
          </tr>
        </table>
      </form>
    </td>
  </tr>
<?php
} ?>
  <tr>
    <td class="lmoFooter" align="right"><a href="<?php echo $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo='; ?>"><?php echo $text[5] . '&nbsp;' . $text['tipp'][141]; ?></a></td>
  </tr>
</table>
