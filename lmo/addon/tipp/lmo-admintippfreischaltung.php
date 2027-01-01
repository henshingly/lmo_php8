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
require_once(PATH_TO_LMO . '/lmo-smtp.php');

$mail = lmo_mail_create($text['tipp'][92]);
// Login-Link ohne Passwort (das Passwort steht nur im Mailtext, nicht in der URL); Host nur mit zulässigen Zeichen
$tipp_loginhost = preg_replace('~[^A-Za-z0-9.:\[\]-]~', '', isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '');
$tipp_loginpath = strtok(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', '?');
$tipp_loginurl = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $tipp_loginhost . $tipp_loginpath . '?action=tipp&xtippername=' . rawurlencode($xtippernick);
$tipp_mailtext = str_replace(['\n', '[nick]', '[pass]', '[url]'], ["\n", $xtippernick, $xtipperpass, $tipp_loginurl], $text['tipp'][298]);

$mail->Subject = $text['tipp'][77] . ' (' . $_SERVER['HTTP_HOST'] . ')';

$mail->Body = $tipp_mailtext;
$mail->addAddress($xtipperemail, $xtippernick);
if (lmo_mail_send($mail)) {
    echo getMessage($text['tipp'][78]);
} else {
    echo getMessage($text['tipp'][80] . " Details: {$mail->ErrorInfo}", true);
}
