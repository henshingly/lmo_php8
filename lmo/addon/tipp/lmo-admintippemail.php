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

$save = isset($_POST['save']) ? $_POST['save'] : 0;
$message = isset($_POST['message']) ? $_POST['message'] : '';
$betreff = !empty($_POST['betreff']) ? $_POST['betreff'] : $text['tipp'][0];
$betreff1 = isset($_POST['betreff1']) ? $_POST['betreff1'] : '';
$tipp_textreminder1 = isset($_POST['tipp_textreminder1']) ? $_POST['tipp_textreminder1'] : '';
$liganr = isset($_POST['liganr']) ? $_POST['liganr'] : -1;
$emailart = isset($_POST['emailart']) ? $_POST['emailart'] : -1;
$adressat = isset($_POST['adressat']) ? $_POST['adressat'] : '';
$start = isset($_POST['start']) ? $_POST['start'] : 0;
$ende = isset($_POST['ende']) ? $_POST['ende'] : 0;
$tage = isset($_POST['tage']) ? $_POST['tage'] : 4;
$liga1 = isset($_POST['liga1']) ? $_POST['liga1'] : [];
$st1 = isset($_POST['st1']) ? $_POST['st1'] : [];

// Eingaben auf die erwarteten Typen begrenzen (Arrays oder andere Typen aus der Anfrage würden die Verarbeitung abbrechen)
foreach (['message', 'betreff', 'betreff1', 'tipp_textreminder1', 'adressat'] as $lmo_email_feld) {
    if (!is_string(${$lmo_email_feld})) {
        ${$lmo_email_feld} = '';
    }
}
if ($betreff === '') {
    $betreff = $text['tipp'][0];
}
foreach (['save', 'liganr', 'emailart', 'start', 'ende', 'tage'] as $lmo_email_feld) {
    if (!is_scalar(${$lmo_email_feld})) {
        ${$lmo_email_feld} = $lmo_email_feld == 'tage' ? 4 : ($lmo_email_feld == 'liganr' || $lmo_email_feld == 'emailart' ? -1 : 0);
    }
}
$liga1 = is_array($liga1) ? array_filter($liga1, 'is_string') : [];
$st1 = is_array($st1) ? array_filter($st1, 'is_scalar') : [];

if ($save == 1) {
    if ($emailart == 1) {
        if ($liganr == 0) {
            $st = 0;
            $file = '';
            $viewermode = 1;
        } else {
            $st = isset($st1[$liganr - 1]) ? $st1[$liganr - 1] : '';
            $liga = isset($liga1[$liganr - 1]) ? $liga1[$liganr - 1] : '';
            $viewermode = 0;
        }
    }
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippemail.php');
}

?>
<script type="text/javascript">
function changetextarea(x) {
  if (document.getElementById) {
    if (x==0) {
      document.getElementById("message").value="<?php echo $text['tipp'][295]?>";
      document.getElementById("betreff").value="<?php echo $text['tipp'][296]?>";
    }
    if (x==1) {
      document.getElementById("message").value=document.getElementsByName("textreminder1")[0].value;
      document.getElementById("betreff").value="<?php echo $text['tipp'][167]?>";
    }
    if (x==2) {
      document.getElementById("message").value="<?php echo $text['tipp'][297]?>";
      document.getElementById("betreff").value="<?php echo $text['tipp'][0]?>";
    }
  }
}
</script>
<?php
include(PATH_TO_ADDONDIR . '/tipp/lmo-admintippmenu.php');
?>

