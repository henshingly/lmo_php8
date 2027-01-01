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

$trans_lang = [
    'Monday' => $text['date'][0], 'Tuesday' => $text['date'][1],
    'Wednesday' => $text['date'][2], 'Thursday' => $text['date'][3],
    'Friday' => $text['date'][4], 'Saturday' => $text['date'][5],
    'Sunday' => $text['date'][6], 'Mon' => $text['date'][7],
    'Tue' => $text['date'][8], 'Wed' => $text['date'][9],
    'Thu' => $text['date'][10], 'Fri' => $text['date'][11],
    'Sat' => $text['date'][12], 'Sun' => $text['date'][13],
    'January' => $text['date'][14], 'February' => $text['date'][15],
    'March' => $text['date'][16], 'April' => $text['date'][17],
    'May' => $text['date'][18], 'June' => $text['date'][19],
    'July' => $text['date'][20], 'August' => $text['date'][21],
    'September' => $text['date'][22], 'October' => $text['date'][23],
    'November' => $text['date'][24], 'December' => $text['date'][25],
    'Jan' => $text['date'][26], 'Feb' => $text['date'][27],
    'Mar' => $text['date'][28], 'Apr' => $text['date'][29],
    'May' => $text['date'][30], 'Jun' => $text['date'][31],
    'Jul' => $text['date'][32], 'Aug' => $text['date'][33],
    'Sep' => $text['date'][34], 'Oct' => $text['date'][35],
    'Nov' => $text['date'][36], 'Dec' => $text['date'][37]
];

function check_hilfsadmin($datei)
{
    $hilfsadmin_berechtigung = false;
    if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] == 1) {
        $hilfsadmin_ligen = explode(',', $_SESSION['lmouserfile']);
        if (isset($hilfsadmin_ligen)) {
            foreach ($hilfsadmin_ligen as $hilfsadmin_liga) {
                if ($hilfsadmin_liga . '.l98' == basename($datei)) {
                    $hilfsadmin_berechtigung = true;
                }
            }
        }
    } else {
        $hilfsadmin_berechtigung = true;
    }
    return $hilfsadmin_berechtigung;
}

/**
 * Attribute fuer ein Ergebnis, wenn eine der beiden Mannschaften annulliert ist
 * (grau, durchgestrichen, Tooltip); sonst leerer String.
 */
function lmo_annulled_attr($teamIdA, $teamIdB)
{
    global $teamann, $text;
    if (!empty($teamann[$teamIdA]) || !empty($teamann[$teamIdB])) {
        return ' style="text-decoration: line-through; color: #888;" title="' . htmlspecialchars($text[5072] ?? '', ENT_QUOTES, 'UTF-8') . '"';
    }
    return '';
}

function applyFactor($value, $factor)
{
    if (is_numeric($value) && $value != 0 && is_numeric($factor) && $factor != 0) {
        return ($value / $factor);
    }
    return $value;
}

function magicQuotesRemove(&$array)
{
    //if (!get_magic_quotes_gpc())
    //return;
    foreach ($array as $key => $elem) {
        if (is_array($elem)) {
            magicQuotesRemove($elem);
        } else {
            $array[$key] = stripslashes($elem);
        }
    }
}

/**
 * Encodes a relative path (e.g. subfolder/league.l98) for use in a URL query string: every path segment is
 * percent-encoded, the slashes are kept. Needed for file names with "+", "&", "#", "%" or non-ASCII characters.
 */
/**
 * Returns the CSRF token of the admin session (creates it if necessary)
 *
 * @return  string
 */
