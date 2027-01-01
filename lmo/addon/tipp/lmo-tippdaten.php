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

require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tipptest.php');
if (($action == 'tipp') && ($todo == 'daten')) {
    $newpage = (isset($_POST['newpage']) && is_string($_POST['newpage'])) ? trim($_POST['newpage']) : 0;
    $xtippervorname = isset($_POST['xtippervorname']) ? lmo_tipp_feld($_POST['xtippervorname']) : '';
    $xtippernachname = isset($_POST['xtippernachname']) ? lmo_tipp_feld($_POST['xtippernachname']) : '';
    $xtipperemail = isset($_POST['xtipperemail']) ? lmo_tipp_feld($_POST['xtipperemail']) : '';
    $xtipperstrasse = isset($_POST['xtipperstrasse']) ? lmo_tipp_feld($_POST['xtipperstrasse']) : '';
    $xtipperplz = isset($_POST['xtipperplz']) ? lmo_tipp_feld($_POST['xtipperplz']) : '';
    $xtipperort = isset($_POST['xtipperort']) ? lmo_tipp_feld($_POST['xtipperort']) : '';
    $xtippervereinradio = (isset($_POST['xtippervereinradio']) && is_string($_POST['xtippervereinradio'])) ? trim($_POST['xtippervereinradio']) : 0;
    $xtippervereinalt = isset($_POST['xtippervereinalt']) ? lmo_tipp_feld($_POST['xtippervereinalt']) : '';
    $xtippervereinneu = isset($_POST['xtippervereinneu']) ? lmo_tipp_feld($_POST['xtippervereinneu']) : '';
    $xtipperligen = isset($_POST['xtipperligen']) ? lmo_tipp_ligenliste($_POST['xtipperligen']) : [];
    $xnews = isset($_POST['xnews']) ? '1' : '-1';
    $xremind = isset($_POST['xremind']) ? '1' : '-1';

    if ($tipp_freischaltcode == 1) {
        isset($_POST['xtipperemail2']) ? $xtipperemail2 = lmo_tipp_feld($_POST['xtipperemail2']) : $xtipperemail2 = '';
    } else {
        $xtipperemail2 = $xtipperemail;
    }

    $users = [''];
    $pswfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_tippauthtxt;

    $users = lmo_tipper_lines($pswfile);
    array_unshift($users, '');

    $tipp_tipper_gefunden = 0;
    $xtippernick = '';
    for ($i = 1; $i < count($users) && $tipp_tipper_gefunden == 0; $i++) {
        $tipp_tipper_daten = explode('|', $users[$i]);
        if ($_SESSION['lmotippername'] == $tipp_tipper_daten[0]) {
            // Nick gefunden
            $tipp_tipper_gefunden = 1;
            $xtippernick = $tipp_tipper_daten[0];
            $save = $i;
        }
    }
    if ($tipp_tipper_gefunden == 0) {
        exit;
    }

    if ($newpage != 1) {
        if ($tipp_tipper_daten[5] == '') {
            $xtippervereinradio = 0;
        } else {
            $xtippervereinradio = 1;
            $xtippervereinalt = $tipp_tipper_daten[5];
        }
    }
    if ($newpage == 1) {
        if ($tipp_realname != 0) {
            if ($xtippervorname == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][66], true);
            }
            if ($xtippernachname == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][67], true);
            }
            if (str_contains($xtippernachname, ' ') || strpos($xtippervorname, ' ') > -1) {
                $newpage = 0;
                echo getMessage($text['tipp'][109], true);
            }
        }
        if ($tipp_adresse == 1) {
            if ($xtipperstrasse == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][129], true);
            }
            if ($xtipperplz == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][130], true);
            }
            if ($xtipperort == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][131], true);
            }
        }
        if ($xtipperemail == '' || str_contains($xtipperemail, ' ') || !str_contains($xtipperemail, '@') || $xtipperemail != $xtipperemail2) {
            $newpage = 0;
            echo getMessage($text['tipp'][68], true);
        }
        if ($xtippervereinradio == 1) {
            if ($xtippervereinalt == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][71], true);
            } else {
                require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcheckteam.php');
            }
        }
        if ($xtippervereinradio == 2) {
            $xtippervereinneu = trim($xtippervereinneu);
            if ($xtippervereinneu == '') {
                $newpage = 0;
                echo getMessage($text['tipp'][72], true);
            } else {
                require(PATH_TO_ADDONDIR . '/tipp/lmo-tippcheckteam.php');
            }
        }
        $xtipperpass = $tipp_tipper_daten[1];
        if ($tipp_freischaltcode != 1 && $xtipperemail != $tipp_tipper_daten[4]) {
            $tipp_tipper_daten[1] = substr(md5(uniqid(rand())), 0, rand(8, 16));
            $xtipperpass = $tipp_tipper_daten[1];
        }
    }

    if ($newpage == 1) {
        if ($xtippervereinradio == 1) {
            $_SESSION['lmotipperverein'] = $xtippervereinalt;
        } elseif ($xtippervereinradio == 2) {
            $_SESSION['lmotipperverein'] = $xtippervereinneu;
        } else {
            $_SESSION['lmotipperverein'] = '';
        }
        $users[$save] = $tipp_tipper_daten[0] . '|' . $tipp_tipper_daten[1] . '|' . $tipp_tipper_daten[2] . '|';
        if ($tipp_realname != -1) {
            $users[$save] = $users[$save] . $xtippervorname . ' ' . $xtippernachname;
        }
        $users[$save] = $users[$save] . '|' . $xtipperemail . '|' . $_SESSION['lmotipperverein'];
        if ($tipp_adresse == 1) {
            $users[$save] .= '|' . $xtipperstrasse . '|' . $xtipperplz . '|' . $xtipperort;
        } else {
            $users[$save] .= '|' . $tipp_tipper_daten[6] . '|' . $tipp_tipper_daten[7] . '|' . $tipp_tipper_daten[8];
        }
        $users[$save] .= '|';
        if ($xnews == 1) {
            $users[$save] .= '1';
        } else {
            $users[$save] .= '-1';
        }
        $users[$save] .= '|';
        if ($xremind == 1) {
            $users[$save] .= '1';
        } else {
            $users[$save] .= '-1';
        }
        $users[$save] .= '|EOL';
        require(PATH_TO_ADDONDIR . '/tipp/lmo-tippsaveauth.php');
        /**Freischaltcode versenden*/
        if ($tipp_freischaltcode != 1 && $xtipperemail != $tipp_tipper_daten[4]) {
            include(PATH_TO_ADDONDIR . '/tipp/lmo-admintippfreischaltung.php');
        }

    } // end ($newpage == 1)
    ?>
