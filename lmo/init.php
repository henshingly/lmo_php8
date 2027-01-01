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

if (!isset($_SESSION)) {
    // no session has been started yet
    if (PHP_VERSION_ID < 80400) {
        // transparent session IDs (login without cookies) are deprecated since PHP 8.4
        @ini_set('session.use_trans_sid', '1');
    }
    @ini_set('arg_separator.output', '&amp;');
}

if (session_id() == '') {
    session_start();
}
require(__DIR__ . '/config/init-parameters.php');

if (isset($_GET['debug']) || isset($_SESSION['debug'])) {
    $_SESSION['debug'] = true;
    @error_reporting(E_ALL);
    @ini_set('display_errors', '1');
}
$_SERVER['QUERY_STRING'] = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';

//Path-Contants
if (!defined('PATH_TO_LMO')) {
    define('PATH_TO_LMO', $lmo_dateipfad);
}
if (!defined('PATH_TO_ADDONDIR')) {
    define('PATH_TO_ADDONDIR', PATH_TO_LMO . '/addon');
}
if (!defined('PATH_TO_TEMPLATEDIR')) {
    define('PATH_TO_TEMPLATEDIR', PATH_TO_LMO . '/template');
}
if (!defined('PATH_TO_IMGDIR')) {
    define('PATH_TO_IMGDIR', PATH_TO_LMO . '/img');
}
if (!defined('PATH_TO_LANGDIR')) {
    define('PATH_TO_LANGDIR', PATH_TO_LMO . '/lang');
}
if (!defined('PATH_TO_CONFIGDIR')) {
    define('PATH_TO_CONFIGDIR', PATH_TO_LMO . '/config');
}
if (!defined('PATH_TO_JSDIR')) {
    define('PATH_TO_JSDIR', PATH_TO_LMO . '/js');
}

if (!defined('URL_TO_LMO')) {
    define('URL_TO_LMO', $lmo_url);
}
if (!defined('URL_TO_ADDONDIR')) {
    define('URL_TO_ADDONDIR', URL_TO_LMO . '/addon');
}
if (!defined('URL_TO_TEMPLATEDIR')) {
    define('URL_TO_TEMPLATEDIR', URL_TO_LMO . '/template');
}
if (!defined('URL_TO_IMGDIR')) {
    define('URL_TO_IMGDIR', URL_TO_LMO . '/img');
}
if (!defined('URL_TO_LANGDIR')) {
    define('URL_TO_LANGDIR', URL_TO_LMO . '/lang');
}
if (!defined('URL_TO_CONFIGDIR')) {
    define('URL_TO_CONFIGDIR', URL_TO_LMO . '/config');
}
if (!defined('URL_TO_JSDIR')) {
    define('URL_TO_JSDIR', URL_TO_LMO . '/js');
}

// Check Path
if (!file_exists(PATH_TO_LMO . '/init.php')) {
    echo 'Invalid Path to LMO: ' . PATH_TO_LMO . ' - please reinstall or correct manually.';
    exit();
}

// Configuration
require(PATH_TO_LMO . '/lmo-cfgload.php');

// Admin session keys: always ensure defaults exist, regardless of entry
// point (public frontend, admin area, tipp addon, ...), so downstream
// code can safely read $_SESSION['lmouserok'] etc. without isset() checks.
if (!isset($_SESSION['lmouserok'])) {
    $_SESSION['lmouserok'] = 0;
}
if (!isset($_SESSION['lmouserokerweitert'])) {
    $_SESSION['lmouserokerweitert'] = 0;
}
if (!isset($_SESSION['lmousername'])) {
    $_SESSION['lmousername'] = '';
}
if (!isset($_SESSION['lmouserpass'])) {
    $_SESSION['lmouserpass'] = '';
}
if (!isset($_SESSION['lmouserfile'])) {
    $_SESSION['lmouserfile'] = '';
}

