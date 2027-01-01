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

// Fehlende Liga (z.B. gelöscht oder alter Link einer Suchmaschine): auf die zuletzt geänderte Liga umleiten (Option "missingliga_redirect")
if ($file != '' && (!isset($missingliga_redirect) || $missingliga_redirect == 1) && is_string($file) && strtolower(substr($file, -4)) == '.l98'
    && strpos($file, '..') === false && !file_exists(PATH_TO_LMO . '/' . $dirliga . $file)) {
    $lmo_newfile = lmo_latest_league_file($dirliga);
    if ($lmo_newfile != '' && $lmo_newfile != $file) {
        if (!headers_sent()) {
            // alle Parameter der Anfrage behalten, nur die Liga austauschen und den Spieltag verwerfen
            $lmo_query = $_GET;
            $lmo_query['file'] = $lmo_newfile;
            unset($lmo_query['st'], $lmo_query['endtab']);
            header('Location: ' . $_SERVER['SCRIPT_NAME'] . '?' . http_build_query($lmo_query, '', '&', PHP_QUERY_RFC3986), true, 302);
            exit;
        }
        // Es wurde schon etwas ausgegeben (Einbindung in eine andere Seite): die Liga direkt anzeigen
        $file = $lmo_newfile;
        $_REQUEST['file'] = $lmo_newfile;
        unset($st, $_REQUEST['st']);
    }
    unset($lmo_newfile, $lmo_query);
}

$addm = $_SERVER['PHP_SELF'] . '?file=' . lmo_url_path($file) . '&amp;action=';
if ($file != '') {
    require(PATH_TO_LMO . '/lmo-openfile.php');
    if ($file != '') {
        // Tabelle bis Spieltag: nur Zahlen von 1 bis zur Spieltagzahl sind gültig (sonst wie ohne Angabe, schützt vor Bots mit endtab=99999)
        $endtab_get = isset($_GET['endtab']) ? (int)$_GET['endtab'] : 0;
        if ($endtab_get < 1 || $endtab_get > $anzst) {
            $endtab = $anzst;
            $ste = $st;
            $tabdat = '';
        } else {
            $endtab = $endtab_get;
            $tabdat = $endtab . '. ' . $text[2];
            $ste = $endtab;
        }
        if (!empty($_GET['st'])) {
            $tabdat = $st . '. ' . $text[2];
        }
        if (empty($_REQUEST['action']) && $action == '') {
            if (!isset($onrun)) {
                $onrun = '0';
            }
            switch ($onrun) {
                case '0': $action = 'results';
                    break;
                case '1': $action = 'table';
                    break;
                case '2': $action = 'program';
                    break;
                case '3': $action = 'cross';
                    break;
                case '4': $action = 'graph';
                    break;
                case '5': $action = 'stats';
                    break;
                case '6': $action = 'cal';
                    break;
                case '7': $action = ($einspieler == 1 && $mittore == 1) ? 'spieler' : 'results';
                    break;
            }
        }
    }
}

// Alle Teile für die Startansicht
$output_titel = '';
$output_html_lang = '';
$output_sprachauswahl = '';
$output_kalender = '';
$output_ergebnisse = '';
$output_tabelle = '';
$output_spielplan = '';
$output_kreuztabelle = '';
$output_fieberkurve = '';
$output_ligastatistik = '';
$output_spielerstatistik = '';
$output_info = '';
$output_hauptteil = '';
$output_ligenuebersicht = '';
$output_savehtml = '';
$output_letzteauswertung = '';
$output_berechnungszeit = '';
$output_stylesheet = '';
$output_javascript = '';
$p1 = '';

if (!defined('LMO_TEMPLATE')) {
    define('LMO_TEMPLATE', 'lmo-standard.tpl.php');
}

// Wenn ein Template der Form [liganame].tpl.php existiert, wird dieses benutzt. Das ermöglicht
// die Nutzung verschiedener Templates für unterschiedliche Ligen
$lmo_template = LMO_TEMPLATE;
// Option "Dark Mode aktivieren": die Standard-Templates werden durch die Templates mit Dark Mode ersetzt.
// Ein selbst gesetztes LMO_TEMPLATE oder ein Liga-Template hat Vorrang.
if (!empty($darkmode_enabled)) {
    $lmo_template = strtr($lmo_template, ['lmo-standard.tpl.php' => 'lmo-darkmode.tpl.php', 'lmo-standard-komplett.tpl.php' => 'lmo-darkmode-komplett.tpl.php']);
}
$template = new HTML_Template_IT(PATH_TO_TEMPLATEDIR);
if (file_exists(PATH_TO_TEMPLATEDIR . '/' . basename($file) . '.tpl.php')) {
    $template->loadTemplatefile(basename($file) . '.tpl.php');
} else {
    $template->loadTemplatefile($lmo_template);
}

