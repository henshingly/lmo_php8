<style type="text/css">
/* Mini-Tabelle: Farben als Variablen (am .lmo-mini überschreibbar), Dunkelmodus automatisch über prefers-color-scheme */
.lmo-mini {
  --m-kopf: #e9edf2;
  --m-linie: rgba(128, 128, 128, 0.30);
  --m-akzent: #004d96;
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  font-size: 13px;
  line-height: 1.4;
  border-collapse: collapse;
  border-spacing: 0;
}
@media (prefers-color-scheme: dark) {
  .lmo-mini {
    --m-kopf: #2b3139;
    --m-akzent: #6ea8ff;
  }
}
.lmo-mini th, .lmo-mini td {
  font: inherit;
  padding: 0.3em 0.55em;
  border: none;
  border-bottom: 1px solid var(--m-linie);
  white-space: nowrap;
  vertical-align: middle;
}
.lmo-mini img {
  vertical-align: middle;
  border: 0;
  max-height: 1.7em;
  width: auto;
}
.lmo-mini img[src*="lmo-tab"] {
  width: 0.9em;
  height: 0.9em;
}
.lmo-mini a {
  color: inherit;
  text-decoration: none;
}
.lmo-mini a:hover, .lmo-mini a:focus-visible {
  text-decoration: underline;
}
.lmo-mini abbr {
  text-decoration: none;
  cursor: help;
}
.lmo-mini .mTitel {
  background: var(--m-kopf);
  border-bottom: 2px solid var(--m-akzent);
  font-weight: 700;
  text-align: left;
}
.lmo-mini .mKopf td {
  font-weight: 600;
  opacity: 0.8;
}
.lmo-mini .mZ { text-align: center; }
.lmo-mini .mR { text-align: right; }
.lmo-mini .mDatum {
  text-align: right;
  font-size: 0.8em;
  opacity: 0.7;
  border-bottom: none;
}
.lmo-mini td.mPunkte {
  font-weight: 700;
  text-align: center;
}
.lmo-mini td.mZahl {
  text-align: center;
  font-variant-numeric: tabular-nums;
}
@media (max-width: 480px) {
  .lmo-mini th, .lmo-mini td {
    padding: 0.25em 0.3em;
  }
}
.lmo-mini.mGitter {
  border: 1px solid var(--m-linie);
}
.lmo-mini.mGitter th, .lmo-mini.mGitter td {
  border-right: 1px solid var(--m-linie);
}
.lmo-mini.mGitter th:last-child, .lmo-mini.mGitter td:last-child {
  border-right: none;
}
</style>
<div class="lmo-embed" style="max-width:100%;overflow-x:auto"><table class="lmo-mini mGitter">
  <tr>
    <th colspan="10" class="mTitel"><a href="<!--Link-->"><!--Tabelle--></a></th>
  </tr>
  <tr class="mKopf">
    <td class="mZ"><abbr title="Platz">P</abbr></td>
    <td class="mZ"></td>
    <td class=""><abbr title="Mannschaft">Team</abbr></td>
    <td class="mZ"><abbr title="Spiele">S</abbr></td>
    <td class="mZ"><abbr title="Siege">s</abbr></td>
    <td class="mZ"><abbr title="Unentschieden">u</abbr></td>
    <td class="mZ"><abbr title="Niederlagen">n</abbr></td>
    <td class="mZ"><abbr title="Tore">T</abbr></td>
    <td class="mZ"><abbr title="Tordifferenz">TD</abbr></td>
    <td class="mZ"><abbr title="Punkte">P</abbr></td>
  </tr>
  <!-- BEGIN Inhalt -->
  <tr class="<!--Class-->" style="<!--Style-->">
    <td class="mZahl"><!--Platz--></td>
    <td class="mZ"><!--TendenzIMG--></td>
    <td><!--TeamBild-->&nbsp;<abbr title="<!--TeamLang--> (<!--Team-->)"><!--TeamMittel--></abbr></td>
    <td class="mZahl"><!--Spiele--></td>
    <td class="mZahl"><!--Siege--></td>
    <td class="mZahl"><!--Unentschieden--></td>
    <td class="mZahl"><!--Niederlagen--></td>
    <td class="mZahl"><!--PlusTore-->:<!--MinusTore--></td>
    <td class="mZahl"><!--Tordifferenz--></td>
    <td class="mPunkte"><!--Punkte--></td>
  </tr><!-- END Inhalt -->
  <tr>
    <td colspan="10" class="mDatum"><!--ligaDatum--></td>
  </tr>
</table></div>
