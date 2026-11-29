# Teamvergelijking

![Weergave van de teamvergelijking](./assets/media/teamv01.png)

1. [Systeemeisen](#1-systeemeisen)
2. [Templates](#2-templates)
3. [Download](#3-download)
4. [Versiegeschiedenis](#4-versiegeschiedenis)

De teamvergelijking is een add-on voor LMO 4. Hij vergelijkt de wedstrijden van het huidige seizoen met willekeurig te definiëren competities en geeft deze weer, voor zover aanwezig. Het uiterlijk is via [templates](#2-templates) vrij aan te passen. Je kunt de teamvergelijking ook zonder archiefcompetities gebruiken, bijv. als hulpmiddel bij het voorspellingsspel. Zo zie je in één oogopslag de positie in de stand, heen- en terugwedstrijd, eerdere ontmoetingen en meer.

---

## 1. Systeemeisen

- LMO vanaf versie 4.2.0. De LMO bevat de koppeling voor de add-on, aan LMO-bestanden hoeft niets te worden gewijzigd.
- PHP 8.2 of nieuwer. Voor de PDF-uitvoer de PHP-extensies `mbstring` en `iconv`. De PDF-bibliotheek zit bij de add-on.

---

## 2. Templates

Net als bij de LMO kun je structuur en vormgeving van de teamvergelijking vrij aanpassen. Na de installatie vind je voorbeelden in de submap `stats` van de templatemap `template`. Je kunt willekeurig veel templates (extensie `.tpl.php`) aanmaken.

> Kopieer de inhoud van de map `lmo/` naar de hoofdmap van de LMO. In het beheermenu stel je de teamvergelijking per competitie in onder „Team Vergleich"; ze wordt ingeschakeld in de basisinstellingen van de competitie onder *Koppelingen*. De instelling „Weergave" (overlay, pop-upvenster of nieuw tabblad) vind je onder *Algemene instellingen*. Het pakket bevat ook een `README.md`.

---

## 3. Download

- [Teamvergelijking op GitHub](https://github.com/henshingly/lmo-teamvergleich/releases/latest)

---

## 4. Versiegeschiedenis

**Versie 2.0**

- Werkt met PHP 8.2 en nieuwer, geen kernbestanden meer in het pakket (de koppeling is onderdeel van de LMO vanaf 4.2.0)
- Nieuw standaardtemplate `modern` met licht en donker kleurenschema, balansbalk en de melding „Tot nu toe geen onderlinge ontmoeting"
- Weergave als overlay op de pagina (of pop-up of nieuw tabblad), ook op mobiel
- Competities in knock-outformaat worden ondersteund
- PDF met UTF-8 (umlauts)

**Versie 1.1**

![Weergave van de teamvergelijking](./assets/media/teamv02.png)

- Uitvoer als pop-up
- Uitvoer van datum, tijd, notitie en wedstrijdverslag
- Positie in de stand van de gezochte teams
- Statistiek naar gewonnen, gelijk en verloren
- Weergave van gespeelde en komende wedstrijden van de teams
- Opname in het speelschema van de LMO
- Opname in het voorspellingsspel
- Aanpassing aan de taalroutine van de LMO, PHP- en PDF-uitvoer
- Bugfixes

**Versie 1.0**

- Uitvoer van de wedstrijd als PHP of PDF
- Opname in de uitslagen