// Fehlende Liga: Dateiname (relativ zum Ligaverzeichnis) der Ligadatei, die zuletzt geändert wurde ('' wenn es keine gibt).
// Wird für die Weiterleitung verwendet, wenn eine angeforderte Liga nicht (mehr) existiert.
if (!function_exists('lmo_latest_league_file')) {
    function lmo_latest_league_file($dirliga)
    {
        $basedir = rtrim(PATH_TO_LMO . '/' . $dirliga, '/');
        if (!is_dir($basedir)) {
            return '';
        }
        $latest = '';
        $latesttime = -1;
        try {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($basedir, FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $fileinfo) {
                if ($fileinfo->isFile() && strtolower($fileinfo->getExtension()) === 'l98' && $fileinfo->getMTime() > $latesttime) {
                    $latesttime = $fileinfo->getMTime();
                    $latest = substr(str_replace('\\', '/', $fileinfo->getPathname()), strlen($basedir) + 1);
                }
            }
        } catch (Exception $e) {
            return '';
        }
        return $latest;
    }
}

// Sicherheits-Fix: Bereinigung des Parameters "subdir" (Unterverzeichnis der Ligadateien). Das frühere str_replace(array('../','./'), ...) war
// umgehbar: z.B. wurde aus "...././/" wieder "../" (Verzeichniswechsel nach oben). Jetzt werden alle Pfadteile einzeln geprüft: leere Teile,
// "." und ".." fallen weg, Backslashes und Nullbytes ebenso. Ergebnis ist immer '' oder ein relativer Pfad mit abschliessendem "/".
if (!function_exists('lmo_clean_subdir')) {
    function lmo_clean_subdir($subdir)
    {
        if (!is_string($subdir)) {
            return '';
        }
        $subdir = str_replace(["\0", '\\'], ['', '/'], $subdir);
        $parts = [];
        foreach (explode('/', $subdir) as $part) {
            if ($part === '' || $part === '.' || $part === '..') {
                continue;
            }
            $parts[] = $part;
        }
        return $parts ? implode('/', $parts) . '/' : '';
    }
}

//Language
if (isset($_GET['lmouserlang']) && is_string($_GET['lmouserlang'])) {
    $_SESSION['lmouserlang'] = $_GET['lmouserlang'];
}
if (isset($_POST['lmouserlang']) && is_string($_POST['lmouserlang'])) {
    $_SESSION['lmouserlang'] = $_POST['lmouserlang'];
}
if (isset($_SESSION['lmouserlang'])) {
    $lmouserlang = $_SESSION['lmouserlang'];
} else {
    $lmouserlang = $deflang;
    $_SESSION['lmouserlang'] = $deflang;
}

require(PATH_TO_LMO . '/lmo-langload.php');

// Functions
require_once(PATH_TO_LMO . '/lmo-functions.php');
// Übergang Classlib
require_once(PATH_TO_ADDONDIR . '/classlib/ini.php');
// Template System
require_once(PATH_TO_LMO . '/includes/IT.php');

// Remove Magic Quotes if necessary
magicQuotesRemove($_GET);
magicQuotesRemove($_POST);
magicQuotesRemove($_COOKIE);

// Workaround for register_globals TODO: fix that!!!
if (!function_exists('ini_get') || !ini_get('register_globals')) {
    @extract($_GET);
    @extract($_POST);
    @extract($_COOKIE);
}

// Diese Parameter sind immer Text. Als Array übergeben (z.B. ?file[]=1) würden sie PHP-Warnungen oder Abstürze auslösen,
// deshalb Arrays durch einen leeren Text ersetzen (Variablen und $_GET/$_POST/$_REQUEST).
foreach (['file', 'subdir', 'newpage', 'action', 'todo', 'tabtype', 'cal', 'stat1', 'stat2', 'endtab', 'selteam', 'croteam', 'lmouserlang'] as $lmo_textparam) {
    foreach ([&$_GET, &$_POST, &$_REQUEST] as &$lmo_quelle) {
        if (isset($lmo_quelle[$lmo_textparam]) && is_array($lmo_quelle[$lmo_textparam])) {
            $lmo_quelle[$lmo_textparam] = '';
        }
    }
    unset($lmo_quelle);
    if (isset($$lmo_textparam) && is_array($$lmo_textparam)) {
        $$lmo_textparam = '';
    }
}
unset($lmo_textparam);

// $_SERVER['PHP_SELF'] enthält bei Aufrufen wie lmo.php/"><script>… den Text hinter dem Script-Namen und wird an vielen
// Stellen direkt in Links und Formulare geschrieben. Deshalb hier einmal zentral für HTML maskieren
// (normale Pfade enthalten keine dieser Zeichen und bleiben unverändert).
if (isset($_SERVER['PHP_SELF']) && is_string($_SERVER['PHP_SELF'])) {
    $_SERVER['PHP_SELF'] = htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8');
}
