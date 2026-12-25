<?php
header('Content-Type: text/css');
require_once(__DIR__ . '/init.php');
?>

.lmoMain .message{
  margin: 0;
  color: #080;
}

.lmoMain .error{
  margin: 0;
  color: #a00;
}

.lmoMain .nobr {
  white-space:nowrap;
}

.lmoMain form {
  padding: 0;
  margin: 0;
}

.lmoMain acronym {
  cursor:help;
  border-bottom:1px dotted;
}


<?php if (!empty($lmo_page_background1)) { ?>
/** Seitenhintergrund: nur eigene Seiten des LMO (body mit der Klasse lmo-page), nie eine fremde Seite, die den LMO einbindet */
body.lmo-page {
  background: <?php echo $lmo_page_background1; ?>;
}
<?php } ?>

/** Außenbereich*/
.lmoMain {
  background: <?php echo $lmo_main_background1; ?> repeat;
  <?php echo empty($lmo_main_color1) ? '' : "color: $lmo_main_color1;"; ?>
  border: 0<?php echo $lmo_main_border1; ?>;
  margin:0.3em auto;
  padding:0.2em;
  <?php echo empty($lmo_main_fontsize1) ? '' : "font-size: $lmo_main_fontsize1;"; ?>
  <?php echo empty($lmo_main_fontfamily1) ? '' : "font-family: $lmo_main_fontfamily1;"; ?>
}

.lmoMain a{
  background: <?php echo $lmo_main_background1; ?> repeat;
  <?php echo empty($lmo_main_color1) ? '' : "color: $lmo_main_color1;"; ?>
  text-decoration: <?php echo empty($lmo_main_underline1) ? 'none' : $lmo_main_underline1; ?>;
}

.lmoMain a:hover {
  background: <?php echo $lmo_main_color1; ?> repeat;
  <?php echo empty($lmo_main_background1) ? '' : "color: $lmo_main_background1;"; ?>
}

.lmoMain p {
  margin:0;
}

/** Außenbereich Überschrift*/
.lmoMain h1 {
  padding: 0.2em;
  margin:0.2em;
  background: <?php echo $lmo_main_background2; ?> repeat;
  <?php echo empty($lmo_main_color2) ? '' : "color: $lmo_main_color2;"; ?>
  font-weight: bold;
  <?php echo empty($lmo_main_fontsize2) ? '' : "font-size: $lmo_main_fontsize2;"; ?>
  <?php echo empty($lmo_main_fontfamily2) ? '' : "font-family: $lmo_main_fontfamily2;"; ?>
}

/** Außenbereich Menü */
.lmoMain .lmoMenu {
  padding: 0.2em;
  font-weight: bold;
  white-space:nowrap;
  background: <?php echo $lmo_main_background4; ?> repeat;
  <?php echo empty($lmo_main_color4) ? '' : "color: $lmo_main_color4;"; ?>
  border:0<?php echo $lmo_main_border4; ?>;
}

.lmoMain .lmoMenu a {
  line-height:140%;
  padding:0.1em;
  font-weight: normal;
  background: <?php echo $lmo_main_background5; ?> repeat;
  <?php echo empty($lmo_main_color5) ? '' : "color: $lmo_main_color5;"; ?>
  border:0<?php echo $lmo_main_border5; ?>;
}

.lmoMain .lmoMenu a:hover {
  background: <?php echo $lmo_main_color5; ?> repeat;
  <?php echo empty($lmo_main_background5) ? '' : "color: $lmo_main_background5;"; ?>
}

/** Außenbereich Untermenü */
.lmoMain .lmoSubmenu {
  padding: 0.2em;
  font-weight: bold;
  white-space:nowrap;
  background: <?php echo $lmo_main_background6; ?> repeat;
  <?php echo empty($lmo_main_color6) ? '' : "color: $lmo_main_color6;"; ?>
  border:0<?php echo $lmo_main_border6; ?>;
}

.lmoMain .lmoSubmenu a {
  line-height:140%;
  padding:0.1em;
  font-weight: normal;
  background: <?php echo $lmo_main_background7; ?> repeat;
  <?php echo empty($lmo_main_color7) ? '' : "color: $lmo_main_color7;"; ?>
  border:0<?php echo $lmo_main_border7; ?>;
}

.lmoMain .lmoSubmenu a:hover {
  background: <?php echo $lmo_main_color7; ?> repeat;
  <?php echo empty($lmo_main_background7) ? '' : "color: $lmo_main_background7;"; ?>
}


