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

// nur innerhalb des LMO aufrufbar (nicht direkt per URL)
if (!defined('PATH_TO_ADDONDIR')) {
    exit;
}
require_once(PATH_TO_ADDONDIR . '/tipp/lmo-tipptest.php');

// Kontaktformular: Ein angemeldeter Tipper schreibt dem Admin (Adresse aus den Admin-Einstellungen, $aadr).
// Der Absender steht fest (Nick, Name und E-Mail-Adresse aus den Daten des angemeldeten Tippers) und kann nicht geändert werden.
// Die Mail geht vom Absender des Systems (SMTP-Einstellungen) raus, die Antwortadresse ist die E-Mail-Adresse des Tippers.
if (!isset($_SESSION['lmotipperok']) || $_SESSION['lmotipperok'] != 5 || empty($_SESSION['lmotippername'])) {
    return;
}

if (!defined('LMO_TIPP_KONTAKT_MAX_BETREFF')) {
    define('LMO_TIPP_KONTAKT_MAX_BETREFF', 100);
    define('LMO_TIPP_KONTAKT_MAX_TEXT', 2000);
    define('LMO_TIPP_KONTAKT_MIN_TEXT', 10);
    define('LMO_TIPP_KONTAKT_PRO_STUNDE', 5);
    define('LMO_TIPP_KONTAKT_PAUSE', 30);
}

/**
 * Begrenzt die Nachrichten pro Tipper (höchstens ein paar pro Stunde, mit Pause dazwischen).
 * Mit $eintragen = true wird die Nachricht gezählt. Liefert false, wenn das Limit erreicht ist.
 */
if (!function_exists('lmo_tipp_kontakt_limit')) {
    function lmo_tipp_kontakt_limit($nick, $eintragen)
    {
        $datei = @fopen(PATH_TO_ADDONDIR . '/tipp/lmo-tippcontactlog.php', 'c+');
        if (!$datei) {
            return true;
        }
        flock($datei, LOCK_EX);
        $eintraege = [];
        foreach (explode("\n", (string)stream_get_contents($datei)) as $zeile) {
            $felder = explode('|', trim($zeile));
            if (count($felder) == 2 && $felder[0] !== '' && (int)$felder[1] > time() - 3600) {
                $eintraege[] = [$felder[0], (int)$felder[1]];
            }
        }
        $anzahl = 0;
        $letzte = 0;
        foreach ($eintraege as $e) {
            if ($e[0] === $nick) {
                $anzahl++;
                $letzte = max($letzte, $e[1]);
            }
        }
        $erlaubt = $anzahl < LMO_TIPP_KONTAKT_PRO_STUNDE && time() - $letzte >= LMO_TIPP_KONTAKT_PAUSE;
        if ($erlaubt && $eintragen) {
            $eintraege[] = [$nick, time()];
        }
        $neu = LMO_TIPPAUTH_GUARD . "\n";
        foreach ($eintraege as $e) {
            $neu .= $e[0] . '|' . $e[1] . "\n";
        }
        ftruncate($datei, 0);
        rewind($datei);
        fwrite($datei, $neu);
        fflush($datei);
        flock($datei, LOCK_UN);
        fclose($datei);
        return $erlaubt;
    }
}

// Daten des angemeldeten Tippers aus der Tipper-Datei
$lmo_kontakt_nick = $_SESSION['lmotippername'];
$lmo_kontakt_name = '';
$lmo_kontakt_email = '';
foreach (lmo_tipper_lines(PATH_TO_ADDONDIR . '/tipp/' . $tipp_tippauthtxt) as $lmo_kontakt_zeile) {
    $lmo_kontakt_d = explode('|', trim($lmo_kontakt_zeile));
    if ($lmo_kontakt_d[0] === $lmo_kontakt_nick) {
        $lmo_kontakt_name = isset($lmo_kontakt_d[3]) ? trim(str_replace('&nbsp;', ' ', $lmo_kontakt_d[3])) : '';
        $lmo_kontakt_email = isset($lmo_kontakt_d[4]) ? trim($lmo_kontakt_d[4]) : '';
        break;
    }
}

// nur wenn das Formular in den Tippspiel-Optionen eingeschaltet ist und eine gültige Admin-Adresse hinterlegt ist
$lmo_kontakt_admin_ok = ((!isset($tipp_kontakt) || $tipp_kontakt == 1) && isset($aadr) && is_string($aadr) && filter_var($aadr, FILTER_VALIDATE_EMAIL));
$lmo_kontakt_email_ok = (bool)filter_var($lmo_kontakt_email, FILTER_VALIDATE_EMAIL);
$lmo_kontakt_betreff = '';
$lmo_kontakt_text = '';
$lmo_kontakt_meldung = '';
$lmo_kontakt_gesendet = false;

if (!isset($_SESSION['lmo_tipp_kontakt_token'])) {
    $_SESSION['lmo_tipp_kontakt_token'] = bin2hex(random_bytes(16));
}