// Titel
if ($file != '') {
    $output_titel .= $titel;
} else {
    $output_titel .= $action == 'tipp' ? $text['tipp'][0] : $text[53];
}

// Output <html lang=""> with ISO language codes in Template
$output_html_lang .= $text[798];

// Stylesheet
$output_stylesheet .= '  <link type="text/css" rel="stylesheet" href="' . URL_TO_LMO . '/lmo-style-nc.php">
  <style type="text/css">@import url("' . URL_TO_LMO . '/lmo-style.php");</style>';

// Javascript
$output_javascript .= '<!-- Dieser Container dient als das schwebende Fenster -->
<div id="globalLMOTooltip" class="lmo-smart-tooltip"></div>

<script>
// Das Tooltip-Element referenzieren
const sportTooltip = document.getElementById("globalLMOTooltip");

function showLMOTooltip(element) {
  // Text aus dem data-info Attribut auslesen
  const infoText = element.getAttribute("data-info");
  if (!infoText) return;

  // Inhalt in das Fenster schreiben und sichtbar machen
  sportTooltip.innerHTML = infoText;
  sportTooltip.style.visibility = "visible";
  sportTooltip.style.opacity = "1";

  // Position des SVG-Icons auf dem Bildschirm ermitteln
  const rect = element.getBoundingClientRect();
  const winW = window.innerWidth;
  const winH = window.innerHeight;

  // Standard-Position: Direkt unter dem Icon (8px Abstand)
  let top = rect.bottom + window.scrollY + 8;
  let left = rect.left + window.scrollX;

  // Fixed Koordinaten
  sportTooltip.style.position = "fixed";
  top = rect.bottom + 8;
  left = rect.left;

  // AUTO-KORREKTUR: Unten
  if (top + sportTooltip.offsetHeight > winH) {
    // Über dem Icon anzeigen
    top = rect.top - sportTooltip.offsetHeight - 8;
  }

  // AUTO-KORREKTUR: Rechts
  if (left + sportTooltip.offsetWidth > winW) {
    // Nach links verschieben, mit 15px Sicherheitsabstand zum Rand
    left = winW - sportTooltip.offsetWidth - 15;
  }

  // Falls das Icon ganz links am Rand ist, Mindestabstand einhalten
  if (left < 10) left = 10;

  // Positionswerte zuweisen
  sportTooltip.style.top = top + "px";
  sportTooltip.style.left = left + "px";
}

function hideLMOTooltip() {
  // Fenster wieder ausblenden
  sportTooltip.style.visibility = "hidden";
  sportTooltip.style.opacity = "0";
}
</script>';

// Sprachauswahl
if ($einsprachwahl == 1) {
    $output_sprachauswahl = getLangSelector();
}

