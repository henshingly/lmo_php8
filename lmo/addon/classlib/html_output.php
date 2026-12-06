<?php
/** Liga Manager Online 4
 *
 * http://lmo.sourceforge.net/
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
 */
function HTML_icon($img_name, $img_type, $img_size = 'small', $html = '', $alternative_text = '')
{
    $imgHTML = '';
    // SVG scales losslessly: one file in any size folder serves all sizes, requested size first
    foreach (array_unique([$img_size, 'big', 'middle', 'small']) as $size) {
        if ($imgHTML = findImage($img_name, '/' . $img_type . '/' . $size . '/', '.svg', $html, $alternative_text, $img_size)) {
            if ($imgHTML !== $alternative_text) {
                return $imgHTML;
            }
            $imgHTML = '';
        }
    }
    $subFolder = '/' . $img_type . '/' . $img_size . '/';
    foreach (const_array(CLASSLIB_IMG_TYPES) as $extension) {
        if ($imgHTML = findImage($img_name, $subFolder, $extension, $html, $alternative_text)) {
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
 * Deprecated! Use HTML_icon() instead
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
 * @return string
 */
function findImage($key, $path, $imgType, $htmlParameter = '', $alternative_text = '', $displaySize = null)
{
    $key = str_replace('/', '', (string)$key);
    // Candidates: original name, name without special characters, and without trailing numbers/(A)/I
    $stripped = preg_replace('/[^a-zA-Z0-9]/', '', $key);
    $candidates = [$key, $stripped, preg_replace('/[I(A)0-9]+$/', '', $stripped)];
    foreach ($candidates as $candidate) {
        if ($candidate === '' || !file_exists(PATH_TO_IMGDIR . $path . $candidate . $imgType)) {
            continue;
        }
        $url = URL_TO_IMGDIR . $path . rawurlencode($candidate) . $imgType;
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
