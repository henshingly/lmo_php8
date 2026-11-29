# Team Vergleich

![TeamVergleich-Ansicht](./assets/media/teamv01.png)

1. [Systemvoraussetzung](#1-systemvoraussetzung)
2. [Templates](#2-templates)
3. [Download](#3-download)
4. [Versionsverlauf](#4-versionsverlauf)

Der TeamVergleich ist ein Addon für den LMO 4. Er vergleicht die Begegnungen der aktuellen Spielzeit mit beliebig definierbaren Ligen und gibt diese aus, sofern vorhanden. Das Aussehen lässt sich über [Templates](#2-templates) frei anpassen. Du kannst den TeamVergleich auch ohne Archiv-Ligen nutzen – z. B. als Orientierungshilfe im Tippspiel. So siehst du auf einen Blick die Tabellenposition, Hin- und Rückspiel, vergangene Begegnungen und mehr.

---

## 1. Systemvoraussetzung

- LMO ab Version 4.2.0. Der LMO bringt die Anbindung für das Addon mit, es müssen keine LMO-Dateien geändert werden.
- PHP 8.2 oder neuer. Für die PDF-Ausgabe die PHP-Erweiterungen `mbstring` und `iconv`. Die PDF-Bibliothek liegt dem Addon bei.

---

## 2. Templates

Ähnlich wie beim LMO kannst du auch den TeamVergleich in Struktur und Design frei anpassen. Beispiele findest du nach der Installation im Unterverzeichnis `stats` des Template-Ordners `template`. Du kannst beliebig viele Templates (Endung `.tpl.php`) anlegen.

> Kopiere den Inhalt des Ordners `lmo/` in das Hauptverzeichnis des LMO. Im Adminmenü richtest du den Teamvergleich unter „Team Vergleich" je Liga ein; aktiviert wird er in den Grundeinstellungen der Liga unter *Verlinkungen*. Die Einstellung „Anzeige" (Overlay, Popup-Fenster oder neuer Tab) findest du unter *Allgemeine Einstellungen*. Die Dateien liegen auch im Paket (`README.md`).

---

## 3. Download

- [Teamvergleich auf GitHub](https://github.com/henshingly/lmo-teamvergleich/releases/latest)

---

## 4. Versionsverlauf

**Version 2.0**

- Läuft mit PHP 8.2 und neuer, keine Kerndateien mehr im Paket (die Anbindung ist im LMO ab 4.2.0 enthalten)
- Neues Standard-Template `modern` mit hellem und dunklem Farbschema, Bilanzbalken und Hinweis „Bisher keine Begegnung"
- Ausgabe als Overlay auf der Seite (alternativ Popup oder neuer Tab), auch mobil nutzbar
- Ligen im KO-Format werden unterstützt
- PDF mit UTF-8 (Umlaute)

**Version 1.1**

![TeamVergleich-Ansicht](./assets/media/teamv02.png)

- Ausgabe als Popup
- Ausgabe von Datum, Uhrzeit, Notiz und Spielbericht
- Tabellenposition der gesuchten Mannschaften
- Statistik nach gewonnen, unentschieden und verloren
- Anzeige zurückliegender und kommender Partien der Teams
- Einbindung im Spielplan des LMO
- Einbindung im Tippspiel
- Anpassung an die Sprachroutine des LMO, PHP- und PDF-Ausgabe
- Bugfixes

**Version 1.0**

- Ausgabe der Partie als PHP oder PDF
- Einbindung in den Ergebnissen

---