# Partie I — Questions & réponses HTML

## 1. Pourquoi utiliser UTF-8 ? Quelles alternatives existent ?

**UTF-8** est l'encodage standard du Web : il couvre presque tous les alphabets, accents (`é`, `à`, `ç`) et emojis, tout en restant compact pour les caractères latins.

* **Alternatives historiques / spécifiques :**
  * `ISO-8859-1` / `Latin-1` : limité aux langues d'Europe occidentale (risque de cassure sur d'autres alphabets).
  * `Windows-1252` : variante Microsoft de Latin-1 (sources fréquentes de bugs d'encodage).
  * `UTF-16` : plus lourd pour le HTML classique (surtout utilisé en interne dans certains systèmes/API).
  * `ASCII` : uniquement les caractères anglais de base (pas d'accents).

* **Analogie :** UTF-8, c'est le passeport universel ; les anciens encodages sont des cartes locales qui ne fonctionnent plus dès qu'on change de pays.

---

## 2. À quoi sert `<meta name="viewport">` et `content="width=device-width, initial-scale=1"` ?

* **`name="viewport"`** : désigne la zone visible de la page dans la fenêtre du navigateur.
* **`width=device-width`** : cale la largeur de référence de la page sur la largeur réelle de l'écran.
* **`initial-scale=1`** : fixe le niveau de zoom initial à 100 % (pas de dézoom forcé au chargement).
* *(Précision)* : la balise n'a pas « quatre propriétés », mais des attributs/directives ; on voit souvent aussi `viewport-fit=cover` (écrans à encoche) ou `maximum-scale` (à éviter en général pour l'accessibilité).
* **Si absent ou mal réglé :** sur mobile, le navigateur simule souvent un écran large (~980 px) puis dézoome tout : texte minuscule, défilement horizontal et boutons difficiles à toucher.

* **Analogie :** c'est l'appareil photo qui cadre la scène au format du téléphone au lieu de photographier un écran géant de loin.

---

## 3. À quoi servent `<nav>`, `<ul>` et `<li>` ?

* **`<nav>`** : bloc sémantique qui regroupe les liens de navigation principaux.
* **`<ul>`** : liste non ordonnée (à puces).
* **`<li>`** : un élément de cette liste.

* **Analogie :** `<nav>` est le panneau indicateur, `<ul>` est la liste des directions, et chaque `<li>` est une flèche.

---

## 4. Quand utiliser `<header>` et `<main>` ?

* **`<header>`** : en-tête d'introduction (d'une page ou d'une section) : titre, logo, navigation. Peut apparaître plusieurs fois dans un document.
* **`<main>`** : cœur unique du contenu de la page (hors en-tête/pied/navigation répétitifs). Une seule fois visible par page.

* **Analogie :** `<header>` est la couverture/le bandeau du magazine ; `<main>` est l'article principal.

---

## 5. Pourquoi séparer `<thead>` et `<tbody>` ?

* **`<thead>`** : regroupe les lignes d'en-tête (titres des colonnes).
* **`<tbody>`** : regroupe les lignes de données.
* **Intérêt :** meilleure lisibilité du code, ciblage CSS/JS plus propre, accessibilité (lecteurs d'écran), et comportements utiles (ex. impression ou défilement).

* **Analogie :** séparer les étiquettes des colonnes en haut du classeur du contenu des fiches en dessous.