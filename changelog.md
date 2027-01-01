# Liga Manager Online (classic design) Change Log (german)
__Alle wesentlichen Änderungen am PHP Script des LMO werden in dieser Datei dokumentiert.__

## [4.2.0] - 2027-01-01

### Added
* Optionen > Anzeigen/Darstellung: eigener Schalter "PDF-Links" (`einsavepdf`) für die PDF-Schaltflächen des PDF-Addons (Spieltag, Ligaspielplan, Teamplan). Er erscheint nur bei installiertem PDF-Addon (ab Version 4.0.1) und ist unabhängig von der "Druckansicht"; bisher verschwanden die PDF-Schaltflächen zusammen mit der Druckansicht. Ohne Eintrag in der `cfg.txt` sind die PDF-Links eingeschaltet. Neue Texte 5080/5081 in allen 14 Sprachdateien (Übersetzungen nicht von Muttersprachlern geprüft).
* Grafiken: Die letzten GIF-Grafiken sind durch skalierbare SVG-Grafiken ersetzt. Die Pfeile (Zahlenfelder, Tipps) und das Kalender-Symbol im Adminbereich bestehen aus je einer SVG-Datei (`lmo-arrow-up.svg`, `lmo-arrow-down.svg`, `lmo-calendar.svg`), die Farbe und der Hover-Effekt kommen per CSS (`a.lmo-icon` in `lmo-style.php`); das JavaScript zum Austauschen der Bilder entfällt. Die Symbole der Spielerstatistik (`img/spieler/*.svg`) werden vor `.png` und `.gif` gesucht; eigene Symbole in diesen Formaten funktionieren weiterhin. Das Karomuster der Farbauswahl ("keine Farbe") und die Sortierpfeile werden per CSS bzw. SVG dargestellt.
* Designeditor:
  * Ligastatistik: Die Serien (Gewonnen, Ungeschlagen, Unentschieden, Sieglos, Verloren) haben eigene Farben, die im Designeditor (Reiter "Tabelle", Bereich "Serien in der Ligastatistik" und im Reiter "Dunkel") eingestellt werden. Sie sind nicht mehr an die Tabellenmarkierungen gekoppelt (neue CSS-Klassen `lmoSerieGewonnen`, `lmoSerieUngeschlagen`, `lmoSerieUnentschieden`, `lmoSerieSieglos`, `lmoSerieVerloren`, Variablen `lmo_serie_background1-5`, `lmo_serie_color1-5`). Bei bestehenden Installationen werden beim ersten Aufruf die bisherigen Tabellenfarben übernommen, das Aussehen bleibt also zunächst unverändert. Die Live-Vorschau des Designeditors hat dafür die neue Ansicht "Ligastatistik" (springt beim Anklicken eines Serien-Farbfeldes automatisch dorthin, Klick auf eine Serien-Zelle öffnet das passende Farbfeld).
  * Der Seitenhintergrund lässt sich einstellen (Reiter "Äußerer Rahmen", `lmo_page_background1`, und Reiter "Dunkel", `lmo_dark_page_background1`). Leer = wie bisher. Die Farbe gilt nur für eigene Seiten des LMO (Templates `*-komplett.tpl.php` und Adminbereich, `<body class="lmo-page">`), nicht für Seiten, die den LMO einbinden. Eigene Komplett-Templates brauchen dafür die Klasse `lmo-page` am `<body>`.
  * Beim Wechsel des Reiters zeigt die Live-Vorschau automatisch eine passende Ansicht (Tabelle, Turnierliga, Kreuztabelle, dunkle Darstellung).
  * Neuer Reiter "Dunkel" mit den Farben der dunklen Darstellung (Hintergrund, Text, Rahmen, Überschrift, Tabellenkopf, Links, Formulare, Icon-Hintergrund und optional die Tabellen- und Turnierfarben). Die Live-Vorschau hat eine Ansicht "Hell/Dunkel". Die dunklen Farben stehen nicht mehr fest in `template/style.css`, sondern werden aus `config/cfg.txt` (`lmo_dark_*`) erzeugt; Standardwerte wie bisher. Eigene Regeln in `template/style.css` gelten weiterhin vorrangig.
  * Neuer Designeditor: alle Bereiche als Reiter in einem Formular, klickbare Live-Vorschau mit einer echten Liga (Ansicht und Breite wählbar), Farbschemata (9 Hauptfarben, Dunkel-Variante, eigene Farbe mit Palette und Hex-Eingabe), Kontrastwarnung, gespeicherte Designs (`config/design/`), Export/Import als JSON, Standardwerte und Verwerfen. Sprachdateien in `lang/design/` (14 Sprachen).
* Installer: `install/install.php` gibt es jetzt in allen 14 Sprachen des LMO (neu: Italienisch, Niederländisch, Portugiesisch, Norwegisch, Ungarisch, Tschechisch, Rumänisch, Kroatisch, Bosnisch, Slowenisch). Er startet in der Sprache des Browsers, bei nicht unterstützten Sprachen auf Englisch.
* Tabellenmarkierungen:
  * Neue Kategorie "Conference-League-Teilnehmer/Play-offs" (Liga-Option `EC`, eigene Farbe Nr. 9 im Designeditor, CSS-Klasse `lmoTabelleConference`; auch in der Tipptabelle und im Mini-Tabellen-Addon). Reihenfolge ab Platz 1: Meister, Champions League, CL-Qualifikanten, Europa League, Conference League, Relegation, Absteiger. Ältere Ligadateien ohne `EC` werden unverändert dargestellt. "Euroleague" heißt in den Grundeinstellungen jetzt "Europa League" (gleiche Einstellung `UC`).
  * Jede Markierung kann pro Liga einen eigenen Namen bekommen (`nameCh`, `nameCL`, `nameCK`, `nameUC`, `nameEC`, `nameAR`, `nameAB`, leer = Standardtext). Mit der neuen Option "Legende unter der Tabelle anzeigen" (`TabLegend`) erscheinen unter der Tabelle die in der Liga verwendeten Markierungen mit ihren Namen. Standard: aus.
* PDF-Klassenbibliothek (R&OS pdf-php, `addon/classlib/classes/pdf/`) wird jetzt mit dem LMO ausgeliefert (ca. 1 MB, nur die 14 Standardschriften). Die Addons PDF, Teamvergleich und Vereinsplan benötigen sie und müssen sie nicht mehr selbst mitbringen. Der Eintrag in `addon/classlib/ini.php` bleibt auskommentiert; jedes Addon bindet die Bibliothek selbst ein.
* Dark Mode:
  * Dark-Mode-Schalter: In den Templates `lmo-darkmode.tpl.php` und `lmo-darkmode-komplett.tpl.php` wechseln Besucher im Kopfbereich (hinter dem Link "Info") zwischen automatisch (Systemeinstellung), hell und dunkel; die Wahl wird im Cookie `lmo_theme` gespeichert. In den Optionen (Anzeige) lassen sich der Schalter ein-/ausblenden und die Standard-Darstellung festlegen (`darkmode_switch`, `darkmode_default`). Neue Template-Platzhalter `<!--Themeklasse-->` und `<!--Themeschalter-->`, neue CSS-Klassen `lmo-theme-auto|light|dark`.
  * Dark Mode (optional): Die neuen Templates `lmo-darkmode.tpl.php` und `lmo-darkmode-komplett.tpl.php` folgen der Systemeinstellung des Besuchers (`prefers-color-scheme`). Ohne diese Templates ändert sich nichts.
* Neue mehrsprachige Hilfe: Bootstrap-Oberfläche mit Seitenmenü und anklickbaren, vergrößerbaren Grafiken; vollständige Inhalte auf Deutsch, Englisch, Niederländisch, Spanisch und Französisch (Sprachwahl automatisch nach Browser). Alle Addon-Seiten, aktualisierte Inhalte (SMTP, Designeditor, Tipps nachtragen, Installation ohne FTP). Die Hilfe liegt nicht mehr im Download (Ordner `help/` entfällt), sondern ist immer aktuell unter https://liga-manager-online.github.io/ erreichbar (Quelle: https://github.com/liga-manager-online/liga-manager-online.github.io). Die Links im Adminmenü, im Installer und in den Addons zeigen dorthin; für die Hilfe wird eine Internetverbindung benötigt.
* E-Mail-Versand:
  * Die Testmail-Meldung nennt bei Verbindungs- oder Anmeldefehlern verständlich die zu prüfenden Einstellungen (neuer Text `033` in `lang/smtp/`, 14 Sprachen).
  * E-Mail-Versand über SMTP: Neuer Bereich "E-Mail-Versand" in den Optionen (nur Voll-Admin) mit Server, Port, Verschlüsselung (keine/STARTTLS/SSL), Benutzername, Passwort und Absenderadresse sowie einem Button "Testmail senden". Das Passwort wird verschlüsselt in `config/smtp/` gespeichert, bei Aufruf über HTTP erscheint ein Hinweis. Sprachdateien in `lang/smtp/` (14 Sprachen).
  * PHPMailer 7.2.0 für alle E-Mails des LMO (Ligen per Mail, Tippspiel-Anmeldung, Freischaltung, Newsletter, Reminder, Passwort-Mail). Ist SMTP eingestellt und schlägt der Versand fehl, wird als Rückfall PHP mail() verwendet.
* Update-Prüfung im Adminbereich: Neue Seite "LMO-Update" mit Versionsvergleich, Änderungsprotokoll und Link zur Ankündigung im Forum (`lmo-adminupdate.php`). Die Update-URL wird vorab auf Erreichbarkeit geprüft.
* Tippspiel:
  * Neue Admin-Funktion "Tipps nachtragen" (nur Voll-Admin). Unter Tippspiel → "Tipps nachtragen" wählt der Admin Liga und Tipper und kann dessen Tipps auch nach Spielbeginn oder Spielende eintragen oder ändern (Zeitsperre nur für den Admin aufgehoben). Gilt für alle Ligaarten (Liga, KO/Turnier), beide Tippmodi (Ergebnis, Tendenz) und Joker-Tipps. Danach muss die Auswertung erneut durchgeführt werden. Jeder Nachtrag wird in `config/tipp/nachtrag.php` protokolliert und im Adminmenü angezeigt.
  * Neuer Sicherungsmanager im Tippspiel-Admin (nur Voll-Admin, `lmo-admintippbackup.php`, `lmo-tippbackup.php`). Sichert den Tippordner (Pfad laut Tippspiel-Optionen, nicht fest `addon/tipp/tipps/`), die Tipperdatei und die Punkteregeln (`config/tipp/cfg.txt`) als ZIP mit Prüfsummen in `config/tipp/backup/` (geschützter Ordner, zufällige Dateinamen). Sicherungen können erstellt, heruntergeladen (`lmo-tippbackupdl.php`, mit Token), gelöscht und hochgeladen werden. Wiederherstellen mit vollständiger Prüfung der Sicherung, Vorschau, Auswahl der Bereiche, zwei Modi (ergänzen/überschreiben oder exakt), Bestätigungswort und automatischer Sicherung des Ist-Zustands vor dem Überschreiben. Optional automatische Sicherung vor jeder Auswertung im Adminbereich mit begrenzter Aufbewahrung. Protokoll aller Aktionen mit einstellbarer automatischer Löschung nach X Tagen und Schaltfläche "Protokoll löschen". Benötigt die PHP-Erweiterung Zip. Sprachtexte in `lang/tipp/` (14 Sprachen, nl/es/fr/de/en übersetzt), Hilfe ergänzt.
  * Die Wertung der ganzen Saison zeigt jetzt Pfeile für die Platzänderung seit dem letzten Spieltag (bisher nur bei gewähltem Spieltag) (`lmo-tippwert.php`).
  * Tipp-Einsichten lassen sich im Adminbereich auch für „Alle Spieltage“ erstellen (z. B. nach dem Wiederherstellen der Tipperdaten).
