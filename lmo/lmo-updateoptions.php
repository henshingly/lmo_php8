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

/*Zusatzoptionen ab beta3*/
if (!isset($lmo_fieber_color1)) {
    $cfgarray['lmo_fieber_color1'] = '#00f';
    $lmo_fieber_color1 = '#00f';
}
if (!isset($lmo_fieber_color2)) {
    $cfgarray['lmo_fieber_color2'] = '#f00';
    $lmo_fieber_color2 = '#f00';
}
if (!isset($cfgarray['timezone'])) {
    $cfgarray['timezone'] = $timezone;
}
foreach (['small' => 16, 'middle' => 32, 'big' => 64] as $svg_size => $svg_default) {
    if (!isset($cfgarray['svg_height_' . $svg_size])) {
        $cfgarray['svg_height_' . $svg_size] = $svg_default;
        ${'svg_height_' . $svg_size} = $svg_default;
    }
}
// Fehlende Farben und Werte des Designeditors (z. B. dunkle Darstellung, Seitenhintergrund, neue Tabellenfarben)
require_once(__DIR__ . '/lmo-designlib.php');
// Serien in der Ligastatistik: bisher galten die Tabellenfarben, bestehende Einstellungen bleiben deshalb erhalten
foreach (lmo_design_defaults() as $design_key => $design_value) {
    if (!isset($cfgarray['lmo_' . $design_key])) {
        if (preg_match('/^serie_(background|color)([1245])$/', $design_key, $design_m) === 1) {
            $design_old = 'tabelle_' . $design_m[1] . ['1' => '1', '2' => '4', '4' => '5', '5' => '6'][$design_m[2]];
            if (isset($cfgarray['lmo_' . $design_old])) {
                $design_value = $cfgarray['lmo_' . $design_old];
            }
        }
        $cfgarray['lmo_' . $design_key] = $design_value;
        ${'lmo_' . $design_key} = $design_value;
    }
}
unset($design_key, $design_value, $design_m, $design_old);
if (!isset($cfgarray['darkmode_enabled'])) {
    $cfgarray['darkmode_enabled'] = 0;      // 1 = Templates mit Dark Mode (lmo-darkmode*.tpl.php) statt der Standard-Templates
    $darkmode_enabled = 0;
}
if (!isset($cfgarray['darkmode_switch'])) {
    $cfgarray['darkmode_switch'] = 1;       // Schalter für Hell/Dunkel im Kopfbereich anzeigen (Templates mit lmo-darkmode)
    $darkmode_switch = 1;
}
if (!isset($cfgarray['darkmode_default'])) {
    $cfgarray['darkmode_default'] = 'auto'; // Standard-Darstellung: auto (Systemeinstellung), light oder dark
    $darkmode_default = 'auto';
}
if (!isset($cfgarray['missingliga_redirect'])) {
    $cfgarray['missingliga_redirect'] = 1;  // 1 = nicht vorhandene Liga: auf die zuletzt geänderte Liga umleiten
    $missingliga_redirect = 1;
}
if (isset($cfgarray['einhinrueck'])) {
    unset($cfgarray['einhinrueck']);
}
/*Zusatzoptionen ab beta3*/