<table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <th align="center"><h1><?php echo $text['tipp'][165] ?></h1></th>
  </tr>
  <tr>
    <td align="left">
      <form name="lmoedit" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <input type="hidden" name="action" value="admin">
        <input type="hidden" name="todo" value="tippemail">
        <input type="hidden" name="save" value="1">
        <input type="hidden" name="textreminder1" value="<?php if ($tipp_textreminder1 == '') {
            $tipp_textreminder1 = $text['tipp'][174];
        }echo $tipp_textreminder1; ?>">
        <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
          <tr>
            <td width="20">&nbsp;</td>
            <td colspan="3" align="left"><input type="radio" name="emailart" value="0" <?php if ($emailart == 0) {
                echo 'checked';
            } ?> onClick="changetextarea(0)"><?php echo $text['tipp'][166]; ?></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="left"><input type="radio" name="emailart" value="2" <?php if ($emailart == 2) {
                echo 'checked';
            } ?> onClick="changetextarea(2)"><?php echo $text['tipp'][168]; ?></td>
            <td colspan="2" align="left">
              <select name="adressat" onChange="emailart[1].checked=true;changetextarea(2);">
                <option value=""><?php echo $text['tipp'][51]?></option><?php
                require(PATH_TO_ADDONDIR . '/tipp/lmo-tippselectemail.php');?>
              </select>
            </td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td valign="top" align="left">
              <input type="radio" name="emailart" value="1" <?php if ($emailart == 1) {
                  echo 'checked';
              } ?> onClick="changetextarea(1)"><?php echo $text['tipp'][167]; ?>
            </td>
            <td colspan="2">
              <table cellspacing="0" cellpadding="0" border="0"><?php
$ftype = '.l98';
$iptype = 'reminder';
require(PATH_TO_ADDONDIR . '/tipp/lmo-tippnewdir.php');
if ($i > 0) {?>
                <tr>
                  <td colspan="2" align="left">
                    <input type="radio" name="liganr" value="0" <?php if ($liganr == 0) {
                        echo 'checked';
                    } ?> onClick="if (emailart[2].checked==false)changetextarea(1);emailart[2].checked=true;"><strong><?php echo $text['tipp'][263]?></strong>
                  </td>
                </tr><?php
} ?>
              </table>
            </td>
          </tr><?php
$start1 = 1;
$ende1 = count($dumma);
if ($save == 1) {
    if (isset($start)) {
        $start1 = $start;
    }
    if (isset($ende)) {
        $ende1 = $ende;
    }
}?>
          <tr>
            <td colspan="2">&nbsp;</td>
            <td align="left">
              <?php echo $text['tipp'][164];?> 
              <input class="lmo-formular-input" type="text" name="start" size="2" maxlength="4" value="<?php echo $start1; ?>">
              <?php echo $text[4];?>
              <input class="lmo-formular-input" type="text" name="ende" size="2" maxlength="4" value="<?php echo $ende1; ?>">
              <?php echo $text['tipp'][170];?>
              <input class="lmo-formular-input" type="text" name="tage" size="2" maxlength="2" value="<?php echo $tage; ?>" onFocus="emailart[2].checked=true;"><?php echo ' ' . $text['tipp'][171];?>
            </td>
          </tr>          
          <tr>
            <th colspan="4">&nbsp;</th>
          </tr><?php
if ($save == 1) {
    if (isset($betreff)) {
        $betreff1 = $betreff;
    }
}?>
          <tr>
            <td>&nbsp;</td>
            <td colspan="3" align="left">
              <?php echo $text['tipp'][265];?>
              <input class="lmo-formular-input" type="text" name="betreff" id="betreff" size="20" maxlength="40" value="<?php echo $betreff1; ?>">
            </td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="left" colspan="3">
              <textarea id="message" name="message" rows="10" cols="60"><?php                if ($emailart == 1) {
                  echo $tipp_textreminder1;
              } elseif ($message != '') {
                  echo $message;
              } else {
                  echo $text['tipp'][295];
              }?>
              </textarea>
            </td>
          </tr>
          <tr>
            <td colspan="4" align="right"><input class="lmo-formular-button" type="submit" name="best" value="<?php echo $text['tipp'][169]; ?>"></td>
          </tr>
          <tr>
            <td class="lmoFooter" width="20">&nbsp;</td>
            <td class="lmoFooter" valign="top" align="right"><?php echo $text['tipp'][178]; ?></td>
            <td class="lmoFooter" colspan="2" align="left"><?php echo $text['tipp'][179]; ?></td>
            </td>
          </tr>
        </table>
      </form>
    </td>
  </tr>
</table>
