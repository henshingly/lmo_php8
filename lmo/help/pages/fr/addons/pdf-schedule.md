# Calendrier PDF

1. [Configuration requise](#1-configuration-requise)
2. [Installation](#2-installation)
3. [Les sorties PDF](#3-les-sorties-pdf)
4. [Paramètres](#4-parametres)
5. [Téléchargement](#5-telechargement)

![Vue du calendrier](./assets/media/spielplan.png)

Avec cet addon, tu crées le classement, une journée, le calendrier de la ligue et le calendrier d'une équipe sous forme de document PDF. Le fichier PDF est créé directement dans le navigateur et affiché dans une fenêtre au-dessus de la page.

---

## 1. Configuration requise

- LMO version 4.2.0 ou supérieure. Le LMO contient la liaison pour l'addon, aucun fichier du LMO n'a besoin d'être modifié.
- PHP 8.2 ou supérieur avec les extensions `mbstring` et `iconv`. La classe PDF (R&OS) est fournie avec l'addon.

---

## 2. Installation

Télécharge le paquet, décompresse-le et copie les dossiers `addon`, `config`, `img` et `lang` dans le répertoire principal du LMO. Les fichiers existants du LMO ne sont pas écrasés. Les boutons de la sortie PDF apparaissent ensuite dans les vues de la ligue, et l'entrée « PDF design » dans le menu d'administration. Pour le retirer, supprime le dossier `addon/pdf`.

---

## 3. Les sorties PDF

- **Classement et journée :** bouton « Matchday as pdf-document » à côté de « Imprimer la journée actuelle »
- **Calendrier de la ligue :** bouton « Schedule as pdf-document » à côté de « Imprimer le calendrier de la ligue »
- **Calendrier d'une équipe :** bouton « Match Schedule as pdf-document » sous la sélection « Calendriers »

Les ligues au format coupe ne peuvent pas être sorties en PDF. Si le fichier de ligue est invalide ou absent, une page d'erreur s'affiche.

---

## 4. Paramètres

Dans le menu d'administration, tous les paramètres se trouvent sur une seule page sous « PDF design » (administrateur complet uniquement). Les saisies sont vérifiées avant l'enregistrement.

- **Design :** « Moderne » (par défaut) avec en-tête et pied de page sur chaque page, numéro de page et tableaux sobres dans la couleur d'accent, ou « Classique » avec des barres latérales colorées comme auparavant.
- Police, icônes des équipes, couleurs et lignes des tableaux.
- « Valeurs par défaut » réinitialise tout. Les liens vers la sortie de test montrent aussitôt le résultat avec une ligue (enregistre d'abord).

---

## 5. Téléchargement

- [Addon PDF sur GitHub](https://github.com/henshingly/lmo-pdf-addon/releases/latest)

> Le fichier `readme.pdf` du paquet contient des instructions détaillées (en allemand).