.lmoMain .lmoFooter table {
  font-size:100%;
}

.lmoMain .lmoFooter a, .lmoMain .lmoFooter table a {
  text-decoration: underline;
  background: <?php echo $lmo_main_background1; ?> repeat;
  <?php echo empty($lmo_main_color1) ? '' : "color: $lmo_main_color1;"; ?>
}

.lmoMain .lmoFooter a:hover, .lmoMain .lmoFooter table a:hover {
  background: <?php echo $lmo_main_color1; ?> repeat;
  <?php echo empty($lmo_main_background1) ? '' : "color: $lmo_main_background1;"; ?>
}

/** Ende Außenbereich */

/** Mittelbereich */
.lmoMiddle {
  background: <?php echo $lmo_middle_background1; ?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;"; ?>
  font-weight: bold;
  <?php echo empty($lmo_middle_fontsize1) ? '' : "font-size: $lmo_middle_fontsize1;"; ?>
  border: 0<?php echo $lmo_middle_border1; ?>;
  margin:0.5em auto 1.5em auto;
  padding: 0.2em;
}
.lmoMiddle table{
font-size:100%;
}

/** Überschrift im Mittelbereich */
.lmoMiddle h1{
  background: <?php echo $lmo_middle_background2; ?> repeat;
  <?php echo empty($lmo_middle_color2) ? '' : "color: $lmo_middle_color2;"; ?>
  font-weight: bold;
  <?php echo empty($lmo_middle_fontsize2) ? '' : "font-size: $lmo_middle_fontsize2;"; ?>
  margin:0.1em;
  padding:0.1em;
}

/** Links im Mittelbereich */
.lmoMiddle a {
  line-height:150%;
  text-decoration: <?php echo empty($lmo_middle_underline1) ? 'none' : $lmo_middle_underline1; ?>;
  background: <?php echo $lmo_middle_background1; ?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;"; ?>
  font-weight: normal;
}

.lmoMiddle a:hover {
  background: <?php echo $lmo_middle_color1; ?> repeat;
  <?php echo empty($lmo_middle_background1) ? '' : "color: $lmo_middle_background1;"; ?>
}

.lmoMiddle .lmoMenu {
  padding: 0.2em;
  font-weight: bold;
  white-space:nowrap;
  background: <?php echo $lmo_middle_background4; ?> repeat;
  <?php echo empty($lmo_middle_color4) ? '' : "color: $lmo_middle_color4;"; ?>
  border: 0<?php echo $lmo_middle_border4; ?>;
}

.lmoMiddle .lmoMenu a {
  line-height:140%;
  padding:0.1em;
  font-weight: normal;
  background: <?php echo $lmo_middle_background5; ?> repeat;
  <?php echo empty($lmo_middle_color5) ? '' : "color: $lmo_middle_color5;"; ?>
  border: 0<?php echo $lmo_middle_border5; ?>;
}

.lmoMiddle .lmoMenu a:hover {
  background: <?php echo $lmo_middle_color5; ?> repeat;
  <?php echo empty($lmo_middle_background5) ? '' : "color: $lmo_middle_background5;"; ?>
}

.lmoMiddle .lmoSubmenu {
  background: <?php echo $lmo_middle_background6; ?> repeat;
  <?php echo empty($lmo_middle_color6) ? '' : "color: $lmo_middle_color6;"; ?>
  border: 0<?php echo $lmo_middle_border6; ?>;
}

.lmoMiddle .lmoSubmenu a {
  padding:0;
  background: <?php echo $lmo_middle_background7; ?> repeat;
  <?php echo empty($lmo_middle_color7) ? '' : "color: $lmo_middle_color7;"; ?>
  border: 0<?php echo $lmo_middle_border7; ?>;
}

.lmoMiddle .lmoSubmenu a:hover {
  background: <?php echo $lmo_middle_color7; ?> repeat;
  <?php echo empty($lmo_middle_background7) ? '' : "color: $lmo_middle_background7;"; ?>
}

/** Innerer Bereich */
.lmoInner {
  margin-left:auto;margin-right:auto;
  padding: 0.2em;
  background: <?php echo $lmo_inner_background1; ?> repeat;
  <?php echo empty($lmo_inner_color1) ? '' : "color: $lmo_inner_color1;"; ?>
  <?php echo empty($lmo_inner_fontsize1) ? '' : "font-size: $lmo_inner_fontsize1;"; ?>
  border: 0<?php echo $lmo_inner_border1; ?>;
}

