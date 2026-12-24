<style type="text/css">
/* Viewer-Template: Farben als Variablen (am .viewer überschreibbar), Dunkelmodus automatisch über prefers-color-scheme */
.viewer {
  --v-kopf: #e9edf2;
  --v-linie: rgba(128, 128, 128, 0.30);
  --v-heute: rgba(0, 77, 150, 0.13);
  --v-akzent: #004d96;
  --v-popup: #fff;
  --v-popup-text: #1b1f24;
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.4;
  border-collapse: collapse;
  border-spacing: 0;
  background: transparent;
}
@media (prefers-color-scheme: dark) {
  .viewer {
    --v-kopf: #2b3139;
    --v-heute: rgba(110, 168, 255, 0.22);
    --v-akzent: #6ea8ff;
    --v-popup: #1f242b;
    --v-popup-text: #e8eaed;
  }
}
.viewer table, .viewer tr, .viewer th, .viewer td {
  font: inherit;
  border: none;
}
.viewer table {
  border-collapse: collapse;
  border-spacing: 0;
  background: transparent;
}
.viewer img {
  vertical-align: middle;
  border: 0;
}
.viewer a {
  color: inherit;
  text-decoration: none;
}
.viewer a:hover, .viewer a:focus-visible {
  text-decoration: underline;
}
.viewer abbr {
  text-decoration: none;
  cursor: default;
}
.viewer .vTitel {
  font-size: 1.15em;
  font-weight: 700;
  text-align: left;
  padding: 0.2em 0 0.4em 0;
}
.viewer .vKopf {
  font-weight: 600;
  text-align: left;
  padding: 0.2em 0;
  opacity: 0.8;
}
.viewer h2.vLiga {
  font-size: 1.05em;
  font-weight: 700;
  margin: 0.8em 0 0.2em 0;
  padding: 0.35em 0.7em;
  color: inherit;
  background: var(--v-kopf);
  border-left: 4px solid var(--v-akzent);
  border-radius: 0 3px 3px 0;
  white-space: nowrap;
  text-align: left;
}
.viewer th.vSpieltag {
  font-weight: 600;
  text-align: left;
  padding: 0.5em 0.5em 0.2em 0.5em;
  border-bottom: 2px solid var(--v-linie);
}
.viewer table table td {
  padding: 0.35em 0.5em;
  border-bottom: 1px solid var(--v-linie);
  white-space: nowrap;
  vertical-align: middle;
}
.viewer .vRowHighlight {
  background: var(--v-heute);
  font-weight: 600;
}
.viewer .vRowHighlight td:first-child {
  box-shadow: inset 3px 0 0 var(--v-akzent);
}
.viewer .vTeamH {
  text-align: right;
}
.viewer .vTeamG {
  text-align: left;
}
.viewer .vMitte {
  text-align: center;
  opacity: 0.6;
  padding-left: 0.2em;
  padding-right: 0.2em;
}
.viewer .vTore {
  text-align: center;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.viewer .vSym {
  text-align: center;
  width: 1%;
}
.viewer .vVersion {
  text-align: right;
  font-size: 0.8em;
  opacity: 0.7;
  padding-top: 0.4em;
}
@media (max-width: 520px) {
  .viewer table table td {
    padding: 0.3em 0.3em;
  }
  .viewer .vOpt {
    display: none;
  }
}
/* Info-Popup mit dem langen Mannschaftsnamen */
.viewer a span.popup {
  display: none;
}
.viewer a:hover span.popup, .viewer a:focus span.popup {
  display: inline;
  position: absolute;
  width: 15em;
  margin: 1.5em 0 0 -4em;
  padding: 0.3em 0.5em;
  z-index: 999;
  white-space: normal;
  text-align: center;
  font-weight: normal;
  color: var(--v-popup-text);
  background: var(--v-popup);
  border: 1px solid var(--v-akzent);
  border-radius: 3px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
}
</style>
<div class="lmo-embed" style="max-width:100%;overflow-x:auto"><table class="viewer">
  <caption class="vTitel"><!--Titelzeile--></caption>
  <tr>
    <th class="vKopf">Begegnungen von <!--Anfangsdatum--><!--Anfangsspieltag--> bis <!--Enddatum--><!--Endespieltag--></th>
  </tr>
  <tr>
    <td>
      <table>
          <!-- BEGIN Liga -->
            <tr>
              <td><h2 class="vLiga"><!--Liganame--></h2></td>
            </tr>
            <tr>
              <td>
                <table style="width:100%">
                  <!-- BEGIN Inhalt -->
                    <tr class="<!--Zeilenklasse-->">
                      <td class="vOpt"><!--Spieltag--></td>
                      <td><!--Datum--></td>
                      <td class="vOpt"><!--Uhrzeit--></td>
                      <td class="vTeamH"><a href="#" onclick="return false"><!--Heim--><span class="popup"><!--Iconheim--> <!--HeimLang--></span></a></td>
                      <td class="vSym"><!--Iconheim--></td>
                      <td class="vMitte">&ndash;</td>
                      <td class="vSym"><!--Icongast--></td>
                      <td class="vTeamG"><a href="#" onclick="return false"><!--Gast--><span class="popup"><!--Icongast--> <!--GastLang--></span></a></td>
                      <td class="vTore"><!--Tore--></td>
                      <td class="vSym"><!--Tabellenlink--></td>
                      <td class="vSym"><!--Notiz--></td>
                      <td class="vSym"><!--Spielbericht--></td>
                    </tr>
                  <!-- END Inhalt -->
                </table>
              </td>
            </tr>
          <!-- END Liga -->
      </table>
    </td>
  </tr>
  <tr>
    <td class="vVersion"><!--VERSION--></td>
  </tr>
</table></div>
