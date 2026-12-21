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
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|14:10 | 1 | Squelette liste.html complété (11 trous), Ajout 3 équipements avec les nouvels etats| Aucune erreur détectée en raison de l'indisponibilité du validateur W3C , on a du utiliser l'extension local:HTMLValidate|  verfier les erreurs et essaie corriger les balises|
|15:00 | 2 | Squelette formulaire.html complété (4 trous), Ajout 3 équipements dans le select| 1 type de champ nom correspondant | retrouver le bon syntaxe | |
| | 3 | | | |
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

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.


### Échange n° 

- **Partie / niveau** : Partie 1,niveau 1 — Questions ciblées : `<meta name="viewport">` et séparation `<thead>` / `<tbody>`
- **Essai seul avant le prompt** : Brouillon rédigé sur le cadrage mobile (`width=device-width`, `initial-scale=1`) et les blocs de tableau
- **Prompt envoyé** : À quoi sert `<meta name="viewport">` et pourquoi séparer `<thead>` et `<tbody>` ?
- **Réponse retenue** : Le rôle de `viewport` avec `width=device-width` / `initial-scale=1`, et la séparation `<thead>` pour les en-têtes / `<tbody>` pour les données.
- **Réponse rejetée ou modifiée** : l'IA donnait des définitions et explication difficile a comprendre, je lui ai dit de donner des analogies.
- **Vérification effectuée** : Cohérence vérifiée avec les balises présentes dans `liste.html` et `formulaire.html` (`<meta name="viewport" content="width=device-width, initial-scale=1">`, `<thead>`, `<tbody>`).
- **Apprentissage** : `viewport` évite le dézoom forcé sur mobile et `<thead>`/`<tbody>` rendent le tableau plus lisible, accessible et plus simple à cibler.
### Échange n° 

- **Partie / niveau** : Partie 2, niveau 1 — Différence entre `id` et `name` (et usage côté PHP)
- **Essai seul avant le prompt** : Non précisé (lecture/comparaison des deux attributs sur `formulaire.html`)
- **Prompt envoyé** : Quelle différence entre `id` et `name` ? Laquelle servira à PHP en séance 2 ?
- **Réponse retenue** (résumé) : `id` identifie un élément de manière unique dans le DOM (CSS, JS, `<label for>`), tandis que `name` nomme le champ pour transmettre sa valeur au serveur (clés `$_POST` / `$_GET` en PHP).
- **Réponse rejetée ou modifiée**, avec la raison : Aucune modification majeure ; formulation conservée et enrichie avec le lien explicite vers `$_POST` / `$_GET`.
- **Vérification effectuée** : Croisement avec `formulaire.html` (chaque champ `<input>`, `<select>`, `<textarea>` possède bien un `id` et un `name` distincts et cohérents) ; aucune erreur de syntaxe HTML.
- **Apprentissage** : En PHP, c'est `name` qui définit la cle reçue a la soumission, alors que `id` sert a cibler l'element dans la page.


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