if ($lmo_kontakt_admin_ok && $lmo_kontakt_email_ok && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $lmo_kontakt_betreff = lmo_tipp_feld(isset($_POST['kontaktbetreff']) ? $_POST['kontaktbetreff'] : '', LMO_TIPP_KONTAKT_MAX_BETREFF);
    $lmo_kontakt_text = (isset($_POST['kontakttext']) && is_string($_POST['kontakttext'])) ? $_POST['kontakttext'] : '';
    $lmo_kontakt_text = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', str_replace(["\r\n", "\r"], "\n", $lmo_kontakt_text)));
    $lmo_kontakt_text = mb_substr($lmo_kontakt_text, 0, LMO_TIPP_KONTAKT_MAX_TEXT);
    $lmo_kontakt_token = (isset($_POST['kontakttoken']) && is_string($_POST['kontakttoken'])) ? $_POST['kontakttoken'] : '';

    if (!hash_equals($_SESSION['lmo_tipp_kontakt_token'], $lmo_kontakt_token)) {
        $lmo_kontakt_meldung = getMessage($text['tipp'][412], true);
    } elseif ($lmo_kontakt_betreff === '' || mb_strlen($lmo_kontakt_text) < LMO_TIPP_KONTAKT_MIN_TEXT) {
        $lmo_kontakt_meldung = getMessage($text['tipp'][406], true);
    } elseif (!lmo_tipp_kontakt_limit($lmo_kontakt_nick, true)) {
        $lmo_kontakt_meldung = getMessage($text['tipp'][407], true);
    } else {
        require_once(PATH_TO_LMO . '/lmo-smtp.php');
        try {
            $mail = lmo_mail_create($text['tipp'][92]);
            $mail->Subject = $text['tipp'][411] . ': ' . $lmo_kontakt_betreff . ' (' . parse_url(URL_TO_LMO, PHP_URL_HOST) . ')';
            $mail->addAddress($aadr);
            $mail->addReplyTo($lmo_kontakt_email, lmo_tipp_feld($lmo_kontakt_nick, 32));
            $mail->Body = $text['tipp'][401] . ': ' . $lmo_kontakt_nick . ($lmo_kontakt_name !== '' ? ' (' . $lmo_kontakt_name . ')' : '') . ' <' . $lmo_kontakt_email . ">\n\n" . $lmo_kontakt_text . "\n";
            if (!lmo_mail_send($mail)) {
                throw new Exception($mail->ErrorInfo);
            }
            $lmo_kontakt_gesendet = true;
            $_SESSION['lmo_tipp_kontakt_token'] = bin2hex(random_bytes(16));
        } catch (Exception $e) {
            error_log('LMO Tippspiel: Kontaktformular-Mail konnte nicht versandt werden: ' . $e->getMessage());
            $lmo_kontakt_meldung = getMessage($text['tipp'][408], true);
        }
    }
}
?>
<table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
  <caption><?php echo htmlspecialchars($_SESSION['lmotippername']);
if ($_SESSION['lmotipperverein'] != '') {
    echo ' - ' . htmlspecialchars($_SESSION['lmotipperverein']);
} ?></caption>
  <tr>
    <th align="center"><?php echo $text['tipp'][400]; ?></th>
  </tr>
<?php
if (!$lmo_kontakt_admin_ok) { ?>
  <tr>
    <td align="center"><?php echo getMessage($text['tipp'][409], true); ?></td>
  </tr>
<?php
} elseif (!$lmo_kontakt_email_ok) { ?>
  <tr>
    <td align="center"><?php echo getMessage($text['tipp'][410], true); ?></td>
  </tr>
<?php
} elseif ($lmo_kontakt_gesendet) { ?>
  <tr>
    <td align="center"><?php echo getMessage($text['tipp'][405]); ?></td>
  </tr>
<?php
} else {
    if ($lmo_kontakt_meldung != '') { ?>
  <tr>
    <td align="center"><?php echo $lmo_kontakt_meldung; ?></td>
  </tr>
<?php
    } ?>
  <tr>
    <td align="center">
      <form name="lmotippkontakt" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <input type="hidden" name="action" value="tipp">
        <input type="hidden" name="todo" value="contact">
        <input type="hidden" name="send" value="1">
        <input type="hidden" name="kontakttoken" value="<?php echo htmlspecialchars($_SESSION['lmo_tipp_kontakt_token']); ?>">
        <table class="lmoInner" cellspacing="0" cellpadding="0" border="0">
          <tr>
            <td class="nobr" align="right" valign="top"><?php echo '&nbsp;' . $text['tipp'][401]; ?> &nbsp;</td>
            <td align="left"><input class="lmo-formular-input" type="text" size="40" value="<?php echo htmlspecialchars($lmo_kontakt_nick . ($lmo_kontakt_name !== '' ? ' (' . $lmo_kontakt_name . ')' : '') . ' <' . $lmo_kontakt_email . '>'); ?>" readonly></td>
          </tr>
          <tr>
            <td class="nobr" align="right" valign="top"><?php echo '&nbsp;' . $text['tipp'][402]; ?> &nbsp;</td>
            <td align="left"><input class="lmo-formular-input" type="text" name="kontaktbetreff" size="40" maxlength="<?php echo LMO_TIPP_KONTAKT_MAX_BETREFF; ?>" value="<?php echo htmlspecialchars($lmo_kontakt_betreff); ?>"></td>
          </tr>
          <tr>
            <td class="nobr" align="right" valign="top"><?php echo '&nbsp;' . $text['tipp'][403]; ?> &nbsp;</td>
            <td align="left"><textarea class="lmo-formular-input" name="kontakttext" cols="40" rows="10" maxlength="<?php echo LMO_TIPP_KONTAKT_MAX_TEXT; ?>"><?php echo htmlspecialchars($lmo_kontakt_text); ?></textarea></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="left"><input class="lmo-formular-button" type="submit" name="xtippersub" value="<?php echo $text['tipp'][404]; ?>"></td>
          </tr>
        </table>
      </form>
    </td>
  </tr>
<?php
} ?>
  <tr>
    <td class="lmoFooter" align="right"><a href="<?php echo $_SERVER['PHP_SELF'] . '?action=tipp&amp;todo='; ?>"><?php echo $text[5] . '&nbsp;' . $text['tipp'][141]; ?></a></td>
  </tr>
</table>
