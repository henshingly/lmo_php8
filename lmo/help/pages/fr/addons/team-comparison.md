# Comparaison d'équipes

![Vue de la comparaison d'équipes](./assets/media/teamv01.png)

1. [Configuration requise](#1-configuration-requise)
2. [Modèles](#2-modeles)
3. [Téléchargement](#3-telechargement)
4. [Historique des versions](#4-historique-des-versions)

La comparaison d'équipes est un addon pour LMO 4. Elle compare les matchs de la saison en cours avec les ligues que tu définis et les affiche, s'ils existent. L'apparence peut être adaptée librement via des [modèles](#2-modeles). Tu peux aussi utiliser la comparaison d'équipes sans ligues d'archive, p. ex. comme aide d'orientation dans le jeu de pronostics. Tu vois ainsi en un coup d'œil la place au classement, le match aller et le match retour, les confrontations passées et plus encore.

---

## 1. Configuration requise

- LMO version 4.2.0 ou supérieure. Le LMO contient la liaison pour l'addon, aucun fichier du LMO n'a besoin d'être modifié.
- PHP 8.2 ou supérieur. Pour la sortie PDF, les extensions PHP `mbstring` et `iconv`. La bibliothèque PDF est fournie avec l'addon.

---

## 2. Modèles

Comme pour le LMO, tu peux adapter librement la structure et le design de la comparaison d'équipes. Après l'installation, tu trouves des exemples dans le sous-répertoire `stats` du dossier de modèles `template`. Tu peux créer autant de modèles que tu veux (extension `.tpl.php`).

> Copie le contenu du dossier `lmo/` dans le répertoire principal du LMO. Dans le menu d'administration, tu configures la comparaison d'équipes par ligue sous « Team Vergleich » ; elle est activée dans les paramètres de base de la ligue, sous *Liens*. Le paramètre « Affichage » (superposition, fenêtre popup ou nouvel onglet) se trouve sous *Paramètres généraux*. Le paquet contient aussi un `README.md`.

---

## 3. Téléchargement

- [Comparaison d'équipes sur GitHub](https://github.com/henshingly/lmo-teamvergleich/releases/latest)

---

## 4. Historique des versions

**Version 2.0**

- Fonctionne avec PHP 8.2 et supérieur, plus aucun fichier du noyau dans le paquet (la liaison fait partie du LMO à partir de la 4.2.0)
- Nouveau modèle par défaut `modern` avec thème clair et sombre, barre de bilan et la mention « Aucune rencontre jusqu'à présent »
- Affichage en superposition sur la page (ou popup, ou nouvel onglet), aussi sur mobile
- Les ligues au format coupe sont prises en charge
- PDF en UTF-8 (accents)

**Version 1.1**

![Vue de la comparaison d'équipes](./assets/media/teamv02.png)

- Sortie sous forme de fenêtre contextuelle
- Sortie de la date, de l'heure, de la note et du compte rendu du match
- Place au classement des équipes recherchées
- Statistiques par victoires, nuls et défaites
- Affichage des matchs passés et à venir des équipes
- Intégration dans le calendrier du LMO
- Intégration dans le jeu de pronostics
- Adaptation à la routine de langue du LMO, sortie PHP et PDF
- Corrections de bogues

**Version 1.0**

- Sortie de la rencontre en PHP ou PDF
- Intégration dans les résultats
