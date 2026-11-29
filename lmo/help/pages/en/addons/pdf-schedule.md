# PDF schedule

1. [System requirements](#1-system-requirements)
2. [Installation](#2-installation)
3. [The PDF outputs](#3-the-pdf-outputs)
4. [Settings](#4-settings)
5. [Download](#5-download)

![Schedule view](./assets/media/spielplan.png)

With this add-on you create the table, a match day, the schedule of the league and the schedule of a team as a PDF document. The PDF file is created directly in the browser and shown in a window above the page.

---

## 1. System requirements

- LMO 4.2.0 or newer. The LMO contains the connection for the add-on, no LMO files need to be changed.
- PHP 8.2 or newer with the extensions `mbstring` and `iconv`. The PDF class (R&OS) is included in the add-on.

---

## 2. Installation

Download the package, unpack it and copy the folders `addon`, `config`, `img` and `lang` into the main directory of the LMO. Existing LMO files are not overwritten. The buttons for the PDF output then appear in the league views and the item "PDF design" in the admin menu. To remove it, delete the folder `addon/pdf`.

---

## 3. The PDF outputs

- **Table and match day:** button "Matchday as pdf-document" next to "Print Actual Matchday"
- **Schedule of the league:** button "Schedule as pdf-document" next to "Print Match Schedule"
- **Schedule of a team:** button "Match Schedule as pdf-document" below the schedule selection

Leagues in knockout format cannot be output as PDF. If the league file is invalid or missing, an error page is shown.

---

## 4. Settings

In the admin menu you find all settings on one page under "PDF design" (full admin only). The entries are checked before saving.

- **Design:** "Modern" (default) with header and footer on every page, page numbers and quiet tables in the accent colour, or "Classic" with coloured side bars as before.
- Font, team icons, colours and table lines.
- "Default values" resets everything. The links to the test output show the result at once with a league (save first).

---

## 5. Download

- [PDF add-on on GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

> The file `readme.pdf` in the package contains detailed instructions.
