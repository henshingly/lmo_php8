<style type="text/css">
/* Viewer-Template: Farben als Variablen (am .viewer überschreibbar), Dunkelmodus automatisch über prefers-color-scheme */
.viewer {
  --v-karte: rgba(128, 128, 128, 0.07);
  --v-kopf: #e9edf2;
  --v-linie: rgba(128, 128, 128, 0.30);
  --v-heute: rgba(0, 77, 150, 0.13);
  --v-akzent: #004d96;
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.4;
  box-sizing: border-box;
  max-width: 100%;
}
@media (prefers-color-scheme: dark) {
  .viewer {
    --v-karte: rgba(255, 255, 255, 0.06);
    --v-kopf: #2b3139;
    --v-heute: rgba(110, 168, 255, 0.22);
    --v-akzent: #6ea8ff;
  }
}
.viewer *, .viewer *::before, .viewer *::after {
  box-sizing: border-box;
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
.viewer .vTitel {
  font-size: 1.15em;
  font-weight: 700;
  padding: 0.2em 0 0.4em 0;
}
.viewer h2.vLiga {
  font-size: 1.05em;
  font-weight: 700;
  margin: 0.8em 0 0.5em 0;
  padding: 0.35em 0.7em;
  color: inherit;
  background: var(--v-kopf);
  border-left: 4px solid var(--v-akzent);
  border-radius: 0 3px 3px 0;
}
.viewer .vLinks a {
  display: inline-block;
  margin: 0 0.15em;
}
.viewer .vVersion {
  text-align: right;
  font-size: 0.8em;
  opacity: 0.7;
  padding-top: 0.4em;
}
.viewer .vRaster {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 0.7em;
}
.viewer .vSpiel {
  background: var(--v-karte);
  border: 1px solid var(--v-linie);
  border-radius: 10px;
  padding: 0.6em 0.8em 0.5em 0.8em;
}
.viewer .vRowHighlight {
  background: var(--v-heute);
  border-color: var(--v-akzent);
}
.viewer .vMeta {
  display: flex;
  gap: 0.6em;
  justify-content: center;
  font-size: 0.85em;
  opacity: 0.75;
}
.viewer .vBegegnung {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: 0.4em;
  margin: 0.4em 0;
}
.viewer .vTeam {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 0.2em;
  min-width: 0;
  overflow-wrap: anywhere;
}
.viewer .vErg {
  display: flex;
  align-items: center;
  gap: 0.25em;
  font-size: 1.7em;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
}
.viewer .vErg span.vTrenner {
  opacity: 0.5;
  font-weight: 400;
}
.viewer .vLinks {
  text-align: center;
  min-height: 1.2em;
}
</style>
<div class="lmo-embed viewer">
  <div class="vTitel"><!--Titelzeile--></div>
  <!-- BEGIN Liga -->
  <section>
    <h2 class="vLiga"><!--Liganame--></h2>
    <div class="vRaster">
      <!-- BEGIN Inhalt -->
      <article class="vSpiel <!--Zeilenklasse-->">
        <div class="vMeta"><span><!--Datum--></span><span><!--Uhrzeit--></span><span><!--Spieltag--></span></div>
        <div class="vBegegnung">
          <div class="vTeam"><span><!--IconBigheim--></span><span><!--Heim--></span></div>
          <div class="vErg"><span><!--ToreHeim--></span><span class="vTrenner">:</span><span><!--ToreGast--></span></div>
          <div class="vTeam"><span><!--IconBiggast--></span><span><!--Gast--></span></div>
        </div>
        <div class="vLinks"><!--Tabellenlink--><!--Notiz--><!--Spielbericht--></div>
      </article>
      <!-- END Inhalt -->
    </div>
  </section>
  <!-- END Liga -->
  <div class="vVersion"><!--VERSION--></div>
</div>
