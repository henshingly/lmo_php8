# Vereinsplan

Das Addon Vereinsplan erstellt aus allen LMO-Ligen einen Gesamtspielplan deines Vereins – mit frei wählbaren Ligen und Mannschaften. Die Ausgabedateien lassen sich per Link in deine Homepage einbinden.

![Vereinsplan-Ansicht](./assets/media/vereinsplan01.png)

**Features:**
- Umfangreiche Konfigurationsmöglichkeiten im Admin-Bereich
- Ausgabe wahlweise als dynamische (Slider-Funktion je Monat) oder statische Ansicht
- Erstellung von Gesamt-, Heim- und Auswärtsplan
- Kompakte Ergebnisliste bezogen auf den aktuellen Spieltag
- PDF-Export der Vereinspläne
- Unterstützung vieler LMO-Ausgabevariablen in den mitgelieferten Templates

---

1. [Systemvoraussetzung](#1-systemvoraussetzung)
2. [Konfiguration](#2-konfiguration)
3. [Einbindung](#3-einbindung)
4. [Download](#4-download)
5. [Versionsverlauf](#5-versionsverlauf)

![Administrationsaufruf Vereinsplan](./assets/media/vereinsplan02.png)

---

## 1. Systemvoraussetzung

- Lauffähiger LMO ab Version 4.2.0 (PHP 8). Die Einbindung in die Admin-Oberfläche ist im LMO bereits enthalten, manuelle Änderungen an LMO-Dateien sind nicht mehr nötig.
- Für den PDF-Export wird die PDF-Klassenbibliothek (`addon/classlib/classes/pdf` mit der PDF-Class von [Wayne Munro, R&OS Ltd](http://www.ros.co.nz/pdf)) benötigt. Sie ist nicht im LMO-Kern enthalten, sondern wird mit dem PDF-Addon installiert.

---

## 2. Konfiguration

Die Verwaltung des **Vereinsplan**-Addons erfolgt über die LMO-Admin-Oberfläche.

![Vereinsplan-Konfiguration](./assets/media/vereinsplan03.png)

---

## 3. Einbindung

> Eine ausführliche Installationsanleitung liegt jeder Version bei.

---

## 4. Download

- [Vereinsplan Version 1.4](https://github.com/henshingly/lmo-vereinsplan)
- [Aktuellste Anpassungen (GitHub)](https://github.com/henshingly/lmo-vereinsplan/commits/main)

---

## 5. Versionsverlauf

**1.0.0**
- Basisausgabe

**1.1.0**
- Sortierung der Ligen in der Konfigurationsoberfläche
- Liga-Verzeichnis in der Konfigurationsoberfläche wählbar
- Diverse Slider-Funktionen in der Ausgabedatei
- PDF-Erstellung im Zusammenspiel mit LMO-Addon PDF-Printer 1.0 Alpha 1
- Und einiges mehr

**1.3.0**
- Unterstützt Links: Teamspielplan, Homepage, Tabelle oder Spielbericht
- Bindet Mannschaftswappen ein
- PDF-Erstellung über die integrierte LMO-PDF-Classlib
- Erhebliche Konfigurationserweiterungen im Admin-Bereich
- Unterstützt viele LMO-Ausgabevariablen im Template
- Bugfixes aus dem LMO-Forum
- Und einiges mehr

**1.4.0**
- Anpassung an LMO 4.2.0 und PHP 8
- Einbindung in die Admin-Oberfläche über Hooks im LMO-Kern
- PDF-Export über die LMO-eigene PDF-Classlib (Cezpdf)
- Zahlreiche Fehlerkorrekturen

---
