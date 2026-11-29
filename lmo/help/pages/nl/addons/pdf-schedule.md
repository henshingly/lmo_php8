# PDF-speelschema

1. [Systeemeisen](#1-systeemeisen)
2. [Installatie](#2-installatie)
3. [De PDF-uitvoer](#3-de-pdf-uitvoer)
4. [Instellingen](#4-instellingen)
5. [Download](#5-download)

![Weergave van het speelschema](./assets/media/spielplan.png)

Met deze add-on maak je de stand, een speelronde, het schema van de competitie en het schema van een team als PDF-document. Het PDF-bestand wordt rechtstreeks in de browser aangemaakt en getoond in een venster boven de pagina.

---

## 1. Systeemeisen

- LMO vanaf versie 4.2.0. De LMO bevat de koppeling voor de add-on, aan de LMO-bestanden hoeft niets te worden gewijzigd.
- PHP 8.2 of nieuwer met de extensies `mbstring` en `iconv`. De PDF-class (R&OS) zit bij de add-on.

---

## 2. Installatie

Download het pakket, pak het uit en kopieer de mappen `addon`, `config`, `img` en `lang` naar de hoofdmap van de LMO. Bestaande LMO-bestanden worden niet overschreven. Daarna verschijnen de knoppen voor de PDF-uitvoer in de competitieweergaven en het item „PDF design" in het beheermenu. Om de add-on te verwijderen, verwijder je de map `addon/pdf`.

---

## 3. De PDF-uitvoer

- **Stand en speelronde:** knop „Matchday as pdf-document" naast „Huidige speelronde afdrukken"
- **Schema van de competitie:** knop „Schedule as pdf-document" naast „Competitieschema afdrukken"
- **Schema van een team:** knop „Match Schedule as pdf-document" onder de keuze „Speelschema's"

Competities in knock-outformaat kunnen niet als PDF worden uitgevoerd. Is het competitiebestand ongeldig of ontbreekt het, dan verschijnt een foutpagina.

---

## 4. Instellingen

In het beheermenu vind je alle instellingen op één pagina onder „PDF design" (alleen volledige beheerder). De invoer wordt gecontroleerd voordat hij wordt opgeslagen.

- **Ontwerp:** „Modern" (standaard) met kop- en voettekst op elke pagina, paginanummer en rustige tabellen in de accentkleur, of „Klassiek" met gekleurde zijbalken zoals voorheen.
- Lettertype, teamiconen, kleuren en lijnen van de tabellen.
- „Standaardwaarden" zet alles terug. Met de links naar de testuitvoer zie je het resultaat meteen met een competitie (eerst opslaan).

---

## 5. Download

- [PDF-add-on op GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

> Het bestand `readme.pdf` in het pakket bevat een uitgebreide handleiding (in het Duits).
