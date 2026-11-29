# Calendrier de l'équipe

1. [Configuration requise](#1-configuration-requise)
2. [Configuration](#2-configuration)
3. [Intégration](#3-integration)
4. [Téléchargement](#4-telechargement)
5. [Historique des versions](#5-historique-des-versions)

![Vue du calendrier de l'équipe](./assets/media/teampl01.png)

L'addon permet de sortir le calendrier d'une équipe choisie sous forme de document PDF, directement via le lien « Calendriers » du LMO.

---

## 1. Configuration requise

- LMO version 4.2.0 ou supérieure
- Le calendrier d'équipe fait partie de l'[addon PDF](#addon-pdf-schedule) et s'installe avec lui. Aucun fichier du LMO n'a besoin d'être modifié.

---

## 2. Configuration

Tous les paramètres se trouvent sur une seule page du menu d'administration, sous « PDF design » (administrateur complet uniquement). Pour le calendrier d'équipe :

| Paramètre | Description |
|---|---|
| Nom de l'équipe | long / moyen / court |
| Mettre en évidence l'équipe choisie | non / oui |
| Tri | par journée ou par date |
| Format | A4 paysage ou portrait |
| Matchs aller et retour | sur 1 page ou sur 2 pages |
| Page d'accueil | Texte en marge, p. ex. l'adresse de ta page d'accueil |

Le design (« Moderne » ou « Classique »), la police, les couleurs et les icônes valent pour toutes les sorties PDF, voir [Calendrier PDF](#addon-pdf-schedule).

---

## 3. Intégration

Après l'installation de l'addon PDF, le bouton **Match Schedule as pdf-document** apparaît sous la sélection « Calendriers ». Il affiche toutes les rencontres de la saison de l'équipe choisie.

> **Remarque :** La mention de copyright avec les informations de version ne doit **pas** être modifiée ni supprimée !

---

## 4. Téléchargement

- [Addon PDF sur GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

---

## 5. Historique des versions

**1.0**

- Sortie du calendrier au format PDF

**2.0**

- Tri de la sortie
- Mise en évidence de l'équipe choisie
- Nom d'équipe et format au choix
- Sortie séparée pour l'aller et le retour
