<?php
header('Content-Type: text/css');
require_once(__DIR__ . '/init.php');
?>

.message{
  color: #080;
}

.error{
  color: #a00;
}

/** Außenbereich*/
.lmoMain {
  background: <?php echo $lmo_main_background1?> repeat;
  <?php echo empty($lmo_main_color1) ? '' : "color: $lmo_main_color1;";?>
  <?php echo empty($lmo_main_fontsize1) ? '' : "font-size: $lmo_main_fontsize1;";?>
  <?php echo empty($lmo_main_fontfamily1) ? '' : "font-family: $lmo_main_fontfamily1;";?>
}
.lmoMain p {
  margin:0;
}

/** Außenbereich Überschrift*/
.lmoMain h1 {
  background: <?php echo $lmo_main_background2?> repeat;
  <?php echo empty($lmo_main_color2) ? '' : "color: $lmo_main_color2;";?>
  <?php echo empty($lmo_main_fontsize2) ? '' : "font-size: $lmo_main_fontsize2;";?>
  <?php echo empty($lmo_main_fontfamily2) ? '' : "font-family: $lmo_main_fontfamily2;";?>
}

/** Außenbereich Menü */
.lmoMain .lmoMenu {
  font-weight: bold;
  background: <?php echo $lmo_main_background4?> repeat;
  <?php echo empty($lmo_main_color4) ? '' : "color: $lmo_main_color4;";?>
}

.lmoMain .lmoMenu a {
  background: <?php echo $lmo_main_background5?> repeat;
  <?php echo empty($lmo_main_color5) ? '' : "color: $lmo_main_color5;";?>
}

/** Außenbereich Untermenü */
.lmoMain .lmoSubmenu {
  font-weight: bold;
  background: <?php echo $lmo_main_background6?> repeat;
  <?php echo empty($lmo_main_color6) ? '' : "color: $lmo_main_color6;";?>
}

.lmoMain .lmoSubmenu a {
  line-height:140%;
  font-weight: normal;
  text-decoration: none;
  background: <?php echo $lmo_main_background7?> repeat;
  <?php echo empty($lmo_main_color7) ? '' : "color: $lmo_main_color7;";?>
}

/** Außenbereich Fusszeilen */
.lmoMain .lmoFooter {
  <?php echo empty($lmo_main_fontsize3) ? '' : "font-size: $lmo_main_fontsize3;";?>
  font-weight: normal;
}

.lmoMain .lmoFooter a {
  text-decoration: underline;
  background: <?php echo $lmo_main_background1?> repeat;
  <?php echo empty($lmo_main_color1) ? '' : "color: $lmo_main_color1;";?>
}

/** Ende Außenbereich */

/** Mittelbereich */
.lmoMiddle {
  background: <?php echo $lmo_middle_background1?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;";?>
  <?php echo empty($lmo_middle_fontsize1) ? '' : "font-size: $lmo_middle_fontsize1;";?>
  font-weight: bold;
}

/** Überschrift im Mittelbereich */
.lmoMiddle h1{
  background: <?php echo $lmo_middle_background2?> repeat;
  <?php echo empty($lmo_middle_color2) ? '' : "color: $lmo_middle_color2;";?>
  font-size:<?php echo $lmo_middle_fontsize2?>;
}

/** Links im Mittelbereich */
.lmoMiddle a {
  line-height:150%;
  text-decoration: none;
  background: <?php echo $lmo_middle_background1?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;";?>
  font-weight: normal;
}

.lmoMiddle .lmoMenu {
  font-weight: bold;
  background: <?php echo $lmo_middle_background4?> repeat;
  <?php echo empty($lmo_middle_color4) ? '' : "color: $lmo_middle_color4;";?>
}

.lmoMiddle .lmoMenu a {
  line-height:140%;
  font-weight: normal;
  text-decoration: none;
  background: <?php echo $lmo_middle_background5?> repeat;
  <?php echo empty($lmo_middle_color5) ? '' : "color: $lmo_middle_color5;";?>
}

.lmoMiddle .lmoSubmenu {
  background: <?php echo $lmo_middle_background6?> repeat;
  <?php echo empty($lmo_middle_color6) ? '' : "color: $lmo_middle_color6;";?>
}

