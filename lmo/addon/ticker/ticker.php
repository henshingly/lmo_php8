<?php
/* Liga Manager Online 4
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

// Die vom aufrufenden Script gesetzten Parameter merken, bevor init.php die URL-Parameter in Variablen umwandelt.
// Sonst könnte jeder Besucher sie per URL (z.B. ?tickerbreite=…) überschreiben.
$ticker_aufrufer = [];
foreach (['tickerart', 'tickerligen', 'tickertitel', 'tickernotizen', 'tickerbreite', 'tickergeschwindigkeit'] as $ticker_param) {
    if (isset($$ticker_param)) {
        $ticker_aufrufer[$ticker_param] = $$ticker_param;
    }
}

require_once(__DIR__ . '/../../init.php');

foreach (['tickerart', 'tickerligen', 'tickertitel', 'tickernotizen', 'tickerbreite', 'tickergeschwindigkeit'] as $ticker_param) {
    if (array_key_exists($ticker_param, $ticker_aufrufer)) {
        $$ticker_param = $ticker_aufrufer[$ticker_param];
    } else {
        unset($$ticker_param);
    }
}
unset($ticker_param, $ticker_aufrufer);

// Durch gesetzte $tickerart bestimmter Parameter (für include/require)
$ticker_tickerart = isset($tickerart) ? $tickerart : (isset($ticker_tickerart) ? $ticker_tickerart : 1);
$ticker_ligen = isset($tickerligen) ? $tickerligen : (isset($ticker_standard_ligen) ? $ticker_standard_ligen : '');
$ticker_tickertitel = isset($tickertitel) ? $tickertitel : (isset($ticker_tickertitel) ? $ticker_tickertitel : 1);
$ticker_notizanzeigen = isset($tickernotizen) ? $tickernotizen : (isset($ticker_notizanzeigen) ? $ticker_notizanzeigen : 1);
$ticker_breite = isset($tickerbreite) ? $tickerbreite : (isset($ticker_breite) ? $ticker_breite : 40);
$ticker_geschwindigkeit = isset($tickergeschwindigkeit) ? $tickergeschwindigkeit : (isset($ticker_geschwindigkeit) ? $ticker_geschwindigkeit : 5000);

// Werte prüfen: Zahlen als Ganzzahlen in sinnvollen Grenzen, Ligen nur als relative Dateinamen im Ligenordner
$ticker_tickerart = is_scalar($ticker_tickerart) && in_array((int)$ticker_tickerart, [0, 1, 2], true) ? (int)$ticker_tickerart : 1;
$ticker_tickertitel = is_scalar($ticker_tickertitel) && (int)$ticker_tickertitel === 0 ? 0 : 1;
$ticker_notizanzeigen = is_scalar($ticker_notizanzeigen) && (int)$ticker_notizanzeigen === 0 ? 0 : 1;
$ticker_breite = is_scalar($ticker_breite) ? max(5, min(200, (int)$ticker_breite)) : 40;
$ticker_geschwindigkeit = is_scalar($ticker_geschwindigkeit) ? max(500, min(120000, (int)$ticker_geschwindigkeit)) : 5000;
$ticker_ligen = is_string($ticker_ligen) ? $ticker_ligen : '';

$trenner = ' +++ ';
$array = [];
$msieg = 0;
$hilf = $hilf1 = '';
$ticker_text = $mnote = $dummy1 = $dummy2 = $dummy3 = $dummy4 = '';
?>

          <script type="text/javascript" src="<?php echo URL_TO_LMO; ?>/js/ticker.js"></script>
          <div align="center">
<?php
if ($ticker_tickertitel == 1) { ?>
            <p><?php echo $text['ticker'][0];?></p><?php
}
if (!isset($file)) {
    $file = '';
}
$file2 = $file;
$ticker_array = [];
foreach (explode(',', $ticker_ligen) as $ticker_datei) {
    $ticker_datei = trim($ticker_datei);
    // nur Ligadateien (.l98), keine Pfadtricks und keine Steuerzeichen
    if ($ticker_datei !== '' && strlen($ticker_datei) <= 100 && preg_match('~[\\\\\x00-\x1F]|\.\.~', $ticker_datei) !== 1 && strtolower(substr($ticker_datei, -4)) === '.l98') {
        $ticker_array[] = $ticker_datei;
    }
}

foreach ($ticker_array as $file) {
    // Jede Liga beginnt mit leeren Werten, sonst erscheinen Spiele der vorherigen Liga erneut
    $hilf = $hilf1 = '';
    unset($lmtype);
    require(PATH_TO_LMO . '/lmo-openfile.php');
    if (isset($lmtype) && isset($stx)) {
        if ($ticker_tickerart == 2) {
            if (isset($nlines)) {
                for ($i = 0; $i < count($nlines); $i++) {
                    if (strlen($nlines[$i]) > 0) {
                        $hilf .= $trenner . $nlines[$i];
                    }
                }
            }
        } else {
            if ($lmtype == 0) {
                for ($i = 0; $i < $anzsp; $i++) {
                    if (($teama[$stx - 1][$i] > 0) && ($teamb[$stx - 1][$i] > 0)) {
                        if ($mspez[$stx - 1][$i] == '&nbsp;') {
                            $mspezhilf = '';
                        } else {
                            $mspezhilf = ' ' . $mspez[$stx - 1][$i];
                        }
                        if ($favteam == $teama[$stx - 1][$i] || $favteam == $teamb[$stx - 1][$i] || $ticker_tickerart == 1) {
                            if ($msieg[$stx - 1][$i] == 1) {
                                $dummy1 = $text['ticker'][2] . ':' . addslashes($teams[$teama[$stx - 1][$i]] . ' ' . $text[211]);
                            } else {
                                $dummy1 = '';
                            }
                            if ($msieg[$stx - 1][$i] == 2) {
                                $dummy2 = $text['ticker'][2] . ':' . addslashes($teams[$teamb[$stx - 1][$i]] . ' ' . $text[211]);
                            } else {
                                $dummy2 = '';
                            }
                            if ($msieg[$stx - 1][$i] == 3) {
                                $dummy3 = $text['ticker'][2] . ':' . addslashes($text['ticker'][3]);
                            } else {
                                $dummy3 = '';
                            }
                            if ($mnote[$stx - 1][$i] != '' && $ticker_notizanzeigen == 1) {
                                $dummy4 = ' ' . $text[22] . ': ' . $mnote[$stx - 1][$i];
                            } else {
                                $dummy4 = '';
                            }
                            $dummy5 = (!empty($teamann[$teama[$stx - 1][$i]]) || !empty($teamann[$teamb[$stx - 1][$i]])) ? ' ' . $text[5073] : '';
                            $hilf = $hilf . $teams[$teama[$stx - 1][$i]] . ' - ' . $teams[$teamb[$stx - 1][$i]] . ' ' . applyFactor($goala[$stx - 1][$i], $goalfaktor) . ':' . applyFactor($goalb[$stx - 1][$i], $goalfaktor) . $dummy5 . $mspezhilf . $dummy1 . $dummy2 . $dummy3 . $dummy4 . $trenner;
                        }
                    }
                }  // for ($i = 0; $i < $anzsp; $i++)
            } else {
                for ($i = 0; $i < $anzsp; $i++) {
                    for ($n = 0; $n < $modus[$stx - 1]; $n++) {
                        if (($teama[$stx - 1][$i] > 0) && ($teamb[$stx - 1][$i] > 0)) {
                            if ($mspez[$stx - 1][$i][$n] == '&nbsp;') {
                                $mspezhilf = '';
                            } else {
                                $mspezhilf = ' ' . $mspez[$stx - 1][$i][$n];
                            }
                            if ($favteam == $teama[$stx - 1][$i] || $favteam == $teamb[$stx - 1][$i] || $ticker_tickerart == 1) {
                                if ($mnote[$stx - 1][$i][$n] != '' && $ticker_notizanzeigen == 1) {
                                    $dummy4 = ' ' . $text[22] . ': ' . $mnote[$stx - 1][$i][$n];
                                } else {
                                    $dummy4 = '';
                                }
                                $hilf1 = $hilf1 . $teams[$teama[$stx - 1][$i]] . ' - ' . $teams[$teamb[$stx - 1][$i]] . ' ' . applyFactor($goala[$stx - 1][$i][$n], $goalfaktor) . ':' . applyFactor($goalb[$stx - 1][$i][$n], $goalfaktor) . $mspezhilf . $dummy4 . $trenner;
                            }
                        }
                    }
                }
            }
        }
        $ticker_text .= " $trenner $titel ($stx{$text['ticker'][1]}): $hilf $hilf1";
    } else {
        $ticker_text .= $text[224] . $trenner;
    }
} //foreach
if ($ticker_text === '') {
    $ticker_text = $text[224] . $trenner;
}
$ticker_formnumber = 't' . substr(md5(microtime()), 3, 4);
$file = $file2;
?>

            <div data-duration="<?php echo $ticker_geschwindigkeit;?>" class="marquee" role="marquee" aria-live="off" style="width: <?php echo $ticker_breite;?>em; max-width: 100%; box-sizing: border-box; overflow: hidden; padding: 0.3em 0.6em; border-radius: 4px; color: inherit; background-color: var(--bs-secondary-bg-subtle, rgba(128, 128, 128, 0.15));"><?php echo $ticker_text;?></div>
          </div>
        