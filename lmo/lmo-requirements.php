<?php
/** Liga Manager Online 4
  *
  * http://www.liga-manager-online.org/lmo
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

/*
 * Prüft die PHP-Anforderungen des LMO und der installierten Addons.
 *
 * Gelesen werden die composer.json des LMO (PATH_TO_LMO/composer.json) und jeder Addons
 * (PATH_TO_ADDONDIR/<addon>/composer.json). Ausgewertet werden:
 *   "require": { "php": ">=8.2", "ext-mbstring": "*", ... }   Pflicht
 *   "suggest": { "ext-gd": "Begründung", ... }                 optional
 */

if (!defined('PATH_TO_LMO')) {
    die();
}

/** Liest eine composer.json und liefert die Anforderungen oder null. */
function lmo_requirements_read($file, $fallbackName)
{
    if (!is_file($file) || !is_readable($file)) {
        return null;
    }
    $json = json_decode((string)@file_get_contents($file), true);
    if (!is_array($json)) {
        return null;
    }
    $name = $fallbackName;
    if (isset($json['extra']['display-name']) && is_string($json['extra']['display-name']) && $json['extra']['display-name'] !== '') {
        $name = $json['extra']['display-name'];
    } elseif (isset($json['name']) && is_string($json['name']) && $json['name'] !== '') {
        $name = $json['name'];
    }
    $item = [
        'name' => $name,
        'version' => isset($json['version']) && is_string($json['version']) ? $json['version'] : '',
        'php' => '',
        'php_ok' => true,
        'required' => [],
        'optional' => [],
    ];
    if (isset($json['require']) && is_array($json['require'])) {
        foreach ($json['require'] as $key => $value) {
            $key = strtolower((string)$key);
            if ($key === 'php' && is_string($value) && preg_match('/^\s*>=\s*([0-9][0-9.]*)/', $value, $m)) {
                $item['php'] = $m[1];
                $item['php_ok'] = version_compare(PHP_VERSION, $m[1], '>=');
            } elseif (strpos($key, 'ext-') === 0 && strlen($key) > 4) {
                $ext = substr($key, 4);
                $item['required'][$ext] = extension_loaded($ext);
            }
        }
    }
    global $deflang, $lmouserlang;
    $langName = isset($lmouserlang) && is_string($lmouserlang) ? $lmouserlang : (isset($deflang) && is_string($deflang) ? $deflang : 'Deutsch');
    $lang = ($langName === 'Deutsch') ? 'de' : 'en';
    if (isset($json['suggest']) && is_array($json['suggest'])) {
        foreach ($json['suggest'] as $key => $reason) {
            $key = strtolower((string)$key);
            if (strpos($key, 'ext-') === 0 && strlen($key) > 4) {
                $ext = substr($key, 4);
                $reason = is_string($reason) ? $reason : '';
                // Übersetzte Begründung (extra.suggest-i18n.<ext-xyz>.<sprache>), sonst Englisch, sonst der Text aus "suggest"
                if (isset($json['extra']['suggest-i18n'][$key]) && is_array($json['extra']['suggest-i18n'][$key])) {
                    $i18n = $json['extra']['suggest-i18n'][$key];
                    if (isset($i18n[$lang]) && is_string($i18n[$lang])) {
                        $reason = $i18n[$lang];
                    } elseif (isset($i18n['en']) && is_string($i18n['en'])) {
                        $reason = $i18n['en'];
                    }
                }
                $item['optional'][$ext] = ['loaded' => extension_loaded($ext), 'reason' => $reason];
            }
        }
    }
    return $item;
}

/** Sammelt die Anforderungen des LMO und aller Addons mit composer.json. */
function lmo_requirements_collect()
{
    $items = [];
    $core = lmo_requirements_read(PATH_TO_LMO . '/composer.json', 'LMO');
    if ($core !== null) {
        $items[] = $core;
    }
    $dirs = @glob(PATH_TO_ADDONDIR . '/*/composer.json');
    if (is_array($dirs)) {
        sort($dirs);
        foreach ($dirs as $file) {
            $item = lmo_requirements_read($file, basename(dirname($file)));
            if ($item !== null) {
                $items[] = $item;
            }
        }
    }
    return $items;
}

