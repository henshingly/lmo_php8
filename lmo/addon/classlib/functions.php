<?php
/**
 *
 * Funktionen ClassLib
 *
 * @author    Tim Schumacher <webobjects@gmx.net>
 * @package classLib
 * @access public
 *
 */

/**
 *  const_array()
 *
 * @access public
 * @param constant string
 * @return array
 */
/**
 * Version of an addon from its composer.json (single source for all version numbers).
 *
 * @param string $addon    directory name in addon/, e.g. "viewer"
 * @param string $fallback returned if there is no composer.json or no version
 * @return string
 */
function lmo_addon_version($addon, $fallback = '')
{
    static $cache = [];
    if (!isset($cache[$addon])) {
        $cache[$addon] = '';
        $file = PATH_TO_ADDONDIR . '/' . basename((string)$addon) . '/composer.json';
        if (is_file($file)) {
            $json = json_decode((string)@file_get_contents($file), true);
            if (is_array($json) && isset($json['version']) && is_string($json['version'])) {
                $cache[$addon] = $json['version'];
            }
        }
    }
    return $cache[$addon] !== '' ? $cache[$addon] : $fallback;
}

function const_array($constant)
{
    $array = explode(',', $constant);
    return $array;
};

/**
 * get the text before the last occurence of the character
 * example: strBeforChar("fussballbl2004.l98",".") returns "fussballbl2004"
 *
 * @param string $str
 * @param char $char
 * @return string
 */
function strBeforChar($str, $char)
{
    return substr($str, 0, strrpos($str, $char));
}

/**
 * get the text behind the last occurence of the character
 * example: strBeforChar("fussballbl2004.l98",".") returns "l98"
 *
 * @param string $str
 * @param char $char
 * @return string
 */
function strAfterChar($str, $char)
{
    return substr($str, strrpos($str, $char) + 1);
}

/**
 *
 * @param string $needle
 * @param string $haystack
 * @param boolean $insensitive
 * @return boolean
 */
function in_string($needle, $haystack, $insensitive = false)
{
    if ($insensitive) {
        return str_contains(strtolower($haystack), strtolower($needle));
    } else {
        return str_contains($haystack, $needle);
    }
}

/**
 * Vorhandene Ligen in einem Verzeichnis werden in
 * ein Array geschrieben
 *
 * @param string $dirName
 * @param array $dataArray
 * @return boolean
 */
function readLigaDir($dirName, &$dataArray)
{
    $exists = file_exists($dirName);
    if ($exists) {
        $dir = dir($dirName);
        while ($data = $dir->read()) {
            $ext = strtolower(strAfterChar($data, '.'));
            if ($ext == 'l98') {
                $name = trim(substr($data, 0, strrpos($data, $ext) - 1));
                $dataArray[] = [
                  'path' => $dir->path,
                  'src' => $data,
                  'fileName' => $name
                ];
            }
        }
        $dir->close();
    }
    return $exists;
}

/**
 * unscharfe Teamsuche
 *
 * @param array $teamNamesArray
 * @param string $search
 * @return array
 */
function findTeamName(&$teamNamesArray, $search)
{
    $results = [];
    $expr = '/\s+|\d+|\W/i';
    if (is_array($teamNamesArray)) {
        $match = strtolower(preg_replace($expr, '', $search));
        foreach ($teamNamesArray as $teamName) {
            $match_with = strtolower(preg_replace($expr, '', $teamName));
            if ($match_with == $match) {
                $results[] = $teamName;
                break;
            }
        }
    }
    return $results;
}
