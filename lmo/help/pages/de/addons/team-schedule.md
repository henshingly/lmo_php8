# Team Plan

1. [Systemvoraussetzung](#1-systemvoraussetzung)
2. [Konfiguration](#2-konfiguration)
3. [Einbindung](#3-einbindung)
4. [Download](#4-download)
5. [Versionsverlauf](#5-versionsverlauf)

![TeamPlan-Ansicht](./assets/media/teampl01.png)

Das Addon ermöglicht die Ausgabe des Spielplans einer ausgewählten Mannschaft als PDF-Dokument – direkt über den Link „Spielpläne" im LMO.

---

## 1. Systemvoraussetzung

- LMO ab Version 4.2.0
- Der Teamplan ist Teil des [PDF-Addons](#addon-pdf-schedule) und wird mit diesem installiert. Am LMO müssen keine Dateien mehr geändert werden.

---

## 2. Konfiguration

Alle Einstellungen stehen im Adminmenü unter „PDF-Design" (nur Voll-Admin) auf einer Seite. Für den Teamplan gelten:

| Einstellung | Beschreibung |
|---|---|
| Mannschaftsname | lang / mittel / kurz |
| Ausgewählte Mannschaft hervorheben | aus / an |
| Sortierung | nach Spieltag oder nach Datum |
| Format | A4 quer oder hoch |
| Hin- und Rückrunde | auf 1 Seite oder auf 2 Seiten |

Das Design („Modern" oder „Klassisch"), Schrift, Farben und Icons gelten für alle PDF-Ausgaben, siehe [PDF Spielplan](#addon-pdf-schedule).

---

## 3. Einbindung

Nach der Installation des PDF-Addons erscheint unterhalb der Auswahl „Spielpläne" die Schaltfläche **Spielplan als PDF-Dokument**. Sie zeigt alle Partien der ganzen Saison der gewählten Mannschaft.

> **Hinweis:** Der Copyrighthinweis mit Versionsinformationen darf **nicht** geändert oder entfernt werden!

---

## 4. Download

- [PDF-Addon auf GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

---

## 5. Versionsverlauf

**1.0**
- Spielplanausgabe im PDF-Format

**2.0**
- Sortierung der Ausgabe
- Hervorhebung des ausgewählten Teams
- Teamname und Format wählbar
- Getrennte Ausgabe für Hin- und Rückrunde

---