.lmoInner a {
  line-height:100%;
  text-decoration: <?php echo empty($lmo_inner_underline1) ? 'none' : $lmo_inner_underline1; ?>;
  background: <?php echo $lmo_inner_background3; ?> repeat;
  <?php echo empty($lmo_inner_color3) ? '' : "color: $lmo_inner_color3;"; ?>
  font-weight: normal;
}
.lmoInner a:hover {
  <?php echo empty($lmo_inner_color3) ? '' : "background: $lmo_inner_color3;"; ?>
  <?php echo empty($lmo_inner_background3) ? '' : "color: $lmo_inner_background3;"; ?>
}

.lmoInner td {
  padding: 0.2em;
}
.lmoInner td td{
  padding: 0;
}

.lmoInner th {
  padding: 0.2em;
  background: <?php echo $lmo_inner_background2; ?> repeat;
  <?php echo empty($lmo_inner_color2) ? '' : "color: $lmo_inner_color2;"; ?>
}

.lmoInner th a {
  background: <?php echo $lmo_inner_background2; ?> repeat;
  <?php echo empty($lmo_inner_color2) ? '' : "color: $lmo_inner_color2;"; ?>
}

.lmoInner th a:hover {
  background: <?php echo $lmo_inner_color2; ?> repeat;
  <?php echo empty($lmo_inner_background2) ? '' : "color: $lmo_inner_background2;"; ?>
}

.lmoInner caption {
  margin: 0 auto;
  padding: 0.4em;
  font-weight: bold;
}

.lmoInner caption a{
  font-weight: normal;
}

.lmoInner .lmoFooter, .lmoInner .lmoFooter table {

  background: <?php echo $lmo_inner_background2; ?> repeat;
  <?php echo empty($lmo_inner_color2) ? '' : "color: $lmo_inner_color2;"; ?>
}

.lmoInner .lmoFooter a, .lmoInner .lmoFooter table a {
  line-height:150%;
  text-decoration: underline;
  background: <?php echo $lmo_inner_background2; ?> repeat;
  <?php echo empty($lmo_inner_color2) ? '' : "color: $lmo_inner_color2;"; ?>
}

.lmoInner .lmoFooter a:hover, .lmoInner .lmoFooter table a:hover {
  background: <?php echo $lmo_inner_color2; ?> repeat;
  <?php echo empty($lmo_inner_background2) ? '' : "color: $lmo_inner_background2;"; ?>
}

.lmoKreuz table {
  <?php echo empty($lmo_kreuz_fontsize1) ? '' : "font-size: $lmo_kreuz_fontsize1;"; ?>
}

.lmoKreuz table,
.lmoKalender table{
  border-collapse:collapse;
  border-spacing:0;
}

.lmoKreuz td,
.lmoKreuz th,
.lmoKalender td,
.lmoKalender th {
  white-space:nowrap;
  border:1px solid <?php echo $lmo_kreuzkal_background2; ?>;
}
.lmoKreuz td ,
.lmoKalender td {
  padding:0;
}

.lmoKreuz small {
  border:1px solid;
}

.lmoBackMarkierung {
  background: <?php echo $lmo_kreuzkal_background1; ?> repeat;
}

.lmoKreuz .lmoBackMarkierung a {
  display:block;
  height:100%;
  line-height:190%;
  padding:0;
  background: <?php echo $lmo_kreuzkal_background1; ?> repeat;
  font-weight: bold;
}

.lmoFrontMarkierung {
  <?php echo empty($lmo_kreuzkal_color1) ? '' : "color: $lmo_kreuzkal_color1;"; ?>
  font-weight: bold;
}

.lmoLeer {
  background: <?php echo $lmo_kreuzkal_background2; ?> repeat;
  border:0;
}

/** Fusszeilen */
.lmoMain .lmoFooter {
  padding: 0;
  <?php echo empty($lmo_footer_fontsize1) ? '' : "font-size: $lmo_footer_fontsize1;"; ?>
}

.lmoTabelleMeister, .lmoTabelleMeister a:link {
  background: <?php echo $lmo_tabelle_background1; ?> repeat;
  <?php echo empty($lmo_tabelle_color1) ? '' : "color: $lmo_tabelle_color1;"; ?>
}