function lmo_csrf_token()
{
    if (empty($_SESSION['lmo_csrf_admin']) || !is_string($_SESSION['lmo_csrf_admin'])) {
        $_SESSION['lmo_csrf_admin'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['lmo_csrf_admin'];
}

/**
 * Checks a submitted CSRF token
 *
 * @param   mixed   $token  Token from the request
 * @return  bool
 */
function lmo_csrf_check($token)
{
    return is_string($token) && hash_equals(lmo_csrf_token(), $token);
}

function lmo_url_path($path)
{
    return implode('/', array_map('rawurlencode', explode('/', (string)$path)));
}

function get_dir($verz)
{
    $ret = [];
    if (substr($verz, -1) != '/') {
        $verz .= '/';
    }

    if (!is_dir(PATH_TO_LMO . '/' . $verz)) {
        return $ret;
    }

    $handle = opendir(PATH_TO_LMO . '/' . $verz);
    if ($handle) {
        while ($file = readdir($handle)) {
            if ($file != '.' && $file != '..') {
                if (is_dir(PATH_TO_LMO . '/' . $verz . $file)) {
                    $ret[] = $file;
                }
            }
        }
        closedir($handle);
    }
    return $ret;
}

function filterZero($a)
{
    return (!empty($a));
}

/**
 * Returns HTML imgage code for a small team icon
 *
 * @param   string  $team               Long name of the team
 * @param   string  $alternative_text   If image not found return this instead
 * @return  string  HTML image-Code for the small team icon
 */
// Umstellung Classlib kann später mal weg
function getSmallImage($team, $alternative_text = '')
{
    return HTML_icon($team, 'teams', 'small', '', $alternative_text);
}

/**
 * Returns a formatted (error) Message
 *
 * @param   string  $message    Message to return
 * @param   bool    $error      Default false, Is this an error message?
 * @return  string  Formatted (error) message
 */
function getMessage($message, $error = false)
{
    if ($error) {
        return '<p class="error"><img src="' . URL_TO_IMGDIR . '/wrong.svg" border="0" width="20" alt=""> ' . $message . '</p>';
    } else {
        return '<p class="message"><img src="' . URL_TO_IMGDIR . '/right.svg" border="0" width="20" alt=""> ' . $message . '</p>';
    }
}

/**
 * Returns which team is the winner on a
 *
 * @param   string  $gst
 * @param   string  $gsp
 * @param   string  $gmod   modus (0->regular / 1-> KO / 2->KO with 2 games / 3->best of 3 / 5->best of 5 / 7->best of 7)
 * @param   array   $m1     results of home team
 * @param   array   $m2     results of away team
 * @return  int     $erg    winner(home / away)
 */
function gewinn($gst, $gsp, $gmod, $m1, $m2)
{
    $erg = 0;
    if ($gmod == 1) {
        if ($m1[0] > $m2[0]) {
            $erg = 1;
        } elseif ($m1[0] < $m2[0]) {
            $erg = 2;
        }
    } elseif ($gmod == 2) {
        if ($m1[1] != '_') {
            if (($m1[0] + $m1[1]) > ($m2[0] + $m2[1])) {
                $erg = 1;
            } elseif (($m1[0] + $m1[1]) < ($m2[0] + $m2[1])) {
                $erg = 2;
            } else {
                if ($m2[1] > $m1[1]) {
                    $erg = 2;
                } elseif ($m2[1] < $m1[1]) {
                    $erg = 1;
                }
            }
        }
    } else {
        $erg1 = 0;
        $erg2 = 0;
        for ($k = 0; $k < $gmod; $k++) {
            if (($m1[$k] != '_') && ($m2[$k] != '_')) {
                if ($m1[$k] > $m2[$k]) {
                    $erg1++;
                } elseif ($m1[$k] < $m2[$k]) {
                    $erg2++;
                }
            }
        }
        if ($erg1 > ($gmod / 2)) {
            $erg = 1;
        } elseif ($erg2 > ($gmod / 2)) {
            $erg = 2;
        }
    }
    return $erg;
}

function getLangSelector()
{
    $output_sprachauswahl = '';
    $border = '0';

    // Languages from the lang files, sorted alphabetically A-Z (readdir() order depends on the file system)
    $langs = [];
    $handle = opendir(PATH_TO_LANGDIR);
    while (false !== ($f = readdir($handle))) {
        if (preg_match('/^lang-?(.*)?\.txt$/', $f, $lang) > 0) {
            if ($lang[1] == '') {
                closedir($handle);
                return '';
            }
            $langs[] = $lang[1];
        }
    }
    closedir($handle);
    sort($langs, SORT_NATURAL | SORT_FLAG_CASE);

    foreach ($langs as $langName) {
        if ($langName != $_SESSION['lmouserlang']) {
            $border = '1mm';
            $imgfile = URL_TO_IMGDIR . '/' . $langName . '.svg';
            $output_sprachauswahl .= '
           <a href="' . $_SERVER['PHP_SELF'] . '?' . htmlentities(preg_replace('/&?lmouserlang=.+?\b/', '', $_SERVER['QUERY_STRING'])) . '&amp;lmouserlang=' . $langName . '" title="' . $langName . '"><img src="' . $imgfile . '" height="16" style="margin-right:' . $border . '" title="' . $langName . '" alt="' . $langName . '"></a>';
        } else {
            $imgfile = URL_TO_IMGDIR . '/' . $langName . '.selected.svg';
            $output_sprachauswahl .= '
          <img src="' . $imgfile . '" height="16" border="' . $border . '" title="' . $langName . '" alt="' . $langName . '">';
        }
        $border = '0';
    }
    if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] == 2) {
        $output_sprachauswahl .= ' >> <a href="' . URL_TO_LMO . '/lang/lmo-admintranslate.php" class="lmo-lang-edit" title="' . htmlspecialchars($GLOBALS['text'][573]) . '">';
        $output_sprachauswahl .= '<img src="' . URL_TO_IMGDIR . '/pencil.svg" height="20" alt="Edit">';
        $output_sprachauswahl .= '</a>';
    }
    return $output_sprachauswahl;
}

