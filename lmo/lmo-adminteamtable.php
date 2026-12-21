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
  * Teamtabelle abgleichen: listet alle Teamnamen aus den Ligadateien auf, die nicht in der
  * zentralen Teamtabelle (config/teams.php) stehen, und lässt sie als Alias oder neues Team eintragen.
  */

require_once(PATH_TO_LMO . '/lmo-admintest.php');
require_once(PATH_TO_LMO . '/includes/lmo-teamtable.class.php');

/**
 * Liest alle Ligadateien (ohne den Ordner dfb direkt unter ligen) und sammelt die Namen,
 * die nicht in der Teamtabelle stehen. Die Anhänge " II", " (A)" und " (N)" werden abgetrennt.
 */
function lmo_teamtable_scan($table, $root)
{
    $unknown = [];
    $files = 0;
    if (!is_dir($root)) {
        return [$unknown, $files];
    }
    $skip = str_replace('\\', '/', $root) . '/dfb';
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $path = str_replace('\\', '/', $f->getPathname());
        if (!$f->isFile() || strtolower(substr($path, -4)) !== '.l98' || strpos($path, $skip . '/') === 0) {
            continue;
        }
        $files++;
        $section = '';
        $names = [];
        $mids = [];
        $shorts = [];
        foreach ((array)file($path, FILE_IGNORE_NEW_LINES) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if ($line[0] === '[') {
                $section = strtolower(trim($line, '[]'));
                continue;
            }
            if (($section === 'teams' || $section === 'teamm' || $section === 'teamk') && preg_match('/^(\d+)=(.*)$/', $line, $m)) {
                if ($section === 'teams') {
                    $names[$m[1]] = $m[2];
                } elseif ($section === 'teamm') {
                    $mids[$m[1]] = $m[2];
                } else {
                    $shorts[$m[1]] = $m[2];
                }
            }
        }
        $rel = ltrim(substr($path, strlen(str_replace('\\', '/', $root))), '/');
        foreach ($names as $nr => $name) {
            $name = trim($name);
            if ($name === '' || $name === '___' || !mb_check_encoding($name, 'UTF-8') || $table->findByName($name) !== null) {
                continue;
            }
            $marker = false;
            $base = $name;
            if (preg_match('/^(.*?)(?: \((?:A|N)\)| II)$/u', $name, $m)) {
                $base = $m[1];
                $marker = true;
            }
            $key = LmoTeamTable::norm($base);
            if (!isset($unknown[$key])) {
                $unknown[$key] = ['name' => $base, 'files' => [], 'mid' => '', 'short' => ''];
            }
            $unknown[$key]['files'][$rel] = true;
            if (!$marker && $unknown[$key]['mid'] === '') {
                $unknown[$key]['mid'] = isset($mids[$nr]) ? $mids[$nr] : '';
                $unknown[$key]['short'] = isset($shorts[$nr]) ? $shorts[$nr] : '';
            }
        }
    }
    uasort($unknown, function ($a, $b) {
        return strcasecmp($a['name'], $b['name']);
    });
    return [$unknown, $files];
}