ob_start();
if ($file != '') {
    if ($lmtype == 0) { // Für normale Ligen

        // Kalenderlink
        if ($datc == 1) {
            $output_kalender .= $action != 'cal' ? '<a href="' . $addm . 'cal&amp;st=' . $st . '" title="' . $text[141] . '">' . $text[140] . '</a>' : $text[140];
            $output_kalender .= '&nbsp;&nbsp;';
        }
        // Ergebnis/Tabelle
        if ($tabonres == 0) {
            if ($ergebnis == 1) {
                $output_ergebnisse .= $action != 'results' ? '<a href="' . $addm . 'results&amp;st=' . $ste . '" title="' . $text[11] . '">' . $text[10] . '</a>' : $text[10];
                $output_ergebnisse .= '&nbsp;&nbsp;';
            }
            if ($tabelle == 1) {
                $output_tabelle .= $action != 'table' ? '<a href="' . $addm . 'table" title="' . $text[17] . '">' . $text[16] . '</a>' : $text[16];
                $output_tabelle .= '&nbsp;&nbsp;';
            }
            // Kombinierte Ansicht
        } else {
            if ($ergebnis == 1) {
                $output_ergebnisse .= $action != 'results' && $action != 'table' ? '<a href="' . $addm . 'results" title="' . $text[104] . '">' . $text[10] . '/' . $text[16] . '</a>' : $text[10] . '/' . $text[16];
                $output_ergebnisse .= '&nbsp;&nbsp;';
            }
        }

        // Kreuztabelle
        if ($kreuz == 1) {
            $output_kreuztabelle .= $action != 'cross' ? '<a href="' . $addm . 'cross" title="' . $text[15] . '">' . $text[14] . '</a>' : $text[14];
            $output_kreuztabelle .= '&nbsp;&nbsp;';
        }
        // Spielplan
        if ($plan == 1) {
            $output_spielplan .= $action != 'program' ? '<a href="' . $addm . 'program" title="' . $text[13] . '">' . $text[12] . '</a>' : $text[12];
            $output_spielplan .= '&nbsp;&nbsp;';
        }
        // Fieberkurve
        if ($kurve == 1) {
            $output_fieberkurve .= $action != 'graph' ? '<a href="' . $addm . 'graph" title="' . $text[134] . '">' . $text[133] . '</a>' : $text[133];
            $output_fieberkurve .= '&nbsp;&nbsp;';
        }
        // Ligastatistiken
        if ($ligastats == 1) {
            $output_ligastatistik .= $action != 'stats' ? '<a href="' . $addm . 'stats&amp;stat1=' . $stat1 . '&amp;stat2=' . $stat2 . '" title="' . $text[19] . '">' . $text[18] . '</a>' : $text[18];
            $output_ligastatistik .= '&nbsp;&nbsp;';
        }
    } else { // Für Pokalligen

        // Kalenderlink
        if ($datc == 1) {
            $output_kalender .= $action != 'cal' ? '<a href="' . $addm . 'cal&amp;st=' . $st . '" title="' . $text[141] . '">' . $text[140] . '</a>' : $text[140];
            $output_kalender .= '&nbsp;&nbsp;';
        }
        // Ergebnisse
        if ($ergebnis == 1) {
            $output_ergebnisse .= $action != 'results' ? '<a href="' . $addm . 'results&amp;st=' . $ste . '" title="' . $text[11] . '">' . $text[10] . '</a>' : $text[10];
            $output_ergebnisse .= '&nbsp;&nbsp;';
        }
        // Spielplan
        if ($plan == 1) {
            $output_spielplan .= $action != 'program' ? '<a href="' . $addm . 'program" title="' . $text[13] . '">' . $text[12] . '</a>' : $text[12];
            $output_spielplan .= '&nbsp;&nbsp;';
        }
    }
    $output_info .= $action != 'info' ? '<a href="' . $addm . 'info" title="' . $text[21] . '">' . $text[20] . '</a>' : $text[20];

    $druck = 0;

    if ($action != 'tipp') {
        // Öffentliche Ansichten brauchen einen gültigen Spieltag (1 bis Anzahl). 0 und negative Werte sind nur für Admin und Tippspiel vorgesehen.
        if (isset($st) && (int)$st < 1) {
            $st = 1;
        }
        if ($lmtype == 0) {
            // Normale Liga
            switch ($action) {
                case 'cal': if ($datc == 1) {
                    require(PATH_TO_LMO . '/lmo-cal.php');
                }break;
                case 'results': if ($ergebnis == 1) {
                    $druck = 1;
                    require(PATH_TO_LMO . '/lmo-showrestab.php');
                }break;
                case 'table': if ($tabelle == 1) {
                    $druck = 1;
                    require(PATH_TO_LMO . '/lmo-showrestab.php');
                }break;
                case 'cross': if ($kreuz == 1) {
                    require(PATH_TO_LMO . '/lmo-showcross.php');
                }break;
                case 'program': if ($plan == 1) {
                    require(PATH_TO_LMO . '/lmo-showprogram.php');
                }break;
                case 'graph': if ($kurve == 1) {
                    require(PATH_TO_LMO . '/lmo-showgraph.php');
                }break;
                case 'stats': if ($ligastats == 1) {
                    require(PATH_TO_LMO . '/lmo-showstats.php');
                }break;
                case '': /*Auswahlseite*/break;
            }
        } else {
            // Pokal Liga
            switch ($action) {
                case 'cal': if ($datc == 1) {
                    require(PATH_TO_LMO . '/lmo-kocal.php');
                }break;
                case 'results': if ($ergebnis == 1) {
                    require(PATH_TO_LMO . '/lmo-showkoresults.php');
                }break;
                case 'program': if ($plan == 1) {
                    require(PATH_TO_LMO . '/lmo-showkoprogram.php');
                }break;
            }
        }
        // Spieler-Addon
        if ($action == 'spieler') {
            if ($einspieler == 1 && $mittore == 1) {
                require(PATH_TO_ADDONDIR . '/spieler/lmo-statshow.php');
            }
        }
        // Spieler-Addon
    }
    if ($action == 'info') {
        require(PATH_TO_LMO . '/lmo-showinfo.php');
    }
    $p0 = 'p1';
    $$p0 = c(1) . c(0);
} elseif ($backlink == 1 && $action != 'tipp') {
    require(PATH_TO_LMO . '/lmo-showdir.php');
}

