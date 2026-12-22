# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003252|
| **Nom et prénom** | ANDRIANASOLO Diarintsoa Natiora |
| **Date** | 22/12/2026|
| **Durée réelle** | |
| **Dépôt public** |https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows et php 8.2.12|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11:05| 1 | Squelette schema.sql,db.php et init.php complétés (10 trous) J'ai compété les trous ensuite exécuter php init.php pour créer le fichier pret.sqlite| Dans le fichier db.php et init.php , j'avais du mal retrouver les codes manquants| j'ai du demander la signification des fonctions et se documenter pour trouver  : exc,sqlite,ERRMODE_EXCEPTION,FETCH_ASSOC ...|
| 11:52| 2 | Squelette liste.php modifié et complété (5 trous) , on a dynamisé l'affichage des equipements en utilisant directement les données dans la base , on a applique les pastilles pour l'etat| ecriture imbrique de la condition pour la detection des etats et la determination des classes | se documenter sur l'ecriture des condtion ->  condtion ? si vrai : si faux |
|12:30 | 3 |j'ai rendu le formulaire operationnel(mettre le traitement dans la meme page),rendre la liste deroulanate de la formulaire dynamique, si on envoie un parametre dans l'url formulaire.php : l'equipement correspondant sera preselectionne, valider les valeurs saisies dans le traitement et retourne des messages en cas d'erreur, les valeurs affiches sont echappes et les requetes sont preparees ,  en cas de reussite d'emprunt : on modifie l'etat et on redirige la page vers liste.php| se souvenir  des fonctions cles comme filter_var($email, FILTER_VALIDATE_EMAIL),des variables cles comme $_SERVER['REQUEST_METHOD']| Se documenter et appliquer les valeurs et code correcte |
| 13:40| 4 | J'ai rendu la page detail.php dynamique(affiche de l'equipement reel et ses historiques, le bouton emprunter est disponible si l'equipement l'est , le bouton emprunter ramene directment vers le formulaire en preselectionnant l'equipement), apres avoir soumis un pret on est directement rediriger vers le details de l'equipement,  | comment on affiche l'erreur 404  | on utilise  http_response_code(404);|
| 14:10 | 5 | J'ai distingue 36 ligne de code idnetique sur les 5 pages operationels ,j'ai factorise le header et le footer en creeant le fichier dans inc|  c'etait de choisir entre include ou require| j'ai choisi include |
| 14:29| 6 | j' ai effectue des test conceranation l'injection sql et faille Xss| pas trop de difficulte rencontre | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :
- Au premier lancement du `php init.php` ,le fichier pret.sqlite est crée, au second, il n'y pas de changement
- `PDO::ERRMODE_EXCEPTION` permet de relever les erreurs SQL et les exceptions
- le fichier `.sqlite` n'est pas versionnee car il a ete placer dans gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :
- la différence entre `<?= ... ?>` et `<?php echo ... ?>` est juste le syntaxe , les deux servent a afficher des variables php
- `(int)` est necessaire pour caster les donnees  issus du server en numerique (au cas c'est un caractere ,...)

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :
- apres enregistrement , la page se recharge normalement, sans redirection , il va afficher une fenetre , si on accepte , il va enregister une deuxieme fois 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :
- J'ai distingue 36 lignes de code identique sur 5 pages , `include` et `require` jouent le meme role mais la difference c'est que require est un peu `masika` , en cas d'erreur fatale , il arrete directement le script

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : 
- Non, la requête préparée ne suffit pas à protéger toute l'application. Elle protège uniquement la base de données contre les injections SQl
- Non , ils ne sont pas interchangeable car: il n'agit au meme endroit , l'autre sert proteger contre les entrer et l'autre contre les sorties ,

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |L'interface enmpeche la soumission,en cas de manipulation ,une deuxieme validation cote server est mise en place | Oui |
| E-mail invalide | l'email invalide est directemnt renvoye |Oui |
| Retour antérieur à la sortie | en cas de date anterieur , une erreur est affichee | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | si tout est reussi, l'etat de l'equipement change en Prete| Oui |
| Actualisation (F5) après enregistrement | Rechargement normal de la page| oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Une verification cote serveur detecte cet anomalie| oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$equipements = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%$q%'")->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : Saisie : `Video` → Affiche uniquement les équipements contenant « DVideo ».
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - *Requête obtenue :* `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%'`
  - *Résultat affiché :* la condition est toujours correcte.
  - *Explication :* `'1'='1` est interprete comme un srcipt sql
- **Correction appliquée** (copiez la ligne de code) : `$stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ?"); $stmt->execute(["%$q%"]);`
- **Résultat après correction** : Aucun équipement trouvé (la saisie `' OR '1'='1` est traitée comme du simple texte littéral).

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<li class="list-group-item"><?= $pret['emprunteur'] ?></li>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Une fenêtre d'alerte (`XSS`) s'ouvre automatiquement au chargement de la page.
- **Explication** : Sans échappement HTML, le navigateur interprète les balises `<script>` issues de la base de données comme du code JavaScript exécutable.
- **Correction appliquée et résultat** : `<li class="list-group-item"><?= e($pret['emprunteur']) ?></li>` → Le texte `<script>alert('XSS')</script>` s'affiche tel quel à l'écran sans exécuter de code.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