.lmoTabelleMeister a:hover {
  background: <?php echo $lmo_tabelle_color1; ?> repeat;
  <?php echo empty($lmo_tabelle_background1) ? '' : "color: $lmo_tabelle_background1;"; ?>
}

.lmoTabelleCleague, .lmoTabelleCleague a:link {
  background: <?php echo $lmo_tabelle_background2; ?> repeat;
  <?php echo empty($lmo_tabelle_color2) ? '' : "color: $lmo_tabelle_color2;"; ?>
}

.lmoTabelleCleague a:hover {
  background: <?php echo $lmo_tabelle_color2; ?> repeat;
  <?php echo empty($lmo_tabelle_background2) ? '' : "color: $lmo_tabelle_background2;"; ?>
}

.lmoTabelleCleaguequali, .lmoTabelleCleaguequali a:link {
  background: <?php echo $lmo_tabelle_background3; ?> repeat;
  <?php echo empty($lmo_tabelle_color3) ? '' : "color: $lmo_tabelle_color3;"; ?>
}

.lmoTabelleCleaguequali a:hover {
  background: <?php echo $lmo_tabelle_color3; ?> repeat;
  <?php echo empty($lmo_tabelle_background3) ? '' : "color: $lmo_tabelle_background3;"; ?>
}

.lmoTabelleUefa, .lmoTabelleUefa a:link {
  background: <?php echo $lmo_tabelle_background4; ?> repeat;
  <?php echo empty($lmo_tabelle_color4) ? '' : "color: $lmo_tabelle_color4;"; ?>
}

.lmoTabelleUefa a:hover {
  background: <?php echo $lmo_tabelle_color4; ?> repeat;
  <?php echo empty($lmo_tabelle_background4) ? '' : "color: $lmo_tabelle_background4;"; ?>
}

.lmoTabelleConference, .lmoTabelleConference a:link {
  background: <?php echo $lmo_tabelle_background9 ?? '#8df'; ?> repeat;
  <?php $lmo_c9 = $lmo_tabelle_color9 ?? '#000'; echo empty($lmo_c9) ? '' : "color: $lmo_c9;"; ?>
}

.lmoTabelleConference a:hover {
  background: <?php echo $lmo_tabelle_color9 ?? '#000'; ?> repeat;
  <?php $lmo_b9 = $lmo_tabelle_background9 ?? '#8df'; echo empty($lmo_b9) ? '' : "color: $lmo_b9;"; ?>
}

.lmoTabelleRelegation, .lmoTabelleRelegation a:link {
  background: <?php echo $lmo_tabelle_background5; ?> repeat;
  <?php echo empty($lmo_tabelle_color5) ? '' : "color: $lmo_tabelle_color5;"; ?>
}

.lmoTabelleRelegation a:hover {
  background: <?php echo $lmo_tabelle_color5; ?> repeat;
  <?php echo empty($lmo_tabelle_background5) ? '' : "color: $lmo_tabelle_background5;"; ?>
}

.lmoTabelleAbsteiger, .lmoTabelleAbsteiger a:link {
  background: <?php echo $lmo_tabelle_background6; ?> repeat;
  <?php echo empty($lmo_tabelle_color6) ? '' : "color: $lmo_tabelle_color6;"; ?>
}

.lmoTabelleAbsteiger a:hover {
  background: <?php echo $lmo_tabelle_color6; ?> repeat;
  <?php echo empty($lmo_tabelle_background6) ? '' : "color: $lmo_tabelle_background6;"; ?>
}

/** Serien in der Ligastatistik (Gewonnen, Ungeschlagen, Unentschieden, Sieglos, Verloren) */
<?php
$lmo_serie_alt = [1 => 1, 2 => 4, 4 => 5, 5 => 6];
foreach (['Gewonnen' => 1, 'Ungeschlagen' => 2, 'Unentschieden' => 3, 'Sieglos' => 4, 'Verloren' => 5] as $lmo_serie_name => $lmo_serie_nr) {
    $lmo_serie_bg = ${'lmo_serie_background' . $lmo_serie_nr} ?? (isset($lmo_serie_alt[$lmo_serie_nr]) ? ${'lmo_tabelle_background' . $lmo_serie_alt[$lmo_serie_nr]} : '');
    $lmo_serie_fg = ${'lmo_serie_color' . $lmo_serie_nr} ?? (isset($lmo_serie_alt[$lmo_serie_nr]) ? ${'lmo_tabelle_color' . $lmo_serie_alt[$lmo_serie_nr]} : '');
    if (empty($lmo_serie_bg) && empty($lmo_serie_fg)) {
        continue;
    }
    echo '.lmoSerie' . $lmo_serie_name . " {\n";
    echo empty($lmo_serie_bg) ? '' : '  background: ' . $lmo_serie_bg . " repeat;\n";
    echo empty($lmo_serie_fg) ? '' : '  color: ' . $lmo_serie_fg . ";\n";
    echo "}\n\n";
}
?>
.lmoTabelleHeimbilanz {
  background: <?php echo $lmo_tabelle_background7; ?> repeat;
  <?php echo empty($lmo_tabelle_color7) ? '' : "color: $lmo_tabelle_color7;"; ?>
}