if ($action == 'tipp' && $eintippspiel == 1) {
    require(PATH_TO_ADDONDIR . '/tipp/lmo-tippstart.php');
}
$output_hauptteil .= ob_get_contents();
ob_end_clean();

if ($file != '' && isset($stand)) {
    // Letzte Auswertung
    $output_letzteauswertung .= $text[406] . ':&nbsp;' . $stand;

    // SaveHTML
    if ($einsavehtml == 1) {
        ob_start();?>

        <table width="100%" cellspacing="0" cellpadding="0" border="0">
          <tr>
<?php
        if ($lmtype == 0 && isset($druck) && $druck == 1) {
            include(PATH_TO_LMO . '/lmo-savehtml.php');
            include(PATH_TO_LMO . '/lmo-savehtml1.php');
        }?>
            <td align="center"><?php
        if ($lmtype == 0 && isset($druck) && $druck == 1 && file_exists(PATH_TO_LMO . '/' . $diroutput . basename($file) . '-st.html')) {
            echo '<a href="' . URL_TO_LMO . '/' . $diroutput . basename($file) . '-st.html" title="' . $text[477] . '">' . $text[478] . '</a>&nbsp;';
        }?>
            </td>
            <td align="center"><?php
        if ($lmtype == 0 && isset($druck) && $druck == 1 && file_exists(PATH_TO_LMO . '/' . $diroutput . basename($file) . '-sp.html')) {
            echo '<a href="' . URL_TO_LMO . '/' . $diroutput . basename($file) . '-sp.html" title="' . $text[479] . '">' . $text[480] . '</a>&nbsp;';
        }?>
            </td>
          </tr>
        </table><?php
        $output_savehtml .= ob_get_contents();
        ob_end_clean();
    }
    // PDF-Addon
    if (file_exists(PATH_TO_ADDONDIR . '/pdf/lmo-showmain2.inc.php')) {
        include(PATH_TO_ADDONDIR . '/pdf/lmo-showmain2.inc.php');
    }
    // PDF-Addon
}

// Ligenübersicht
if ($backlink == 1 && ($file != '' || $action == 'tipp')) {
    if (basename($file) == $file) {
        $output_ligenuebersicht .= '<a href="' . $_SERVER['PHP_SELF'] . '" title="' . $text[392] . '">' . $text[391] . '</a>&nbsp;&nbsp;&nbsp;';
    } else {
        $output_ligenuebersicht .= '<a href="' . $_SERVER['PHP_SELF'] . '?subdir=' . dirname($file) . '/" title="' . $text[392] . '">' . $text[391] . '</a>&nbsp;&nbsp;&nbsp;';
    }
}

// Berechnungszeit
if ($calctime == 1) {
    $output_berechnungszeit .= $text[471] . ': ' . number_format((getmicrotime() - $startzeit), 4, '.', ',') . ' ' . $text[799] . '.<br>';
}

// Spieler-Addon
if ($file != '' && $einspieler == 1 && $mittore == 1) {
    include(PATH_TO_ADDONDIR . '/spieler/lmo-statloadconfig.php');
    $output_spielerstatistik .= $action != 'spieler' ? '<a href="' . $addm . 'spieler" title="' . $text['spieler'][12] . '">' . htmlspecialchars($spieler_ligalink, ENT_QUOTES, 'UTF-8', false) . '</a>' : htmlspecialchars($spieler_ligalink, ENT_QUOTES, 'UTF-8', false);
    $output_spielerstatistik .= '&nbsp;&nbsp;';
}

// Ticker-Addon
$output_newsticker = '';
if ($file != '' && $nticker == 1) {
    ob_start();
    $tickerligen = $file;
    include(PATH_TO_ADDONDIR . '/ticker/ticker.php');
    $output_newsticker .= ob_get_contents();
    ob_end_clean();
}

// Tippspiel-Addon
$output_tippspiel = '';
if ($eintippspiel == 1) {
    if ($tipp_immeralle == 1 || str_contains($tipp_ligenzutippen, substr(basename($file), 0, -4))) {
        $output_tippspiel .= $action != 'tipp' ? '<a href="' . $addm . 'tipp" title="' . $text['tipp'][0] . '">' . $text['tipp'][0] . '</a>' : $text['tipp'][0];
    }
}
d($template->toString());
// Tippspiel-Addon

