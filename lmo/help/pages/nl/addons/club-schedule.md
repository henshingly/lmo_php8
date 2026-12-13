# Clubschema

De Clubschema-add-on maakt uit alle LMO-competities een totaalschema van je club, met vrij te kiezen competities en teams. De uitvoerbestanden kun je via een link in je homepage opnemen.

![Weergave van het clubschema](./assets/media/vereinsplan01.png)

**Functies:**

- Uitgebreide configuratiemogelijkheden in het beheergedeelte
- Uitvoer naar keuze als dynamische weergave (schuiffunctie per maand) of statische weergave
- Aanmaken van totaal-, thuis- en uitschema
- Compacte uitslagenlijst met betrekking tot de huidige speeldag
- PDF-export van de clubschema's
- Ondersteuning van veel LMO-uitvoervariabelen in de meegeleverde templates

---

1. [Systeemeisen](#1-systeemeisen)
2. [Configuratie](#2-configuratie)
3. [Opnemen](#3-opnemen)
4. [Download](#4-download)
5. [Versiegeschiedenis](#5-versiegeschiedenis)

![Beheeraanroep van het clubschema](./assets/media/vereinsplan02.png)

---

## 1. Systeemeisen

- Een werkende LMO vanaf versie 4.2.0 (PHP 8). De integratie in de beheerinterface is al onderdeel van LMO, handmatige wijzigingen in LMO-bestanden zijn niet meer nodig.
- Voor de PDF-export is de PDF-klassenbibliotheek nodig (`addon/classlib/classes/pdf` met de PDF-class van [Wayne Munro, R&OS Ltd](http://www.ros.co.nz/pdf)). Ze maakt geen deel uit van de LMO-kern, maar wordt met de PDF-add-on geïnstalleerd.

---

## 2. Configuratie

De **Clubschema**-add-on wordt beheerd via de LMO-beheerinterface.

![Configuratie van het clubschema](./assets/media/vereinsplan03.png)

---

## 3. Opnemen

> Bij elke versie hoort een uitgebreide installatiehandleiding.

---

## 4. Download

- [Clubschema versie 1.4](https://github.com/henshingly/lmo-vereinsplan)
- [Laatste aanpassingen (GitHub)](https://github.com/henshingly/lmo-vereinsplan/commits/main)

---

## 5. Versiegeschiedenis

**1.0.0**

- Basisuitvoer

**1.1.0**

- Sortering van de competities in de configuratie-interface
- Competitiemap te kiezen in de configuratie-interface
- Diverse schuiffuncties in het uitvoerbestand
- PDF-aanmaak in combinatie met de LMO-add-on PDF Printer 1.0 Alpha 1
- En nog veel meer

**1.3.0**

- Ondersteunt links: teamschema, homepage, stand of wedstrijdverslag
- Neemt teamwapens op
- PDF-aanmaak via de geïntegreerde LMO-PDF-Classlib
- Aanzienlijke configuratie-uitbreidingen in het beheergedeelte
- Ondersteunt veel LMO-uitvoervariabelen in het template
- Bugfixes uit het LMO-forum
- En nog veel meer

**1.4.0**

- Aangepast aan LMO 4.2.0 en PHP 8
- Integratie in de beheerinterface via hooks in de LMO-kern
- PDF-export via de eigen PDF-Classlib van LMO (Cezpdf)
- Talrijke bugfixes
