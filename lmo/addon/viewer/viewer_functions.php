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

function zeitberechnung($modus, $wert)
{
    // Gibt verschiedene Werte je nach $Modus zurück:
    // 1 = Tag + $wert (Tage) um 0:00 Uhr als Zeitstempel
    // 2 = Tag + $wert (Tage) um 23:59 Uhr als Zeitstempel

    switch ($modus) {
        case '1':
            return mktime(0, 0, 0, date('m'), date('d') + $wert, date('Y'));
            // Gibt heutigen Tag + $wert (Tage) um 0:00 Uhr als Zeitstempel zurück
            break;
        case '2':
            return mktime(23, 59, 0, date('m'), date('d') + $wert, date('Y'));
            // Gibt heutigen Tag + $wert (Tage) um 23:59 Uhr als Zeitstempel zurück
            break;
        default:
            return false;
    }  // switch
}

/**
 * Prüft einen Namen (Viewer-Konfiguration, Dateiname) und gibt ihn zurück.
 * Erlaubt sind Buchstaben, Ziffern, Leerzeichen sowie _ - und . (aber kein '..'
 * und kein Punkt am Anfang). Alles andere ergibt einen leeren String.
 *
 * @param mixed $name
 * @return string
 */
function viewer_sicherer_name($name)
{
    if (!is_string($name)) {
        return '';
    }
    $name = trim($name);
    if ($name === '' || mb_strlen($name) > 64 || str_contains($name, '..') || $name[0] === '.') {
        return '';
    }
    if (preg_match('~^[\\p{L}\\p{N} _.\\-]+$~u', $name) !== 1) {
        return '';
    }
    return $name;
}

/**
 * Gibt eine Adresse nur zurück, wenn sie ein sicheres Ziel hat: relativ oder mit http:// bzw. https://.
 * Andere Schemata (javascript:, data: usw.) und Steuerzeichen ergeben einen leeren String.
 *
 * @param mixed $url
 * @return string
 */
function viewer_sichere_url($url)
{
    if (!is_string($url)) {
        return '';
    }
    $url = trim($url);
    if (preg_match('~[\\x00-\\x1F\\x7F]~', $url) === 1) {
        return '';
    }
    if (preg_match('~^[a-z][a-z0-9+.\\-]*:~i', $url) === 1 && preg_match('~^https?://~i', $url) !== 1) {
        return '';
    }
    return $url;
}

/**
 * Wandelt einen Text für die Ausgabe in HTML um, ohne bereits vorhandene Entities doppelt zu kodieren.
 *
 * @param mixed $text
 * @return string
 */
function viewer_html($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8', false);
}
