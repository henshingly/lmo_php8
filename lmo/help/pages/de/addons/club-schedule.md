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

> **Achtung:** Das Addon Vereinsplan ist noch nicht an PHP 8 angepasst (es verwendet u. a. die entfernte PHP-Funktion `split()` und die alte PDF-Klasse `class.ezpdf.php`) und läuft deshalb derzeit nicht mit dem aktuellen LMO. Eine Anpassung steht aus.

- Lauffähiger LMO 4
- Installiertes Classlib-Addon von Tim Schumacher (im Addon-Archiv erhältlich), inklusive PDF-Class von [Wayne Munro, R&OS Ltd](http://www.ros.co.nz/pdf) (in der Classlib enthalten)

---

## 2. Konfiguration

Die Verwaltung des **Vereinsplan**-Addons erfolgt über die LMO-Admin-Oberfläche.

![Vereinsplan-Konfiguration](./assets/media/vereinsplan03.png)

---

## 3. Einbindung

> Eine ausführliche Installationsanleitung liegt jeder Version bei.

---

## 4. Download

- [Vereinsplan Version 1.3](http://www.liga-manager-online.de/lmo-forum/viewtopic.php?f=18&t=10473&start=43)
- [Aktuellste Anpassungen (GitHub)](https://github.com/henshingly/lmo_addons/commits/main/vereinsplan)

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

---