<table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
  <caption><?php echo $_SESSION['lmotippername'];
    if ($_SESSION['lmotipperverein'] != '') {
        echo ' - ' . $_SESSION['lmotipperverein'];
    } ?></caption>
  <tr>
    <th align="center"><?php echo $text['tipp'][106];
    if ($tipp_tipperimteam >= 0) {
        echo ' / ' . $text['tipp'][2];
    } ?></th>
  </tr>
<?php
    if ($newpage != 1) { ?>
  <tr>
    <td align="center">
      <form name="lmotippedit" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <input type="hidden" name="action" value="tipp">
        <input type="hidden" name="todo" value="daten">
        <input type="hidden" name="newpage" value="1">
        <table class="lmoInner" cellspacing="0" cellpadding="0" border="0"><?php
        if ($tipp_realname != 0) { ?>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="right"><?php echo ' ' . $text['tipp'][14]; ?> &nbsp;</td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtippervorname" size="25" maxlength="32" value="<?php echo substr($tipp_tipper_daten[3], 0, strpos($tipp_tipper_daten[3], ' ')); ?>"> &nbsp;</td>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="right"><?php echo ' ' . $text['tipp'][15]; ?> &nbsp;</td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtippernachname" size="25" maxlength="32" value="<?php echo substr($tipp_tipper_daten[3], strpos($tipp_tipper_daten[3], ' ') + 1); ?>"> &nbsp;</td>
          </tr>
<?php
        }
        if ($tipp_adresse == 1) { ?>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="right"><?php echo ' ' . $text['tipp'][126]; ?> &nbsp;</td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtipperstrasse" size="25" maxlength="32" value="<?php echo $tipp_tipper_daten[6]; ?>"> &nbsp;</td>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="right"><?php echo ' ' . $text['tipp'][127]; ?> &nbsp;</td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtipperplz" size="7" maxlength="5" value="<?php echo $tipp_tipper_daten[7]; ?>"> &nbsp;</td>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="right"><?php echo ' ' . $text['tipp'][128]; ?> &nbsp;</td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtipperort" size="25" maxlength="32" value="<?php echo $tipp_tipper_daten[8]; ?>"> &nbsp;</td>
          </tr>
<?php
        } ?>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="right"><?php echo ' ' . $text['tipp'][16]; ?> &nbsp;</td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtipperemail" size="25" maxlength="64" value="<?php echo $tipp_tipper_daten[4]; ?>"> &nbsp;</td>
          </tr><?php
        if ($tipp_freischaltcode == 1) { ?>
          <tr>
            <td width="20">&nbsp;</td>
            <td align="right"><abbr title="<?php echo $text['tipp'][300]?>"><?php echo ' ' . $text['tipp'][16] . ' ' . $text['tipp'][19]; ?></abbr></td>
            <td align="left"><input class="lmo-formular-input" type="text" name="xtipperemail2" size="25" maxlength="64" value="<?php echo $tipp_tipper_daten[4]; ?>"></td>
          </tr>
<?php
        } ?>
          <tr>
            <th align="left" colspan="3"><?php echo $text['tipp'][207]; ?></th>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td>&nbsp;</td>
            <td class="nobr" align="left">
            <input type="checkbox" name="xnews" value="1"<?php if ($tipp_tipper_daten[9] != -1) {
                echo ' checked';
            } ?>><?php echo $text['tipp'][206] ?><br>
            <input type="checkbox" name="xremind" value="1"<?php if ($tipp_tipper_daten[10] != -1) {
                echo ' checked';
            } ?>><?php echo $text['tipp'][167] ?>
            </td>
          </tr><?php
        if ($tipp_tipperimteam >= 0) { ?>
          <tr>
            <th align="left" colspan="3"><?php echo $text['tipp'][47]; ?></th>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" colspan="2" align="left"><input type="radio" name="xtippervereinradio" value="0"<?php if ($xtippervereinradio == 0) {
                echo ' checked';
            } ?>> <?php echo $text['tipp'][50]; ?></td>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="left"><input type="radio" name="xtippervereinradio" value="1"<?php if ($xtippervereinradio == 1) {
                echo ' checked';
            } ?>> <?php echo $text['tipp'][48]; ?> &nbsp;</td>
            <td class="nobr" align="left">
              <select name="xtippervereinalt" onChange="xtippervereinradio[1].checked=true">
<?php
            echo '                <option value=""';
            if ($xtippervereinalt == '') {
                echo ' selected';
            } echo '>' . $text['tipp'][51] . '</option>';
            require(PATH_TO_ADDONDIR . '/tipp/lmo-tippnewteams.php'); ?>
              </select>
            </td>
          </tr>
          <tr>
            <td width="20">&nbsp;</td>
            <td class="nobr" align="left"><input type="radio" name="xtippervereinradio" value="2"<?php if ($xtippervereinradio == 2) {
                echo ' checked';
            } ?>><?php echo $text['tipp'][49]; ?></td>
            <td class="nobr" align="left"><input class="lmo-formular-input" type="text" name="xtippervereinneu" size="25" maxlength="32" value="<?php echo $xtippervereinneu; ?>" onFocus="xtippervereinradio[2].checked=true"></td>
          </tr><?php
        }
        if ($tipp_tipper_gefunden == 1) { ?>
          <tr>
            <td class="lmost4" colspan="3" align="right">
              <input class="lmo-formular-button" type="submit" name="xtippersub" value="<?php echo $text[329]; ?>">
            </td>
          </tr>
          <tr>
            <td colspan="3" align="left"><?php echo getMessage('<strong>' . $text['tipp'][82] . '</strong> ' . $text['tipp'][137], true); ?></td>
          </tr>
<?php
        } ?>
        </table>
      </form>
    </td>
  </tr><?php
    } else { /* Anmeldung erfolgreich */?>
  <tr>
    <td align="center"><?php echo getMessage($text['tipp'][121]); ?></td>
  </tr>
  <tr>
    <td class="lmoFooter" align="right"><a href="<?php echo $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo='; ?>"><?php echo $text[5] . ' ' . $text['tipp'][1]; ?></a></td>
  </tr><?php
    } ?>
</table>
<?php
}
$file = ''; ?>