function getLangSelectorSide()
{
    $currentLang = $_SESSION['lmouserlang'] ?? 'Deutsch';
    $currentFlag = URL_TO_IMGDIR . '/' . $currentLang . '.svg';

    $output = '<div class="lmo-lang-side">';

    $output .= '<div class="lmo-lang-trigger">';
    $output .= '<img src="' . $currentFlag . '" height="18" alt="' . $currentLang . '" title="' . $currentLang . '">';
    $output .= '</div>';

    $output .= '<div class="lmo-lang-flyout">';

    $langs = [];

    if ($handle = opendir(PATH_TO_LANGDIR)) {
        while (false !== ($f = readdir($handle))) {
            if (preg_match('/^lang-?(.*)?\.txt$/', $f, $lang) > 0) {
                if ($lang[1] == '') {
                    continue;
                }

                $langs[] = $lang[1];
            }
        }
        closedir($handle);
    }

    sort($langs, SORT_NATURAL | SORT_FLAG_CASE);

    foreach ($langs as $langName) {

        $imgfile = URL_TO_IMGDIR . '/' . $langName . '.svg';

        $link = $_SERVER['PHP_SELF'] . '?' . htmlentities(preg_replace('/&?lmouserlang=.+?\b/', '', $_SERVER['QUERY_STRING'])) . '&lmouserlang=' . $langName;

        $output .= '<a href="' . $link . '" class="lmo-lang-item" title="' . $langName . '">';
        $output .= '<img src="' . $imgfile . '" height="20" alt="' . $langName . '">';
        $output .= '</a>';
    }

    if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] == 2) {
        $output .= ' >> <a href="' . URL_TO_LMO . '/lang/translate.php"
            class="lmo-lang-edit"
            title="' . htmlspecialchars($GLOBALS['text'][573]) . '">';
        $output .= '<img src="' . URL_TO_IMGDIR . '/pencil.svg" height="20" alt="Edit">';
        $output .= '</a>';
    }
    $output .= '</div></div>';

    return $output;
}

function get_timezones()
{
    //load avail timezones
    if (function_exists('timezone_identifiers_list')) {
        $zones = array_reverse(timezone_identifiers_list());

        foreach ($zones as $zone) {
            $zone = explode('/', $zone); // 0 => Continent, 1 => City

            // Only use "friendly" continent names
            if ($zone[0] == 'Africa' ||
                $zone[0] == 'America' ||
                $zone[0] == 'Antarctica' ||
                $zone[0] == 'Arctic' ||
                $zone[0] == 'Asia' ||
                $zone[0] == 'Atlantic' ||
                $zone[0] == 'Australia' ||
                $zone[0] == 'Europe' ||
                $zone[0] == 'Indian' ||
                $zone[0] == 'Pacific') {
                if (isset($zone[1]) != '') {
                    $locations[$zone[0]][$zone[0] . '/' . $zone[1]] = str_replace('_', ' ', $zone[1]); // Creates array(DateTimeZone => 'Friendly name')
                }
            }
        }
    } else {
        return [];
    }
    return array_reverse($locations);
}

/**
 * Replace function is_a()
 *
 * @category    PHP
 * @package     PHP_Compat
 * @license     LGPL - http://www.gnu.org/licenses/lgpl.html
 * @copyright   2004-2007 Aidan Lister <aidan@php.net>, Arpad Ray <arpad@php.net>
 * @link        http://php.net/function.is_a
 * @author      Aidan Lister <aidan@php.net>
 * @version     $Revision$
 * @since       PHP 4.2.0
 * @require     PHP 4.0.0 (user_error) (is_subclass_of)
 */
function php_compat_is_a($object, $class)
{
    if (!is_object($object)) {
        return false;
    }
    if (strtolower(get_class($object)) == strtolower($class)) {
        return true;
    } else {
        return is_subclass_of($object, $class);
    }
}

// Define
if (!function_exists('is_a')) {
    function is_a($object, $class)
    {
        return php_compat_is_a($object, $class);
    }
}

