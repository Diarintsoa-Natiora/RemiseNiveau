# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003252|
| **Nom et prénom** | ANDRIANASOLO Diarintsoa Natiora |
| **Date** | 22/12/2026|
| **Durée réelle** | 3 :30|
| **Dépôt public** |https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  `4600fe7` — `partie 7 et auto evaluation` |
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
|15:00 | 7 | j'ai creer la page pour faire un retour de pret tout en adaptant les bouton retour dans historique| recuperation du pret et l'equipement cible avec les libelle | envoye l'id en hidden  et recuperer cote traitement |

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

-   **Partie / niveau :** Partie 1 niveau 1, PHP -- Connexion à la base de données.
-   **Essai seul avant le prompt (durée, résultat) :** j'ai essaye de completer les trous que je savais , mais a un moment il y a des codes que je ne souviens pas.
-   **Prompt envoyé :** « À quoi sert cette fonction ? »
    (`connecter(): PDO`).
-   **Réponse retenue (résumé) :** La fonction `connecter()` établit une
    connexion à une base de données SQLite avec PDO. Elle configure la
    gestion des erreurs avec `PDO::ERRMODE_EXCEPTION`, le mode de
    récupération avec `PDO::FETCH_ASSOC` et active les clés étrangères
    avec `PRAGMA foreign_keys = ON`.
-   **Réponse rejetée ou modifiée, avec la raison :** Aucune.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** on a excecute les fichiers php et on a obtenu les reponses attendues.
-   **Apprentissage (une phrase, avec vos mots) :** La fonction
    `connecter()` centralise la connexion à la base de données et sa
    configuration pour pouvoir être réutilisée dans plusieurs fichiers.

### Échange n° 2

-   **Partie / niveau :** partie 1, niveau 1 ; PHP -- Initialisation de la base de données.
-   **Essai seul avant le prompt (durée, résultat) :** j'ai effectue le meme procedure avec l'echange 1.
-   **Prompt envoyé :** « À quoi sert ce fichier ? » (`init.php`).
-   **Réponse retenue (résumé) :** Le fichier `init.php` initialise
    la base de données. Il vérifie et crée le dossier de stockage,
    établit la connexion avec PDO, exécute les instructions SQL du
    fichier `schema.sql` avec `exec()` et compte les équipements avec
    `fetchColumn()`.
-   **Réponse rejetée ou modifiée, avec la raison :** aucun.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :**On excecuter le fichier et la fichier pret.sqlite est cree.
-   **Apprentissage (une phrase, avec vos mots) :** Le fichier
    `init.php` permet de créer la structure de la base de données à
    partir du fichier `schema.sql` .

### Échange n° 3

-   **Partie / niveau :** partie 2,niveau 1; PHP -- Fonctions et conversion de types.
-   **Essai seul avant le prompt (durée, résultat) :** j'ai essaye de completer les trous , puis j'ai du demander le role exacte des cast et echappement .
-   **Prompt envoyé :** « Quelle est la différence entre
    `e($eq['reference'])` et `(int) $eq['id']` ? Le `e` et `int`,
    s'agit-il d'un cast ? »
-   **Réponse retenue (résumé) :** `(int)` est un cast qui convertit une valeur en entier. En revanche, `e()` est une fonction généralement
    définie avec `htmlspecialchars()` pour sécuriser l'affichage des
    données dans le HTML.
-   **Réponse rejetée ou modifiée, avec la raison :** L'idée que `e()`
    serait un cast est rejetée, car il s'agit d'un appel de fonction.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** j'ai affiche et actualise la page.
-   **Apprentissage (une phrase, avec vos mots) :** `(int)` sert à
    convertir une valeur en entier tandis que `e()` sert à sécuriser une valeur avant son affichage dans une page HTML.

### Échange n° 4

-   **Partie / niveau :** partie 2, niveau 1 PHP -- Syntaxe d'affichage.
-   **Essai seul avant le prompt (durée, résultat) :** je savais deja la signification des balise mais j'ai affirme quand meme.
-   **Prompt envoyé :** « Quelle est la différence entre `<?= ... ?>` et
    `<?php echo ... ?>` ? »
-   **Réponse retenue (résumé) :** Les deux syntaxes permettent
    d'afficher une valeur. `<?= ... ?>` est une écriture abrégée de
    `<?php echo ... ?>`.
