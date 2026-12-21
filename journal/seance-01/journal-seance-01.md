# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003252 |
| **Nom et prénom** | ANDRIANASOLO Diarintsoa Natiora|
| **Date** | 21/12/2026 |
| **Durée réelle** | 4 heure|
| **Dépôt public** | https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `8d6282c` — `Merge branch 'seance-01'` (tag `seance-01`)|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|14:10 | 1 | Squelette liste.html complété (11 trous), Ajout 3 équipements avec les nouvels etats| Aucune erreur détectée en raison de l'indisponibilité du validateur W3C , on a du utiliser l'extension local:HTMLValidate|  verfier les erreurs et essaie corriger les balises|
|15:00 | 2 | Squelette formulaire.html complété (4 trous), Ajout 3 équipements dans le select| 1 type de champ nom correspondant | retrouver le bon syntaxe | |
| 16:00 | 3 | Mise en forme Bootstrap 5.3 sur liste.html et formulaire.html (tableau rayé + survol, pastilles d'état, bouton « Voir » en btn-outline-primary btn-sm, grille row/col-md-6 pour les dates, pied de page discret centré) | Vérification des espacements responsifs (my-4 my-md-5, bg-body-*) et du rendu sur mobile/tablette/desktop | Tester les liens/soumissions (F12), corriger les petites fautes d'orthographe (nouvels états, vérifier, syntaxe) |
| 16:30 | 4 | Réponse sur le seuil de repli de la navigation Bootstrap (navbar-expand-md, moins de 768 px) et tests responsifs (F12 à 360 px, 768 px et 1280 px) avec captures dans journal/seance-01/captures/ | Vérification de l'absence de débordement horizontal global (enveloppe .table-responsive, text-nowrap sur badges/boutons) | Archiver les captures à jour et noter les éventuels ajustements de colonnes |
| 17:00 | 5 | Structuration de detail.html selon la maquette Bootstrap 5.3 (.card / .card-body, en-tête flex avec pastille, bouton « Emprunter », <section> et .list-group pour l'historique) | Remplacement du <form> et des <label> détournés, correction de mb-6 inexistant et relecture sémantique |/ contrôle visuel final et mettre à jour le journal de bord |
| 17:25 | 6 | Défi niveau 3 (25 min, un au choix) : thème sombre (data-bs-theme + localStorage) sur liste.html, formulaire.html et detail.html | Synchronisation du bouton (syncThemeUI), gestion pageshow/storage et test en serveur local (file:// cloisonné) | Captures dans journal/seance-01/captures/ et validation finale du journal de bord |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :
- **`name="viewport"`** : désigne la zone visible de la page dans la fenêtre du navigateur. 
- **`la séparation de de thead et tbody `** permet une meilleure lisibilité du code, ciblage CSS/JS plus propre, accessibilité (lecteurs d'écran), et comportements utiles (ex. impression ou défilement).

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : 
`name` détermine la clé reçue par PHP lors de la soumission du formulaire ; `id` sert à cibler l'élément dans la page (dont la liaison avec `<label for="...">`).

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :
la navigation se plie a partir de md c'est-à-dire en dessous de 768 px (largeur strictement inférieure à 768 px), et la classe qui commande ce seuil dans Bootstrap 5.3 est navbar-expand-md

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.


### Échange n° 1
- **Partie / niveau** : Partie 1,niveau 1 — Questions ciblées : `<meta name="viewport">` et séparation `<thead>` / `<tbody>`
- **Essai seul avant le prompt** : Brouillon rédigé sur le cadrage mobile (`width=device-width`, `initial-scale=1`) et les blocs de tableau
- **Prompt envoyé** : À quoi sert `<meta name="viewport">` et pourquoi séparer `<thead>` et `<tbody>` ?
- **Réponse retenue** : Le rôle de `viewport` avec `width=device-width` / `initial-scale=1`, et la séparation `<thead>` pour les en-têtes / `<tbody>` pour les données.
- **Réponse rejetée ou modifiée** : l'IA donnait des définitions et explication difficile a comprendre, je lui ai dit de donner des analogies.
- **Vérification effectuée** : Cohérence vérifiée avec les balises présentes dans `liste.html` et `formulaire.html` (`<meta name="viewport" content="width=device-width, initial-scale=1">`, `<thead>`, `<tbody>`).
- **Apprentissage** : `viewport` évite le dézoom forcé sur mobile et `<thead>`/`<tbody>` rendent le tableau plus lisible, accessible et plus simple à cibler.
### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1 — Différence entre `id` et `name` (et usage côté PHP)
- **Essai seul avant le prompt** : Non précisé (lecture/comparaison des deux attributs sur `formulaire.html`)
- **Prompt envoyé** : Quelle différence entre `id` et `name` ? Laquelle servira à PHP en séance 2 ?
- **Réponse retenue** (résumé) : `id` identifie un élément de manière unique dans le DOM (CSS, JS, `<label for>`), tandis que `name` nomme le champ pour transmettre sa valeur au serveur (clés `$_POST` / `$_GET` en PHP).
- **Réponse rejetée ou modifiée**, Aucune modification majeure.
- **Vérification effectuée** : Croisement avec `formulaire.html` (chaque champ `<input>`, `<select>`, `<textarea>` possède bien un `id` et un `name` distincts et cohérents) ; aucune erreur de syntaxe HTML.
- **Apprentissage** : En PHP, c'est `name` qui définit la cle reçue a la soumission, alors que `id` sert a cibler l'element dans la page.

### Échange n° 3
- **Partie / niveau :** partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat) :** 12 min. J'avais mis `col-6` sur mes deux dates : elles restaient côte à côte même sur mobile, alors que je voulais les empiler.
- **Prompt envoyé :** « Dans Bootstrap 5, explique la différence entre col-6 et col-md-6 avec un exemple pour deux champs de formulaire. Ne génère pas toute la page. »
- **Réponse retenue (résumé) :** `col-6` prend 50 % de la largeur à toutes les tailles. `col-md-6` prend 100 % sous 768 px et 50 % au-dessus.
- **Réponse rejetée ou modifiée, avec la raison :** l'IA proposait aussi une version avec 4 niveaux de breakpoints. Rejetée : inutile pour deux champs, et non demandée.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** page *Grid system* de la documentation, puis test à 500 px et 900 px dans les outils de développement.
- **Apprentissage (une phrase, avec vos mots) :** sans préfixe, une colonne ne change jamais de comportement ; le préfixe `md` dit « à partir de cette largeur ».

### Échange n° 4
- **Partie / niveau :** partie 3, niveau 1
- **Essai seul avant le prompt (durée, résultat) :** 5 min. J'avais écrit `my-md` sans chiffre en pensant que la taille `5` s'appliquait automatiquement.
- **Prompt envoyé :** « en combinant my-md que veux dire cela, ca s'applique directement en 5 la taille? »
- **Réponse retenue (résumé) :** `my-md` seul n'existe pas en Bootstrap 5.3 ; il faut un chiffre (`my-md-5`), et `my-4 my-md-5` applique `1.5rem` sous 768 px puis `3rem` à partir de 768 px.
- **Réponse rejetée ou modifiée, avec la raison :** aucune modification majeure, juste le rappel de ne pas utiliser `my-5` seul si on veut garder un écart plus compact sur mobile.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** inspection de `<main>` dans l'onglet Styles/Calculé (`F12`) à 360 px et 768 px.
- **Apprentissage (une phrase, avec vos mots) :** le breakpoint sert de condition pour appliquer une autre propriete (ex : a paritr de ...px , -> on applique ceci)

### Échange n° 5
- **Partie / niveau :** partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat) :** 8 min. J'avais mis `table-hover` sur `table` et `text-warning` sur `<td>`, mais les lignes n'étaient pas rayées et l'état n'avait pas de pastille.
- **Prompt envoyé :** « Que signifie concraitement ligne raye et et couleur pastille en notion d'interface graphique »
- **Réponse retenue (résumé) :** ajouter `table-striped` et `align-middle` sur `<table>`, et remplacer `text-warning` par `<span class="badge rounded-pill text-bg-*">`.
- **Réponse rejetée ou modifiée, avec la raison :** `text-warning` seul rejeté car il ne crée pas de pastille ; `bg-warning` seul écarté au profit de `text-bg-*` pour garder un contraste texte/fond lisible.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** relecture du tableau dans `liste.html` et contrôle visuel des trois états (vert, orange, rouge).
- **Apprentissage (une phrase, avec vos mots) :** raye ne signifie pas barrer mais c'est comme zebre, colorer un texte ne suffit pas pour faire un badge ; il faut combiner `.badge` et `text-bg-*`.

### Échange n° 6
- **Partie / niveau :** partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat) :** 4 min. J'hésitais entre `<button>` et `<a>` pour le lien « Voir » vers la fiche de détail .
- **Prompt envoyé :** peux-ton utiliser la proprite de btn su `<a>`.
- **Réponse retenue (résumé) :** utiliser `<a>` avec `btn btn-outline-primary btn-sm` pour conserver la navigation vers `detail.html?code=...`.
- **Réponse rejetée ou modifiée, avec la raison :** `<button>` rejeté car il convient mieux aux actions sur la page courante (soumission, modale) qu'à un lien de détail.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** clic sur « Voir » dans le navigateur et vérification du survol (`:hover`) en fond bleu.
- **Apprentissage (une phrase, avec vos mots) :** on peut utiliser les proprietes de btn sur `<a>`.

### Échange n° 7
- **Partie / niveau :** partie 3, niveau 3
- **Essai seul avant le prompt (durée, résultat) :** 6 min. Je savais placer `border-top` et `text-center`, mais je voulais vérifier la classe reel qui sera le plus adapte.
- **Prompt envoyé :** « pour obtenir reelement le centrage et le texte discret , je dois utilise quel propriete ? »
- **Réponse retenue (résumé) :** on peut utiliser `bg-body-tertiary `,`bg-body-secondary` pour le fond du footer et `container` pour la centralisation avec l'ensemble du header et main.
- **Réponse rejetée ou modifiée, avec la raison :** piste d'inventer une variante `bg-body-quaternary` rejetée car absente de la palette par défaut de Bootstrap 5.3.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** test de `footer` avec `border-top mt-4 mt-md-5 py-3 bg-body-tertiary` et contrôle de l'alignement avec `container`.
- **Apprentissage (une phrase, avec vos mots) :** containe permet de centraliser le contenu en genral avec le header et le main, le texter-center va ensuite le centraliser pa rapport a son parent.

### Échange n° 8
- **Partie / niveau :** partie 4, niveau 2 (tests responsifs)
- aucun echange



### Échange n° 9
- **Partie / niveau :** partie 5, fiche `detail.html`
- **Essai seul avant le prompt (durée, résultat) :** 15 min. J'avais mis un `<form>`, des `<label>` avec `for="date_sortie"` / `date_retour` et `mb-6` sur la fiche de détail, sans carte ni historique structuré.J'vais suivi le principe dans la formulaire
- **Prompt envoyé :** « voici la maquette demande , comment ameliorer mon code pour obtenir une visuel coherente »
- **Réponse retenue (résumé) :** remplacer le `<form>` et les `<label>` par une `.card` (`.card-body`), un en-tête flex avec pastille, un lien « Emprunter », et une `<section>` avec `.list-group` pour l'historique ; supprimer `mb-6`.
- **Réponse rejetée ou modifiée, avec la raison :** la grille `row`/`col-sm-4` avec `<label>` de mon brouillon a été rejetée car elle détournait des champs de formulaire pour afficher des métadonnées.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** relecture de la hiérarchie `h1` (`.h4`) / `h2` (`.h5`) et vérification de l'alignement de la pastille sur mobile et bureau.
- **Apprentissage (une phrase, avec vos mots) :** on utilise card,section ,et au la classe list-group  , pour des eventuels details ou groupe d'information. pour les alignes visuels et structuration , on doit maitriser les flexbox

### Échange n° 10
- **Partie / niveau :** partie 5, compréhension des composants
- **Essai seul avant le prompt (durée, résultat) :** 3 min. Je voulais m'assurer de bien distinguer les rôles de `.card`, `<section>` et des utilitaires Flexbox avant de les documenter.
- **Prompt envoyé :** « explique tout lesnouveaux propriete et balise que tu utilise : card, section flex .. »
- **Réponse retenue (résumé) :** distinction entre balises sémantiques (`<section>`, `<ul>`/`<li>`), composant `.card`/`.card-body`, `.list-group` et utilitaires flex (`d-flex`, `flex-wrap`, `justify-content-between`, `gap-2`).
- **Réponse rejetée ou modifiée, avec la raison :** aucune modification ; la réponse a servi de base de vocabulaire pour le journal de bord.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** recoupe avec les classes présentes dans `detail.html` et la documentation Bootstrap 5.3.
- **Apprentissage (une phrase, avec vos mots) :** associer `d-flex`, `flex-wrap` et `justify-content-between` permet d'aligner titre et badge proprement sans faire déborder l'écran étroit.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `localStorage` (`bs-theme`) désynchronisé d'une page à l'autre (`liste.html`, `formulaire.html`, `detail.html`) | Ouverture directe en `file://`, où certains navigateurs cloisonnent le stockage par fichier ou origine isolée | Tester et valider sur un serveur local (`http://127.0.0.1:...` ou Live Server) pour partager la même origine | Lancer le serveur local dès le début du TP et vérifier la persistance sur plusieurs pages/onglets |
| Texte du bouton `#theme-toggle` ou `aria-pressed` décalé par rapport au thème affiché | Absence de synchronisation initiale ou de réévaluation après retour arrière / autre onglet | Appeler `syncThemeUI()` au chargement et écouter `pageshow` ainsi que `storage` | Centraliser la lecture de `data-bs-theme` et la mise à jour du bouton dans une fonction unique |
| Effet `col-md-6` inversé lors du redimensionnement (`500 px` vs `900 px`) | Oubli du sens `min-width` de `md` en relecture : colonne testée sans `col-12` de repli sous `768 px` | Ajouter `col-12 col-md-6` sur les blocs et vérifier la largeur effective dans `F12` à `500 px` et `900 px` | Inspecter le layout aux deux extrêmes du breakpoint avant de valider l'intégration |
| Débordement ou marges absentes sur un conteneur de page | Mauvais choix de classe utilitaire entre `.container` et `.container-fluid` sur l'enveloppe principale | Basculer sur `.container` pour le contenu centré et `.container-fluid` pour la barre de navigation pleine largeur | Fixer la règle de conteneur dans le gabarit de base dès la première page |
| Classe `mb-6` sans effet sur `detail.html` | `mb-6` n'existe pas dans l'échelle d'espacement par défaut de Bootstrap 5.3 (0 à 5) | Remplacer par `mb-4` / `mb-5` ou un utilitaire existant | Vérifier les classes utilitaires dans l'inspecteur ou l'autocomplétion CSS |
| Balisage de `detail.html` peu sémantique | Utilisation de `<form>` / `<label>` détournés pour l'affichage ou l'historique | Remplacer par `<section>`, `.card` / `.card-body`, en-tête flex et `.list-group` | Choisir la balise selon le rôle métier avant d'ajouter les classes Bootstrap |
---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi (A, B, C ou D) :** A — Thème sombre (`data-bs-theme` sur `<html>`).
- **Démarche suivie :** Mettre le bouton qui change le mode dans le nav mais a droite , grace a `me-auto` ;creation du script js , pour lecture de `localStorage` (`bs-theme`) au chargement pour appliquer l'attribut sur `document.documentElement`, synchronisation du libellé (du bouton) et de `aria-pressed`, puis la fonction generale qui permet de change le html en dark ou light.
- **Résultat (captures dans `journal/seance-01/captures/`) :** bascule clair/sombre fonctionnelle sur `liste.html`.
- **Limites constatées :** ouverture directe en `file://` susceptible d'isoler ou cloisonner `localStorage` selon le navigateur/origine (désynchronisation au changement de page), absence de synchronisation automatique du texte du bouton au premier chargement sans `syncThemeUI()`, et risque d'écrasement visuel si du CSS maison force des couleurs fixes ou si une extension de thème intervient.


## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> voici 4 balises :  
- **`<header>`** : represente l'en-tête d'une page ou d'une section
- **`<nav>`** : regroupe les liens de navigation principaux.
- **`<main>`** : contient le contenu central et unique de la page 
- **`<footer>`** : représente le pied de page de la page ou d'une section

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour relier explicitement le texte du label au champ correspondant

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 
À 500 px : trop petit pour md → l'élément prend toute la largeur (100 %).

À 900 px : assez grand pour md → l'élément prend la moitié (6 colonnes sur 12).

**4. Différence entre `container` et `container-fluid`**

> container : occupe  largeur du contenu mais avec un seuil tandis que container-fluid occupe toujours 100% de la largeur du contenu

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> ca depend de celui qui est charger en dernier

**6. Intérêt et coût d'un framework CSS**

> Interet : tout est centraliser ,moins de reecriture de code
> Cout: difficile pour les personalisations specifiques, dependance au framework

---

## 7. Bilan

- **Une notion maintenant claire :** Je comprends mieux la structure et le rôle des balises HTML sémantiques.

- **Une notion encore floue :** J'ai encore quelques difficultés à comprendre certaines classes spécifiques de Bootstrap et leur fonctionnement.

- **Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :** Actuellement, je suis capable d'expliquer toutes les lignes de code utilisées. mais des-fois j'oublie le role de quelque class bootstrap

- **Part du travail assistée par l'IA (estimation en %) :** Environ 30 %.

- **Question à poser en début de séance 2 :** Comment fonctionne la communication entre un formulaire HTML et PHP ? 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
