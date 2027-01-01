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
 * @package classLib
 * @access   public
 *
 */

/**
 * Returns HTML-Code for an icon
 *
 *
 * @since 2.8
 * @param string $img_name
 * @param string $img_type (teams, liga, spieler)
 * @param string $img_size (small, middle, big)
 * @param string $html HTML-Params
 * @param string $alternative_text
 * @param int|null $forceHeight Fixed display height in pixels for all file types (width follows the aspect ratio), null = default size
 */
function HTML_icon($img_name, $img_type, $img_size = 'small', $html = '', $alternative_text = '', $forceHeight = null)
{
    $imgHTML = '';
    // SVG scales losslessly: one file in any size folder serves all sizes, requested size first
    foreach (array_unique([$img_size, 'big', 'middle', 'small']) as $size) {
        if ($imgHTML = findImage($img_name, '/' . $img_type . '/' . $size . '/', '.svg', $html, $alternative_text, $img_size, $forceHeight)) {
            if ($imgHTML !== $alternative_text) {
                return $imgHTML;
            }
            $imgHTML = '';
        }
    }
    $subFolder = '/' . $img_type . '/' . $img_size . '/';
    foreach (const_array(CLASSLIB_IMG_TYPES) as $extension) {
        if ($imgHTML = findImage($img_name, $subFolder, $extension, $html, $alternative_text, null, $forceHeight)) {
            break;
        }
    }
    if ($imgHTML == '') {
        $imgHTML = substr($html, 6, strrpos($html, "'") - 6);
    }
    return $imgHTML;
}

/**
 * Returns HTML code for a small team logo (if  available in img/teams/small)
 * Deprecated! Use HTML_icon($team, 'teams', 'small', $htmlParameter, $alternative_text) instead.
 * $ligaFile is not used. The function is only kept for add-ons that still call it.
 *
 * @deprecated
 * @param string $ligaFile
 * @param string $team
 * @param string $html
 * @param string $alternative_text
 * @return string
 */
function HTML_smallTeamIcon($ligaFile, $team, $htmlParameter = '', $alternative_text = '')
{
    return HTML_icon($team, 'teams', 'small', $htmlParameter, $alternative_text);
}

/**
 * Returns HTML code for a big team logo (if  available in img/teams/big)
 * Deprecated! Use HTML_icon() instead
 *
 * @deprecated
 * @param string $ligaFile
 * @param string $team
 * @param string $html
 * @param string $alternative_text
 * @return string
 */
function HTML_bigTeamIcon($ligaFile, $team, $htmlParameter = '', $alternative_text = '')
{
    return HTML_icon($team, 'teams', 'big', $htmlParameter, $alternative_text);
}

/**
 * Returns HTML code for a small league logo (if  available in img/liga/small)
 * Deprecated! Use HTML_icon() instead
 *
 * @deprecated
 * @param string $ligaFile
 * @param string $html
 * @param string $alternative_text
 * @return string
 */
function HTML_smallLigaIcon($ligaFile, $htmlParameter = '', $alternative_text = '')
{
    $fileName = strBeforChar(basename($ligaFile), '.');
    return HTML_icon($fileName, 'liga', 'small', $htmlParameter, $alternative_text);
}

/**
 * League name without season, used as second search name for league logos:
 * "1. Fussball Bundesliga 2026/27" => "1. Fussball Bundesliga"
 * (the file search in HTML_icon() then also finds 1FussballBundesliga.svg)
 *
 * @param string $ligaName
 * @return string
 */
function ligaNameOhneSaison($ligaName)
{
    $ligaName = (string)$ligaName;
    if (!preg_match('//u', $ligaName)) { // league file in ISO-8859-1
        $ligaName = mb_convert_encoding($ligaName, 'UTF-8', 'ISO-8859-1');
    }
    $ligaName = html_entity_decode($ligaName, ENT_QUOTES, 'UTF-8');
    $name = preg_replace('/\b\d{4}\s*[\/\-]\s*\d{2,4}\b|\b\d{2}\s*[\/\-]\s*\d{2}\b|\b(19|20)\d{2}\b/', '', $ligaName);
    return trim(preg_replace('/\s+/', ' ', $name), " \t-_/");
}

/**
 * Returns HTML code for a league logo from img/liga/<size>/ (central search for all add-ons).
 * Search order: 1. file name of the league file (without .l98), 2. league name without season.
 * Without a logo the alternative text is returned.
 *
 * @param string $ligaFile file name of the league file, e.g. "1l_2026-27.l98" (a path is ignored)
 * @param string $ligaName league name, e.g. "1. Fussball Bundesliga 2026/27" (optional)
 * @param string $img_size small, middle or big
 * @param string $htmlParameter additional attributes for the img tag, e.g. "alt='Bundesliga'"
 * @param string $alternative_text returned if no logo exists
 * @return string
 */
