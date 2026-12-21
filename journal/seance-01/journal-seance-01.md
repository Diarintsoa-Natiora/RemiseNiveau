# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003252 |
| **Nom et prénom** | ANDRIANASOLO Diarintsoa Natiora|
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|14:10 | 1 | Squelette liste.html complété (11 trous), Ajout 3 équipements avec les nouvels etats| Aucune erreur détectée en raison de l'indisponibilité du validateur W3C , on a du utiliser l'extension local:HTMLValidate|  verfier les erreurs et essaie corriger les balises|
|15:00 | 2 | Squelette formulaire.html complété (4 trous), Ajout 3 équipements dans le select| 1 type de champ nom correspondant | retrouver le bon syntaxe | |
| 16:00 | 3 | Mise en forme Bootstrap 5.3 sur liste.html et formulaire.html (tableau rayé + survol, pastilles d'état, bouton « Voir » en btn-outline-primary btn-sm, grille row/col-md-6 pour les dates, pied de page discret centré) | Vérification des espacements responsifs (my-4 my-md-5, bg-body-*) et du rendu sur mobile/tablette/desktop | Tester les liens/soumissions (F12), corriger les petites fautes d'orthographe (nouvels états, vérifier, syntaxe) |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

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
- **Prompt envoyé :** peux-ton utiliser la proprite de btn su <a>
- **Réponse retenue (résumé) :** utiliser `<a>` avec `btn btn-outline-primary btn-sm` pour conserver la navigation vers `detail.html?code=...`.
- **Réponse rejetée ou modifiée, avec la raison :** `<button>` rejeté car il convient mieux aux actions sur la page courante (soumission, modale) qu'à un lien de détail.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** clic sur « Voir » dans le navigateur et vérification du survol (`:hover`) en fond bleu.
- **Apprentissage (une phrase, avec vos mots) :** on peut utiliser les proprietes de btn su <a>.

### Échange n° 7
- **Partie / niveau :** partie 3, niveau 3
- **Essai seul avant le prompt (durée, résultat) :** 6 min. Je savais placer `border-top` et `text-center`, mais je voulais vérifier la classe reel qui sera le plus adapte.
- **Prompt envoyé :** « pour obtenir reelement le centrage et le texte discret , je dois utilise quel propriete ? »
- **Réponse retenue (résumé) :** on peut utiliser `bg-body-tertiary `,`bg-body-secondary` pour le fond du footer et `container` pour la centralisation avec l'ensemble du header et main.
- **Réponse rejetée ou modifiée, avec la raison :** piste d'inventer une variante `bg-body-quaternary` rejetée car absente de la palette par défaut de Bootstrap 5.3.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** test de `footer` avec `border-top mt-4 mt-md-5 py-3 bg-body-tertiary` et contrôle de l'alignement avec `container`.
- **Apprentissage (une phrase, avec vos mots) :** containe permet de centraliser le contenu en genral avec le header et le main, le texter-center va ensuite le centraliser pa rapport a son parent.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