// Allow the menu to wrap between the entries (the separators are non-breaking spaces)
function lmo_menu_wrap($html)
{
    return str_replace('&nbsp;&nbsp;', '&nbsp;&nbsp;<wbr>', (string) $html);
}

// Template ausgeben
$template->setVariable('Ligenuebersicht', $output_ligenuebersicht);
$template->setVariable('Berechnungszeit', $output_berechnungszeit);
$template->setVariable('LetzteAuswertung', $output_letzteauswertung);
$template->setVariable('Savehtml', $output_savehtml);
$template->setVariable('Hauptteil', $output_hauptteil);
$template->setVariable('Tabelle', lmo_menu_wrap($output_tabelle));
$template->setVariable('Kreuztabelle', lmo_menu_wrap($output_kreuztabelle));
$template->setVariable('Fieberkurve', lmo_menu_wrap($output_fieberkurve));
$template->setVariable('Spielerstatistik', lmo_menu_wrap($output_spielerstatistik));
$template->setVariable('Ligastatistik', lmo_menu_wrap($output_ligastatistik));
$template->setVariable('Kalender', lmo_menu_wrap($output_kalender));
$template->setVariable('Ergebnisse', lmo_menu_wrap($output_ergebnisse));
$template->setVariable('Spielplan', lmo_menu_wrap($output_spielplan));
$template->setVariable('Info', $output_info);
$template->setVariable('HTML_LANG', $output_html_lang);
$template->setVariable('Infolink', $p1);
$template->setVariable('Sprachauswahl', $output_sprachauswahl);
$template->setVariable('Titel', $output_titel);
$template->setVariable('Stylesheet', $output_stylesheet);
$template->setVariable('Javascript', $output_javascript);
$template->setVariable('Newsticker', $output_newsticker);  // Ticker-Addon
$template->setVariable('Tippspiel', lmo_menu_wrap($output_tippspiel));    // Tippspiel-Addon
// Hell/Dunkel-Schalter (nur in Templates mit der Klasse lmo-darkmode und den Platzhaltern Themeklasse/Themeschalter)
$lmo_theme_switch = !isset($darkmode_switch) || (int)$darkmode_switch === 1;
$lmo_theme = (isset($darkmode_default) && in_array($darkmode_default, ['auto', 'light', 'dark'], true)) ? $darkmode_default : 'auto';
if ($lmo_theme_switch && isset($_COOKIE['lmo_theme']) && in_array($_COOKIE['lmo_theme'], ['auto', 'light', 'dark'], true)) {
    $lmo_theme = $_COOKIE['lmo_theme'];
}
$output_themeschalter = '';
if ($lmo_theme_switch) {
    $lmo_theme_titles = ['auto' => $text[5024], 'light' => $text[5025], 'dark' => $text[5026]];
    $output_themeschalter = '<span class="lmo-theme-switch"><button type="button" class="lmo-theme-btn" id="lmo-theme-btn"></button></span>'
        . '<script>(function(){var m=document.querySelector(".lmoMain.lmo-darkmode"),b=document.getElementById("lmo-theme-btn");if(!m||!b){return;}'
        . 'var order=["auto","light","dark"],icons={auto:"◐",light:"☀",dark:"☾"},titles=' . json_encode($lmo_theme_titles, JSON_UNESCAPED_UNICODE) . ','
        . 'label=' . json_encode($text[5027], JSON_UNESCAPED_UNICODE) . ',cur=' . json_encode($lmo_theme) . ';'
        . 'var c=document.cookie.match(/(?:^|; )lmo_theme=(auto|light|dark)/);if(c){cur=c[1];}'
        . 'function apply(){m.classList.remove("lmo-theme-auto","lmo-theme-light","lmo-theme-dark");m.classList.add("lmo-theme-"+cur);'
        . 'b.textContent=icons[cur];b.title=label+": "+titles[cur];b.setAttribute("aria-label",b.title);}'
        . 'b.addEventListener("click",function(){cur=order[(order.indexOf(cur)+1)%3];'
        . 'document.cookie="lmo_theme="+cur+"; path=/; max-age=31536000; SameSite=Lax";apply();});apply();})();</script>';
}
$template->setVariable('Themeklasse', 'lmo-theme-' . $lmo_theme);
$template->setVariable('Themeschalter', $output_themeschalter);
$template->show();

?>