function HTML_ligaIcon($ligaFile, $ligaName = '', $img_size = 'small', $htmlParameter = '', $alternative_text = '')
{
    $fileName = basename((string)$ligaFile);
    $dot = strrpos($fileName, '.');
    $keys = [$dot === false ? $fileName : substr($fileName, 0, $dot), ligaNameOhneSaison($ligaName)];
    foreach (array_unique($keys) as $key) {
        if ($key === '') {
            continue;
        }
        $img = HTML_icon($key, 'liga', $img_size);
        if (strncmp($img, '<img ', 5) === 0) {
            return trim($htmlParameter) === '' ? $img : '<img ' . trim($htmlParameter) . ' ' . substr($img, 5);
        }
    }
    return $alternative_text;
}

/**
 * Returns HTML code for a big league logo (if  available in img/liga/big)
 * Deprecated! Use HTML_icon() instead
 *
 * @deprecated
 * @param string $ligaFile
 * @param string $html
 * @param string $alternative_text
 * @return string
 */
function HTML_bigLigaIcon($ligaFile, $htmlParameter = '', $alternative_text = '')
{
    $fileName = strBeforChar(basename($ligaFile), '.');
    return HTML_icon($fileName, 'liga', 'big', $htmlParameter, $alternative_text);
}

/**
 * Returns HTML code for a small players icon (if available in img/spieler/small)
 * Deprecated! Use HTML_icon() instead
 *
 * @deprecated
 * @param string $ligaFile
 * @param string $liganame
 * @param string $htmlParameter
 * @return string
 */

function HTML_smallSpielerIcon($spieler, $htmlParameter = '', $alternative_text = '')
{
    return HTML_icon($spieler, 'spieler', 'small', $htmlParameter, $alternative_text);
}

/**
 * Returns HTML code for a big players icon (if available in img/spieler/big)
 * Deprecated! Use HTML_icon() instead
 *
 * @deprecated
 * @param string $ligaFile
 * @param string $liganame
 * @param string $htmlParameter
 * @return string
 */
function HTML_bigSpielerIcon($spieler, $htmlParameter = '', $alternative_text = '')
{
    return HTML_icon($spieler, 'spieler', 'big', $htmlParameter, $alternative_text);
}

/**
 * Returns HTML code for the icon of a column heading in the player statistics (img/spieler/<column>.<ext>)
 * Looks for SVG first, then for the file types of config/classlib/cfg.txt (img_types), like the team and league icons.
 *
 * @param string $name Column name (file name without extension)
 * @param string $title Text for the alt attribute
 * @return string HTML code or an empty string if there is no icon
 */
function HTML_spielerSpaltenIcon($name, $title = '')
{
    $htmlParameter = 'border="0" alt="' . $title . '"';
    foreach (array_merge(['.svg'], const_array(CLASSLIB_IMG_TYPES)) as $extension) {
        $imgHTML = findImage($name, '/spieler/', $extension, $htmlParameter, '', 'small');
        if ($imgHTML != '') {
            return $imgHTML;
        }
    }
    return '';
}

/**
 * Returns HTML code for the photo of a player in the player statistics
 * Search order: img/spieler/, then img/spieler/big/, then img/spieler/small/ (SVG first, then the file types of img_types)
 *
 * @param string $name Player name (file name without extension)
 * @param int|null $forceHeight Fixed display height in pixels (width follows the aspect ratio), null or 0 = original size
 * @param string|null $url Receives the URL of the found image file (for a link to the full-size image)
 * @return string HTML code or an empty string if there is no photo
 */
function HTML_spielerFoto($name, $forceHeight = null, &$url = null)
{
    $url = '';
    foreach (['/spieler/', '/spieler/big/', '/spieler/small/'] as $folder) {
        foreach (array_merge(['.svg'], const_array(CLASSLIB_IMG_TYPES)) as $extension) {
            $imgHTML = findImage($name, $folder, $extension, '', '', 'small', $forceHeight);
            if ($imgHTML != '') {
                if (preg_match("/src='([^']*)'/", $imgHTML, $match)) {
                    $url = $match[1];
                }
                return $imgHTML;
            }
        }
    }
    return '';
}

/**
 * Display height in pixels for SVG icons (config/cfg.txt: svg_height_small, svg_height_middle, svg_height_big)
 *
 * @param string $size small, middle or big
 * @return int
 */
