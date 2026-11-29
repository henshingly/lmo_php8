# TopTipper

1. [System requirements](#1-system-requirements)
2. [Installation and files](#2-installation-and-files)
3. [Download](#3-download)

![TopTipper](./assets/media/toptipper.png)

The TopTipper add-on shows a mini table of the best tipsters of the betting game of your LMO. You can include it on any page, for example on the home page of your club.

---

## 1. System requirements

- LMO 4.2.0 or newer with the betting game enabled and at least one evaluation
- PHP 8.2 or newer

---

## 2. Installation and files

Copy the contents of the folder `lmo/` from the package into the main directory of the LMO (existing files with the same name are overwritten, back them up first). Adjust `kal.tipp` and include `tipp.php`, or copy its contents into a page of your website.

| File | Folder | Purpose |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | The add-on itself |
| `kal.tipp` | `config/tipp/` | Configuration, can be renamed |
| `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Example templates |
| `tipp.php` | LMO main directory | Example page that includes the add-on |

**Configuration** (`config/tipp/kal.tipp`)

The file can be renamed. The extension `.tipp` must stay, and the new name must be entered in `tipp.php` at `$multi` (without extension).

| Entry | Meaning |
|---|---|
| `modus=1` | Leave at 1, reserved for later extensions |
| `anzahl_tipper=5` | Number of tipsters shown |
| `all=0` | `0` shows the ranking of one league (`file`), `1` the overall ranking over all leagues |
| `file=1l_2023-24.l98` | Your league |
| `template=round` | Name of the template without the extension `.tpl.php` |

**Including** (`tipp.php`)

```php
<?php
$multi = 'kal'; // config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

**Templates**

The templates are in `template/tipp/`. The tipster rows are between `<!-- BEGIN Inhalt -->` and `<!-- END Inhalt -->`. `round.tpl.php` is a modern, rounded table with colour marks for places 1 to 3, `standard.tpl.php` a plain table.

| Placeholder | Description |
|---|---|
| `<!--URLTipp-->`, `<!--gotoTipp-->` | Link and name of the link to the betting game |
| `<!--URLLMO-->`, `<!--gotoLMO-->` | Link and name of the link to the LMO |
| `<!--LetzteAuswertung-->` | Date of the last update of the league |
| `<!--Platz-->`, `<!--Name-->`, `<!--Punkte-->` | Place, name and points of the tipsters (in the block `Inhalt`) |
| `<!--Trend-->` | Arrow ▲ or ▼ if the place has changed since the last evaluated match day |

---

## 3. Download

- [TopTipper on GitHub](https://github.com/henshingly/toptipper/releases/latest)
