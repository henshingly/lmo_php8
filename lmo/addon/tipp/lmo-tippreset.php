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

/*
 * Passwort zurücksetzen per einmaligem Link:
 * - Es wird ein zufälliges Token erzeugt (256 Bit). Gespeichert wird nur dessen SHA-256-Hash, das Token selbst steht nur in der E-Mail.
 * - Das Token ist eine Stunde gültig, gilt nur für einen Nick und wird nach dem Setzen des neuen Passworts gelöscht.
 * - Pro Nick wird höchstens alle fünf Minuten eine E-Mail verschickt.
 * - Die Antwort an den Besucher ist immer gleich, egal ob es das Konto gibt (kein Ausspähen von Nicknamen/E-Mail-Adressen).
 * - Der Link in der E-Mail wird aus der installierten URL (URL_TO_LMO) gebildet, nicht aus dem Host-Header der Anfrage.
 * Die Tokens stehen in addon/tipp/lmo-tipperreset.php (mit PHP-Schutzzeile, Format: nick|hash|gültig bis|angefordert am).
 */
if (!defined('LMO_TIPP_RESET_GUELTIG')) {
    define('LMO_TIPP_RESET_GUELTIG', 3600);
    define('LMO_TIPP_RESET_PAUSE', 300);
}

/**
 * Liest die Token-Datei, ruft $aendern($eintraege) auf und schreibt das Ergebnis zurück (alles unter einer Sperre).
 * Abgelaufene Einträge werden dabei entfernt. Liefert die Rückgabe von $aendern oder null, wenn die Datei nicht geöffnet werden konnte.
 */
function lmo_tipp_reset_bearbeiten(callable $aendern)
{
    $datei = @fopen(PATH_TO_ADDONDIR . '/tipp/lmo-tipperreset.php', 'c+');
    if (!$datei) {
        return null;
    }
    flock($datei, LOCK_EX);
    $eintraege = [];
    $inhalt = stream_get_contents($datei);
    foreach (explode("\n", (string)$inhalt) as $zeile) {
        $zeile = trim($zeile);
        $felder = explode('|', $zeile);
        if (count($felder) == 4 && $felder[0] !== '' && (int)$felder[2] >= time()) {
            $eintraege[$felder[0]] = [$felder[0], $felder[1], (int)$felder[2], (int)$felder[3]];
        }
    }
    $ergebnis = $aendern($eintraege);
    $neu = LMO_TIPPAUTH_GUARD . "\n";
    foreach ($eintraege as $e) {
        $neu .= implode('|', $e) . "\n";
    }
    ftruncate($datei, 0);
    rewind($datei);
    fwrite($datei, $neu);
    fflush($datei);
    flock($datei, LOCK_UN);
    fclose($datei);
    return $ergebnis;
}

/**
 * Sucht den Tipper zu Nick oder E-Mail-Adresse. Liefert die Felder des Datensatzes oder null.
 */
function lmo_tipp_reset_tipper($eingabe)
{
    global $tipp_tippauthtxt;
    foreach (lmo_tipper_lines(PATH_TO_ADDONDIR . '/tipp/' . $tipp_tippauthtxt) as $zeile) {
        $d = explode('|', trim($zeile));
        if ($d[0] !== '' && ($d[0] === $eingabe || (isset($d[4]) && str_contains($eingabe, '@') && strcasecmp($d[4], $eingabe) == 0))) {
            return $d;
        }
    }
    return null;
}

/**
 * Fordert den Reset-Link an (Nick oder E-Mail-Adresse). Gibt nichts zurück, damit der Aufrufer nichts verraten kann.
 */
function lmo_tipp_reset_anfordern($eingabe)
{
    global $text;
    $eingabe = lmo_tipp_feld($eingabe, 100);
    if ($eingabe === '') {
        return;
    }
    $tipper = lmo_tipp_reset_tipper($eingabe);
    if ($tipper === null || !isset($tipper[4]) || !filter_var($tipper[4], FILTER_VALIDATE_EMAIL)) {
        return;
    }
    $nick = $tipper[0];
    $token = bin2hex(random_bytes(32));
    $senden = lmo_tipp_reset_bearbeiten(function (&$eintraege) use ($nick, $token) {
        if (isset($eintraege[$nick]) && time() - $eintraege[$nick][3] < LMO_TIPP_RESET_PAUSE) {
            return false;
        }
        $eintraege[$nick] = [$nick, hash('sha256', $token), time() + LMO_TIPP_RESET_GUELTIG, time()];
        return true;
    });
    if (!$senden) {
        return;
    }
    require_once(PATH_TO_LMO . '/lmo-smtp.php');
    $host = parse_url(URL_TO_LMO, PHP_URL_HOST);
    $link = rtrim(URL_TO_LMO, '/') . '/lmo.php?action=tipp&todo=resetpass&xtippername2=' . rawurlencode($nick) . '&xtippertoken=' . $token;
    try {
        $mail = lmo_mail_create($text['tipp'][92]);
        $mail->Subject = $text['tipp'][79] . ' (' . $host . ')';
        $mail->addAddress($tipper[4]);
        $mail->Body = $text['tipp'][297] . ' ' . $nick . ",\n\n" . $text['tipp'][399] . "\n\n" . $link . "\n";
        if (!lmo_mail_send($mail)) {
            throw new Exception($mail->ErrorInfo);
        }
    } catch (Exception $e) {
        error_log('LMO Tippspiel: Passwort-Reset-Mail konnte nicht versandt werden: ' . $e->getMessage());
    }
}

/**
 * Prüft, ob das Token zu diesem Nick gehört, noch gültig ist und der Tipper noch existiert.
 */
function lmo_tipp_reset_pruefen($nick, $token)
{
    if (!is_string($nick) || !is_string($token) || $nick === '' || !preg_match('/^[0-9a-f]{64}$/', $token)) {
        return false;
    }
    $tipper = lmo_tipp_reset_tipper($nick);
    if ($tipper === null || $tipper[0] !== $nick) {
        return false;
    }
    $hash = hash('sha256', $token);
    return (bool)lmo_tipp_reset_bearbeiten(function (&$eintraege) use ($nick, $hash) {
        return isset($eintraege[$nick]) && hash_equals($eintraege[$nick][1], $hash);
    });
}

/**
 * Setzt das neue Passwort, wenn das Token passt, und entwertet das Token. Liefert true bei Erfolg.
 */
function lmo_tipp_reset_anwenden($nick, $token, $neuesPasswort)
{
    global $tipp_tippauthtxt;
    if (!lmo_tipp_reset_pruefen($nick, $token)) {
        return false;
    }
    $pswfile = PATH_TO_ADDONDIR . '/tipp/' . $tipp_tippauthtxt;
    $zeilen = lmo_tipper_lines($pswfile);
    $gefunden = false;
    foreach ($zeilen as $key => $zeile) {
        $d = explode('|', trim($zeile));
        if ($d[0] === $nick) {
            $d[1] = password_hash($neuesPasswort, defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT);
            $zeilen[$key] = implode('|', $d) . "\n";
            $gefunden = true;
            break;
        }
    }
    if (!$gefunden) {
        return false;
    }
    if (file_put_contents($pswfile, LMO_TIPPAUTH_GUARD . "\n" . implode('', $zeilen), LOCK_EX) === false) {
        return false;
    }
    lmo_tipp_reset_bearbeiten(function (&$eintraege) use ($nick) {
        unset($eintraege[$nick]);
        return true;
    });
    return true;
}
