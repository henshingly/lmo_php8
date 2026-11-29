# Club schedule

The Club schedule add-on creates an overall schedule of your club from all LMO leagues, with freely selectable leagues and teams. The output files can be included in your homepage via a link.

![Club schedule view](./assets/media/vereinsplan01.png)

**Features:**

- Extensive configuration options in the admin area
- Output either as a dynamic view (slider function per month) or a static view
- Creation of overall, home and away schedules
- Compact results list relating to the current match day
- PDF export of the club schedules
- Support for many LMO output variables in the supplied templates

---

1. [System requirements](#1-system-requirements)
2. [Configuration](#2-configuration)
3. [Integration](#3-integration)
4. [Download](#4-download)
5. [Version history](#5-version-history)

![Administration call of the club schedule](./assets/media/vereinsplan02.png)

---

## 1. System requirements

> **Warning:** The club schedule add-on has not yet been adapted to PHP 8 (among other things it uses the removed PHP function `split()` and the old PDF class `class.ezpdf.php`) and therefore does not currently run with the current LMO. An update is pending.

- A working LMO 4
- Installed Classlib add-on by Tim Schumacher (available in the add-on archive), including the PDF class by [Wayne Munro, R&OS Ltd](http://www.ros.co.nz/pdf) (contained in the Classlib)

---

## 2. Configuration

The **Club schedule** add-on is managed via the LMO admin interface.

![Club schedule configuration](./assets/media/vereinsplan03.png)

---

## 3. Integration

> Detailed installation instructions are included with every version.

---

## 4. Download

- [Club schedule version 1.3](http://www.liga-manager-online.de/lmo-forum/viewtopic.php?f=18&t=10473&start=43)
- [Latest adjustments (GitHub)](https://github.com/henshingly/lmo_addons/commits/main/vereinsplan)

---

## 5. Version history

**1.0.0**

- Basic output

**1.1.0**

- Sorting of the leagues in the configuration interface
- League directory selectable in the configuration interface
- Various slider functions in the output file
- PDF creation in combination with the LMO add-on PDF Printer 1.0 Alpha 1
- And a lot more

**1.3.0**

- Supports links: team schedule, homepage, table or match report
- Includes team crests
- PDF creation via the integrated LMO PDF Classlib
- Considerable configuration extensions in the admin area
- Supports many LMO output variables in the template
- Bug fixes from the LMO forum
- And a lot more