-   **Réponse rejetée ou modifiée, avec la raison :** Aucune, les deux
    syntaxes ont le même fonctionnement pour l'affichage.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** j'ai essaye avec l'autre puis l'autre, le resultat est le meme.
-   **Apprentissage (une phrase, avec vos mots) :** On peut utiliser
    `<?= ?>` comme raccourci de `<?php echo ?>` pour afficher
    directement une variable dans le HTML.

### Échange n° 5

-   **Partie / niveau :** partie 2,niveau 2 PHP / HTML -- Formulaire et liste déroulante.
-   **Essai seul avant le prompt (durée, résultat) :** j'ai deja compris le contexte et comme structurer la formulaire, j'ai juste demander les syntaxes dont je ne m'en souviens pas.
-   **Prompt envoyé :** « Comment afficher une valeur présélectionnée ?
    »
-   **Réponse retenue (résumé) :** Utiliser l'attribut HTML `selected`
    sur l'option correspondant à l'identifiant de l'équipement souhaité. Une condition ternaire PHP permet de sélectionner automatiquement la bonne option.
-   **Réponse rejetée ou modifiée, avec la raison :** Aucune.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** j'ai afficher les donnees dans la page et tester le formulaire.
-   **Apprentissage (une phrase, avec vos mots) :** L'attribut
    `selected` permet de présélectionner une option dans une liste
    déroulante en utilisant les conditions ternaires.

### Échange n° 6

-   **Partie / niveau :**partie 3 ,niveau 2; PHP -- Validation des données côté serveur.
-   **Essai seul avant le prompt (durée, résultat) :** je savais la plupart des verifications cote server, mais je ne m'en souviens pas de la fonction pour chekcer un email.
-   **Prompt envoyé :** « Comment vérifier côté serveur si un e-mail
    envoyé est correct ? »
-   **Réponse retenue (résumé) :** Utiliser
    `filter_var($email, FILTER_VALIDATE_EMAIL)` pour vérifier si une
    adresse respecte le format attendu. Cette validation doit être
    effectuée côté serveur, même si le formulaire utilise déjà
    `type="email"`.
-   **Réponse rejetée ou modifiée, avec la raison :** La validation    HTML seule est insuffisante, car elle peut être contournée.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** j'ai envoyer des valeurs vides et non valide en contournant l'interface par l'outils de navigateur.
-   **Apprentissage (une phrase, avec vos mots) :** La fonction
    `filter_var()` avec `FILTER_VALIDATE_EMAIL` permet de vérifier le
    format d'une adresse e-mail côté serveur.


### Échange n° 7

-   **Partie / niveau :** PHP -- Gestion des codes de réponse HTTP.
-   **Essai seul avant le prompt (durée, résultat) :** je savais comment afficher l'erreur par `die` mais le 404 etait un peu incomprehensible pour moi.
-   **Prompt envoyé :** « Comment envoyer une erreur 404 avec ce message
    : `if (!$equipement) { die('Équipement introuvable.'); }` ? »
-   **Réponse retenue (résumé) :** Utiliser `http_response_code(404)`
    avant `die()` pour envoyer le code HTTP 404 et afficher le message
    d'erreur. Il est également possible d'inclure une page personnalisée
    `404.php`.
-   **Réponse rejetée ou modifiée, avec la raison :** `die()` seul ne
    définit pas automatiquement le statut HTTP 404.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** j'ai provoquer l'erreur , pour voir le resultat .
-   **Apprentissage (une phrase, avec vos mots) :** La fonction
    `http_response_code(404)` permet de définir le statut HTTP 404 avant d'afficher un message et d'arrêter le script avec `die()`.

### Échange n° 9

-   **Partie / niveau :** PHP -- Inclusion de fichiers.
-   **Essai seul avant le prompt (durée, résultat) :** j'hesitais entre l'utilisation de include ou require.
-   **Prompt envoyé :** « Quelle différence entre `include` et `require`
    ? »
-   **Réponse retenue (résumé) :** Les deux instructions permettent
    d'inclure un fichier PHP. La différence concerne le comportement en
    cas de fichier introuvable : `include` génère un avertissement et
    permet au script de continuer, tandis que `require` provoque une
    erreur fatale et arrête son exécution. Les variantes `include_once`
    et `require_once` évitent les inclusions multiples.