/** Texte (Sprachordner lang/req, sonst englische Standardtexte). */
function lmo_requirements_text($n)
{
    global $text;
    static $en = [
        1 => 'The PHP extension "%2$s" required by %1$s is not loaded. Please install it or enable it in the php.ini (extension=%2$s), or ask your hosting provider.',
        2 => '%1$s requires PHP %2$s or newer. Your server runs PHP %3$s.',
        3 => 'PHP requirements',
        4 => 'PHP extension',
        5 => 'Status',
        6 => 'loaded',
        7 => 'missing',
        8 => 'optional, not loaded',
        9 => 'Component',
    ];
    if (isset($text['req'][$n]) && $text['req'][$n] !== '') {
        return $text['req'][$n];
    }
    return $en[$n];
}

/** Fehlermeldungen (nur Pflicht-Anforderungen) als Liste von Texten. */
function lmo_requirements_errors()
{
    $errors = [];
    foreach (lmo_requirements_collect() as $item) {
        $name = htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8');
        if (!$item['php_ok']) {
            $errors[] = sprintf(lmo_requirements_text(2), '<b>' . $name . '</b>', htmlspecialchars($item['php']), htmlspecialchars(PHP_VERSION));
        }
        foreach ($item['required'] as $ext => $loaded) {
            if (!$loaded) {
                $errors[] = sprintf(lmo_requirements_text(1), '<b>' . $name . '</b>', htmlspecialchars($ext));
            }
        }
    }
    return $errors;
}

/** Tabelle mit allen Anforderungen (HTML) für die Optionen-Seite "PHP-Anforderungen"; leer, wenn es nichts zu zeigen gibt. */
function lmo_requirements_table()
{
    $items = lmo_requirements_collect();
    $rows = '';
    foreach ($items as $item) {
        $name = htmlspecialchars($item['name'] . ($item['version'] !== '' ? ' ' . $item['version'] : ''), ENT_QUOTES, 'UTF-8');
        if ($item['php'] !== '') {
            $rows .= '<tr><td>' . $name . '</td><td>PHP &ge; ' . htmlspecialchars($item['php']) . '</td><td>' . ($item['php_ok'] ? '<span style="color:#080">&#10003; ' . htmlspecialchars(PHP_VERSION) . '</span>' : '<b style="color:#c00">&#10007; ' . htmlspecialchars(PHP_VERSION) . '</b>') . '</td></tr>';
        }
        foreach ($item['required'] as $ext => $loaded) {
            $rows .= '<tr><td>' . $name . '</td><td>' . htmlspecialchars($ext) . '</td><td>' . ($loaded ? '<span style="color:#080">&#10003; ' . htmlspecialchars(lmo_requirements_text(6)) . '</span>' : '<b style="color:#c00">&#10007; ' . htmlspecialchars(lmo_requirements_text(7)) . '</b>') . '</td></tr>';
        }
        foreach ($item['optional'] as $ext => $opt) {
            $title = $opt['reason'] !== '' ? ' title="' . htmlspecialchars($opt['reason'], ENT_QUOTES, 'UTF-8') . '"' : '';
            $rows .= '<tr><td>' . $name . '</td><td' . $title . '>' . htmlspecialchars($ext) . ($opt['reason'] !== '' ? ' <small>(' . htmlspecialchars($opt['reason']) . ')</small>' : '') . '</td><td>' . ($opt['loaded'] ? '<span style="color:#080">&#10003; ' . htmlspecialchars(lmo_requirements_text(6)) . '</span>' : '<span style="color:#a60">&#9888; ' . htmlspecialchars(lmo_requirements_text(8)) . '</span>') . '</td></tr>';
        }
    }
    if ($rows === '') {
        return '';
    }
    return '<table cellspacing="0" cellpadding="3" border="0"><tr><th align="left">' . htmlspecialchars(lmo_requirements_text(9)) . '</th><th align="left">' . htmlspecialchars(lmo_requirements_text(4)) . '</th><th align="left">' . htmlspecialchars(lmo_requirements_text(5)) . '</th></tr>' . $rows . '</table>';
}