* Tooltip für Spielberichte und Notizen (Mouseover, automatische Positionierung am Fensterrand) in Ergebnissen, Spielplan, KO-Ansicht und Tippseiten.
* Neues Übersetzungstool `lang/lmo-admintranslate.php` (ersetzt `lang/translate.php`). Die Grundsprache (von hier wird übersetzt) ist wählbar: Deutsch oder Englisch. Startsprache ist Deutsch, bei einem nicht deutschen Browser Englisch. Bei englischer Grundsprache weist ein Hinweis darauf hin, dass die deutsche Sprachdatei den maßgeblichen Inhalt hat und Teile der englischen Dateien maschinell übersetzt wurden.
* Sprachen und Sprachdateien:
  * Neue Sprachdateien für Viewer (7), Spielerstatistik (4) und Tippspiel (4), u. a. Italienisch, Ungarisch, Portugiesisch und Slowenisch. Sprachtexte zu "Tipps nachtragen" in `lang/tipp/` (14 Sprachen).
  * Die Seitensprache wird als ISO-Code im `<html lang>` ausgegeben. Ligatyp-Hinweis nennt jetzt Dart und Volleyball.
* Addon-Anbindungen im Kern:
  * ICS-Kalender-Addon: Optionale Anbindung im Kern (Liga-Option `icsT`, Link in der Tabelle, Schalter in den Grundeinstellungen). Sie ist nur aktiv, wenn `addon/ics/lmo-ics.php` vorhanden ist.
  * Teamvergleich-Addon: Der Kern enthält jetzt die Anbindung (Liga-Option `stats`, Schalter in den Grundeinstellungen, Adminmenü-Punkt und `todo=stats`). Sie ist nur aktiv, wenn `addon/stats/` vorhanden ist; das Addon muss keine Kerndateien mehr ersetzen. Auch im Tippspiel (Tipp-Viewer, Ligaansicht) erscheint das Symbol.
  * Vereinsplan-Addon: Der Kern enthält jetzt die Anbindung (Adminmenü-Punkt, `todo=vereinsplanoptions`, Abschnitt im Formular der Liga-Bearbeitung und Planerstellung beim Speichern einer Liga). Sie ist nur aktiv, wenn `addon/vereinsplan/` vorhanden ist; das Addon (ab Version 1.4.0) läuft mit PHP 8 und muss keine Kerndateien mehr ersetzen.
* Responsive Ausgabe für Desktop, Tablet und Smartphone: Die Templates `lmo-standard.tpl.php` und `lmo-standard-komplett.tpl.php` sind auf HTML5 umgestellt (Klassen `lmo-layout`, `lmo-header`, `lmo-nav`, `lmo-content`, `lmo-footer`). Tabelle, Ergebnisse, Spielplan, Kalender, Kreuztabelle, KO-Ansichten, Ligastatistik, Fieberkurve, Tippspiel und Spielerstatistik passen sich an die Bildschirmbreite an (Umbrüche, Ausblenden weniger wichtiger Spalten, seitlich scrollende Tabellen). Die Farben aus dem Designeditor bleiben erhalten, die Layout-Regeln stehen in `template/style.css`. Wird der LMO in eine eigene Seite eingebunden, muss deren `<head>` `<meta name="viewport" content="width=device-width, initial-scale=1">` enthalten.
* Fehlende Liga: Wird eine Liga aufgerufen, die es nicht gibt (gelöschte Liga, alter Link einer Suchmaschine), werden Besucher jetzt per Weiterleitung (302) auf die zuletzt geänderte Liga geleitet statt auf eine leere Seite. Die übrigen Parameter der Anfrage bleiben erhalten, nur der Spieltag entfällt. Wurde die Seite schon ausgegeben (Einbindung in eine andere Seite), wird die Liga direkt angezeigt. Unter Optionen abschaltbar (`missingliga_redirect`, Standard: an).
* Grafiken: Neuer Dateityp WebP (`.webp`) für Team-, Liga- und Spieler-Icons. Er ist in der Standardliste der Installation (`install/config/classlib/cfg.txt`, `img_types`) enthalten; bestehende Installationen tragen `.webp` selbst in `config/classlib/cfg.txt` ein.
* Spieler-Addon: Die Icons der Spaltenüberschriften (`img/spieler/<Spalte>`) werden jetzt zentral über die Classlib gesucht (`HTML_spielerSpaltenIcon()`): SVG zuerst, dann die Dateitypen aus `img_types` (bisher fest SVG, PNG, GIF). SVG-Icons haben dort die Höhe der Option `svg_height_small`.
* Spieler-Addon: Neue Option "Höhe der Spielerfotos" (Text 060, 14 Sprachen) in der Konfiguration der Spielerstatistik. Die Fotos werden zuerst in `img/spieler/`, dann in `img/spieler/big/` und zuletzt in `img/spieler/small/` gesucht (neue Funktion `HTML_spielerFoto()`) und alle mit derselben Höhe angezeigt (Standard 64 Pixel, `0` = Originalgröße), die Breite folgt automatisch dem Seitenverhältnis. Gilt für Ansicht und Druckansicht und für alle Dateitypen. `HTML_icon()` und `findImage()` haben dafür den optionalen Parameter `$forceHeight`.
* Spielerstatistik: Ein Klick auf ein Spielerfoto öffnet es vergrößert in einem Overlay mit dem Spielernamen darunter (Schließen per Klick, Esc oder Kreuz). Ohne JavaScript öffnet der Link das Bild direkt. `HTML_spielerFoto()` liefert dafür optional die Bild-URL.
* Spielerstatistik, Adminbereich: Die Spalten lassen sich jetzt per Maus oder Finger verschieben. Das Symbol ↔ im Spaltenkopf anfassen, die Spalte an die neue Stelle ziehen und loslassen (neuer Text 061, 14 Sprachen). Die erste Spalte (Name) bleibt vorn. Spaltenüberschriften, Formeln, Spielerdaten und die gespeicherten Vorsortierungen (User und Admin) werden mit verschoben. Gilt auch für Hilfsadmins mit dem Recht "Hilfsadmin (Spalten)". Besucher sehen nur die neue Reihenfolge und können sie nicht ändern.

### Changed
* Datumsauswahl in der Liga-Bearbeitung (Spieltagsdatum und Anstoßdatum): Das Kalender-Symbol öffnet jetzt den Datumswähler des Browsers direkt am Feld statt eines Popup-Fensters. Er startet mit dem Datum des Feldes, bei leerem Feld mit dem Startdatum des Spieltags, und trägt das Datum im Format TT.MM.JJJJ ein (das Feld gilt danach als geändert). Browser ohne `showPicker()` verwenden weiter das alte Popup `lmo-admincal.php`.
* Admin-Bereich: `lmoadmin.php`, `lmo-admincal.php` und `lmo-adminmimesend.php` verwenden jetzt HTML5 (`<!DOCTYPE html>`, `<meta charset>`; in `lmoadmin.php` und `lmo-adminmimesend.php` zusätzlich `viewport`) statt HTML 4.01 Transitional. Breite Admin-Seiten (z.B. Spiele bearbeiten) scrollen auf schmalen Bildschirmen im Seitenbereich statt die ganze Seite abzuschneiden (`lmoadmin.php`, Klasse `lmo-admin-scroll`). Der Browser rendert damit im Standardmodus; Tabellenzeilen im Admin sind dadurch etwas höher (Zeilenhöhe aus dem Stylesheet wirkt jetzt auch in Tabellen).
* Druckseiten (`lmo-savehtml.php`, `lmo-savehtml1.php`, Links "Aktuellen Spieltag drucken" und "Ligaspielplan drucken"): HTML5 statt HTML 4.01, `lang`-Attribut ergänzt, ungültige CSS-Angaben (`padding:10` ohne Einheit, loses `auto;`) bereinigt. Das Aussehen und der Seitenumfang beim Drucken bleiben gleich.
* Optionen > PHP-Anforderungen: übersichtlicher. Eine Zusammenfassung oben (alle erfüllt / Anzahl nicht erfüllter Anforderungen / nicht geladene optionale Erweiterungen), die Anforderungen sind je Komponente unter einer Kopfzeile mit Gesamtstatus gruppiert (der Komponentenname wiederholt sich nicht mehr in jeder Zeile), Hinweise stehen in einer eigenen Spalte. Neue Texte 010–013 in `lang/req` (14 Sprachen; Übersetzungen nicht von Muttersprachlern geprüft).
* JavaScript, Stylesheets und Bibliotheken:
  * JavaScript des Adminbereichs (`js/admin.js.php`) und des Viewer-Addons (`js/viewer.js`) neu geschrieben (modernes JavaScript, gleiche Funktionsnamen). Die Pfeiltasten-Steuerung der Zahlenfelder, die nur im alten Internet Explorer funktionierte, entfällt. In `lmofilename()` werden jetzt alle Backslashes eines Windows-Pfads berücksichtigt.
  * Tabellensortierung (`js/sortable/sortabletable.js`, `js/sortable/limSortFunctions.js`, genutzt in der Ligaliste und in der Tipper-Verwaltung) neu geschrieben (modernes JavaScript, gleiche Schnittstelle, gleiche Sortierarten, gleiches Aussehen). Der alte Code von 2003/2004 mit Unterstützung für den Internet Explorer ist entfernt.
  * Chart.js (`js/chart.js`, Platzierungsverlauf und Tippfieber-Kurven) von 4.3.2 auf 4.6.3 aktualisiert. Die Diagramme sehen unverändert aus.
  * Stylesheets: Veraltete bzw. wirkungslose Angaben entfernt (`-moz-border-radius` im Popup, `-webkit-overflow-scrolling`), `word-wrap` durch `overflow-wrap` ersetzt. Das Aussehen bleibt unverändert.
  * Ticker-Addon: Der Lauftext benötigt kein jQuery und kein jQuery-Marquee-Plugin mehr, sondern nutzt das neue `js/ticker.js` (gleiches Aussehen und gleiche Geschwindigkeit, Einstellung weiter über `data-duration`).
