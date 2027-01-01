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

require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tipptest.php');
require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tippreset.php');

// Passwort vergessen: ein Link zum Festlegen eines neuen Passworts wird an die hinterlegte E-Mail-Adresse geschickt (siehe lmo-tippreset.php).
// Das bisherige Passwort bleibt gültig, bis über den Link ein neues gesetzt wurde. Die Antwort ist immer dieselbe.
$lmo_reset_eingabe = (isset($_REQUEST['xtippername2']) && is_string($_REQUEST['xtippername2'])) ? $_REQUEST['xtippername2'] : '';
if ($lmo_reset_eingabe != '') {
    lmo_tipp_reset_anfordern($lmo_reset_eingabe);
    echo getMessage($text['tipp'][395]);
}
$_SESSION['lmotipperok'] = 0;
