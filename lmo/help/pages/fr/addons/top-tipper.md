# TopTipper

1. [Configuration requise](#1-configuration-requise)
2. [Installation et fichiers](#2-installation-et-fichiers)
3. [Téléchargement](#3-telechargement)

![TopTipper](./assets/media/toptipper.png)

L'addon TopTipper affiche un mini-classement des meilleurs pronostiqueurs du jeu de pronostics de ton LMO. Tu peux l'intégrer dans n'importe quelle page, par exemple sur la page d'accueil de ton club.

---

## 1. Configuration requise

- LMO version 4.2.0 ou supérieure avec le jeu de pronostics activé et au moins une évaluation
- PHP 8.2 ou supérieur

---

## 2. Installation et fichiers

Copie le contenu du dossier `lmo/` du paquet dans le répertoire principal du LMO (les fichiers de même nom sont écrasés, fais d'abord une sauvegarde). Adapte `kal.tipp` et intègre `tipp.php`, ou reprends son contenu dans une page de ton site.

| Fichier | Dossier | Rôle |
|---|---|---|
| `toptipper.php` | `addon/tipp/` | L'addon lui-même |
| `kal.tipp` | `config/tipp/` | Configuration, peut être renommée |
| `round.tpl.php`, `standard.tpl.php` | `template/tipp/` | Modèles d'exemple |
| `tipp.php` | Répertoire principal du LMO | Page d'exemple qui intègre l'addon |

**Configuration** (`config/tipp/kal.tipp`)

Le fichier peut être renommé. L'extension `.tipp` doit rester, et le nouveau nom doit figurer dans `tipp.php` à `$multi` (sans extension).

| Entrée | Signification |
|---|---|
| `modus=1` | Laisser à 1, réservé pour des extensions futures |
| `anzahl_tipper=5` | Nombre de pronostiqueurs affichés |
| `all=0` | `0` affiche le classement d'une ligue (`file`), `1` le classement général de toutes les ligues |
| `file=1l_2023-24.l98` | Ta ligue |
| `template=round` | Nom du modèle sans l'extension `.tpl.php` |

**Intégration** (`tipp.php`)

```php
<?php
$multi = 'kal'; // config/tipp/kal.tipp
require __DIR__ . '/init.php';
include PATH_TO_ADDONDIR . '/tipp/toptipper.php';
```

**Modèles**

Les modèles se trouvent dans `template/tipp/`. Les lignes des pronostiqueurs sont entre `<!-- BEGIN Inhalt -->` et `<!-- END Inhalt -->`. `round.tpl.php` est un tableau moderne aux angles arrondis avec marques de couleur pour les places 1 à 3, `standard.tpl.php` un tableau simple.

| Balise | Description |
|---|---|
| `<!--URLTipp-->`, `<!--gotoTipp-->` | Lien et nom du lien vers le jeu de pronostics |
| `<!--URLLMO-->`, `<!--gotoLMO-->` | Lien et nom du lien vers le LMO |
| `<!--LetzteAuswertung-->` | Date de la dernière mise à jour de la ligue |
| `<!--Platz-->`, `<!--Name-->`, `<!--Punkte-->` | Place, nom et points des pronostiqueurs (dans le bloc `Inhalt`) |
| `<!--Trend-->` | Flèche ▲ ou ▼ si la place a changé depuis la dernière journée évaluée |

---

## 3. Téléchargement

- [TopTipper sur GitHub](https://github.com/henshingly/toptipper/releases/latest)