* Dark Mode: Die Texte in den Optionen, am Schalter für Besucher und im Reiter "Dunkel" des Designeditors sind jetzt in alle 14 Sprachen übersetzt (bisher in 12 Sprachen englisch).
* Update und Installer:
  * Update: Für jedes Update muss der komplette neue LMO einschließlich des Ordners `install` hochgeladen und die Update-Installation (`install/install.php`) durchgeführt werden. Der Hinweis steht in der Hilfe (5 Sprachen) und in der README.
  * Adminbereich: Liegt nach einem Update per FTP noch der Ordner `install/`, erscheint unter der Warnung für den Voll-Admin der Button "Start update installation", der `install/install.php` startet.
  * Installer (`install/install.php`) ohne FTP: PHP legt Verzeichnisse und alle `cfg.txt`-Dateien selbst aus den Vorlagen in `install/` an (Ausgangswerte), erkennt Updates (Hinweis in Schritt 0, Pfad und URL aus der vorhandenen `init-parameters.php` vorbelegt), ergänzt dabei nur fehlende Einstellungen und versucht fehlende Schreibrechte per `chmod` zu setzen. Prüfprotokoll mit "Erneut prüfen". `includes/FTP.php` und `includes/Socket.php` entfallen.
  * Installer: Am Ende der Installation/Updateinstallation kann der Ordner `install/` per Button gelöscht werden (Fallback `chmod 0`). Der alte Hinweis "Delete install folder or set its chmod to 000!" im Adminbereich entfällt, der Button "Update-Installation starten" ist in allen 14 Sprachen vorhanden.
  * Installer: Am Ende einer Update-Installation erkennt er Ligadateien (`ligen/**/*.l98`), Tippspiel-Daten (`addon/tipp/tipps`, `lmo-tipperauth.php`), `config/lmo-auth.php`, Spielerstatistiken und Konfigurationsdateien (`config/**`: txt, cfg, stats, generalcfg), die nicht UTF-8-kodiert sind (Umlaute und Sonderzeichen wurden falsch angezeigt), und wandelt sie nach Bestätigung zeilenweise nach UTF-8 um. Die ursprüngliche Kodierung ist wählbar (Windows-1252, Windows-1250, ISO-8859-1, ISO-8859-2, Windows-1251), von jeder Datei wird vorher eine Sicherung `.bak` angelegt. Gültige UTF-8-Zeilen bleiben unverändert.
* Info-Seite:
  * Der Beschreibungstext (Zeilen 047/048 der Sprachdateien) ist in allen 14 Sprachen neu formuliert.
  * In der Linkzeile "[ Homepage | Support-Forum | Ligaliste ]" gibt es einen weiteren Link "Hilfe", der die LMO-Hilfe in einem neuen Tab öffnet.