.lmoTabelleGastbilanz {
  background: <?php echo $lmo_tabelle_background8; ?> repeat;
  <?php echo empty($lmo_tabelle_color8) ? '' : "color: $lmo_tabelle_color8;"; ?>
}

.lmoTurnierSieger, .lmoTurnierSieger a:link {
  background: <?php echo $lmo_turnier_background1; ?> repeat;
  <?php echo empty($lmo_turnier_color1) ? '' : "color: $lmo_turnier_color1;"; ?>
}

.lmoTurnierSieger a:hover{
  background: <?php echo $lmo_turnier_color1; ?> repeat;
  <?php echo empty($lmo_turnier_background1) ? '' : "color: $lmo_turnier_background1;"; ?>
}

.lmoTurnierVerlierer, .lmoTurnierVerlierer a:link {
  background: <?php echo $lmo_turnier_background2; ?> repeat;
  <?php echo empty($lmo_turnier_color2) ? '' : "color: $lmo_turnier_color2;"; ?>
}

.lmoTurnierVerlierer a:hover{
  background: <?php echo $lmo_turnier_color2; ?> repeat;
  <?php echo empty($lmo_turnier_background2) ? '' : "color: $lmo_turnier_background2;"; ?>
}
.lmoMain img[alt]{
  vertical-align:bottom;
}

.lmotext {
  text-align: justify;
}
.lmoMain li {
  padding-bottom: 0.5em;
}

.lmo-formular-input {
  background: <?php echo $lmo_formular_background1; ?> repeat;
  <?php echo empty($lmo_formular_color1) ? '' : "color: $lmo_formular_color1;"; ?>
  border: <?php echo $lmo_formular_border1; ?>;
}

.lmo-formular-button {
  background: <?php echo $lmo_formular_background2; ?> repeat;
  <?php echo empty($lmo_formular_color2) ? '' : "color: $lmo_formular_color2;"; ?>
  border:       <?php echo $lmo_formular_border2; ?>;
  font-weight:  bold;
  width:        auto;
  overflow:     visible;
  padding:      0 0.3em;

}

span.colorpicker {
  border:               1px solid #000;
  font-size:            15px;
  text-decoration:      none;
  width:                11px;
  height:               11px;
  background-position:  center center;
  background-repeat:    no-repeat;
  background-color:     transparent;
  margin:               0 2px;
  display:inline;
  cursor:crosshair;
}

span.colorpicker.nocolor {
  display:              inline;
  background-image:     linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%), linear-gradient(45deg, #ccc 25%, #fff 25%, #fff 75%, #ccc 75%);
  background-size:      8px 8px;
  background-position:  0 0, 4px 4px;
  background-repeat:    repeat;
}
span.colorpicker.invalid {
  display:              inline;
  background-image:     url("<?php echo URL_TO_IMGDIR; ?>/attention.svg");
  background-position:  center;
  background-repeat:    no-repeat;
  border:               0;
}

span.colorpicker table {
  background:#fff;
  color:#000;
}

/* Symbole im Adminbereich (Pfeile, Kalender): eine SVG-Datei als Maske, die Farbe kommt per CSS (Hover: rot) */
a.lmo-icon {
  display:              inline-block;
  vertical-align:       middle;
  width:                9px;
  height:               9px;
  background-color:     #0000cc;
  -webkit-mask-repeat:  no-repeat;
  mask-repeat:          no-repeat;
  -webkit-mask-position: center;
  mask-position:        center;
  -webkit-mask-size:    contain;
  mask-size:            contain;
}

a.lmo-icon:hover,
a.lmo-icon:focus {
  background-color:     #cc0000;
}

