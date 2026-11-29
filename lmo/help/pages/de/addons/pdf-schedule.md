# PDF Spielplan

1. [Systemvoraussetzung](#1-systemvoraussetzung)
2. [Installation](#2-installation)
3. [Die PDF-Ausgaben](#3-die-pdf-ausgaben)
4. [Einstellungen](#4-einstellungen)
5. [Download](#5-download)

![Spielplan-Ansicht](./assets/media/spielplan.png)

Mit diesem Addon erstellst du Tabelle, Spieltag, Spielplan der Liga und den Spielplan einer Mannschaft als PDF-Dokument. Die PDF-Datei wird direkt im Browser erzeugt und in einem Fenster über der Seite angezeigt.

---

## 1. Systemvoraussetzung

- LMO ab Version 4.2.0. Der LMO bringt die Anbindung für das Addon mit, an den LMO-Dateien muss nichts geändert werden.
- PHP 8.2 oder neuer mit den Erweiterungen `mbstring` und `iconv`. Die PDF-Klasse (R&OS) liegt dem Addon bei.

---

## 2. Installation

Lade das Paket herunter, entpacke es und kopiere die Ordner `addon`, `config`, `img` und `lang` in das Hauptverzeichnis des LMO. Vorhandene LMO-Dateien werden nicht überschrieben. Danach erscheinen die Schaltflächen zur PDF-Ausgabe in den Ligaansichten und im Adminmenü der Punkt „PDF-Design". Zum Entfernen löschst du den Ordner `addon/pdf`.

---

## 3. Die PDF-Ausgaben

- **Tabelle und Spieltag:** Schaltfläche „Spieltag als PDF-Dokument" neben „Aktuellen Spieltag drucken"
- **Spielplan der Liga:** Schaltfläche „Ligaspielplan als PDF-Dokument" neben „Ligaspielplan drucken"
- **Spielplan einer Mannschaft:** Schaltfläche „Spielplan als PDF-Dokument" unter der Auswahl „Spielpläne"

Ligen im KO-Format können nicht als PDF ausgegeben werden. Ist die Ligadatei ungültig oder fehlt sie, erscheint eine Fehlerseite.

---

## 4. Einstellungen

Im Adminmenü findest du unter „PDF-Design" (nur Voll-Admin) alle Einstellungen auf einer Seite. Die Eingaben werden vor dem Speichern geprüft.

- **Design:** „Modern" (Standard) mit Kopf- und Fußzeile auf jeder Seite, Seitenzahl und ruhigen Tabellen in der Akzentfarbe, oder „Klassisch" mit farbigen Seitenleisten wie bisher.
- Schrift, Icons der Mannschaften, Farben und Linien der Tabellen.
- „Standardwerte" setzt alles zurück. Über die Links zur Testausgabe siehst du das Ergebnis sofort mit einer Liga (vorher speichern).

---

## 5. Download

- [PDF-Addon auf GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

> Die Datei `readme.pdf` im Paket enthält eine ausführliche Anleitung.

---

© 2026 [Liga Manager Online](https://www.liga-manager-online.org/lmo/)