.lmoMiddle .lmoSubmenu a {
  background: <?php echo $lmo_middle_background7?> repeat;
  <?php echo empty($lmo_middle_color7) ? '' : "color: $lmo_middle_color7;";?>
}

/** Innerer Bereich */
.lmoInner {
  background: <?php echo $lmo_inner_background1?> repeat;
  <?php echo empty($lmo_inner_color1) ? '' : "color: $lmo_inner_color1;";?>
  <?php echo empty($lmo_inner_fontsize1) ? '' : "font-size: $lmo_inner_fontsize1;";?>
  font-weight: normal;
}

.lmoInner a {
  line-height:100%;
  text-decoration: none;
  background: <?php echo $lmo_inner_background1?> repeat;
  <?php echo empty($lmo_inner_color1) ? '' : "color: $lmo_inner_color1;";?>
  font-weight: normal;
}

.lmoInner caption {
  background: <?php echo $lmo_middle_background1?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;";?>
  font-weight: bold;
}

.lmoInner caption a{
  background: <?php echo $lmo_middle_background1?> repeat;
  <?php echo empty($lmo_middle_color1) ? '' : "color: $lmo_middle_color1;";?>
  font-weight: normal;
}

.lmoInner .lmoFooter {
  background: <?php echo $lmo_inner_background2?> repeat;
  <?php echo empty($lmo_inner_color2) ? '' : "color: $lmo_inner_color2;";?>
}

.lmoInner .lmoFooter a {
  line-height:150%;
  text-decoration: underline;
  background: <?php echo $lmo_inner_background2?> repeat;
  <?php echo empty($lmo_inner_color2) ? '' : "color: $lmo_inner_color2;";?>
}

.lmoKreuz table {
  <?php echo empty($lmo_kreuz_fontsize1) ? '' : "font-size: $lmo_kreuz_fontsize1;";?>
}

.lmoBackMarkierung {
  background: <?php echo $lmo_kreuzkal_background1?> repeat;
}

.lmoBackMarkierung a {
  line-height:190%;
  background: <?php echo $lmo_kreuzkal_background1?> repeat;
  font-weight: bold;
}

.lmoFrontMarkierung {
  <?php echo empty($lmo_kreuzkal_color1) ? '' : "color: $lmo_kreuzkal_color1;";?>
  font-weight: bold;
}

.lmoLeer {
  background: <?php echo $lmo_kreuzkal_background2?> repeat;
}

.lmoTabelleMeister {
  background: <?php echo $lmo_tabelle_background1?> repeat;
  <?php echo empty($lmo_tabelle_color1) ? '' : "color: $lmo_tabelle_color1;";?>
}

.lmoTabelleMeister a {
  background: <?php echo $lmo_tabelle_background1?> repeat;
  <?php echo empty($lmo_tabelle_color1) ? '' : "color: $lmo_tabelle_color1;";?>
  text-decoration: none;
}

.lmoTabelleCleague {
  background: <?php echo $lmo_tabelle_background2?> repeat;
  <?php echo empty($lmo_tabelle_color2) ? '' : "color: $lmo_tabelle_color2;";?>
}

.lmoTabelleCleague a {
  background: <?php echo $lmo_tabelle_background2?> repeat;
  <?php echo empty($lmo_tabelle_color2) ? '' : "color: $lmo_tabelle_color2;";?>
  text-decoration: none;
}

.lmoTabelleCleaguequali {
  background: <?php echo $lmo_tabelle_background3?> repeat;
  <?php echo empty($lmo_tabelle_color3) ? '' : "color: $lmo_tabelle_color3;";?>
}

.lmoTabelleCleaguequali a {
  background: <?php echo $lmo_tabelle_background3?> repeat;
  <?php echo empty($lmo_tabelle_color3) ? '' : "color: $lmo_tabelle_color3;";?>
  text-decoration: none;
}

.lmoTabelleUefa {
  background: <?php echo $lmo_tabelle_background4?> repeat;
  <?php echo empty($lmo_tabelle_color4) ? '' : "color: $lmo_tabelle_color4;";?>
}