if ($_SESSION['lmouserok'] == 2) {
    if (empty($_SESSION['lmo_csrf_teamtable'])) {
        $_SESSION['lmo_csrf_teamtable'] = bin2hex(random_bytes(16));
    }
    $tt = LmoTeamTable::get();
    $ttmsg = '';
    $ttfile = PATH_TO_CONFIGDIR . '/teams.php';
    $ttwritable = is_file($ttfile) && is_writable($ttfile);

    if (isset($_POST['ttsave'])) {
        if (!isset($_POST['tttoken']) || !hash_equals($_SESSION['lmo_csrf_teamtable'], (string)$_POST['tttoken'])) {
            $ttmsg .= getMessage($text[5054], true);
        } elseif (!$ttwritable) {
            $ttmsg .= getMessage($text[5057], true);
        } else {
            $ttnew = 0;
            $ttalias = 0;
            $ttnames = isset($_POST['ttname']) && is_array($_POST['ttname']) ? $_POST['ttname'] : [];
            foreach ($ttnames as $ttk => $ttname) {
                $ttact = isset($_POST['ttact'][$ttk]) ? (string)$_POST['ttact'][$ttk] : '';
                $ttname = trim((string)$ttname);
                if ($ttname === '' || $ttact === '') {
                    continue;
                }
                if ($ttact === 'new') {
                    $ttmid = isset($_POST['ttmid'][$ttk]) ? trim((string)$_POST['ttmid'][$ttk]) : '';
                    $ttshort = isset($_POST['ttshort'][$ttk]) ? trim((string)$_POST['ttshort'][$ttk]) : '';
                    if ($ttmid === '' || $ttshort === '') {
                        continue;
                    }
                    if ($tt->shortExists($ttshort)) {
                        $ttmsg .= getMessage(htmlspecialchars($ttname) . ': ' . sprintf($text[5055], htmlspecialchars($ttshort)), true);
                        continue;
                    }
                    if ($tt->add($ttname, $ttmid, $ttshort) > 0) {
                        $ttnew++;
                    }
                } elseif (strpos($ttact, 'a:') === 0) {
                    if ($tt->findById((int)substr($ttact, 2)) !== null && $tt->addAlias((int)substr($ttact, 2), $ttname)) {
                        $ttalias++;
                    }
                }
            }
            $ttmsg .= getMessage(sprintf($text[5056], $ttnew, $ttalias));
        }
    }

    $ttroot = rtrim(PATH_TO_LMO . '/' . $dirliga, '/');
    list($ttunknown, $ttfiles) = lmo_teamtable_scan($tt, $ttroot);
    $ttlimit = 100;
    ?>
      <table class="lmoSubmenu" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center"><a href="<?php echo $addr_options; ?>" onclick="return chklmolink();" title="<?php echo $text[320]; ?>"><?php echo $text[319]; ?></a></td>
          <td align="center"><a href="<?php echo $addr_addons; ?>" onclick="return chklmolink();" title="<?php echo $text[498]; ?>"><?php echo $text[497]; ?></a></td>
          <td align="center"><a href="<?php echo $addr_design; ?>" onclick="return chklmolink();" title="<?php echo $text[422]; ?>"><?php echo $text[421]; ?></a></td>
          <td align="center"><a href="<?php echo $addr_user; ?>" onclick="return chklmolink();" title="<?php echo $text[318]; ?>"><?php echo $text[317]; ?></a></td>
          <td align="center"><?php echo $text[5041]; ?></td>
        </tr>
      </table>
      <table class="lmoMiddle" cellspacing="0" cellpadding="0" border="0">
        <tr>
          <td align="center"><h1><?php echo $text[5041]; ?></h1></td>
        </tr>
        <tr>
          <td align="center"><?php echo $text[5042]; ?><br><small><?php echo $text[5058]; ?></small></td>
        </tr>
<?php
    if ($ttmsg !== '') {
        ?>
        <tr>
          <td align="center"><?php echo $ttmsg; ?></td>
        </tr>
<?php
    }
    if (!$ttwritable) {
        ?>
        <tr>
          <td align="center"><?php echo getMessage($text[5057], true); ?></td>
        </tr>
<?php
    }
    ?>
        <tr>
          <td align="center"><?php echo sprintf($text[5044], $ttfiles, count($ttunknown)); ?></td>
        </tr>
<?php
    if (count($ttunknown) == 0) {
        ?>
        <tr>
          <td align="center"><?php echo getMessage($text[5043]); ?></td>
        </tr>
<?php
    } else {
        ?>
        <tr>
          <td align="center">
            <form name="lmoteamtable" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
              <input type="hidden" name="action" value="admin">
              <input type="hidden" name="todo" value="teamtable">
              <input type="hidden" name="ttsave" value="1">
              <input type="hidden" name="tttoken" value="<?php echo $_SESSION['lmo_csrf_teamtable']; ?>">
              <table class="lmoInner" cellspacing="0" cellpadding="2" border="0">
                <tr>
                  <th align="left"><?php echo $text[5045]; ?></th>
                  <th align="left"><?php echo $text[5046]; ?></th>
                  <th align="left"><?php echo $text[5047]; ?></th>
                  <th align="left"><?php echo $text[5051]; ?></th>
                  <th align="left"><?php echo $text[5052]; ?></th>
                </tr>
<?php
        $ttrow = 0;
        foreach ($ttunknown as $ttentry) {
            if ($ttrow >= $ttlimit) {
                break;
            }
            $ttname = $ttentry['name'];
            $ttmid = $ttentry['mid'];
            $ttshort = $ttentry['short'];
            if ($ttmid === '') {
                $ttparts = preg_split('%[ |/]%', $ttname);
                foreach ($ttparts as $ttpart) {
                    if (strlen($ttpart) >= strlen($ttmid)) {
                        $ttmid = trim(mb_substr($ttpart, 0, 12));
                    }
                }
            }
            if ($ttshort === '') {
                $ttshort = mb_strtoupper(mb_substr($ttmid, 0, 3));
            }
            $ttfilelist = array_keys($ttentry['files']);
            $ttfilestext = count($ttfilelist) . ' (' . htmlspecialchars(implode(', ', array_slice($ttfilelist, 0, 3))) . (count($ttfilelist) > 3 ? ', …' : '') . ')';
            ?>
                <tr>
                  <td class="nobr"><input type="hidden" name="ttname[<?php echo $ttrow; ?>]" value="<?php echo htmlspecialchars($ttname); ?>"><?php echo htmlspecialchars($ttname); ?></td>
                  <td><small><?php echo $ttfilestext; ?></small></td>
                  <td>
                    <select class="lmo-formular-input" name="ttact[<?php echo $ttrow; ?>]">
                      <option value=""><?php echo $text[5048]; ?></option>
                      <option value="new"><?php echo $text[5049]; ?></option>
<?php
            foreach ($tt->similar($ttname) as $ttsim) {
                echo '                      <option value="a:' . $ttsim['id'] . '">' . $text[5050] . ' ' . htmlspecialchars($ttsim['long']) . ' (' . $ttsim['id'] . ')</option>' . "\n";
            }
            ?>
                    </select>
                  </td>
                  <td><input class="lmo-formular-input" type="text" name="ttmid[<?php echo $ttrow; ?>]" size="12" maxlength="12" value="<?php echo htmlspecialchars($ttmid); ?>"></td>
                  <td><input class="lmo-formular-input" type="text" name="ttshort[<?php echo $ttrow; ?>]" size="5" maxlength="5" value="<?php echo htmlspecialchars($ttshort); ?>"></td>
                </tr>
<?php
            $ttrow++;
        }
        ?>
                <tr>
                  <td colspan="5" align="right"><input class="lmo-formular-button" type="submit" name="best" value="<?php echo $text[5053]; ?>"></td>
                </tr>
              </table>
            </form>
          </td>
        </tr>
<?php
        if (count($ttunknown) > $ttlimit) {
            ?>
        <tr>
          <td align="center"><small><?php echo sprintf($text[5059], $ttlimit); ?></small></td>
        </tr>
<?php
        }
    }
    ?>
      </table>
<?php
}