function svgIconHeight($size)
{
    $defaults = ['small' => 16, 'middle' => 32, 'big' => 64];
    $size = isset($defaults[$size]) ? $size : 'small';
    $height = isset($GLOBALS['svg_height_' . $size]) ? (int)$GLOBALS['svg_height_' . $size] : 0;
    return ($height >= 1 && $height <= 1000) ? $height : $defaults[$size];
}

/**
 * Heuristic search for an image
 *
 * @param string $key
 * @param string $path
 * @param string $imgType
 * @param string $htmlParameter
 * @param string $alternative_text
 * @param string|null $displaySize small, middle or big (for the height of SVG icons)
 * @param int|null $forceHeight Fixed display height in pixels (width follows the aspect ratio), null = default size
 * @return string
 */
function findImage($key, $path, $imgType, $htmlParameter = '', $alternative_text = '', $displaySize = null, $forceHeight = null)
{
    $key = str_replace('/', '', (string)$key);
    // Candidates: original name, name without special characters, and without trailing numbers/(A)/I
    $strip = static function ($name) {
        return preg_replace('/[^a-zA-Z0-9]/', '', $name);
    };
    // Umlauts and accents: file names may also use the transliterated team name (München -> Muenchen or Munchen)
    $german = strtr($key, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'Ä' => 'Ae', 'Ö' => 'Oe', 'Ü' => 'Ue', 'ß' => 'ss']);
    $folded = strtr($key, [
        'ä' => 'a', 'ö' => 'o', 'ü' => 'u', 'Ä' => 'A', 'Ö' => 'O', 'Ü' => 'U', 'ß' => 'ss',
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'å' => 'a', 'Á' => 'A', 'À' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Å' => 'A',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'É' => 'E', 'È' => 'E', 'Ê' => 'E', 'Ë' => 'E',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'Í' => 'I', 'Ì' => 'I', 'Î' => 'I', 'Ï' => 'I',
        'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ø' => 'o', 'Ó' => 'O', 'Ò' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ø' => 'O',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'Ú' => 'U', 'Ù' => 'U', 'Û' => 'U',
        'ç' => 'c', 'Ç' => 'C', 'ñ' => 'n', 'Ñ' => 'N', 'ý' => 'y', 'ÿ' => 'y', 'Ý' => 'Y',
        'č' => 'c', 'ć' => 'c', 'Č' => 'C', 'Ć' => 'C', 'š' => 's', 'ś' => 's', 'Š' => 'S', 'Ś' => 'S',
        'ž' => 'z', 'ź' => 'z', 'ż' => 'z', 'Ž' => 'Z', 'Ź' => 'Z', 'Ż' => 'Z', 'đ' => 'd', 'Đ' => 'D',
        'ł' => 'l', 'Ł' => 'L', 'ń' => 'n', 'Ń' => 'N', 'ę' => 'e', 'ě' => 'e', 'ř' => 'r', 'ů' => 'u', 'ő' => 'o', 'ű' => 'u',
        'ă' => 'a', 'ą' => 'a', 'ș' => 's', 'ş' => 's', 'ț' => 't', 'ţ' => 't', 'ğ' => 'g', 'ı' => 'i',
    ]);
    $stripped = [$strip($key), $strip($german), $strip($folded)];
    // names that only lost their umlauts/accents, spaces and dots kept (e.g. "FC Bayern Mnchen"), or were transliterated
    $spaced = [$german, $folded, preg_replace('/[^\x00-\x7F]/u', '', $key)];
    $candidates = array_unique(array_merge([$key], $spaced, $stripped, array_map(static function ($name) {
        return preg_replace('/[I(A)0-9]+$/', '', $name);
    }, $stripped)));
    foreach ($candidates as $candidate) {
        if ($candidate === '' || !file_exists(PATH_TO_IMGDIR . $path . $candidate . $imgType)) {
            continue;
        }
        $url = URL_TO_IMGDIR . $path . rawurlencode($candidate) . $imgType;
        if ($forceHeight !== null && (int)$forceHeight > 0) {
            // fixed display height for all file types, width follows the aspect ratio
            return "<img src='" . $url . "' height='" . (int)$forceHeight . "' " . $htmlParameter . '> ';
        }
        if (strtolower($imgType) === '.svg') {
            // getimagesize() cannot read SVG: scale by height, width follows the aspect ratio
            $height = svgIconHeight($displaySize ?? basename(rtrim($path, '/')));
            return "<img src='" . $url . "' height='" . $height . "' " . $htmlParameter . '> ';
        }
        $imgdata = getimagesize(PATH_TO_IMGDIR . $path . $candidate . $imgType);
        $size = $imgdata ? $imgdata[3] : '';
        return "<img src='" . $url . "' " . $size . ' ' . $htmlParameter . '> ';
    }
    return $alternative_text;
}
