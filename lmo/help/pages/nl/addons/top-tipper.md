# TopTipper

1. [Systeemeisen](#1-systeemeisen)
2. [Installatie en bestanden](#2-installatie-en-bestanden)
3. [Download](#3-download)

![TopTipper](./assets/media/toptipper.png)

De TopTipper-add-on toont een minitabel met de beste voorspellers uit het voorspellingsspel van je LMO. Je kunt hem op elke pagina opnemen, bijvoorbeeld op de startpagina van je club.

---

## 1. Systeemeisen

- LMO vanaf versie 4.2.0 met actief voorspellingsspel en minstens één beoordeling
- PHP 8.2 of nieuwer

---

## 2. Installatie en bestanden

Kopieer de inhoud van de map `lmo/` uit het pakket naar de hoofdmap van de LMO (bestaande bestanden met dezelfde naam worden overschreven, maak eerst een back-up). Pas `kal.tipp` aan en neem `tipp.php` op, of kopieer de inhoud naar een pagina van je website.

| Bestand | Map | Doel |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | De add-on zelf |
| `kal.tipp` | `config/tipp/` | Configuratie, kan worden hernoemd |
| `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Voorbeeldtemplates |
| `tipp.php` | LMO-hoofdmap | Voorbeeldpagina die de add-on opneemt |

**Configuratie** (`config/tipp/kal.tipp`)

Het bestand kan worden hernoemd. De extensie `.tipp` moet blijven staan en de nieuwe naam moet in `tipp.php` bij `$multi` staan (zonder extensie).

| Invoer | Betekenis |
|---|---|
| `modus=1` | Op 1 laten staan, gereserveerd voor latere uitbreidingen |
| `anzahl_tipper=5` | Aantal weergegeven voorspellers |
| `all=0` | `0` toont de ranglijst van één competitie (`file`), `1` de algemene ranglijst van alle competities |
| `file=1l_2023-24.l98` | Jouw competitie |
| `template=round` | Naam van het template zonder de extensie `.tpl.php` |

**Opnemen** (`tipp.php`)

```php
<?php
$multi = 'kal'; // config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

**Templates**

De templates staan in `template/tipp/`. De regels van de voorspellers staan tussen `<!-- BEGIN Inhalt -->` en `<!-- END Inhalt -->`. `round.tpl.php` is een moderne, afgeronde tabel met kleurmarkering voor plaats 1 tot 3, `standard.tpl.php` een eenvoudige tabel.

| Plaatshouder | Beschrijving |
|---|---|
| `<!--URLTipp-->`, `<!--gotoTipp-->` | Link en naam van de link naar het voorspellingsspel |
| `<!--URLLMO-->`, `<!--gotoLMO-->` | Link en naam van de link naar de LMO |
| `<!--LetzteAuswertung-->` | Datum van de laatste update van de competitie |
| `<!--Platz-->`, `<!--Name-->`, `<!--Punkte-->` | Plaats, naam en punten van de voorspellers (in het blok `Inhalt`) |
| `<!--Trend-->` | Pijl ▲ of ▼ als de plaats is veranderd sinds de laatste beoordeelde speelronde |

---

## 3. Download

- [TopTipper op GitHub](https://github.com/henshingly/toptipper/releases/latest)