a.lmo-icon-up {
  -webkit-mask-image:   url("<?php echo URL_TO_IMGDIR; ?>/lmo-arrow-up.svg");
  mask-image:           url("<?php echo URL_TO_IMGDIR; ?>/lmo-arrow-up.svg");
}

a.lmo-icon-down {
  -webkit-mask-image:   url("<?php echo URL_TO_IMGDIR; ?>/lmo-arrow-down.svg");
  mask-image:           url("<?php echo URL_TO_IMGDIR; ?>/lmo-arrow-down.svg");
}

a.lmo-icon-cal {
  width:                14px;
  height:               14px;
  -webkit-mask-image:   url("<?php echo URL_TO_IMGDIR; ?>/lmo-calendar.svg");
  mask-image:           url("<?php echo URL_TO_IMGDIR; ?>/lmo-calendar.svg");
}

.sortarrow {
  background-image:     url("<?php echo URL_TO_IMGDIR; ?>/blank.png");
  width:                11px;
  height:               11px;
  background-position:  center center;
  background-repeat:    no-repeat;
  margin:               0 2px;
  display:inline;
}

.sortarrow.descending {
  display:inline;
  background-image:    url("<?php echo URL_TO_IMGDIR; ?>/downsimple.svg");
  background-size:     8px auto;
}

.sortarrow.ascending {
  display:inline;
  background-image:    url("<?php echo URL_TO_IMGDIR; ?>/upsimple.svg");
  background-size:     8px auto;
}
a span.popup, a:link span.popup{
  display: none;
}
a:hover span.popup{
  display: inline;
  font-size:80%;
  position: absolute;
  background: <?php echo $lmo_middle_background1; ?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;"; ?>
  <?php echo empty($lmo_middle_border1) ? '' : "border: $lmo_middle_border1;"; ?>
  width:            15em;
  margin:           1.5em 0 0 -4em;
  padding:          0.2em;
  z-index:          999;
  white-space:      normal;
  text-decoration:  none !important;
  text-align:       left;
}

a:hover>span.popup {
  width:auto;
  max-width:           15em;
}

th.bottom {
  vertical-align: bottom;
}

.baseline {
  vertical-align: baseline;
}

.top {
  vertical-align: top;
}

.middle {
  vertical-align: middle;
}

#myChart{
    width: 700px;
    height: 700px;
}

/* Das schwebende Infofenster mit abgerundetem Rahmen */
.lmo-smart-tooltip {
    position: fixed;
    visibility: hidden;
    opacity: 0;
    width: 250px;              /* Breite des Tooltipfensters */
    background-color: #ffffff; /* Reinweißer Hintergrund */
    color: #333333;            /* Dunkelgrauer Text */
    padding: 15px;             /* Mehr Innenabstand für Luftigkeit */

    /* Abgerundeter Rahmen */
    border: 1px solid #dddddd; /* Dezenter grauer Rand */
    border-radius: 12px;       /* Deutlich abgerundete Ecken */

    /* Schatten für den "Floating"-Effekt */
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);

    z-index: 10000;
    transition: opacity 0.25s ease;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 12px;
    line-height: 1.5;
    pointer-events: none;      /* Maus "fällt durch" das Fenster */
    overflow-wrap: break-word;
}

/* Die erste Zeile im Tooltip (Teams & Ergebnis) */
.lmo-smart-tooltip strong {
    display: block;                   /* Macht aus dem Inline-Tag einen Block über die volle Breite */
    text-align: center;               /* Zentriert den Inhalt */
    margin-bottom: 10px;              /* Abstand zum nachfolgenden Text */
    padding-bottom: 8px;              /* Abstand zur Trennlinie */
    border-bottom: 1px solid #eeeeee; /* Trennlinie unter der Überschrift */
    font-size: 10px;                  /* Optional: Überschrift etwas größer */
    line-height: 1.3;
}

/* Zentriert auch die Team-Icons innerhalb des starken Tags */
.lmo-smart-tooltip strong img {
    vertical-align: middle;  /* Richtet Icons mittig zum Text aus */
    margin: 0 5px;           /* Kleiner Abstand links/rechts vom Icon */
}

/* Der restliche Text im Fenster bleibt linksbündig */
.lmo-smart-tooltip {
    text-align: left;
    white-space: normal;     /* Verhindert, dass alles in einer Zeile klebt */
}
<?php @include(PATH_TO_TEMPLATEDIR . '/style.css'); ?>