/**
 * Normalisiert die Vereins-URL einer Mannschaft: "www.beispiel.de" wird zu "https://www.beispiel.de".
 * Vollständige http(s)-, mailto- und relative Adressen bleiben unverändert, gefährliche Schemata
 * (javascript:, data: usw.) ergeben einen leeren String.
 */
function lmo_team_url($url)
{
    $url = trim((string)$url);
    if ($url === '') {
        return '';
    }
    if (preg_match('~^(https?://|mailto:|ftps?://|/|\./|\.\./|#|\?)~i', $url)) {
        return $url;
    }
    if (preg_match('~^[^/:@\s]+:[0-9]+(/|$)~', $url)) {
        return 'https://' . $url;
    }
    if (preg_match('~^[a-z][a-z0-9+.\-]*:~i', $url)) {
        return '';
    }
    return 'https://' . $url;
}

// Redirect browser using the header function
function redirect($location)
{
    header('Location: ' . $location);
}

// Check URL for existence using PHP
// Declare function
function url_check($url)
{
    $url_objects = @get_headers($url);
    return is_array($url_objects) ? preg_match('/^HTTP\\/\\d+\\.\\d+\\s+2\\d\\d\\s+.*$/', $url_objects[0]) : false;
};

$string_json = file_get_contents(PATH_TO_LMO . '/composer.json', false);
$json_a = json_decode($string_json, true, 8);
$lmo_version = $json_a['version'];
$lmo_license = $json_a['license'];
$lmo_version_search = ['<', '>', '='];
$min_php_version = str_replace($lmo_version_search, '', $json_a['require']['php']);
$updatefilecheck_URL = $json_a['extra']['check'];

// Check updateURL
$LMO_UPDATE = false;
$json_update = null;
if (!empty($json_a['extra']['check'])) {
    $lmo_update_ctx = stream_context_create(['http' => ['timeout' => 3, 'ignore_errors' => false]]);
    $LMO_UPDATE = @file_get_contents($json_a['extra']['check'], false, $lmo_update_ctx);
    if ($LMO_UPDATE !== false) {
        $json_update = json_decode($LMO_UPDATE, true, 8);
    }
}
if (is_array($json_update) && isset($json_update['stable']['current'])) {
    $new_lmo_version = $json_update['stable']['current'];
    $new_lmo_version_link = $json_update['stable']['download'] ?? '';
    $new_lmo_version_changelog = $json_update['stable']['changelog'] ?? '';
    $new_lmo_version_announcement = $json_update['stable']['announcement'] ?? '';
    $new_lmo_version_time = $json_update['stable']['time'] ?? '';
    $new_lmo_version_require_php = $json_update['stable']['require']['php'] ?? '';
} else {
    // The updateURL is unreachable.
    $new_lmo_version = $json_a['version'];
    $new_lmo_version_link = '';
};

/**
 * Sanitizes input values and logs potential XSS attempts to a custom file.
 */
function lmo_sanitize_and_log($data, $source = 'unknown', $isStrict = true)
{
    $logFile = __DIR__ . '/xss_log.txt';

    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = lmo_sanitize_and_log($value, $source . '[' . $key . ']', $isStrict);
        }
        return $data;
    }

    $original = (string)$data;

    // 1. Basic cleaning (Tags away)
    $sanitized = strip_tags($original);

    if ($isStrict) {
        // 2. Aggressive blocking of function calls (brackets)
        $sanitized = str_replace(['(', ')', '`'], ['&#40;', '&#41;', '&#96;'], $sanitized);

        // 3. Blocking attribute breakouts (quotation marks)
        $sanitized = str_replace(['"', "'"], ['&quot;', '&#39;'], $sanitized);

        // 4. HTML5 & JS keyword killers (autofocus, onfocus, javascript, etc.)
        $bad_patterns = [
            '/autofocus/i', '/contenteditable/i', '/on[a-z]+=/i',
            '/javascript:/i', '/<script/i', '/eval/i'
        ];
        $sanitized = preg_replace($bad_patterns, 'no_$0', $sanitized);
    }

    // Logging in case of manipulation
    if ($original !== $sanitized) {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "] Blocked $source\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }

    return $sanitized;
}

// First, rebuild the GET/POST command individually, then rebuild the entire REQUEST.
$_GET = lmo_sanitize_and_log($_GET, '$_GET', true);
$_POST = lmo_sanitize_and_log($_POST, '$_POST', (isset($_SESSION['lmouserok']) ? false : true));

// Manually construct $_REQUEST from the already clean values
$_REQUEST = array_merge($_GET, $_POST, $_COOKIE);
