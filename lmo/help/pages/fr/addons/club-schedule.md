# Calendrier du club

L'addon Calendrier du club crée un calendrier global de ton club à partir de toutes les ligues du LMO, avec des ligues et équipes au choix. Les fichiers de sortie peuvent être intégrés à ton site via un lien.

![Vue du calendrier du club](./assets/media/vereinsplan01.png)

**Caractéristiques :**

- De nombreuses options de configuration dans l'espace d'administration
- Sortie sous forme de vue dynamique (fonction de défilement par mois) ou de vue statique
- Création de calendriers globaux, à domicile et à l'extérieur
- Liste compacte des résultats relative à la journée en cours
- Export PDF des calendriers du club
- Prise en charge de nombreuses variables de sortie du LMO dans les modèles fournis

---

1. [Configuration requise](#1-configuration-requise)
2. [Configuration](#2-configuration)
3. [Intégration](#3-integration)
4. [Téléchargement](#4-telechargement)
5. [Historique des versions](#5-historique-des-versions)

![Appel de l'administration du calendrier du club](./assets/media/vereinsplan02.png)

---

## 1. Configuration requise

- Un LMO 4.2.0 ou supérieur fonctionnel (PHP 8). L'intégration dans l'interface d'administration fait déjà partie du LMO, des modifications manuelles de fichiers du LMO ne sont plus nécessaires.
- L'export PDF nécessite la bibliothèque de classes PDF (`addon/classlib/classes/pdf` avec la classe PDF de [Wayne Munro, R&OS Ltd](http://www.ros.co.nz/pdf)). Elle est livrée avec le LMO à partir de la version 4.2.0 ; l'add-on PDF n'est pas nécessaire.

---

## 2. Configuration

L'addon **Calendrier du club** se gère via l'interface d'administration du LMO.

![Configuration du calendrier du club](./assets/media/vereinsplan03.png)

---

## 3. Intégration

> Des instructions d'installation détaillées sont fournies avec chaque version.

---

## 4. Téléchargement

- [Calendrier du club version 1.4](https://github.com/henshingly/lmo-vereinsplan)
- [Derniers ajustements (GitHub)](https://github.com/henshingly/lmo-vereinsplan/commits/main)

---

## 5. Historique des versions

**1.0.0**

- Sortie de base

**1.1.0**

- Tri des ligues dans l'interface de configuration
- Répertoire des ligues sélectionnable dans l'interface de configuration
- Diverses fonctions de défilement dans le fichier de sortie
- Création de PDF en combinaison avec l'addon LMO PDF Printer 1.0 Alpha 1
- Et bien plus

**1.3.0**

- Prend en charge les liens : calendrier de l'équipe, page d'accueil, classement ou compte rendu du match
- Inclut les écussons d'équipe
- Création de PDF via la Classlib PDF intégrée du LMO
- Importantes extensions de configuration dans l'espace d'administration
- Prend en charge de nombreuses variables de sortie du LMO dans le modèle
- Corrections de bogues issues du forum du LMO
- Et bien plus

**1.4.0**

- Adaptation au LMO 4.2.0 et à PHP 8
- Intégration dans l'interface d'administration via des hooks dans le noyau du LMO
- Export PDF via la Classlib PDF propre au LMO (Cezpdf)
- Nombreuses corrections de bogues
