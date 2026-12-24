<style type="text/css">
/* Viewer-Template: Farben als Variablen (am .viewer überschreibbar), Dunkelmodus automatisch über prefers-color-scheme */
.viewer {
  --v-karte: rgba(128, 128, 128, 0.07);
  --v-kopf: #e9edf2;
  --v-linie: rgba(128, 128, 128, 0.30);
  --v-heute: rgba(0, 77, 150, 0.13);
  --v-akzent: #004d96;
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  font-size: 13px;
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
.viewer .vStreifen {
  display: flex;
  gap: 0.6em;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  padding-bottom: 0.5em;
  -webkit-overflow-scrolling: touch;
}
.viewer .vKachel {
  flex: 0 0 150px;
  scroll-snap-align: start;
  background: var(--v-karte);
  border: 1px solid var(--v-linie);
  border-radius: 10px;
  padding: 0.5em 0.6em;
  text-align: center;
}
.viewer .vRowHighlight {
  background: var(--v-heute);
  border-color: var(--v-akzent);
}
.viewer .vWann {
  font-size: 0.8em;
  opacity: 0.75;
  white-space: nowrap;
}
.viewer .vWappen {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: 0.2em;
  margin: 0.3em 0;
}
.viewer .vTore {
  font-size: 1.15em;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}
.viewer .vKurz {
  font-size: 0.85em;
  font-weight: 600;
  white-space: nowrap;
}
</style>
<div class="lmo-embed viewer">
  <div class="vTitel"><!--Titelzeile--></div>
  <!-- BEGIN Liga -->
  <section>
    <h2 class="vLiga"><!--Liganame--></h2>
    <div class="vStreifen">
      <!-- BEGIN Inhalt -->
      <article class="vKachel <!--Zeilenklasse-->">
        <div class="vWann"><!--Datum--> <!--Uhrzeit--></div>
        <div class="vWappen"><span><!--IconMiddleheim--></span><span class="vTore"><!--ToreHeim-->:<!--ToreGast--></span><span><!--IconMiddlegast--></span></div>
        <div class="vKurz"><!--HeimKurz--> &ndash; <!--GastKurz--></div>
        <div class="vLinks"><!--Tabellenlink--><!--Notiz--><!--Spielbericht--></div>
      </article>
      <!-- END Inhalt -->
    </div>
  </section>
  <!-- END Liga -->
  <div class="vVersion"><!--VERSION--></div>
</div>
