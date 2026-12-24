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
  *
  */

require_once(PATH_TO_LMO . '/lmo-admintest.php');

// Sicheren Hashing-Algorithmus definieren
$bestAlgo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;

if ($_SESSION['lmouserok'] == 2) {
    $del = isset($_GET['del']) && is_scalar($_GET['del']) && preg_match('~^[0-9]+$~', (string)$_GET['del']) ? (int)$_GET['del'] : -1;
    $save = isset($_POST['save']) && is_scalar($_POST['save']) && preg_match('~^-?[0-9]+$~', (string)$_POST['save']) ? (int)$_POST['save'] : -2;
    $show = isset($_REQUEST['show']) && is_scalar($_REQUEST['show']) && preg_match('~^-?[0-9]+$~', (string)$_REQUEST['show']) ? (int)$_REQUEST['show'] : -1;

    require(PATH_TO_LMO . '/lmo-loadauth.php');

    // Änderungen nur mit gültigem Sicherheits-Token (CSRF-Schutz)
    if ($save >= -1 && !lmo_csrf_check($_POST['token'] ?? null)) {
        echo getMessage($text[5076], true);
        $save = -2;
    }
    if ($del >= 0 && !lmo_csrf_check($_GET['token'] ?? null)) {
        echo getMessage($text[5076], true);
        $del = -1;
    }

    // Benutzername prüfen: 1 bis 32 Zeichen, keine Steuerzeichen und kein |, " oder \ (die Benutzerdatei ist durch | getrennt)
    $lmo_user_name_ok = function ($name) {
        return is_string($name) && preg_match('~^[^|"\\\\\x00-\x1F\x7F]{1,32}$~u', $name) === 1;
    };

    if ($save >= 0 && !isset($lmo_admin_data[$save])) {
        $save = -2;
    }
    if ($save >= 0) {
        if (isset($_POST['xadmin_name' . $save]) && isset($_POST['xadmin_pass' . $save]) && isset($_POST['xadmin_rang' . $save])
            && is_string($_POST['xadmin_name' . $save]) && is_string($_POST['xadmin_pass' . $save]) && is_string($_POST['xadmin_rang' . $save])) {

            $inputPass = trim($_POST['xadmin_pass' . $save]);
            $oldHash = $lmo_admin_data[$save][1];
            $inputName = trim($_POST['xadmin_name' . $save]);
            // Der Hauptadmin (Eintrag 0) bleibt immer Admin, sonst nur Rang 1 oder 2
            $inputRang = $save == 0 ? '2' : (trim($_POST['xadmin_rang' . $save]) == '2' ? '2' : '1');
            $name_dupe = false;
            foreach ($lmo_admin_data as $dupe_key => $dupe_admin) {
                if ($dupe_key != $save && is_array($dupe_admin) && $dupe_admin[0] === $inputName) {
                    $name_dupe = true;
                }
            }
            if (!$lmo_user_name_ok($inputName) || $name_dupe) {
                echo getMessage($text[567], true);
                $inputName = $lmo_admin_data[$save][0];
            }

            // Nur neu hashen, wenn das Passwort-Feld geändert wurde und kein Hash ist
            if (!empty($inputPass) && $inputPass !== $oldHash) {
                $finalPass = password_hash($inputPass, $bestAlgo);
            } else {
                $finalPass = $oldHash; // Bestehenden Hash beibehalten
            }

            $lmo_admin_data[$save] = [$inputName, $finalPass, $inputRang];

            $lmo_helfer_ligen_neu = [];
            if ($inputRang == 1) {  // Hilfsadmin -> Ligen herausfinden
                $lmo_helfer_ligen = isset($_POST['xhelfer_ligen' . $save]) && is_array($_POST['xhelfer_ligen' . $save]) ? array_values(array_filter($_POST['xhelfer_ligen' . $save], 'is_string')) : [];
                if (count($lmo_helfer_ligen) > 0) {
                    for ($u = 0; $u < count($lmo_helfer_ligen); $u++) {  //Alle Ligen durchgehen
                        $l = strlen($lmo_helfer_ligen[$u]) - 4;
                        if (substr($lmo_helfer_ligen[$u], -4) == '.l98') {
                            $lmo_helfer_ligen[$u] = substr($lmo_helfer_ligen[$u], 0, $l);  // l98-Endung entfernen
                        }
                        while (strrchr($lmo_helfer_ligen[$u], '/') !== false) {
                            $lmo_helfer_ligen[$u] = strrchr($lmo_helfer_ligen[$u], '/');
                            $l = strlen($lmo_helfer_ligen[$u]) - 1;
                            $lmo_helfer_ligen[$u] = substr($lmo_helfer_ligen[$u], 1, $l);
                        }
                        if (preg_match('~^[^,|"\x00-\x1F]+$~', $lmo_helfer_ligen[$u]) === 1 && file_exists(PATH_TO_LMO . '/' . $dirliga . $lmo_helfer_ligen[$u] . '.l98') === true) {  // Datei existiert
                            $lmo_helfer_ligen_neu[] = $lmo_helfer_ligen[$u];
                        }
                    }
                }
            }  // Ende Hilfsadmin
            $lmo_admin_data[$save][3] = implode(',', $lmo_helfer_ligen_neu); // Ligen hinzufügen
            // Erweiterter Hilfsadmin
            if ($inputRang == 1 && isset($_POST['xadmin_erweitert' . $save])) {
                $lmo_admin_data[$save][4] = '1';
            } else {
                $lmo_admin_data[$save][4] = '0';
            }
        }
        $main_admin = array_shift($lmo_admin_data);
        usort($lmo_admin_data, 'sort_admin');
        array_unshift($lmo_admin_data, $main_admin);
        require(PATH_TO_LMO . '/lmo-saveauth.php');
        require(PATH_TO_LMO . '/lmo-loadauth.php');

    } elseif ($del >= 1 && isset($lmo_admin_data[$del])) {  // User löschen (der Hauptadmin mit Nummer 0 kann nicht gelöscht werden)
        $lmo_admin_data[$del] = '';
        require(PATH_TO_LMO . '/lmo-saveauth.php');
        require(PATH_TO_LMO . '/lmo-loadauth.php');

    } elseif ($save == -1) {  // Neuen User anlegen
        $admin_dupe = 0;
        $newName = isset($_POST['xadmin_name']) && is_string($_POST['xadmin_name']) ? trim($_POST['xadmin_name']) : '';
        $newPass = isset($_POST['xadmin_pass']) && is_string($_POST['xadmin_pass']) ? trim($_POST['xadmin_pass']) : '';
        foreach ($lmo_admin_data as $admin) {
            if ($newName === $admin[0]) {
                $admin_dupe = 1;
                break;
            }
        }
        if (empty($admin_dupe) && $lmo_user_name_ok($newName) && $newPass !== '') {
            // Passwort für neuen User sofort sicher hashen
            $newHash = password_hash($newPass, $bestAlgo);
            $lmo_admin_data[] = [$newName, $newHash, 1, '', ''];

            require(PATH_TO_LMO . '/lmo-saveauth.php');
            require(PATH_TO_LMO . '/lmo-loadauth.php');
            $show = count($lmo_admin_data) - 1;
        } else {
            echo getMessage($text[567], true);
            $show = -1;
        }
    }
    ?>
      <table class="lmoSubmenu" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center"><a href="<?php echo $addr_options; ?>" onclick="return chklmolink();" title="<?php echo $text[320]; ?>"><?php echo $text[319]; ?></a></td>
          <td align="center"><a href="<?php echo $addr_addons; ?>" onclick="return chklmolink();" title="<?php echo $text[498]; ?>"><?php echo $text[497]; ?></a></td>
          <td align="center"><a href="<?php echo $addr_design; ?>" onclick="return chklmolink();" title="<?php echo $text[422]; ?>"><?php echo $text[421]; ?></a></td>
          <td align="center"><?php echo $text[317]; ?></td>
        </tr>
      </table>

      <table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center" colspan="2"><h1><?php echo $text[321]; ?></h1></td>
        </tr>
        <tr>
          <td valign="top">
            <table class="lmoMenu" cellspacing="0" cellpadding="0" border="0">
<?php
        $testshow = 0;
    foreach ($lmo_admin_data as $lmo_admin) {
        $lmo_admin_name_h = htmlspecialchars((string)$lmo_admin[0], ENT_QUOTES, 'UTF-8');
        $show_admin_name = $lmo_admin[2] == 2 ? '<em>' . $lmo_admin_name_h . '</em>' : $lmo_admin_name_h; ?>
              <tr>
                <td align="right"><?php
        if ($show == $testshow) {
            echo ' ' . $show_admin_name . "\n";
        } else { ?><a href="<?php echo $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=user&amp;show=' . $testshow; ?>"><?php echo $show_admin_name; ?></a><?php } ?></td>
              </tr><?php
        $testshow++;
    } ?>
            </table>
          </td>
          <td align="center" valign="top">
            <form name="lmoedit<?php echo $show; ?>" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
              <input type="hidden" name="action" value="admin">
              <input type="hidden" name="todo" value="user">
              <input type="hidden" name="save" value="<?php echo $show; ?>">
              <input type="hidden" name="token" value="<?php echo lmo_csrf_token(); ?>">
              <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
<?php
    $testshow = 0;
    foreach ($lmo_admin_data as $lmo_admin) {
        if ($show == -1 && $testshow == 0) { ?>
                <tr>
                  <td align="center">&nbsp;<br><?php echo $text[318]; ?><br>&nbsp;</td>
                </tr>
<?php
        }
        if ($show == $testshow) { ?>
                <tr>
                  <td align="right"><?php echo $text[306]; ?></td>
                  <td align="left" colspan="2"><input class="lmo-formular-input" type="text" name="xadmin_name<?php echo $testshow; ?>" size="16" maxlength="32" value="<?php echo htmlspecialchars((string)$lmo_admin[0], ENT_QUOTES, 'UTF-8'); ?>"></td>
                </tr>
                <tr>
                  <td align="right"><?php echo $text[308]; ?></td>
                  <td align="left" colspan="2"><input class="lmo-formular-input" type="password" name="xadmin_pass<?php echo $show; ?>" size="16" maxlength="32" value=""></td>
                </tr>
                <tr>
                  <td align="right" rowspan="2"><?php echo $text[324]; ?></td>
                  <td align="left" colspan="2"><input onClick="document.lmoedit<?php echo $show; ?>.xadmin_erweitert<?php echo $show; ?>.disabled=true" class="lmo-formular-input" type="radio" name="xadmin_rang<?php echo $show; ?>" value="2" <?php if ($lmo_admin[2] == 2) {
                      echo ' checked';
                  } ?>><?php echo $text[326]; ?></td>
                </tr>
                <tr>
                  <td align="left" colspan="2"><input onClick="document.lmoedit<?php echo $show; ?>.xadmin_erweitert<?php echo $show; ?>.disabled=false" class="lmo-formular-input" type="radio" name="xadmin_rang<?php echo $show; ?>" value="1" <?php if ($lmo_admin[2] == 1) {
                      echo ' checked';
                  } ?>><?php echo $text[325]; ?></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td align="left"><input class="lmo-formular-input" type="checkbox" name="xadmin_erweitert<?php echo $show; ?>" <?php if (isset($lmo_admin[4]) && $lmo_admin[4] == 1) {
                      echo ' checked';
                  } ?> <?php if ($lmo_admin[2] == 2) {
                      echo ' disabled';
                  } ?>><acronym title="<?php echo $text[560]; ?>"><?php echo $text[559]; ?></acronym></td>
                </tr>
<?php
            if ($lmo_admin[2] == 1) { ?>
                <tr>
                  <th colspan="3"><acronym title="<?php echo $text[398]; ?>"><?php echo $text[397]; ?></acronym></th>
                </tr>
<?php
                $helfer_ligen = explode(',', $lmo_admin_data[$testshow][3]);
                $handle = opendir(PATH_TO_LMO . '/' . $dirliga);
                while ($file = readdir($handle)) {
                    require(PATH_TO_LMO . '/lmo-openfilename.php');
                    if (substr($file, -4) == '.l98') {
                        $ligenname = substr($file, 0, -4); ?>
                <tr>
                  <td align="left" class="lmost5" colspan="3"><input class="lmo-formular-input" type="checkbox" name="xhelfer_ligen<?php echo $show; ?>[]" value="<?php echo htmlspecialchars($ligenname, ENT_QUOTES, 'UTF-8'); ?>"<?php if (in_array($ligenname, $helfer_ligen)) {
                      echo ' checked';
                  } ?>><?php echo htmlspecialchars((string)$titel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false); ?></td>
                </tr>
<?php
                    }
                }
            } ?>
                <tr>
                  <td>&nbsp;</td>
                  <td align="center"><acronym title="<?php echo $text[327]; ?>"><input class="lmo-formular-button" type="submit" value="<?php echo $text[329]; ?>"></acronym></td>
<?php
            if ($testshow != 0) { ?>
                  <td align="right"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?action=admin&amp;todo=user&amp;del=<?php echo $show; ?>&amp;token=<?php echo lmo_csrf_token(); ?>" onclick="return confirm('<?php echo $text[499]; ?>');"><img border="0" height="18" src="<?php echo URL_TO_IMGDIR; ?>/delete.svg" alt="<?php echo $text[82]; ?>" title="<?php echo $text[328]; ?>"></a></td>
<?php
            } ?>
                </tr>
<?php
        }
        $testshow++;
    } ?>
              </table>
            </form>
          </td>
        </tr>
        <tr>
          <th colspan="2"><h1><?php echo $text[331]; ?></h1></th>
        </tr>
        <tr>
          <td align="center" colspan="2">
            <form name="lmoeditx" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
              <input type="hidden" name="action" value="admin"><input type="hidden" name="todo" value="user"><input type="hidden" name="save" value="-1"><input type="hidden" name="token" value="<?php echo lmo_csrf_token(); ?>">
              <input type="hidden" name="show" value="<?php echo count($lmo_admin_data); ?>">
              <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
                <tr>
                  <td align="right"><input class="lmo-formular-input" type="text" name="xadmin_name" size="16" maxlength="32" value="NeuerUser"></td>
                  <td align="left"><input class="lmo-formular-input" type="password" name="xadmin_pass" size="16" maxlength="32" value=""></td>
                  <td align="right"><input class="lmo-formular-button" type="submit" value="<?php echo $text[329]; ?>" title="<?php echo $text[327]; ?>"></td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
      </table>
<?php
}

function sort_admin($admin_a, $admin_b)
{
    return strnatcasecmp($admin_a[0], $admin_b[0]);
}
?>