.lmoTabelleUefa a {
  background: <?php echo $lmo_tabelle_background4?> repeat;
  <?php echo empty($lmo_tabelle_color4) ? '' : "color: $lmo_tabelle_color4;";?>
  text-decoration: none;
}

.lmoTabelleRelegation {
  background: <?php echo $lmo_tabelle_background5?> repeat;
  <?php echo empty($lmo_tabelle_color5) ? '' : "color: $lmo_tabelle_color5;";?>
}

.lmoTabelleConference {
  background: <?php echo $lmo_tabelle_background9 ?? '#8df'?> repeat;
  <?php $lmo_c9 = $lmo_tabelle_color9 ?? '#000'; echo empty($lmo_c9) ? '' : "color: $lmo_c9;";?>
}

.lmoTabelleConference a {
  background: <?php echo $lmo_tabelle_background9 ?? '#8df'?> repeat;
  <?php echo empty($lmo_c9) ? '' : "color: $lmo_c9;";?>
  text-decoration: none;
}

.lmoTabelleRelegation a {
  background: <?php echo $lmo_tabelle_background5?> repeat;
  <?php echo empty($lmo_tabelle_color5) ? '' : "color: $lmo_tabelle_color5;";?>
  text-decoration: none;
}

.lmoTabelleAbsteiger {
  background: <?php echo $lmo_tabelle_background6?> repeat;
  <?php echo empty($lmo_tabelle_color6) ? '' : "color: $lmo_tabelle_color6;";?>
}

.lmoTabelleAbsteiger a {
  background: <?php echo $lmo_tabelle_background6?> repeat;
  <?php echo empty($lmo_tabelle_color6) ? '' : "color: $lmo_tabelle_color6;";?>
  text-decoration: none;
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
  background: <?php echo $lmo_tabelle_background7?> repeat;
  <?php echo empty($lmo_tabelle_color7) ? '' : "color: $lmo_tabelle_color7;";?>
}

.lmoTabelleGastbilanz {
  background: <?php echo $lmo_tabelle_background8?> repeat;
  <?php echo empty($lmo_tabelle_color8) ? '' : "color: $lmo_tabelle_color8;";?>
}

.lmoTurnierSieger {
  background: <?php echo $lmo_turnier_background1?> repeat;
  <?php echo empty($lmo_turnier_color1) ? '' : "color: $lmo_turnier_color1;";?>
}

.lmoTurnierSieger a {
  background: <?php echo $lmo_turnier_background1?> repeat;
  <?php echo empty($lmo_turnier_color1) ? '' : "color: $lmo_turnier_color1;";?>
  text-decoration: none;
}

.lmoTurnierSieger a:hover{
  background: <?php echo $lmo_turnier_color1?> repeat;
  <?php echo empty($lmo_turnier_background1) ? '' : "color: $lmo_turnier_background1;";?>
}

.lmoTurnierVerlierer {
  background: <?php echo $lmo_turnier_background2?> repeat;
  <?php echo empty($lmo_turnier_color2) ? '' : "color: $lmo_turnier_color2;";?>
}

.lmoTurnierVerlierer a {
  background: <?php echo $lmo_turnier_background2?> repeat;
  <?php echo empty($lmo_turnier_color2) ? '' : "color: $lmo_turnier_color2;";?>
  text-decoration: none;
}

.lmoTurnierVerlierer a:hover{
  background: <?php echo $lmo_turnier_color2?> repeat;
  <?php echo empty($lmo_turnier_background2) ? '' : "color: $lmo_turnier_background2;";?>
}

.lmotext {
  text-align: justify;
}

.colorpicker {
  display:none;
}

.sort-arrow {
  display:none;
}

.sort-arrow.descending {
  display:none;
}

.sort-arrow.ascending {
  display:none;
}
a span.popup, a:link span.popup{
  display: none;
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
    height: 500px;
}
<?php
require_once(__DIR__ . '/lmo-designlib.php');
echo lmo_design_dark_css();    // Farben der dunklen Darstellung aus dem Designeditor (Reiter Dunkel)
@include(PATH_TO_TEMPLATEDIR . '/style.css');?>