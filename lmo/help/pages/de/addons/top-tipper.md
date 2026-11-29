# TopTipper

1. [Systemvoraussetzung](#1-systemvoraussetzung)
2. [Installation und Dateien](#2-installation-und-dateien)
3. [Download](#3-download)

![TopTipper](./assets/media/toptipper.png)

Das TopTipper-Addon zeigt eine Minitabelle der besten Tipper aus dem Tippspiel deines LMO. Du kannst sie auf jeder Seite einbinden, zum Beispiel auf der Startseite deines Vereins.

---

## 1. Systemvoraussetzung

- LMO ab Version 4.2.0 mit aktivem Tippspiel und mindestens einer Auswertung
- PHP 8.2 oder neuer

---

## 2. Installation und Dateien

Kopiere den Inhalt des Ordners `lmo/` aus dem Paket in das Hauptverzeichnis des LMO (vorhandene Dateien mit gleichem Namen werden überschrieben, sichere sie vorher). Passe `kal.tipp` an und binde `tipp.php` ein oder übernimm den Inhalt in eine Seite deiner Webseite.

| Datei | Ordner | Zweck |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | Das Addon selbst |
| `kal.tipp` | `config/tipp/` | Konfiguration, beliebig umbenennbar |
| `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Beispieltemplates |
| `tipp.php` | LMO-Hauptverzeichnis | Beispielseite, die das Addon einbindet |

**Konfiguration** (`config/tipp/kal.tipp`)

Die Datei kann umbenannt werden. Die Endung `.tipp` muss bleiben, und der neue Name muss in `tipp.php` bei `$multi` stehen (ohne Endung).

| Eintrag | Bedeutung |
|---|---|
| `modus=1` | Auf 1 lassen, für spätere Erweiterungen reserviert |
| `anzahl_tipper=5` | Anzahl der Tipper in der Anzeige |
| `all=0` | `0` zeigt die Wertung einer Liga (`file`), `1` die Gesamtwertung über alle Ligen |
| `file=1l_2023-24.l98` | Deine Liga |
| `template=round` | Name des Templates ohne die Endung `.tpl.php` |

**Einbinden** (`tipp.php`)

```php
<?php
$multi = 'kal'; // config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

**Templates**

Die Templates liegen in `template/tipp/`. Die Zeilen der Tipper stehen zwischen `<!-- BEGIN Inhalt -->` und `<!-- END Inhalt -->`. `round.tpl.php` ist eine moderne, abgerundete Tabelle mit Farbmarkierung für die Plätze 1 bis 3, `standard.tpl.php` eine schlichte Tabelle.

| Platzhalter | Beschreibung |
|---|---|
| `<!--URLTipp-->`, `<!--gotoTipp-->` | Link und Name für den Link zum Tippspiel |
| `<!--URLLMO-->`, `<!--gotoLMO-->` | Link und Name für den Link zum LMO |
| `<!--LetzteAuswertung-->` | Datum der letzten Aktualisierung der Liga |
| `<!--Platz-->`, `<!--Name-->`, `<!--Punkte-->` | Platz, Name und Punkte der Tipper (im Block `Inhalt`) |
| `<!--Trend-->` | Pfeil ▲ oder ▼, wenn sich der Platz seit dem letzten ausgewerteten Spieltag verändert hat |

---

## 3. Download

- [TopTipper auf GitHub](https://github.com/henshingly/toptipper/releases/latest)