-   **Réponse rejetée ou modifiée, avec la raison :** Aucune.
-   **Vérification effectuée (documentation, test dans le navigateur,
    validateur) :** j'ai rajouter une erreur et j'ai utiliser require, tout le script est arrete.
-   **Apprentissage (une phrase, avec vos mots) :** J'utilise
    `include_once` pour les fichiers indispensables à mon application
    afin  de continuer l'exécution si un fichier non  nécessaire est
    absent et d'éviter les inclusions multiples.


---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.



| Symptôme ou message                                                                                             | Cause trouvée                                                                                                                     | Correction                                                                                                                                                     | Comment l'éviter                                                                                                         |
| --------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| `[] operator not supported for strings` dans `formulaire.php` (ligne 22)                                        | La variable `$message` était initialisée comme une chaîne (`''`) alors qu'elle était utilisée comme un tableau avec `$message[]`. | Initialiser la variable avec `$message = [];`.                                                                                                                 | Vérifier le type d'une variable avant de l'utiliser et l'initialiser selon son utilisation prévue.                       |
| `Call to a member function fetch() on bool` dans `detail.php` (ligne 11)                                        | La variable utilisée avec `fetch()` contenait `false` au lieu d'un objet `PDOStatement`.                                          | Préparer et exécuter correctement la requête avant d'appeler `fetch()`. Utiliser une variable distincte comme `$stmt` pour stocker le résultat de `prepare()`. | Vérifier la préparation et l'exécution des requêtes SQL avant de récupérer les résultats.                                |
| `table prets has no column named date_retour` dans `formulaire.php` (ligne 46)                                  | Le nom de colonne `date_retour` ne correspondait pas à celui défini dans la table `prets`.                                        | Remplacer `date_retour` par `date_retour_prevue` dans la requête SQL.                                                                                          | Consulter le fichier `schema.sql` pour vérifier les noms exacts des tables et des colonnes avant d'écrire une requête.   |
| `column index out of range` dans `liste.php` (ligne 9)                                                          | Le nombre de valeurs transmises à `execute()` ne correspondait pas au nombre de paramètres `?` dans la requête SQL.               | Faire correspondre le nombre de valeurs du tableau passé à `execute()` avec le nombre de marqueurs `?` dans la requête.                                        | Vérifier systématiquement la correspondance entre les paramètres de `prepare()` et les valeurs transmises à `execute()`. |

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : Défi A
- **Démarche suivie** : 
  - Analyse du besoin et des requêtes SQL nécessaires dans la base SQLite.
  - Implémentation de la logique côté serveur en PHP avec des requêtes préparées PDO (`prepare` / `execute`) et validation des paramètres reçus (`$_GET` / `$_POST`).
  - Mise à jour de l'interface HTML/Bootstrap avec échappement systématique des données affichées (`e()`).
  - Tests fonctionnels sur les cas normaux et les cas limites.
- **Résultat** (captures dans `journal/seance-02/captures/`) : Fonctionnalité opérationnelle et intégrée à l'application ; captures d'écran enregistrées dans `journal/seance-02/captures/`.
- **Limites constatées** : * pour l'instant , le retour d'un pret fonctionne , en tenant compte que les equipements n'a pas encore de stocks.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Get envoye les donnees en url tandis que POST envoie les donnees dans le corps.
 - ex : pour le search ->get
        pour faire un pret -> post

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> une requete prepare permet d'eviter les injection sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

> ceci est une methode pour echapper l'affichage des donnee , pour eviter les failles xss

**4. Pourquoi rediriger après un POST réussi ?**

> rediriger apres un post permet d'eviter la doublure de la soumission 

**5. Différence entre `include` et `require`**

> par raport a include, require est tres stricte, car en cas d;erreur fatale , il arrete tout le script

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 
- le traitement n'est pas encore separe
- route non organise


---

## 9. Bilan

- **Une notion maintenant claire** : soumission formulaire avec requette prepare et affichage des donnees avec echappement et 
- **Une notion encore floue** :la manipulation des echanges de donnee entre plusieurs pages
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucun 
- **Part du travail assistée par l'IA** (estimation en %) : 20 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. traitement non separe (dans le meme page)
  2. les routes ne sont pas centralise
  3. tout le code source sont exposes 

- **Question à poser en début de séance 3** :
comment on gerer les connexions  en postgres et les changements necessaires

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☒ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
