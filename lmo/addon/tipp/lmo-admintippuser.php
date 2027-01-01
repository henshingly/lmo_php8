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

$tipper_sort = isset($_REQUEST['tipper_sort']) ? $_REQUEST['tipper_sort'] : '';
if (!is_string($tipper_sort) || !in_array($tipper_sort, ['id', 'nick', 'name', 'team', 'ltipp'], true)) {
    $tipper_sort = '';
}
$del = isset($_REQUEST['del']) ? $_REQUEST['del'] : '';
if (!is_string($del)) {
    $del = '';
}

require_once(PATH_TO_LMO . '/lmo-admintest.php');
if ($_SESSION['lmouserok'] == 2) {
    $pswfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_tippauthtxt;

    $users = lmo_tipper_lines($pswfile);
    array_unshift($users, '');

    // Löschen nur mit gültigem Sicherheits-Token (CSRF-Schutz)
    if ($del != '' && !lmo_csrf_check($_REQUEST['token'] ?? null)) {
        echo getMessage($text[5076], true);
        $del = '';
    }
    if ($del != '') {
        $gef = 0;
        for ($i = 1; $i < count($users) && $gef == 0; $i++) {
            $dummb = explode('|', $users[$i]);
            if ($del == $dummb[0]) {
                // Nick gefunden
                $gef = 1;
                $del = $i;
            }
        }
        if ($gef == 1) {
            $userf3 = explode('|', $users[$del]);
            $verz = opendir(substr(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp, 0, -1));
            $dummy = [];
            while ($files = readdir($verz)) {
                if (substr($files, -5 - strlen($userf3[0])) == '_' . $userf3[0] . '.tip') {
                    array_push($dummy, $files);
                }
            }
            closedir($verz);
            $anztippfiles = count($dummy);
            for ($k = 0; $k < $anztippfiles; $k++) {
                @unlink(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . $dummy[$k]); // Tipps löschen
            }

            for ($i = $del + 1; $i < count($users); $i++) {
                $users[$i - 1] = $users[$i];
            }
            array_pop($users); // die letzte Zeile abgeschnitten
            require(PATH_TO_ADDONDIR . '/tipp/lmo-tippsaveauth.php');
        }
    }
    include(PATH_TO_ADDONDIR . '/tipp/lmo-admintippmenu.php');
    ?>
<table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
  <tr>
    <td align="center"><h1><?php echo $text['tipp'][114] ?></h1></td>
  </tr>
  <tr>
    <td align="center">
      <script type="text/javascript" src="<?php echo URL_TO_LMO; ?>/js/sortable/sortabletable.js"></script>
      <script type="text/javascript" src="<?php echo URL_TO_LMO; ?>/js/sortable/limSortFunctions.js"></script>
      <table id="tipper" class="lmoInner" cellspacing="0" cellpadding="0" border="0">
<?php
      if (count($users) > 1) {
          $tipper_sort_direction = (isset($_GET['tipper_sort_direction']) && $_GET['tipper_sort_direction'] === 'desc') ? 'desc' : 'asc';
          if ($tipper_sort == '') {
              $tipper_sort = 'id';
          }
          $adds = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=tippuser&amp;tipper_sort=';
          $added = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=tippuseredit&amp;nick=';
          $addd = $_SERVER['PHP_SELF'] . '?action=admin&amp;todo=tippuser&amp;tipper_sort=' . $tipper_sort . '&amp;token=' . lmo_csrf_token() . '&amp;del='; ?>
      <thead>
        <tr>
          <th class="nobr" align="right"></th>
          <th class="nobr" align="right">
            <script type="text/javascript">document.write('#');</script>
            <noscript>
              <a href="<?php echo $adds; ?>id&amp;tipper_sort_direction=asc" title="<?php echo $text[527] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="7" height="7" border="0" alt="&and;"></a>
              #
              <a href="<?php echo $adds; ?>id&amp;tipper_sort_direction=desc" title="<?php echo $text[528] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="7" height="7" border="0" alt="&or;"></a>
            </noscript>
          </th>
          <th align="left" class="nobr">
            <script type="text/javascript">document.write('<?php echo $text['tipp'][23]; ?>');</script>
            <noscript>
              <a href="<?php echo $adds; ?>nick&amp;tipper_sort_direction=asc" title="<?php echo $text[527] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="7" height="7" border="0" alt="&and;"></a>
              <?php echo $text['tipp'][23]; ?>
              <a href="<?php echo $adds; ?>nick&amp;tipper_sort_direction=desc" title="<?php echo $text[528] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="7" height="7" border="0" alt="&or;"></a>
            </noscript>
          </th>
          <th align="left" class="nobr">
            <script type="text/javascript">document.write('<?php echo $text['tipp'][134]; ?>');</script>
            <noscript>
              <a href="<?php echo $adds; ?>name&amp;tipper_sort_direction=asc" title="<?php echo $text[527] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="7" height="7" border="0" alt="&and;"></a>
              <?php echo $text['tipp'][134]; ?>
              <a href="<?php echo $adds; ?>name&amp;tipper_sort_direction=desc" title="<?php echo $text[528] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="7" height="7" border="0" alt="&or;"></a>
            </noscript>
          </th>
          <th align="left" class="nobr">
            <script type="text/javascript">document.write('<?php echo $text['tipp'][27]; ?>');</script>
            <noscript>
              <a href="<?php echo $adds; ?>team&amp;tipper_sort_direction=asc" title="<?php echo $text[527] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="7" height="7" border="0" alt="&and;"></a>
              <?php echo $text['tipp'][27]; ?>
              <a href="<?php echo $adds; ?>team&amp;tipper_sort_direction=desc" title="<?php echo $text[528] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="7" height="7" border="0" alt="&or;"></a>
            </noscript>
          </th>
          <th align="left" class="nobr">
            <script type="text/javascript">document.write('<?php echo $text['tipp'][270]; ?>');</script>
            <noscript>
              <a href="<?php echo $adds; ?>ltipp&amp;tipper_sort_direction=asc" title="<?php echo $text[527] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/upsimple.png" width="7" height="7" border="0" alt="&and;"></a>
              <?php echo $text['tipp'][270]; ?>
              <a href="<?php echo $adds; ?>ltipp&amp;tipper_sort_direction=desc" title="<?php echo $text[528] . '&nbsp;' . $text[526]; ?>" onClick="return chklmolink();"><img src="<?php echo URL_TO_IMGDIR; ?>/downsimple.png" width="7" height="7" border="0" alt="&or;"></a>
            </noscript>
          </th>
          <th>&nbsp;</th>
          <th>&nbsp;</th>
        </tr>
      </thead><?php
          $tab0 = [];
          $anztipper = count($users);
          $id = array_pad([], $anztipper, '');
          $nick = array_pad([], $anztipper, '');
          $pass = array_pad([], $anztipper, '');
          $name = array_pad([], $anztipper, '');
          $email = array_pad([], $anztipper, '');
          $team = array_pad([], $anztipper, '');
          $ltipp = array_pad([], $anztipper, '');
          $freig = array_pad([], $anztipper, '');
          for ($i = 1; $i < $anztipper; $i++) {
              $userd = explode('|', $users[$i]);
              $id[$i] = $i;
              $nick[$i] = $userd[0];
              $pass[$i] = $userd[1];
              $name[$i] = substr($userd[3], 0, strpos($userd[3], ' ')) . '&nbsp;' . substr($userd[3], strpos($userd[3], ' ') + 1);    // Vorname Nachname
              $email[$i] = $userd[4];
              $team[$i] = $userd[5];
              $ltipp[$i] = 0;
              $freig[$i] = $userd[2];
              $verz = opendir(substr(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp, 0, -1));
              if ($verz) {
                  while ($files = readdir($verz)) {
                      if (substr($files, -5 - strlen($userd[0])) == '_' . $userd[0] . '.tip') {
                          if (filemtime(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . $files) > $ltipp[$i]) {
                              $ltipp[$i] = filemtime(PATH_TO_ADDONDIR . '/tipp/' . $tipp_dirtipp . $files);
                          }
                      }
                  }
                  $tab0[$i]['id'] = $id[$i];
                  $tab0[$i]['nick'] = $nick[$i];
                  $tab0[$i]['name'] = $name[$i];
                  $tab0[$i]['email'] = $email[$i];
                  $tab0[$i]['team'] = $team[$i];
                  $tab0[$i]['ltipp'] = $ltipp[$i];
                  $tab0[$i]['freig'] = $freig[$i];
                  closedir($verz);
              }
          }

          usort($tab0, 'cmp');
          if ($tipper_sort_direction == 'desc') {
              $tab0 = array_reverse($tab0);
          } ?>
        <tbody><?php
          for ($x = 0; $x < $anztipper - 1; $x++) {?>
        <tr>
          <td align="left"><?php
              if ($tab0[$x]['freig'] != '5') {?>
            <img src="<?php echo URL_TO_IMGDIR; ?>/wrong.svg" border="0" height="20" alt="+"><?php
              } else {?>
            <img src="<?php echo URL_TO_IMGDIR; ?>/right.svg" border="0" height="20" alt="-"><?php
              }?> </td>
          <td align="right"><?php echo $tab0[$x]['id']; ?></td>
          <td align="left"><?php
              if ($tab0[$x]['email'] != '') {?>
            <a href="mailto:<?php echo $tab0[$x]['email']; ?>"><?php echo $tab0[$x]['nick']; ?></a><?php
              } else {
                  echo $tab0[$x]['nick'];
              }?> </td>
          <td align="left"><?php echo $tab0[$x]['name']; ?></td>
          <td align="left"><?php echo $tab0[$x]['team']; ?></td>
          <td align="left"><?php if ($tab0[$x]['ltipp'] > 0) {
              echo date('d.m.Y H:i', $tab0[$x]['ltipp']);
          } ?></td>
          <td align="left"><a href='<?php echo $added . $tab0[$x]['nick']; ?>' onClick="return chklmolink();"><?php echo $text['tipp'][98]; ?></a></td>
          <td align="left"><a href='<?php echo $addd . rawurlencode((string)$tab0[$x]['nick']); ?>' onClick="return confirm('<?php echo $text[499]; ?>');"><img src="<?php echo URL_TO_IMGDIR; ?>/delete.svg" border="0" height="18" alt="<?php echo $text[82]; ?>"></a></td>
        </tr><?php
          }?>
        </tbody><?php
      } ?>
      </table><?php
      if (count($users) > 1) {?>
      <script type="text/javascript">
          var tipperTable = new SortableTable(document.getElementById("tipper"),["None","Number","CaseInsensitiveString","CaseInsensitiveString","CaseInsensitiveString","GermanDateTime","None","None"]);
          tipperTable.sort(1);
       </script><?php
      }?>
    </td>
  </tr>
  <tr>
    <th class="lmoMenu" align="center">
      <a href="<?php echo $_SERVER['PHP_SELF']; ?>?action=admin&amp;todo=tippuseredit&amp;save=-1"><?php echo $text['tipp'][136]; ?></a>
    </th>
  </tr>
</table><?php }
function cmp($a1, $a2)
{
    global $tipper_sort;
    if (is_numeric($a1[$tipper_sort]) && is_numeric($a2[$tipper_sort])) {  //Numerischer Vergleich
        if ($a2[$tipper_sort] == $a1[$tipper_sort]) {
            return 0;
        }
        return ($a1[$tipper_sort] > $a2[$tipper_sort]) ? 1 : -1;
    } else { //Stringvergleich
        $a1[$tipper_sort] = strtr($a1[$tipper_sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
        $a2[$tipper_sort] = strtr($a2[$tipper_sort], '¥µÀÁÂÃÄÅÆÇÈÉÊËÌÍÎÏÐÑÒÓÔÕÖØÙÚÛÜÝßàáâãäåæçèéêëìíîïðñòóôõöøùúûüýÿ', 'YuAAAAAAACEEEEIIIIDNOOOOOOUUUUYsaaaaaaaceeeeiiiionoooooouuuuyy');
        return strnatcasecmp($a1[$tipper_sort], $a2[$tipper_sort]);
    }
}

?>
