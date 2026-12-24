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
.viewer details.vTag {
  border-bottom: 1px solid var(--v-linie);
}
.viewer details.vTag > summary {
  cursor: pointer;
  padding: 0.5em 0.5em;
  font-weight: 600;
  list-style-position: inside;
}
.viewer details.vTag[open] > summary {
  background: var(--v-karte);
}
.viewer .vSpiel {
  display: grid;
  grid-template-columns: 8.5em 1fr auto 1fr auto;
  align-items: center;
  gap: 0.2em 0.6em;
  padding: 0.35em 0.5em;
  border-top: 1px solid var(--v-linie);
}
.viewer .vRowHighlight {
  background: var(--v-heute);
  font-weight: 600;
  box-shadow: inset 3px 0 0 var(--v-akzent);
}
.viewer .vWann {
  font-size: 0.9em;
  opacity: 0.8;
  white-space: nowrap;
}
.viewer .vH {
  text-align: right;
}
.viewer .vTore {
  text-align: center;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}
.viewer .vLinks {
  white-space: nowrap;
}
@media (max-width: 520px) {
  .viewer .vSpiel {
    grid-template-columns: 1fr auto 1fr;
  }
  .viewer .vWann {
    grid-column: 1 / -1;
  }
  .viewer .vLinks {
    grid-column: 1 / -1;
    text-align: center;
  }
}
</style>
<div class="lmo-embed viewer vListe">
  <div class="vTitel"><!--Titelzeile--></div>
  <!-- BEGIN Liga -->
  <section class="vLigaBox">
    <h2 class="vLiga"><!--Liganame--></h2>
    <!-- BEGIN Spieltag -->
    <details class="vTag">
      <summary><a href="<!--AktSpieltagLink-->">Spieltag <!--AktSpieltag--></a></summary>
      <!-- BEGIN Inhalt -->
      <div class="vSpiel <!--Zeilenklasse-->">
        <div class="vWann"><!--Datum--> <!--Uhrzeit--></div>
        <div class="vH"><!--Iconheim--> <!--Heim--></div>
        <div class="vTore"><!--Tore--></div>
        <div><!--Icongast--> <!--Gast--></div>
        <div class="vLinks"><!--Tabellenlink--><!--Notiz--><!--Spielbericht--></div>
      </div>
      <!-- END Inhalt -->
    </details>
    <!-- END Spieltag -->
  </section>
  <!-- END Liga -->
  <div class="vVersion"><!--VERSION--></div>
</div>
<script type="text/javascript">
// Spieltage mit heutigen Spielen aufklappen, sonst den mittleren (= aktuellen) Spieltag jeder Liga
(function () {
  var boxen = document.querySelectorAll('.viewer.vListe .vLigaBox');
  for (var i = 0; i < boxen.length; i++) {
    var tage = boxen[i].querySelectorAll('details.vTag');
    var offen = 0;
    for (var j = 0; j < tage.length; j++) {
      if (tage[j].querySelector('.vRowHighlight')) {
        tage[j].open = true;
        offen++;
      }
    }
    if (offen === 0 && tage.length > 0) {
      tage[Math.floor((tage.length - 1) / 2)].open = true;
    }
  }
})();
</script>