* Tippspiel:
  * Der Punktestand (`todo=wert`) zeigt ohne Spieltagsauswahl den aktuellen Spieltag der Liga statt des letzten. Der Link „Ergebnisse“ im Adminmenü der Liga öffnet den aktuellen Spieltag statt `st=1`.
  * Tipperdaten werden in `addon/tipp/lmo-tipperauth.php` statt `lmo-tippauth.txt` gespeichert (mit Schutzzeile gegen direkten Aufruf). Bestehende Daten werden beim ersten Aufruf automatisch übernommen, die alte Datei wird nach erfolgreichem Schreiben gelöscht. (Idee: [babbisch](https://github.com/babbisch/LMO_PHP8))
  * Beim Nachtragen von Tipps zeigt das Auswahlmenü den Liganamen statt des Dateinamens.
* Fieberkurven:
  * Fieberkurve (Liga): Auf Smartphones werden Legende und Achsentitel kleiner dargestellt, damit alle Teams in der Legende erscheinen.
  * Tippspiel: Die Fieberkurve der Tipper (Punkte bzw. Platzierung, Vergleich von zwei Tippern) wird jetzt wie die Liga-Fieberkurve im Browser mit Chart.js gezeichnet (`addon/tipp/lmo-tippfieber.php`) und ist damit scharf, skalierbar und mit Tooltips. Für die Kurven wird keine GD-Bibliothek mehr benötigt.
* Designeditor:
  * `lmo-style.php` und `lmo-style-nc.php` laden die `init.php` mit `require_once` (Voraussetzung für die Live-Vorschau).
  * Texte nutzen die LMO-Sprachverwaltung (`$text['design'][n]`) mit englischem Fallback.
* Hilfe:
  * Systemvoraussetzungen korrigiert (Sodium wird nicht benötigt, OpenSSL nur für SMTP mit TLS/SSL; Zip, mbstring und Schreibrechte ergänzt).
  * Installation (Rechte), Installation (neue Verzeichnisse/Rechte), Optionen (E-Mail-Versand, Designeditor), Dateifunktionen, Tippspiel (Mailversand, Platzhalter `[pass]`, Tipperdatei) überarbeitet.
  * Hilfe "Einstiegsinformationen": Kapitel "3 Installation" und "4 Updateinstallation" getrennt, Hinweise zu Zugriffsrechten und zum Löschen des Installationsordners ergänzt. Hilfe "Tippspiel" um den Abschnitt "Tipps nachtragen" erweitert.
* PHP und Quelltext:
  * Mindestanforderung des Webservers ist jetzt PHP 8.2 (`composer.json`, Installer, README und Hilfe angepasst), da einige Funktionen im LMO erst ab dieser Version laufen.
  * PHP-Anforderungen: Der LMO und jedes Addon beschreiben ihre benötigten (`require`) und optionalen (`suggest`) PHP-Erweiterungen in einer `composer.json` (`addon/<name>/composer.json`). Im Adminbereich erscheint eine Meldung, wenn eine benötigte Erweiterung nicht geladen ist oder die PHP-Version nicht reicht; unter Optionen gibt es die Seite "PHP-Anforderungen" mit einer Übersicht.
  * PHP-8-Anpassungen: `strpos`/`strstr` → `str_contains`, `set_file_buffer` → `stream_set_write_buffer`, CSV-Funktionen mit Escape-Zeichen im Spieler-Addon.
  * Alle Dateien auf UTF-8 umgestellt und der Quelltext (alle `*.php` außer `includes/`) einheitlich formatiert (PSR-12: 4 Leerzeichen, kurze Array-Syntax, einfache Anführungszeichen).
* Seitenquelltextausgabe der beiden Datein lmo-savehtml.php und lmo-savehtml1.php verbessert. Außerdem den Tabellen der beiden Seiten runde Ecken verpasst.
* E-Mail-Versand:
  * Optionen: Der Hinweistext zu HTTPS beim E-Mail-Versand bricht um und verbreitert die Tabelle nicht mehr.
  * Download: Der Versand von Ligadateien per E-Mail öffnet kein Popup-Fenster mehr. Das Ergebnis ("Versand erfolgreich" bzw. die Fehlermeldung mit Details) erscheint direkt neben dem Eintrag in der Liste (ohne JavaScript bzw. `fetch` bleibt das bisherige Fenster als Rückfall).
  * Download: Der Versand von Ligadateien per E-Mail ist durch ein Sitzungs-Token gegen Fremdaufrufe (CSRF) geschützt.
  * E-Mail-Einstellungen: Neues Feld "Absendername" für den Anzeigenamen des Absenders (statt fest "LMO") in allen E-Mails des LMO und in der Testmail.
* Mannschaften: Die Vereins-URL darf ohne "https://" eingegeben werden ("www.beispiel.de"); sie wird beim Speichern und bei der Ausgabe ergänzt. Gefährliche Adressen wie "javascript:" werden verworfen.
* Statistik: Ungültige Mannschaftsnummern in `stat1`/`stat2` (z. B. von Crawlern) werden verworfen und erzeugen keine PHP-Warnungen mehr.
* Ligen, deren Dateiname Zeichen wie `+`, `&`, `#`, `%` oder Sonderzeichen enthält, lassen sich jetzt öffnen (Liste im Admin, Besucheransicht, alle Links innerhalb der Liga). Die Dateinamen in den Links wurden bisher nicht URL-kodiert, ein `+` wurde dadurch als Leerzeichen gelesen ("keine passenden Ligen gefunden"). Neue Funktion `lmo_url_path()`.
* Icons:
  * Alle Icons von GIF/PNG auf SVG umgestellt (`img/`, `img/viewer/`, `img/spieler/`), Viewer-Optionen verwenden `tabelle.svg`, `bericht.svg` und `notiz.svg`. Neue Flaggen für Ukrainisch und Türkisch (SVG).
  * Viewer: Die Symbole für Spielbericht, Tabelle und Notiz sind einheitlich 20 px hoch.
* Zeitzone: Es gilt die konfigurierte Zeitzone, sonst die des Servers, sonst Europe/Berlin. Ungültige Namen werden verworfen.
* Spielerstatistik: Sortierrichtung ist wählbar. Viewer-Addon auf Version 4.1.1.
* Mini-Addon: HTML-Titel angepasst, der Rückfall auf das Template `standard.tpl.php` entfällt.
* `gpl.txt` heißt jetzt `license.txt`; `.htaccess` angepasst. Copyright 1997-2026.
* Tippspiel-Tabelle: Die Legende unter der Tabelle (Grundeinstellung "Legende unter der Tabelle anzeigen") wird jetzt auch in der Tipp-Tabelle ("so würde die Tabelle mit Deinen Tipps aussehen") angezeigt (`addon/tipp/lmo-tipptabelle.php`).
* Tippspiel, Tippmodus "Tendenz": Die Optionen unter "Punkteverteilung" zeigen nur noch die passenden Felder (Punkte für richtige Tendenz, Bonus für Unentschieden, n. V./i. E., grüner Tisch) statt der ausgegrauten Ergebnis-Felder. Neue Einstellung `rtendenznur` (Punkte für eine richtige Tendenz, Vorgabe 1 wie bisher; fehlt sie in einer älteren `config/tipp/cfg.txt`, gilt 1). Die Wertung (`lmo-tippcalcpkt.php`) und die Fußzeile (`lmo-tippfusszeile.php`) verwenden den Wert. Die Tippregeln (`tippregeln.php`) zeigen im Tendenz-Modus nur die Karte "Tendenz richtig" mit einem erklärenden Text (Deutsch, English, Français, Nederlands, Español, Italiano; die Übersetzungen sind nicht von Muttersprachlern geprüft).
* Tippregeln: Die Karten "Bonus für richtigen Unentschieden-Tipp" und "Jokermultiplikator" waren vertauscht (jeweils von der anderen Einstellung abhängig). Der Bonus wird jetzt bei Bonus > 0 gezeigt, der Joker bei aktiviertem Jokertipp.
* Tippspiel-Optionen: JavaScript-Fehler beim Wechsel des Tippmodus behoben (`moduschange()` griff auf Felder anderer Seiten zu).
* Installationsvorlage `install/config/tipp/cfg.txt`: Die Vorgaben "Bonus für richtigen Unentschieden-Tipp" (`rremis`) sowie "bei Entscheidung n. V./i. E. Unentschieden-Tipp richtig" (`entscheidungnv`, `entscheidungie`) sind bei Neuinstallationen aus (0).
* Tippspiel-Sprachdateien: Text 125 (Spalte "%" der Tipp-Wertung) lautet jetzt "Spieltipp richtig: in Prozent (%)"; in den 13 anderen Sprachen angepasst, `lmo-tippwert.php` hängt kein " %" mehr an (Übersetzungen nicht von Muttersprachlern geprüft).
* Tippspiel, Wertung im Tippmodus "Tendenz": Die Spalte "Sp%" zeigt hinter dem Wert ein Prozentzeichen (z. B. "34.19 %"); im Ergebnis-Modus (Punkte pro Spiel) bleibt sie ohne (`addon/tipp/lmo-tippwert.php`).
* Tippspiel, Wertung: Die Spalten "GS", "Sp%"/"SpØ" und "TR" sind durch einen größeren Abstand und eine feine Trennlinie voneinander abgesetzt, die Zahlen bleiben rechtsbündig (`addon/tipp/lmo-tippwert.php`).
* Tippspiel, Wertung (Punktestand): Neues Design der Tabelle. Hellere Kopfzeile ohne Farbfläche, feine Trennlinien statt Rahmen, und die Punkte werden zusätzlich als Balken im Verhältnis zur höchsten Punktzahl dargestellt (die Plätze 1 bis 3 mit kräftigerem Balken). Die Hervorhebungen der Plätze (Meister, CL usw.) bleiben erhalten. Auf dem Smartphone passt die Tabelle in die Breite (Balken ausgeblendet, sonst seitlich scrollbar). Gilt auch für die Teamwertung (`addon/tipp/lmo-tippwert.php`).
* Tippspiel, Tippeinsicht: Neues Design. Die Tipps stehen in farbigen Feldern (grün = Ergebnis richtig, blau = ein Tor richtig, gelb = Tendenz richtig, grau = falsch, roter Rahmen = Joker-Tipp), die Punkte als Badge, die eigene Zeile ist hervorgehoben und die Fußzeilen "getippte Tendenzen" und "Ø-Tipp" sind dezenter. Unter der Tabelle erklärt eine Legende die Farben (neue Sprachtexte 415-419 in allen 14 Tippspiel-Sprachdateien, Übersetzungen nicht von Muttersprachlern geprüft).
* Tippspiel, Wertung (Punktestand): Alle Spalten (außer Platz, Trend und Name) sind jetzt durch eine feine Trennlinie voneinander abgegrenzt, nicht mehr nur GS, Sp% und TR.
* Viewer: Bei KO-Ligen führt das Tabellensymbol jeder Spielzeile jetzt zur Runde (Ergebnisansicht), da es für Pokalligen keine Tabelle gibt. Der Hinweis zu KO-Runden in Schritt 2 der Viewer-Konfiguration (`lang/viewer/`, Text 051, 14 Sprachen) ist entschärft: Es werden nur Spiele mit feststehenden Mannschaften angezeigt, Runden ohne Paarungen erscheinen nach der Auslosung bzw. Eintragung.
* Spielerstatistik: Gibt es ein Vereinslogo, zeigt die Spalte "Verein" nur noch das Logo (der Vereinsname steht im Tooltip), wie im alten Addon. Ohne Logo erscheint weiter der Vereinsname.
* Ligalogos (`img/liga/`): Neue zentrale Suche `HTML_ligaIcon()` in `addon/classlib/html_output.php`. Sie probiert zuerst den Dateinamen der Ligadatei (ohne `.l98`) und danach den Liganamen ohne Saison (z. B. `1FussballBundesliga.svg`), jeweils mit den üblichen Schreibweisen. Ligaliste, Mini-Addon und Vereinsplan nutzen dieselbe Suche. Im Mini-Addon wurde bisher der Dateiname mit `.l98` gesucht, Logos nach dem Dateinamen wurden dort nicht gefunden.
* Sprachauswahl (Flaggen) im Adminbereich und in der Besucheransicht: Die Flaggen werden jetzt alphabetisch von A bis Z nach den Sprachdateien (`lang/lang-*.txt`) ausgegeben. Bisher bestimmte die Reihenfolge des Dateisystems die Ausgabe, sie konnte deshalb je nach Server unterschiedlich sein.
* Versionsnummern der Addons: Einzige Quelle ist jetzt das Feld `version` in der `composer.json` des Addons. Neue Funktion `lmo_addon_version()` (`addon/classlib/functions.php`) liest sie. Die Kern-Addons classlib (2.8.0), mini, spieler, ticker, tipp und viewer (je 4.2.0) haben dafür eine eigene `composer.json` bekommen und erscheinen dadurch auch unter Administration › Optionen › PHP-Voraussetzungen. `CLASSLIB_VERSION_NR` und `VIEWER_VERSION_NR` lesen ihre Nummer aus der `composer.json`, statt sie im Code festzuschreiben.
* Getestet unter PHP 8.6 (inklusive PHPMailer). Es wurden keine Fehler gefunden, was aber nicht heißt, dass keine Fehler vorhanden sind. Fehler bitte im Forum oder in der GitHub-Repository melden.
* Addons: Die `composer.json` von classlib, spieler, tipp, viewer und History nennen jetzt auch die benötigten PHP-Erweiterungen (`mbstring`, `json`, `ctype`; optional `gd` und `zip`), sie werden unter Administration › Optionen › PHP-Voraussetzungen angezeigt.
* HTML: Das veraltete Element `<acronym>` (in HTML5 entfernt) ist überall durch `<abbr>` ersetzt (Kern, Addons, Sprachdateien, Vorlagen und die zugehörigen CSS-Regeln). Die Anzeige bleibt gleich.

### Deprecated

### Removed
* `js/jquery.marquee.min.js` (ersetzt durch `js/ticker.js`).
* `lmo-adminjavascript.php` entfernt (ungenutzte alte Kopie von `js/admin.js.php`).
* Installer: Die vier Bilder zum Setzen der Rechte im FTP-Programm (`install/img/*_manual_chmod.png`, rund 280 KB) entfallen. Die Erklärung als Text bleibt.
* Ungenutzte Bilder in `img/`: `manual_chmod.png`, `manual_copy.png`, `plus.svg`, `minus.svg`.
* Alte GD-Fieberkurven:
  * `addon/tipp/lmo-tipppaintgraph.php`: GD-Grafik der Tipper-Fieberkurve, ersetzt durch Chart.js in `lmo-tippfieber.php`.
  * `lmo-paintgraph.php`: alte GD-Fieberkurve der Liga, wurde seit der Umstellung auf Chart.js (`lmo-showgraph.php`) nicht mehr aufgerufen.
* Nicht mehr benötigt: `includes/FTP.php`, `includes/Socket.php`, `install/addon/tipp/lmo-tippauth.txt`, `addon/classlib/classes/pdf/` (alte ezPDF-Bibliothek), `css/bootstrap.min.css`, `js/bootstrap.min.js`, `lang/translate.php`, `js/colorpicker.js` (vom neuen Designeditor nicht mehr verwendet), die Grafiken `*_manual_copy.png`, `help/media/attention.gif` sowie die alten GIF/PNG-Icons.
* `includes/Lite.php` und `includes/LiteOutput.php` (Cache_Lite): wurden nirgends eingebunden und laufen mit PHP 8 nicht (entfernte Funktion `set_magic_quotes_runtime`).

### Fixed
* Adminbereich: Auf den Seiten Spielerstatistik (`st=-4`), Spieltage (`st=-10`) und Anzeige (`st=-3`) wurde der Spieltag auf 1 zurückgesetzt. Dadurch war im Untermenü weiterhin "Ergebnisse" als aktiv markiert, und Formulare wie das "+" beim Spieler hinzufügen sprangen danach zur Ergebniseingabe zurück. Die Werte sind im Admin-Bereich wieder erlaubt, in der Besucheransicht werden sie weiterhin auf 1 gesetzt.
* Neue Liga erstellen: Der Spielplan einer vorhandenen Liga wurde als Vorlage nicht übernommen (die Prüfung der Auswahl erwartete einen relativen statt des vollständigen Pfads). Die Vorlage wird wieder übernommen, der Zufalls-Spielplan war nicht betroffen.
* Translation-Tool (`lang/lmo-admintranslate.php`): Auch als angemeldeter Voll-Admin kam "Access denied", weil die Admin-Stufe aus der Session als Text ("2") strikt mit der Zahl 2 verglichen wurde. Die Stufe wird jetzt als Zahl geprüft; Zugriff haben weiterhin nur Voll-Admins.
* Translation-Tool: Beim Speichern behalten Einträge, die nicht im Formular gesendet wurden (z. B. durch die Suche ausgeblendet), ihre bisherige Übersetzung und werden nicht mehr mit dem Text der Grundsprache überschrieben. Schlüssel, die nur in der Zieldatei stehen, gehen nicht verloren; die Schlüssel unter 100 werden wieder dreistellig (`000=`) geschrieben.
* Anmeldung im Admin-Bereich: Die Warnung `session_regenerate_id(): Session ID cannot be regenerated after headers have already been sent` im PHP-Log nach jedem Login ist behoben. `lmoadmin.php` puffert die Ausgabe jetzt, damit die Session-ID beim Login (Schutz vor Session-Fixation) wirklich erneuert wird.
* PHP 8.4: Die veraltete Einstellung `session.use_trans_sid` (Anmeldung ohne Cookies) wird ab PHP 8.4 nicht mehr gesetzt. Nimmt der Browser keine Cookies an, bleibt die Anmeldung im Admin-Bereich nicht erhalten. Statt eines stillen Fehlschlags erscheint jetzt ein Hinweis auf der Anmeldeseite (in allen 14 Sprachen).
* Ungültige Eingaben und Ligen:
  * Ungültiger Spieltag in der URL (z.B. `st=404970874` von Bots) führte bei `action=results` zu einem Fatal Error in `lmo-showrestab.php`. `st` wird jetzt beim Einlesen der Liga in eine Zahl umgewandelt und auf die Zahl der Spieltage begrenzt (Werte 0, -1 und -2 bleiben für Admin-Bereich und Tipp-Addon erlaubt); zusätzlich prüft `lmo-showrestab.php` den Eintrag, bevor darauf zugegriffen wird.
  * Ungültiger Parameter `endtab` (z.B. `endtab=99999` oder `endtab=abc`) ließ die Tabellenberechnung über nicht vorhandene Spieltage laufen (viele PHP-Warnungen, hoher Speicher- und Zeitbedarf, leere Seite). Er wird jetzt auf 1 bis zur Spieltagzahl begrenzt; ungültige Werte wirken wie keine Angabe.
  * Ungültige oder nicht vorhandene Ligen (`lmo-openfile.php`) und Unterverzeichnisse (`lmo-dirlist.php`) erzeugen keine Warnungen mehr.
  * Ligaliste: Sortierung nach Spieltag/Runde (`liga_sort=aktueller_spieltag`) erzeugte die Warnung "Undefined array key" und funktioniert jetzt (`lmo-dirlist.php`); unbekannte Sortierwerte werden ignoriert.
* K.-o.-Ligen mit 128 Teams (z.B. DFB-Pokal-Saisons mit 7 Runden): Der Spielplan einer Mannschaft (`lmo-showkoprogram.php`) meldete je Runde „Undefined array key 64“, weil die Spielarrays je Runde nur 64 statt 65 Einträge hatten (`lmo-openfile.php`).
* Sprachauswahl: Für Slowenisch wurde die Flagge der Slowakei angezeigt, jetzt ist es die slowenische.
* `includes/IT.php`: Ein leeres Template (z. B. während eines Uploads) führte unter PHP 8 zu einem Abbruch (`fread(): Argument #2 ($length) must be greater than 0`).
* PDF-Klassenbibliothek (`Cpdf.php`): Die Aufrufe von `imagedestroy()` beim Einlesen von PNG-Bildern mit Transparenz entfallen. Seit PHP 8.0 sind GD-Bilder Objekte und werden automatisch freigegeben; ab PHP 8.5 ist `imagedestroy()` veraltet und würde Deprecated-Meldungen erzeugen.
* Tippspiel:
  * Die Tipp-Einsicht (`lmo-tippcalceinsicht.php`) meldete „Undefined variable `$anzsp`/`$anzst`“ bzw. „Undefined array key“, wenn die Ligadaten nicht geladen waren. Die Ligadaten werden jetzt bei Bedarf nachgeladen und die Werte mit Standardwerten vorbelegt.
  * Auf der Gesamtwertung ("Gesamt" unter "Punktestände anschauen") fehlte die Navigationsleiste mit dem Link zurück zur Übersicht, weil `$todo` ohne Liga-Datei zurückgesetzt wurde (`lmo-tippmain.php`, `lmo-tippauth.php`, `lmo-tippmenu.php`).
  * Fieberkurve im Tippspiel: Warnung "Undefined variable $stat1" behoben (`lmo-tippcalcgraph.php`). Dabei wird wieder der angemeldete Tipper vorausgewählt, wenn noch keine Kurve gewählt wurde.
  * Undefinierte Variablen in den Fieberkurven (`$anztipper`, `$tippernick`) und in Tabellen ohne Tipper (`$tab0`); die Schutzzeile der Tipperdatei wird in E-Mail, Auswertung und Teams übersprungen; ungültige Ligen führen nicht mehr zu Warnungen.
  * Tippspiel (Tippabgabe in Ligen): Warnungen "Undefined variable $n" und "Uninitialized string offset" beim Spielbericht-Link behoben (`lmo-tippeditliga.php`).
  * Hat ein Tipper für eine Liga keine Tipp-Datei, gibt es keine Warnung (`fopen`) und keinen Abbruch mehr.
  * Warnungen "Undefined variable $platz1" in der Wertung (Spieltag 1 und Gesamtwertung), wenn keine Vergleichsplatzierung berechnet wurde; der Platzierungspfeil entfällt dann (`lmo-tippwert.php`).
  * Tippspiel-Menü: Warnung "Undefined variable $st", wenn noch keine Liga geladen ist (`lmo-tippmenu.php`).
* Smartphone: Team-Icons im SVG-Format wurden bei schmalen Bildschirmen auf volle Spaltenbreite vergrößert. Sie behalten jetzt ihre eingestellte Höhe.
* Teamvergleich-Addon: In der Ergebnisansicht (`lmo-showresults.php`) wurde die Include-Datei des Spielplans geladen, dadurch fehlten die Teamnamen im Link. Es wird jetzt `lmo-showresults.inc.php` eingebunden.
* Admin-Passwörter werden beim Login automatisch auf Argon2id/BCrypt umgestellt und in der Userverwaltung gehasht. Tipper-Passwörter werden als Hash gespeichert; der Platzhalter `[pass]` in Mails verschickt einen Link zum Zurücksetzen.
* Viewer: `$all_teams` wird initialisiert.
* Hilfe: Der Parameter des Mini-Addons heißt `mini_template` (in allen 5 Hilfesprachen berichtigt).
* Adminbereich: `todo=pdfoptions` ohne installiertes PDF-Addon bricht nicht mehr mit einem Fatal Error ab (`lmo-adminmain.php`).
* KO-Spielplan: Warnungen "Undefined variable $dumn1/$dumn2", wenn die Spieltermine nicht angezeigt werden (`lmo-showkoprogram.php`).
* Tippspiel-Fieberkurve: Hat ein Tipper an einem Spieltag keinen Tipp abgegeben, läuft die Kurve "Punktzahl Spieltag" jetzt mit 0 Punkten durch, statt unterbrochen zu werden. In der Platzierung (Spieltagswertung und Σ) wird der Tipper an diesem Spieltag mit 0 Punkten eingeordnet. Zukünftige, noch nicht gewertete Spieltage bleiben leer (`addon/tipp/lmo-tippfieber.php`, `lmo-tippcalcgraph.php`).
* Tippspiel-Fieberkurve: Fatal Error "Unsupported operand types: string + int" in den Ansichten mit Gesamtplatzierung (Σ), wenn ein Tipper einen Spieltag ohne Tipp hat (`addon/tipp/lmo-tippcalcgraph.php`).
* Tippspiel, PHP 8 Rechenwege: Zähler und Summen werden nicht mehr mit leeren Strings berechnet (TypeError bzw. Deprecated "Increment on non-alphanumeric string"). Betrifft die Tipp-Tabelle mit Untergruppen (`lmo-tippcalctable1.php`), die Spieltagssieger in den Fieberkurven (`lmo-tippcalcgraph.php`), die Teamzähler (`lmo-tippcheckteam.php`, `lmo-tippnewteams.php`) sowie Integer-Casts bei Werten aus den Auswertungsdateien (`lmo-tippcalcwert.php`, `lmo-tippcalcwertteam.php`, `lmo-tippcalcwertverein.php`, `lmo-tippdir.php`, `lmo-tippnewdir.php`, `lmo-tippopenfileviewer.php`). `lmo-tippcalcwert.php`: Warnung bei nicht angemeldetem Besucher behoben.
* Tippspiel, Wertung: Warnung "A non-numeric value encountered" (`lmo-tippcalcwert.php` Zeile 252) und falsche Sortierung/Anzeige, wenn die Quote (Prozent bzw. Punkte pro Spiel) 1000 oder mehr beträgt, z. B. bei Auswertungen aus einem anderen Tippmodus. Die Quote wurde mit Tausendertrennzeichen formatiert ("1,200.00") und danach weiterberechnet (`lmo-tippcalcwert.php`, `lmo-tippcalcwertteam.php`, `lmo-tippcalcwertverein.php`, `lmo-tippcalctable.php`, `lmo-tippcalctable1.php`).
* Viewer-Konfiguration: In Schritt 3 wurden die Mannschaften der falschen Liga angezeigt, wenn in Schritt 2 nicht die erste Liga der Liste ausgewählt wurde (es wurde die laufende Nummer der Auswahl statt der angehakten Liga verwendet).
* Spielerstatistik: Die Spalten „Verein" und „Spielerlink" werden jetzt unabhängig von der Anzeigesprache erkannt (Bezeichnung in jeder vorhandenen Sprache gültig). Bisher funktionierten Vereinswappen, Dropdown und Spielerlinks nur, wenn die Seite in der Sprache angezeigt wurde, in der die Spalte angelegt wurde.
* Tippspiel, Wertung: Warnungen `Undefined variable $tipppunktegesamt` und `foreach() argument must be of type array|object, null given` (`lmo-tippwert.php`), wenn für die Liga noch keine Auswertungsdatei existiert. Die Punktebalken der neuen Wertungstabelle werden jetzt nur berechnet, wenn Punktzahlen vorhanden sind.

### Security
* Der Installer ist nach der Installation gesperrt (nur in der laufenden Installation oder für den angemeldeten Voll-Admin erreichbar); Pfad und URL werden geprüft und beim Schreiben von `config/init-parameters.php` korrekt maskiert.
* Designeditor:
  * Die Werte des Designeditors werden beim Speichern serverseitig geprüft (Farben, Rand, Schriftart, Schriftgröße). Ungültige Eingaben werden ignoriert und können die `cfg.txt` bzw. das Stylesheet nicht mehr beschädigen.
  * Die Schnittstellen der Live-Vorschau (`lmo-designcss.php`, `lmo-designstore.php`) antworten nur dem angemeldeten Voll-Admin und nur auf POST, `lmo-designstore.php` zusätzlich mit Sitzungs-Token.
* Die Tipperdatei ist als PHP-Datei mit `exit`-Schutzzeile angelegt und kann nicht mehr im Klartext über den Browser abgerufen werden.
* Schutz vor Angriffen (XSS, Pfad-Traversal):
  * Cross Site Scripting/XSS Lücke geschlossen
  * Der Parameter `subdir` wird Pfadteil für Pfadteil geprüft (Pfad-Traversal, z. B. `...././/`, war bisher umgehbar).
  * `lmouserlang` und `deflang` werden gegen die vorhandenen Sprachen geprüft, bevor sie in Dateipfade einfließen.
  * Eingaben werden gegen XSS gefiltert (Tags, Klammern, Anführungszeichen, `javascript`, `autofocus`), Versuche werden protokolliert.
  * `.htaccess`: Anfragen mit `<` oder `>` in URL oder Query werden mit 403 beantwortet, `AcceptPathInfo Off` verhindert Aufrufe wie `lmo.php/<script>`, `.ver`-Dateien sind gesperrt.
* Die Session-Standardwerte (`lmouserok` u. a.) werden in `init.php` immer gesetzt.
* "Tipps nachtragen" ist nur für den Voll-Admin erreichbar, Speichern nur mit Sitzungs-Token (CSRF-Schutz), Liga-Dateiname und Nickname werden geprüft. Das Protokoll ist eine PHP-Datei mit `exit`-Schutzzeile.
* Härtung von Besucher- und Adminseiten (Eingabeprüfung):
  * Array-Werte in Request-Parametern (`file`, `subdir`, `action`, `todo`, `lmouserlang` u. a.) werden zentral in `init.php` ignoriert; `PHP_SELF` wird zentral maskiert. Ungültige Werte für Spieltag (`st`) und Kalender (`cal`) führen nicht mehr zu Fehlern.
  * Admin: Ligen löschen, hochladen und neu anlegen akzeptieren nur noch gültige `.l98`-Dateien im Ligaverzeichnis (kein Pfad-Traversal); Löschen von Ligen und Tippern nur mit Sitzungs-Token (CSRF). Die Benutzerverwaltung prüft Namen, Rang und doppelte Einträge und ist durch ein Sitzungs-Token geschützt, der Haupt-Admin kann nicht gelöscht oder herabgestuft werden. Nach dem Login wird die Sitzungs-ID erneuert (Admin und Tippspiel).
  * Liga-Dateien: Beim Speichern werden Zeilenumbrüche und Steuerzeichen aus Werten entfernt (keine Einschleusung von Zeilen oder Abschnitten in `.l98`-Dateien). Beim Lesen werden Anzahl Teams, Runden und Spiele begrenzt und nicht numerische Tore als "kein Ergebnis" behandelt (beschädigte Dateien können den Server nicht mehr überlasten).
  * Admin-Optionen, Grunddaten, Ergebnisse, Teams und Spieltagsverschiebung prüfen alle Eingaben serverseitig (Zeit, Zeitzone, Sprache, Sortierung, Zahlenbereiche); Ausgaben werden maskiert.
  * Tippspiel: Ligenauswahl der Tipper wird gefiltert (Pfad-Traversal bei "Neue/Löschen Ligen"), Fieberkurve und Admin-Seiten prüfen Parameter, das Löschen eines Tippers entfernt nur noch dessen eigene Tippdateien.
  * Tippspiel-Tabelle: Die URL-Parameter `nick` und `tabtype` werden geprüft (kein Skript-Code in den Links, kein Pfad im Tippernamen, `tabtype` nur 0 bis 4); der Tippername wird in den Links URL-kodiert und in der Überschrift maskiert. Tippfehler `&ampnick` korrigiert.
  * Classlib: `?clibd=1` (Debugausgabe) nur noch für den Voll-Admin; `writeFile()` entfernt Zeilenumbrüche aus Schlüsseln und Werten.
  * Addons: Viewer (4.2.0), Ticker, Spielerstatistik und Mini-Addons maskieren Ausgaben und prüfen Parameter.
* Tippspiel-Registrierungsmail: Der Login-Link enthält das Passwort nicht mehr (steht nur im Mailtext); das Login-Formular füllt das Passwortfeld nicht mehr vor.

***
## [4.1.4] - 2024-10-20

_Hier hätten wir die Changelogs für 4.1.4._

### Added
* Grundeinstellung des LMO's geändert. Die Mindestanforderung des Webservers beträgt PHP 7.4.xxx - besser wäre einer größer 8.0.0
* Erstellung eines KO-Turniers mit 24 Teams möglich (neuer UEFA Modus Champions League, Europa League)
* Erstellung eines Rückrundenspielplans in einer Liga hinzugefügt (thx [DwB](https://github.com/babbisch) and [webfalter](https://github.com/webfalter) for help)
* Playoff Modus kann nun bei KO-Turnieren besser dargestellt und eingestellt werden ([Preview](https://www.vest-sport.de/forum/viewtopic.php?p=833#p833)).
* ICS calendar addon: optional hooks in the core (league option `icsT`, link in the table, switch in the basic settings). They are only active if `addon/ics/lmo-ics.php` exists.
* Team comparison addon: the core now contains the hooks (league option `stats`, switch in the basic settings, admin menu entry and `todo=stats`). They are only active if `addon/stats/` exists; the addon no longer has to replace core files. The icon also appears in the tipp game (tipp viewer, league view).
* Prediction game: the ranking of the whole season now shows arrows for the change of the place since the last matchday (before this only for a selected matchday) (`lmo-tippwert.php`).


### Changed
* Pop-Up Kalender im Admin Backend auf Mehrsprachig geändert (war vorher fest auf deutsch)
* TabSprünge bei Eingabe von Daten in KO-Turnieren nach Hinweis von DwB optimiert.
* Verwendung von [PHPMailer()](https://github.com/PHPMailer/PHPMailer) anstelle von [mail()](https://www.php.net/manual/de/function.mail.php)
* Sprachdateien aktualisiert (doppelte entfernt bzw. in neue Bezeichnung geändert)
* Die Flaggen der Sprachauswahl geändert (GIF -> SVG)
* Ticker Addon nun mit JQuery-Plugin anstelle von eigenem JS >>by [DwB](https://github.com/babbisch)


### Deprecated
* utf8_decode() entfernt (mit PHP 8.2.xx deprecated) stattdessen iconv()



### Removed
* `includes/Lite.php` and `includes/LiteOutput.php` (Cache_Lite): never included anywhere and not working with PHP 8 (removed function `set_magic_quotes_runtime`).


### Fixed
* Team comparison addon: the results view (`lmo-showresults.php`) loaded the include file of the schedule, so the team names were missing in the link. It now loads `lmo-showresults.inc.php`.
* Fehler in der Ligastatistik [gefixt](https://github.com/liga-manager-online/lmo_core/issues/18). Thx DwB
* null-Zugriff vermeiden [#9](https://github.com/liga-manager-online/lmo_core/pull/9) (thx tombrain)
* Vermeinden von outOfIndex-Zugriff in liga.class mit Handsortierung [#10](https://github.com/liga-manager-online/lmo_core/pull/10) (thx tombrain)
* Message für Tipp-Reminder wird als 0 vorbelegt. [#12](https://github.com/liga-manager-online/lmo_core/pull/12)
* PHP-Warnings im Addon Tippspiel [#13](https://github.com/liga-manager-online/lmo_core/issues/13) >>thx [DwB](https://github.com/babbisch)
* Fehler, wenn Passwörter Sonderzeichen wie '@!$' enthalten und diese dann in cfg-Dateien gespeichert werden (z.B. in einem FTP Zugang eines Addons). >>thx [DwB](https://github.com/babbisch)
* diverse Fehler im Addon Tippspiel gefixt (Dank an alle Helfer)
* Help: the parameter of the mini addon is called `mini_template` (corrected in all 5 help languages).
* Prediction game: no warning (`fopen`) and no abort any more if a tipper has no tip file for a league.
* Admin area: `todo=pdfoptions` without the PDF addon installed no longer ends in a fatal error (`lmo-adminmain.php`).
* Prediction game: warnings "Undefined variable $platz1" in the ranking (matchday 1 and overall ranking) when no previous ranking was calculated; the rank arrow is omitted then (`lmo-tippwert.php`).
* Prediction game menu: warning "Undefined variable $st" if no league has been loaded yet (`lmo-tippmenu.php`).
* KO program: warnings "Undefined variable $dumn1/$dumn2" if the match dates are not shown (`lmo-showkoprogram.php`).


### Security


***
## [4.1.2] - 2023-10-26

_Hier hätten wir die Changelogs für 4.1.2.
Wenn ich Sie mir alle gemerkt hätte, deswegen nur ein Auszug_

### Added

### Changed
* Wechselnde Ausgabe der Heimmannschaft in Best-of-3-, Best-of-5- oder Best-of-7-Playoff-Spielen.
* Bosnische und kroatische Sprachdateien hinzugefügt (thx franjo)

### Deprecated

### Removed

### Fixed
* Sprachdateien aktualisiert bzw. geändert
* weitere Fehler im Addon Tippspiel gefixt (leider immer noch nicht fehlerfrei)
* [Fix](https://www.vest-sport.de/forum/viewtopic.php?p=779): Fehler beim erstellen einer NICHT STANDARD Liga

### Security


***
***
# League Manager Online (classic design) Change Log (english)
__All significant changes to the LMO PHP script are documented in this file.__

## [4.2.0] - 2027-01-01

### Added
* Graphics: The last GIF graphics have been replaced by scalable SVG graphics. The arrows (number fields, tips) and the calendar icon in the admin area each use a single SVG file (`lmo-arrow-up.svg`, `lmo-arrow-down.svg`, `lmo-calendar.svg`); colour and hover effect are done with CSS (`a.lmo-icon` in `lmo-style.php`), the JavaScript for swapping images is no longer needed. The player statistics icons (`img/spieler/*.svg`) are looked up before `.png` and `.gif`; custom icons in those formats still work. The checkerboard of the colour picker ("no colour") and the sort arrows are rendered with CSS or SVG.
* E-mail sending:
  * On connection or login errors the test mail message clearly names the settings to check (new text `033` in `lang/smtp/`, 14 languages).
  * Sending emails via SMTP: New ‘Email Sending’ section in the options (full admin only) with server, port, encryption (none/STARTTLS/SSL), username, password and sender address, as well as a ‘Send test email’ button. The password is stored in encrypted form in `config/smtp/`; a message appears when accessed via HTTP. Language files in `lang/smtp/` (14 languages).
  * PHPMailer 7.2.0 for all LMO emails (leagues via email, prediction game registration, account activation, newsletters, reminders, password reset emails). If SMTP is configured and sending fails, PHP’s `mail()` function is used as a fallback.
* Design editor:
  * League statistics: the streaks (won, unbeaten, draw, winless, lost) have their own colours, set in the design editor (tab "Table", section "Streaks in the league statistics", and in the tab "Dark"). They are no longer tied to the table markings (new CSS classes `lmoSerieGewonnen`, `lmoSerieUngeschlagen`, `lmoSerieUnentschieden`, `lmoSerieSieglos`, `lmoSerieVerloren`, variables `lmo_serie_background1-5`, `lmo_serie_color1-5`). Existing installations take over the previous table colours on first call, so the appearance stays unchanged at first. For this the live preview of the design editor has a new view "League statistics" (it switches there automatically when a streak colour field is clicked; a click on a streak cell opens the matching colour field).
  * New design editor: all sections as tabs within a single form, clickable live preview using a real league (view and width selectable), colour schemes (9 main colours, dark mode, custom colours via palette and hex input), contrast warning, saved designs (`config/design/`), export/import as JSON, default values and ‘Discard’ option. Language files in `lang/design/` (14 languages).
  * The page background can be set (tab "Outer frame", `lmo_page_background1`, and tab "Dark", `lmo_dark_page_background1`). Empty = as before. The colour only applies to LMO's own pages (templates `*-komplett.tpl.php` and the admin area, `<body class="lmo-page">`), not to pages that embed the LMO. Custom complete templates need the class `lmo-page` on the `<body>` for this.
  * When switching tabs, the live preview automatically shows a suitable view (table, tournament league, cross table, dark view).
  * New tab "Dark" with the colours of the dark view (background, text, border, heading, table header, links, forms, icon background and optionally the table and tournament colours). The live preview has a "Light/Dark" view. The dark colours are no longer hard-coded in `template/style.css` but generated from `config/cfg.txt` (`lmo_dark_*`); default values as before. Custom rules in `template/style.css` still take precedence.
* Installer: `install/install.php` is now available in all 14 languages of the LMO (new: Italian, Dutch, Portuguese, Norwegian, Hungarian, Czech, Romanian, Croatian, Bosnian, Slovenian). It starts in the browser language and falls back to English for unsupported languages.
* Table markings:
  * New category "Conference League participant/play-offs" (league option `EC`, own colour no. 9 in the design editor, CSS class `lmoTabelleConference`; also in the prediction game table and in the mini table add-on). Order from rank 1: champion, Champions League, CL qualifiers, Europa League, Conference League, relegation play-off, relegated. Older league files without `EC` are displayed unchanged. "Euroleague" is now called "Europa League" in the basic settings (same setting `UC`).
  * Every marking can get its own name per league (`nameCh`, `nameCL`, `nameCK`, `nameUC`, `nameEC`, `nameAR`, `nameAB`, empty = default text). With the new option "Show legend below the table" (`TabLegend`) the markings used in the league are shown with their names below the table. Default: off.
* PDF class library (R&OS pdf-php, `addon/classlib/classes/pdf/`) is now shipped with the LMO (approx. 1 MB, only the 14 standard fonts). The PDF, team comparison and club schedule add-ons need it and no longer have to bring their own copy. The entry in `addon/classlib/ini.php` stays commented out; every add-on includes the library itself.
* Dark mode:
  * Dark mode switch: in the templates `lmo-darkmode.tpl.php` and `lmo-darkmode-komplett.tpl.php` visitors switch in the header area (after the "Info" link) between automatic (system setting), light and dark; the choice is stored in the cookie `lmo_theme`. In the options (display) the switch can be shown/hidden and the default appearance set (`darkmode_switch`, `darkmode_default`). New template placeholders `<!--Themeklasse-->` and `<!--Themeschalter-->`, new CSS classes `lmo-theme-auto|light|dark`.
  * Dark mode (optional): the new templates `lmo-darkmode.tpl.php` and `lmo-darkmode-komplett.tpl.php` follow the visitor's system setting (`prefers-color-scheme`). Without these templates nothing changes.
* New multilingual help: Bootstrap interface with side menu and clickable, enlargeable graphics; complete content in German, English, Dutch, Spanish and French (language selected automatically by browser). All add-on pages, updated content (SMTP, design editor, enter tips retroactively, installation without FTP). The help is no longer part of the download (folder `help/` removed) but always available up to date at https://liga-manager-online.github.io/ (source: https://github.com/liga-manager-online/liga-manager-online.github.io). The links in the admin menu, in the installer and in the add-ons point there; the help requires an internet connection.
* Update check in the admin area: new "LMO update" page with version comparison, changelog and link to the forum announcement (`lmo-adminupdate.php`). The update URL is checked for reachability first.
* Prediction game:
  * New admin function "Enter tips retroactively" (full admin only). Under Prediction game → "Enter tips retroactively" the admin selects a league and a tipper and can enter or change that tipper's tips even after the matches have started or ended (time limit lifted for the admin only). Works for all league types (league, KO/tournament), both tip modes (result, tendency) and joker tips. The evaluation must be run again afterwards. Every entry is logged in `config/tipp/nachtrag.php` and shown in the admin menu.
  * New backup manager in the prediction game admin (full admin only, `lmo-admintippbackup.php`, `lmo-tippbackup.php`). Backs up the tips folder (path according to the prediction game options, not fixed `addon/tipp/tipps/`), the tipper file and the points rules (`config/tipp/cfg.txt`) as a ZIP with checksums in `config/tipp/backup/` (protected folder, random file names). Backups can be created, downloaded (`lmo-tippbackupdl.php`, with token), deleted and uploaded. Restoring with complete verification of the backup, preview, selection of the areas, two modes (add/overwrite or exact), confirmation word and automatic backup of the current state before overwriting. Optionally an automatic backup before every evaluation in the admin area with limited retention. Log of all actions with adjustable automatic deletion after X days and a button "Delete log". Requires the PHP extension Zip. Texts in `lang/tipp/` (14 languages, nl/es/fr/de/en translated), help extended.
  * The ranking of the whole season now shows arrows for the change of position since the last matchday (previously only with a selected matchday) (`lmo-tippwert.php`).
  * Tip views can also be created in the admin area for "All matchdays" (e.g. after restoring the tipper data).
* Tooltip for match reports and notes (mouseover, automatic positioning at the window edge) in results, schedule, KO view and prediction game pages.
* New translation tool `lang/lmo-admintranslate.php` (replaces `lang/translate.php`).
* Languages and language files:
  * New language files for viewer (7), player statistics (4) and prediction game (4), including Italian, Hungarian, Portuguese and Slovenian. Language texts for "Enter tips retroactively" in `lang/tipp/` (14 languages).
  * The page language is output as ISO code in `<html lang>`. The league type note now mentions dart and volleyball.
* Add-on connections in the core:
  * ICS calendar add-on: optional connection in the core (league option `icsT`, link in the table, switch in the basic settings). Only active if `addon/ics/lmo-ics.php` exists.
  * Team comparison add-on: the core now contains the connection (league option `stats`, switch in the basic settings, admin menu item and `todo=stats`). Only active if `addon/stats/` exists; the add-on no longer has to replace core files. The symbol also appears in the prediction game (tip viewer, league view).
  * Club schedule add-on: the core now contains the connection (admin menu item, `todo=vereinsplanoptions`, section in the league edit form and schedule creation when saving a league). Only active if `addon/vereinsplan/` exists; the add-on (from version 1.4.0) runs with PHP 8 and no longer has to replace core files.
* Responsive output for desktop, tablet and smartphone: the templates `lmo-standard.tpl.php` and `lmo-standard-komplett.tpl.php` are converted to HTML5 (classes `lmo-layout`, `lmo-header`, `lmo-nav`, `lmo-content`, `lmo-footer`). Table, results, schedule, calendar, cross table, KO views, league statistics, fever curve, prediction game and player statistics adapt to the screen width (line breaks, hiding less important columns, horizontally scrolling tables). The colours from the design editor are kept, the layout rules are in `template/style.css`. If the LMO is embedded in a custom page, its `<head>` must contain `<meta name="viewport" content="width=device-width, initial-scale=1">`.
* Missing league: if a league is requested that does not exist (deleted league, old link from a search engine), visitors are now redirected (302) to the most recently changed league instead of seeing an empty page. All other parameters of the request are kept, only the matchday is dropped. If the page was already sent (embedded in another page), the league is shown directly. Can be switched off in Options (`missingliga_redirect`, default on).

### Changed
* JavaScript, stylesheets and libraries:
  * JavaScript of the admin area (`js/admin.js.php`) and of the viewer addon (`js/viewer.js`) rewritten (modern JavaScript, same function names). The arrow-key control of the number fields, which only worked in the old Internet Explorer, is dropped. `lmofilename()` now handles all backslashes of a Windows path.
  * Table sorting (`js/sortable/sortabletable.js`, `js/sortable/limSortFunctions.js`, used in the league list and in the tipper administration) rewritten (modern JavaScript, same interface, same sort types, same appearance). The old code from 2003/2004 with Internet Explorer support is removed.
  * Chart.js (`js/chart.js`, league fever curve and prediction game curves) updated from 4.3.2 to 4.6.3. The charts look unchanged.
  * Stylesheets: obsolete or ineffective declarations removed (`-moz-border-radius` in the popup, `-webkit-overflow-scrolling`), `word-wrap` replaced by `overflow-wrap`. The appearance is unchanged.
  * Ticker addon: the scrolling text no longer needs jQuery or the jQuery marquee plugin but uses the new `js/ticker.js` (same appearance and speed, setting still via `data-duration`).
* Dark mode: the texts in the options, at the switch for visitors and in the "Dark" tab of the design editor are now translated into all 14 languages (previously English in 12 languages).
* Update and installer:
  * Update: for every update the complete new LMO including the folder `install` must be uploaded and the update installation (`install/install.php`) carried out. The note is in the help (5 languages) and in the README.
  * Admin area: If the `install/` folder remains after an update via FTP, the button “Start update installation” appears beneath the warning for full admins, which launches `install/install.php`.
  * Installer (`install/install.php`) without FTP: PHP creates directories and all `cfg.txt` files itself from the templates in `install/` (default values), detects updates (note in step 0; path and URL pre-populated from the existing `init-parameters.php`), only adds missing settings and attempts to set missing write permissions via `chmod`. Verification log with “Check again”. `includes/FTP.php` and `includes/Socket.php` are no longer required.
  * Installer: at the end of the installation/update the `install/` folder can be deleted with a button (fallback `chmod 0`). The old notice "Delete install folder or set its chmod to 000!" in the admin area is gone; the "Start update installation" button is available in all 14 languages.
  * Installer: At the end of an update installation it detects league files (`ligen/**/*.l98`), tip data (`addon/tipp/tipps`, `lmo-tipperauth.php`), `config/lmo-auth.php`, player statistics and configuration files (`config/**`: txt, cfg, stats, generalcfg) that are not UTF-8 encoded (umlauts and special characters were displayed incorrectly) and, after confirmation, converts them line by line to UTF-8. The original encoding can be selected (Windows-1252, Windows-1250, ISO-8859-1, ISO-8859-2, Windows-1251); a `.bak` backup is created for each file first. Valid UTF-8 lines remain unchanged.
* Prediction game:
  * The scoreboard (`todo=wert`) shows the current matchday of the league instead of the last one when no matchday is selected. The link "Results" in the league admin menu opens the current matchday instead of `st=1`.
  * Tipper data is stored in `addon/tipp/lmo-tipperauth.php` instead of `lmo-tippauth.txt` (with a protection line to prevent direct access). Existing data is automatically imported on the first run; the old file is deleted once the write operation is successful. (Idea: [babbisch](https://github.com/babbisch/LMO_PHP8))
  * When entering tips retroactively, the selection menu shows the league name instead of the file name.
* Fever curves:
  * Fever curve (league): on smartphones the legend and axis titles are displayed smaller so that all teams appear in the legend.
  * Prediction game: the tippers' fever curve (points or ranking, comparison of two tippers) is now drawn in the browser with Chart.js like the league fever curve (`addon/tipp/lmo-tippfieber.php`) and is therefore sharp, scalable and has tooltips. No GD library is needed for the curves any more.
* Design editor:
  * `lmo-style.php` and `lmo-style-nc.php` load `init.php` using `require_once` (a prerequisite for the live preview).
  * Texts use the LMO language handling (`$text['design'][n]`) with English fallback.
* PHP and source code:
  * The minimum web server requirement is now PHP 8.2 (`composer.json`, installer, README and help documentation updated), as some functions in LMO only work from this version onwards.
  * PHP requirements: the LMO and every add-on describe their required (`require`) and optional (`suggest`) PHP extensions in a `composer.json` (`addon/<name>/composer.json`). The admin area shows a message if a required extension is not loaded or the PHP version is too old; the Options page "PHP requirements" shows an overview.
  * PHP 8 adjustments: `strpos`/`strstr` → `str_contains`, `set_file_buffer` → `stream_set_write_buffer`, CSV functions with escape character in the player addon.
  * All files converted to UTF-8 and the source code (all `*.php` except `includes/`) uniformly formatted (PSR-12: 4 spaces, short array syntax, single quotes).
* Help:
  * System requirements corrected (Sodium is not needed, OpenSSL only for SMTP with TLS/SSL; Zip, mbstring and write permissions added).
  * Installation (permissions), Installation (new directories/permissions), Options (email sending, design editor), file functions, prediction game (email sending, `[pass]` placeholder, predictor file) have been revised.
  * Help "Introduction": chapters "3 Installation" and "4 Update installation" separated; notes on permissions and on deleting the install folder added. Help "Prediction game" extended with the section "Enter tips retroactively".
* Improved output of the source code for the two files `lmo-savehtml.php` and `lmo-savehtml1.php`. Rounded corners have also been added to the tables on both pages.
* Info page:
  * The description text (lines 047/048 of the language files) has been reworded in all 14 languages.
  * The link line "[ Homepage | Support-Forum | Ligaliste ]" has an additional "Help" link that opens the LMO help in a new tab.
* E-mail sending:
  * Options: the HTTPS notice for e-mail sending now wraps and no longer widens the table.
  * Download: sending league files by e-mail no longer opens a popup window. The result ("sent successfully" or the error message with details) appears right next to the entry in the list (without JavaScript or `fetch` the previous window remains as a fallback).
  * Download: sending league files by e-mail is protected against forged requests (CSRF) by a session token.
  * E-mail settings: new field "Sender name" for the display name of the sender (instead of the fixed "LMO") in all e-mails of the LMO and in the test mail.
* Teams: the club URL may be entered without "https://" ("www.example.com"); it is completed when saving and when displaying. Unsafe addresses such as "javascript:" are discarded.
* Statistics: Invalid team numbers in `stat1`/`stat2` (e.g. from crawlers) are discarded and no longer cause PHP warnings.
* Leagues whose file name contains characters such as `+`, `&`, `#`, `%` or special characters can now be opened (admin list, visitor view, all links within the league). File names in links were previously not URL-encoded, so a `+` was read as a space ("no matching leagues found"). New function `lmo_url_path()`.
* Icons:
  * All icons switched from GIF/PNG to SVG (`img/`, `img/viewer/`, `img/spieler/`); viewer options use `tabelle.svg`, `bericht.svg` and `notiz.svg`. New flags for Ukrainian and Turkish (SVG).
  * Viewer: the icons for match report, table and note are uniformly 20 px high.
* Time zone: the configured time zone is used, otherwise the server's, otherwise Europe/Berlin. Invalid names are discarded.
* Player statistics: sort direction is selectable. Viewer addon version 4.1.1.
* Mini addon: HTML title adjusted, the fallback to the template `standard.tpl.php` is gone.
* `gpl.txt` is now `license.txt`; `.htaccess` adjusted. Copyright 1997-2026.

### Deprecated

### Removed
* Files:
  * `js/jquery.marquee.min.js` (replaced by `js/ticker.js`).
  * `lmo-adminjavascript.php` removed (unused old copy of `js/admin.js.php`).
* No longer needed: `includes/FTP.php`, `includes/Socket.php`, `install/addon/tipp/lmo-tippauth.txt`, `addon/classlib/classes/pdf/` (old ezPDF library), `css/bootstrap.min.css`, `js/bootstrap.min.js`, `lang/translate.php`, `js/colorpicker.js` (no longer used by the new design editor), the images `*_manual_copy.png`, `help/media/attention.gif` and the old GIF/PNG icons.
* Installer: the four images showing how to set permissions in the FTP program (`install/img/*_manual_chmod.png`, about 280 KB) are removed. The explanation remains as text.
* Unused images in `img/`: `manual_chmod.png`, `manual_copy.png`, `plus.svg`, `minus.svg`.
* Old GD fever curves:
  * `addon/tipp/lmo-tipppaintgraph.php`: GD graphic of the tipper fever curve, replaced by Chart.js in `lmo-tippfieber.php`.
  * `lmo-paintgraph.php`: old GD fever curve of the league, no longer called since the switch to Chart.js (`lmo-showgraph.php`).
* `includes/Lite.php` and `includes/LiteOutput.php` (Cache_Lite): were not included anywhere and do not run with PHP 8 (removed function `set_magic_quotes_runtime`).

### Fixed
* PHP 8.4: the deprecated setting `session.use_trans_sid` (login without cookies) is no longer set as of PHP 8.4. If the browser does not accept cookies, the login in the admin area would not persist. Instead of failing silently, the login page now shows a hint (in all 14 languages).
* Admin passwords are upgraded automatically to Argon2id/BCrypt on login and hashed in user management. Tipper passwords are stored as hashes; the placeholder `[pass]` in mails sends a reset link.
* Prediction game:
  * The tip view (`lmo-tippcalceinsicht.php`) reported "Undefined variable `$anzsp`/`$anzst`" or "Undefined array key" when the league data was not loaded. The league data is now loaded when needed and the values are preset with default values.
  * The overall ranking ("Total" under "View scores") lacked the navigation bar with the link back to the overview because `$todo` was reset without a league file (`lmo-tippmain.php`, `lmo-tippauth.php`, `lmo-tippmenu.php`).
  * If a tipper has no tip file for a league there is no warning (`fopen`) and no abort any more.
  * Warnings "Undefined variable $platz1" in the ranking (matchday 1 and overall ranking) when no comparison position was calculated; the position arrow is then omitted (`lmo-tippwert.php`).
  * Prediction game menu: warning "Undefined variable $st" when no league is loaded yet (`lmo-tippmenu.php`).
  * Fever curve of the tip game: warning "Undefined variable $stat1" fixed (`lmo-tippcalcgraph.php`). The logged-in tipper is preselected again if no curve has been chosen yet.
  * Undefined variables in the fever curves (`$anztipper`, `$tippernick`) and in tables without tippers (`$tab0`); the protection line of the tipper file is skipped in email, evaluation and teams; invalid leagues no longer cause warnings.
  * Prediction game (tip entry in leagues): fixed the warnings "Undefined variable $n" and "Uninitialized string offset" for the match report link (`lmo-tippeditliga.php`).
* Invalid input and leagues:
  * Invalid matchday in the URL (e.g. `st=404970874` from bots) caused a fatal error in `lmo-showrestab.php` with `action=results`. `st` is now converted to a number when the league is read and limited to the number of matchdays (values 0, -1 and -2 remain allowed for the admin area and the tip add-on); in addition `lmo-showrestab.php` checks the entry before accessing it.
  * Invalid parameter `endtab` (e.g. `endtab=99999` or `endtab=abc`) made the table calculation run over non-existent matchdays (many PHP warnings, high memory and time consumption, empty page). It is now limited to 1 up to the number of matchdays; invalid values act as if not given.
  * Invalid or missing leagues (`lmo-openfile.php`) and subdirectories (`lmo-dirlist.php`) no longer produce warnings.
  * League list: sorting by round (`liga_sort=aktueller_spieltag`) caused the warning "Undefined array key" and now works (`lmo-dirlist.php`); unknown sort values are ignored.
* KO leagues with 128 teams (e.g. DFB Cup seasons with 7 rounds): the schedule of a team (`lmo-showkoprogram.php`) reported "Undefined array key 64" for each round because the match arrays per round had only 64 instead of 65 entries (`lmo-openfile.php`).
* Language selection: the flag of Slovakia was shown for Slovenian, now it is the Slovenian one.
* `includes/IT.php`: an empty template (e.g. during an upload) caused an abort under PHP 8 (`fread(): Argument #2 ($length) must be greater than 0`).
* PDF class library (`Cpdf.php`): the calls of `imagedestroy()` when reading PNG images with transparency are removed. Since PHP 8.0 GD images are objects and are released automatically; from PHP 8.5 `imagedestroy()` is deprecated and would produce deprecation messages.
* Smartphone: team icons in SVG format were enlarged to the full column width on narrow screens. They now keep their configured height.
* Team comparison add-on: in the results view (`lmo-showresults.php`) the include file of the schedule was loaded, so the team names were missing in the link. `lmo-showresults.inc.php` is now included.
* Help: the parameter of the mini add-on is called `mini_template` (corrected in all 5 help languages).
* Admin area: `todo=pdfoptions` without an installed PDF add-on no longer aborts with a fatal error (`lmo-adminmain.php`).
* KO schedule: warnings "Undefined variable $dumn1/$dumn2" when the match dates are not displayed (`lmo-showkoprogram.php`).
* Viewer: `$all_teams` is initialised.

### Security
* The installer is locked after installation (accessible only within the current installation or to the logged-in full admin); the path and URL are checked and correctly masked when writing to `config/init-parameters.php`.
* Design editor:
  * The design editor’s values are checked on the server side when saved (colours, margins, font, font size). Invalid entries are ignored and can no longer corrupt `cfg.txt` or the stylesheet.
  * The live preview interfaces (`lmo-designcss.php`, `lmo-designstore.php`) only respond to logged-in full administrators and only to POST requests; `lmo-designstore.php` additionally requires a session token.
* The tipper file is created as a PHP file with an `exit` protection line and can no longer be accessed in plain text via the browser.
* Protection against attacks (XSS, path traversal):
  * Cross-site scripting (XSS) vulnerability patched
  * The `subdir` parameter is checked part by part (path traversal, e.g. `...././/`, could previously be bypassed).
  * `lmouserlang` and `deflang` are checked against the existing languages before they are used in file paths.
  * Input is filtered against XSS (tags, brackets, quotation marks, `javascript`, `autofocus`); attempts are logged.
  * `.htaccess`: requests with `<` or `>` in URL or query are answered with 403, `AcceptPathInfo Off` prevents calls like `lmo.php/<script>`, `.ver` files are blocked.
* The session defaults (`lmouserok` etc.) are always set in `init.php`.
* "Enter tips retroactively" is only available to the full admin, saving requires a session token (CSRF protection), league file name and nickname are validated. The log is a PHP file with an `exit` protection line.
* Hardening of public and admin pages (input validation):
  * Array values in request parameters (`file`, `subdir`, `action`, `todo`, `lmouserlang` etc.) are ignored centrally in `init.php`; `PHP_SELF` is escaped centrally. Invalid values for the round (`st`) and calendar (`cal`) no longer cause errors.
  * Admin: deleting, uploading and creating leagues only accept valid `.l98` files in the league directory (no path traversal); deleting leagues and tippers requires a session token (CSRF). User management validates names, rank and duplicates and is protected by a session token; the main admin cannot be deleted or demoted. The session ID is renewed after login (admin and tip game).
  * League files: line breaks and control characters are removed from values when saving (no injection of lines or sections into `.l98` files). When reading, the number of teams, rounds and matches is limited and non-numeric goals are treated as "no result" (damaged files can no longer overload the server).
  * Admin options, basic data, results, teams and round moving validate all input on the server (time, time zone, language, sorting, number ranges); output is escaped.
  * Tip game: the tippers' league selection is filtered (path traversal in "new/delete leagues"), the fever curve and admin pages validate parameters, deleting a tipper only removes that tipper's own tip files.
  * Tip table: the URL parameters `nick` and `tabtype` are validated (no script code in the links, no path in the tipper name, `tabtype` only 0 to 4); the tipper name is URL-encoded in the links and escaped in the heading. Typo `&ampnick` fixed.
  * Classlib: `?clibd=1` (debug output) only for the full admin; `writeFile()` removes line breaks from keys and values.
  * Addons: Viewer (4.2.0), Ticker, player statistics and mini addons escape output and validate parameters.
* Tip game registration mail: the login link no longer contains the password (it is only in the mail text); the login form no longer pre-fills the password field.

***
## [4.1.4] - 2024-10-20

_Here we had the changelogs for 4.1.4._

### Added
* Basic setting of the LMO changed. The minimum requirement of the web server is PHP 7.4.xxx - one higher than 8.0.0 would be better
* Creation of a knockout tournament with 24 teams possible (new UEFA mode Champions League, Europa League)
* Added creation of a second half game plan in a league (thx [DwB](https://github.com/babbisch) and [webfalter](https://github.com/webfalter) for help)
* Playoff mode can now be displayed and set better in knockout tournaments ([Preview](https://www.vest-sport.de/forum/viewtopic.php?p=833#p833)).


### Changed
* Pop-up calendar in the admin backend changed to multilingual (was previously fixed in German)
* Optimized tab jumps when entering data in knockout tournaments following advice from DwB.
* Using [PHPMailer()](https://github.com/PHPMailer/PHPMailer) instead of [mail()](https://www.php.net/manual/de/function.mail.php)
* Language files updated (duplicate ones removed or changed to new name)
* Changed the language selection flags (GIF -> SVG)
* Ticker addon now with JQuery plugin instead of its own JS >>by [DwB](https://github.com/babbisch)


### Deprecated
* utf8_decode() removed (with PHP 8.2.xx deprecated) iconv() instead


### Fixed
* Bug in league statistics [fixed](https://github.com/liga-manager-online/lmo_core/issues/18). Thx DwB
* avoid null access [#9](https://github.com/liga-manager-online/lmo_core/pull/9) (thx tombrain)
* Avoid outOfIndex access in liga.class with hand sorting [#10](https://github.com/liga-manager-online/lmo_core/pull/10) (thx tombrain)
* Message for tip reminder is preset as 0. [#12](https://github.com/liga-manager-online/lmo_core/pull/12)
* PHP warnings in the addon betting game [#13](https://github.com/liga-manager-online/lmo_core/issues/13) >>thx [DwB](https://github.com/babbisch)
* Error when passwords contain special characters like '@!$' and these are then saved in cfg files (e.g. in an FTP access of an addon). >>thx [DwB](https://github.com/babbisch)
* various errors in the addon betting game fixed (thanks to all helpers)


### Security


***
## [4.1.2] - 2023-10-26

_Here we have the changelogs for 4.1.2.
If only I had remembered them all. So just an excerpt from it._

### Added


### Changed
* Alternating edition of the home team in best-of-3, best-of-5 or best-of-7 playoff games.
* Added Bosnian and Croatian language files (thx franjo)


### Deprecated


### Removed


### Fixed
* Language files updated or changed
* further errors fixed in the addon betting game (unfortunately still not error-free)
* [Fix](https://www.vest-sport.de/forum/viewtopic.php?p=779): Error when creating a NON-STANDARD league


### Security
