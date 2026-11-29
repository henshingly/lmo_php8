# Team comparison

![Team comparison view](./assets/media/teamv01.png)

1. [System requirements](#1-system-requirements)
2. [Templates](#2-templates)
3. [Download](#3-download)
4. [Version history](#4-version-history)

The team comparison is an add-on for LMO 4. It compares the matches of the current season with any leagues you define and outputs them, if available. The appearance can be freely adapted via [templates](#2-templates). You can also use the team comparison without archive leagues, e.g. as an orientation aid in the betting game. This way you see at a glance the table position, first and second leg, past meetings and more.

---

## 1. System requirements

- LMO 4.2.0 or newer. The LMO contains the connection for the add-on, no LMO files need to be changed.
- PHP 8.2 or newer. For the PDF output the PHP extensions `mbstring` and `iconv`. The PDF library is included in the add-on.

---

## 2. Templates

As with the LMO, you can freely adapt the structure and design of the team comparison. After installation you find examples in the subdirectory `stats` of the template folder `template`. You can create any number of templates (extension `.tpl.php`).

> Copy the contents of the folder `lmo/` into the main directory of the LMO. In the admin menu you set up the team comparison per league under "Team Vergleich"; it is switched on in the basic settings of the league under *Links*. The setting "Display" (overlay, popup window or new tab) is under *General settings*. The package also contains a `README.md`.

---

## 3. Download

- [Team comparison on GitHub](https://github.com/henshingly/lmo-teamvergleich/releases/latest)

---

## 4. Version history

**Version 2.0**

- Runs with PHP 8.2 and newer, no core files in the package any more (the connection is part of the LMO from 4.2.0)
- New default template `modern` with light and dark colour scheme, balance bar and the note "No previous meeting"
- Output as an overlay on the page (alternatively popup or new tab), also usable on mobile
- Leagues in knockout format are supported
- PDF with UTF-8 (umlauts)

**Version 1.1**

![Team comparison view](./assets/media/teamv02.png)

- Output as a pop-up
- Output of date, time, note and match report
- Table position of the teams searched for
- Statistics by won, drawn and lost
- Display of past and upcoming matches of the teams
- Integration into the LMO schedule
- Integration into the betting game
- Adaptation to the LMO language routine, PHP and PDF output
- Bug fixes

**Version 1.0**

- Output of the match as PHP or PDF
- Integration into the results
