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
 * Alle Ligadateien (*.l98) im Ligaordner samt Unterordnern, ohne den Ordner dfb direkt darin.
 */
function lmo_teamtable_files($root)
{
    $list = [];
    if (!is_dir($root)) {
        return $list;
    }
    $skip = str_replace('\\', '/', $root) . '/dfb';
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $path = str_replace('\\', '/', $f->getPathname());
        if ($f->isFile() && strtolower(substr($path, -4)) === '.l98' && strpos($path, $skip . '/') !== 0) {
            $list[] = $f->getPathname();
        }
    }
    return $list;
}

/**
 * Sichert die Dateien $files (relativ zu $root) in ein ZIP im Ordner $outdir.
 * Rückgabe: Pfad relativ zum LMO-Verzeichnis, oder '' bei Fehler (Grund in $error).
 */
function lmo_teamtable_backup($files, $root, $outdir, &$error)
{
    if (!class_exists('ZipArchive')) {
        $error = 'ZipArchive';
        return '';
    }
    if (!is_dir($outdir) || !is_writable($outdir)) {
        $error = basename(rtrim($outdir, '/')) . '/';
        return '';
    }
    $name = 'ligen-vor-ids-' . date('Ymd-His') . '.zip';
    $zipfile = rtrim($outdir, '/') . '/' . $name;
    $zip = new ZipArchive();
    if ($zip->open($zipfile, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
        $error = $name;
        return '';
    }
    $base = str_replace('\\', '/', $root);
    foreach ($files as $file) {
        $rel = ltrim(substr(str_replace('\\', '/', $file), strlen($base)), '/');
        if (!$zip->addFile($file, $rel)) {
            $zip->close();
            @unlink($zipfile);
            $error = $rel;
            return '';
        }
        $zip->setMtimeName($rel, (int)filemtime($file));
    }
    if (!$zip->close() || !is_file($zipfile) || filesize($zipfile) === 0) {
        @unlink($zipfile);
        $error = $name;
        return '';
    }
    $lmo = str_replace('\\', '/', PATH_TO_LMO);
    return ltrim(substr(str_replace('\\', '/', $zipfile), strlen($lmo)), '/');
}

/**
 * Trägt in einer Ligadatei die Zeile ID= in die Abschnitte [TeamN] ein, deren Team in der Teamtabelle steht
 * (nur Teams mit eigenem Eintrag, keine abgeleiteten wie "... II"). Alles andere bleibt unverändert, auch die
 * Zeilenenden und das Änderungsdatum der Datei. Mit $write = false wird nur gezählt.
 * Rückgabe: Anzahl der ergänzten Teams, -1 bei Schreibfehler.
 */
function lmo_teamtable_write_ids($path, $table, $write)
{
    $raw = @file_get_contents($path);
    if ($raw === false || $raw === '') {
        return 0;
    }
    $nl = strpos($raw, "\r\n") !== false ? "\r\n" : "\n";
    $lines = preg_split('/\r\n|\n/', $raw);
    $names = [];
    $section = '';
    foreach ($lines as $line) {
        if (isset($line[0]) && $line[0] === '[') {
            $section = strtolower(trim($line, "[] \t\r"));
        } elseif ($section === 'teams' && preg_match('/^(\d+)=(.*)$/', $line, $m)) {
            $names[$m[1]] = trim($m[2]);
        }
    }
    $count = 0;
    $out = [];
    $n = count($lines);
    $i = 0;
    while ($i < $n) {
        $line = $lines[$i];
        $out[] = $line;
        $i++;
        if (preg_match('/^\[Team(\d+)\]\s*$/i', $line, $m) && isset($names[$m[1]]) && $names[$m[1]] !== '' && mb_check_encoding($names[$m[1]], 'UTF-8')) {
            $block = [];
            $hasId = false;
            while ($i < $n && !(isset($lines[$i][0]) && $lines[$i][0] === '[')) {
                if (preg_match('/^ID=/i', $lines[$i])) {
                    $hasId = true;
                }
                $block[] = $lines[$i];
                $i++;
            }
            $row = $hasId ? null : $table->findByName($names[$m[1]]);
            if ($row !== null && empty($row['derived'])) {
                $at = count($block);
                while ($at > 0 && trim($block[$at - 1]) === '') {
                    $at--;
                }
                array_splice($block, $at, 0, ['ID=' . $row['id']]);
                $count++;
            }
            foreach ($block as $b) {
                $out[] = $b;
            }
        }
    }
    if ($count > 0 && $write) {
        $mtime = @filemtime($path);
        if (!is_writable($path) || @file_put_contents($path, implode($nl, $out), LOCK_EX) === false) {
            return -1;
        }
        if ($mtime !== false) {
            @touch($path, $mtime);
        }
    }
    return $count;
}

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
    if (isset($_POST['ttids'])) {
        if (!isset($_POST['tttoken']) || !hash_equals($_SESSION['lmo_csrf_teamtable'], (string)$_POST['tttoken'])) {
            $ttmsg .= getMessage($text[5054], true);
        } else {
            $ttidfiles = 0;
            $ttidteams = 0;
            $ttiderr = 0;
            // Sicherung der Dateien, die geändert werden, vor dem Schreiben
            $ttchange = [];
            foreach (lmo_teamtable_files($ttroot) as $ttpath) {
                if (lmo_teamtable_write_ids($ttpath, $tt, false) > 0) {
                    $ttchange[] = $ttpath;
                }
            }
            $ttbackup = '';
            $ttbackuperr = '';
            if (count($ttchange) > 0) {
                $ttoutdir = PATH_TO_LMO . '/' . (isset($diroutput) && $diroutput != '' ? $diroutput : 'output/');
                $ttbackup = lmo_teamtable_backup($ttchange, $ttroot, $ttoutdir, $ttbackuperr);
            }
            if (count($ttchange) > 0 && $ttbackup === '') {
                $ttmsg .= getMessage(sprintf($text[5067], htmlspecialchars($ttbackuperr)), true);
            } else {
                foreach ($ttchange as $ttpath) {
                    $ttres = lmo_teamtable_write_ids($ttpath, $tt, true);
                    if ($ttres > 0) {
                        $ttidfiles++;
                        $ttidteams += $ttres;
                    } elseif ($ttres < 0) {
                        $ttiderr++;
                    }
                }
                $ttmsg .= getMessage(sprintf($text[5064], $ttidfiles, $ttidteams, $ttiderr), $ttiderr > 0);
                if ($ttbackup !== '') {
                    $ttmsg .= getMessage(sprintf($text[5068], htmlspecialchars($ttbackup)));
                }
            }
        }
    }
    list($ttunknown, $ttfiles) = lmo_teamtable_scan($tt, $ttroot);
    $ttidfiles = 0;
    $ttidteams = 0;
    foreach (lmo_teamtable_files($ttroot) as $ttpath) {
        $ttres = lmo_teamtable_write_ids($ttpath, $tt, false);
        if ($ttres > 0) {
            $ttidfiles++;
            $ttidteams += $ttres;
        }
    }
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
        <tr>
          <td align="center">
            <h1><?php echo $text[5060]; ?></h1>
            <?php echo $text[5061]; ?><br>
<?php
    if ($ttidfiles == 0) {
        echo getMessage($text[5065]);
    } else {
        echo sprintf($text[5062], $ttidfiles, $ttidteams);
        ?>
            <form name="lmoteamtableids" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" onsubmit="return confirm('<?php echo htmlspecialchars(addslashes($text[5066]), ENT_QUOTES); ?>');">
              <input type="hidden" name="action" value="admin">
              <input type="hidden" name="todo" value="teamtable">
              <input type="hidden" name="ttids" value="1">
              <input type="hidden" name="tttoken" value="<?php echo $_SESSION['lmo_csrf_teamtable']; ?>">
              <input class="lmo-formular-button" type="submit" name="best" value="<?php echo $text[5063]; ?>">
            </form>
<?php
    }
    ?>
          </td>
        </tr>
      </table>
<?php
}
