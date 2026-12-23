# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |  ETU003252|
| **Nom et prénom** | ANDRIANSOLO Diarintsoa Natiora |
| **Date** | 23/12/2026 |
| **Durée réelle** | 5 heure|
| **Dépôt public** | https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | auto-evaluation et journal seance-03 completer |
| **Système et version de PHP** | WIndows et php 8.2.12  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

- > traitement non separe (dans la meme page)
- > les routes ne sont pas centralise
- > tout le code source sont exposes  

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 12:45| 1 | J'ai lancer le server par :php -S localhost:8000 -t public ,dans le public j'ai creer index.php qui intercerpete tous les url et les normalise ,j'ai fais en sorte que la connexion PDO ne sera ouverte qu'une seul fois par requete,j'ai aussi declerer les configurations dans config.php| je ne savais pas la fonction qui supprime un carcatrere `/` a la fin , je ne savais pas comment n'ouvrir qu'une seule fois la connexion | je me suis documenter , et j'ai trouver `rtrim`, pour la connexion :declarer une variable pdo static |
|13: 12 | 2 | j'ai completer tous les trous du fichier router.php et routes.php , j'ai ensuite modifier index.php pour bracnher le tout : intercepte les requetes ,normaliser ,parcourir les routes existantes et executer la methode | utilisation exacte de chaque fonction (repartir) , erreur et les acionts n'ont pas ete pas encore defini | lire les erreurs et modifie l'appelle de (repartir) , creer les fonctions non definie |
| 14:47| 3 | Apres avoir compris tous les notions de routages , j'ai migrer l'application : definition des routes et les actions correspondantes selon les methoodes ,cahngement de tous l'appelle de route dans l'application ; j'ai aussi dynamiser l'affichage de la page en centralisant dans un layout et le gabarit en utilisant la fonction 'vue' pour afficher dynamiquement une page avec les donnees | non maitrise des fonctions : obsextract, ob_start et ob_get_clean.,| j'ai du me document et adapter les fonctions selon mes connaissances acquises|
|19:44 | 4 | j'ai tester tous les routes| sur les methodes post | utiliser le powershell en utilisant curl |
| 20:19 | 5 | j'ai tester et realiser l'importance du dossier public| aucun| aucun|
| 20:36| 6 | j'ai realiser le defis B , en utilisation la session php pour conserver des messages apres redirection| je ne me souviens pas comment manipuler la session php | je me suis documenter  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
 - avant le rtrim ,   /equipements et /equipements/ on ete interprete differement , il etait deux url differents
 - apres le rtrim ,   /equipements et /equipements/ on ete interprete de la meme facon , ils  on ete toujours lu comme /equipements
 - pour etablir un seul point d'entre unique pour les routes   (ici :index.php)
 - pour la protection : seul les fichiers dans public sont disponible depuis le navigateur

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
- l'operateur spread permet de passer directement le tableau  comme argument de la methode $action , en le deballant (ex: [3,2] -> $action(3,2)) 
- il faut distinguer 404 et 405 pour l'erreur renvoie est claire , soit l'url n'existe pas soit la methode http n'est pas autorise
- l'interet de convertir est d'eviter les typage strict car preg_match retourne toujours des char, 

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 
- seul un fichier est accessible depuis le navigateur
- chaque ancienne page contenait une repetion de code (en-tete,pieds de page ...) ,maintenant tout est centraliser en utilisant le lyaout et le gabarit pour le contenu

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :
- il faut centraliser la racine dans un dossier dedie pour intercepter juste les url , on y met que les fichiers qu'on peut exposer au public , ex: css

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 OK| Il affiche la page d'accueil ,donc oui|
| `GET /equipements/` | 200 OK | En utilisant chemin_couran() , l'URL a ete toujours reonnu, donc oui |
| `GET /equipements/3?q=x` |200 OK |oui , car on a deja separer le chemin et paramettre avant preg_match
| `GET /equipements/999` | Erreur 404 | oui car, l'equipement est introuvable|
| `GET /equipements/abc` | Erreur 404 | oui, car l'url n'est pas reconnu, on accepte pas les char mais seul des chiffres  |
| `POST /equipements` | Erreur 405|Oui , car le methode n'est pas approprie pour l'url |
| `GET /prets/3/retour` | 200 ok |il affiche le formulaire de rendu , donc ok |
| `POST /prets/3/retour` (prêt déjà rendu) | Erreur 404| le pret est introuvable ou deja retourner don ok |
| `GET /index.php` | Erreur 404| la page est introuvable ok|

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : Apres avoir tester http://localhost:8000/pret.sqlite , le fichier a ete directement telecharger.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : apres avoir tester ces url , tout le resultat est 404 not found
- **Explication du risque** :  si on ne centralise pas le dossier racine a exposer par le navigteur , tout le code source peut etre obtenu a partir du navigateur 
- **Règle d'architecture retenue** : il faut centraliser la racine dans un dossier dedie pour intercepter juste les url , on y met que les fichiers qu'on peut exposer au public , ex: css

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

# 5. Journal IA

### Échange n° 1

- **Partie / niveau :** Partie 2, niveau 1 ,PHP — Routage de l'application.
- **Essai seul avant le prompt (durée, résultat) :** J'ai essayé de comprendre le contenu du fichier de routage en observant les différentes routes, je comprenais l'ensemble mais les trous m'ont fait un peu douter.
- **Prompt envoyé :** « À quoi sert ce fichier ? »
- **Réponse retenue (résumé) :** Le fichier définit les routes de l'application. Il associe une méthode HTTP (`GET` ou `POST`), un motif correspondant à une URL et une fonction à exécuter.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** la verification devrait encore attendre la repartition.
- **Apprentissage (une phrase, avec vos mots) :** Le fichier de routage permet de centraliser les URL de l'application avec la methode et action associee.

### Échange n° 2

- **Partie / niveau :** Partie 2, niveau 1 PHP — Routage de l'application.
- **Essai seul avant le prompt (durée, résultat) :** J'ai essayé de comprendre le fonctionnement de la fonction `repartir()`, mais certaines instructions et leur enchaînement n'étaient pas clairs comment preg_match.
- **Prompt envoyé :** « À quoi sert cette fonction ? » (`repartir()`).
- **Réponse retenue (résumé) :** La fonction `repartir()` joue le rôle de routeur. Elle parcourt les routes, vérifie la correspondance entre l'URL et le motif avec `preg_match()`, contrôle la méthode HTTP, récupère les paramètres et appelle l'action correspondante. Elle renvoie une erreur 404 si la page est introuvable ou 405 si la méthode HTTP n'est pas autorisée.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** apres avoir remplacer le fichier index, j'ai pu tester le resultat sur le navigateur et en utilisant curl.
- **Apprentissage (une phrase, avec vos mots) :** La fonction `repartir()` permet de diriger chaque requête vers la bonne fonction en fonction de son URL et de sa méthode HTTP.

### Échange n° 3

- **Partie / niveau :** Partie 2, niveau 1 PHP — Expressions régulières et routage.
- **Essai seul avant le prompt (durée, résultat) :** J'ai essayé de comprendre l'utilisation de `preg_match()` dans la fonction `repartir()`, mais je ne comprenais pas précisément son fonctionnement.
- **Prompt envoyé :** « Mais que fait exactement `preg_match` ? »
- **Réponse retenue (résumé) :** `preg_match()` permet de rechercher une correspondance entre un texte et une expression régulière. Elle retourne `1` si une correspondance est trouvée, `0` si aucune correspondance n'est trouvée et `false` en cas d'erreur. Elle peut également récupérer les éléments correspondants dans un tableau.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** le test est directement combine ave l'echange 1.
- **Apprentissage (une phrase, avec vos mots) :** `preg_match()` permet de vérifier si une URL respecte un motif défini et de trouver les parametres.

### Échange n° 4

- **Partie / niveau :** Partie 3, niveau 2 PHP — Gestion des vues.
- **Essai seul avant le prompt (durée, résultat) :** J'ai essayé de comprendre l'utilisation de `extract()`, `ob_start()` et `ob_get_clean()`, mais je ne savais pas comment ces trois fonctions pouvaient être utilisées ensemble.
- **Prompt envoyé :** « À quoi sert exactement : elle utilise `extract`, `ob_start` et `ob_get_clean`. »
- **Réponse retenue (résumé) :** La fonction `rendre_vue()` utilise `extract()` pour transformer les données d'un tableau en variables, `ob_start()` pour démarrer la capture de l'affichage et `ob_get_clean()` pour récupérer le HTML généré dans une variable. Cette fonction permet de générer le contenu d'une vue et de le récupérer sous forme de chaîne de caractères.
- **Réponse rejetée ou modifiée, avec la raison :** Les explications détaillées de chaque fonction ont été conservées comme éléments de compréhension, mais c'est directement la fonction `rendre_vue()` qui a été retenue.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** j'ai essaye de completer la fonction vue() et les pages s'affichaient petit a petit.
- **Apprentissage (une phrase, avec vos mots) :** La fonction `vue()` permet de transmettre des données à une page, de recuper son affichage HTML et de le récupérer dans une variable.

### Échange n° 5

- **Partie / niveau :** Partie 3,niveau 2 PHP — Gestion des URL.
- **Essai seul avant le prompt (durée, résultat) :** J'ai réfléchi à la centralisation des liens et des actions de formulaires, mais je ne comprenais pas l'intérêt de passer par une fonction spécifique.
- **Prompt envoyé :** « Pourquoi passer tous les liens et actions de formulaire par une fonction `url()` que je vais créer ? »
- **Réponse retenue (résumé) :** La fonction `url()` permet de centraliser la génération des URL de l'application. Elle facilite la maintenance, évite de répéter les chemins dans les différentes vues et permet de déplacer l'application dans un autre dossier en modifiant uniquement l'adresse de base.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** j;ai changer le racine, et il suffisait seulement de modifier la fonction `url()`.
- **Apprentissage (une phrase, avec vos mots) :** La fonction `url()` permet de générer les liens de maniere centraliser , conforme a la racine de l'application.

### Échange n° 6

- **Partie / niveau :** Partie 3, niveau 2PHP — Gestion des vues et des templates.
- **Essai seul avant le prompt (durée, résultat) :** J'ai essayé de compléter la fonction `vue()` à partir de l'énoncé, mais je n'avais pas compris comment insérer le contenu du gabarit dans le fichier `layout.php`.
- **Prompt envoyé :** « Si voici les énoncés : `vue($gabarit, $donnees, $titre)` exécute le gabarit avec les données reçues, capture son affichage, puis l'insère dans `layout.php`. Elle utilise extract, ob_start et ob_get_clean. Comment corriges-tu ma vue ? »
- **Réponse retenue (résumé) :** La fonction a été corrigée en récupérant le contenu généré par le gabarit dans une variable `$contenu` avec `ob_get_clean()`, puis en exécutant `layout.php` avec `require`. Cela permet d'intégrer le contenu spécifique de la page dans une structure générale commune.
- **Réponse rejetée ou modifiée, avec la raison :** La version initiale qui utilisait `echo ob_get_clean()` a été modifiée, car elle affichait directement le contenu sans l'insérer dans `layout.php`.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** j'ai d'abord afficher la page Accueil.
- **Apprentissage (une phrase, avec vos mots) :** La fonction `vue()` permet de générer une page d'un gabarit et de l'integrer dans  `layout.php`.

### Échange n° 7

- **Partie / niveau :** Partie 6, niveau 3 PHP — Gestion des sessions.
- **Essai seul avant le prompt (durée, résultat) :** J'ai essayé de comprendre le fonctionnement des sessions PHP, mais je ne savais pas quelles fonctions utiliser pour enregistrer, récupérer et supprimer les informations.
- **Prompt envoyé :** « Comment on gère la session PHP ? »
- **Réponse retenue (résumé) :** Une session PHP permet de conserver des informations concernant un utilisateur entre plusieurs pages. Les principales fonctions et instructions sont `session_start()` pour démarrer ou reprendre une session, `$_SESSION` pour stocker et récupérer les informations, `isset()` pour vérifier leur existence et `session_destroy()` pour détruire la session.
- **Réponse rejetée ou modifiée, avec la raison :** Aucune.
- **Vérification effectuée (documentation, test dans le navigateur, validateur) :** j'ai initeie la seesion, j'ai enregistrer dans $_SESSION puis j'ai recuperer et supprimer.
- **Apprentissage (une phrase, avec vos mots) :** Les sessions permettent de conserver les informations temporairement  pendant la navigation dans l'application.


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections


| Message d'erreur exact                                                                                                                                                                        | Cause trouvée                                                                                                                  | Correction                                                                                                                              | Comment l'éviter                                                                                                                  |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------- |
| `Fatal error: Uncaught Error: Call to undefined function erreur()` dans `src/router.php:24`                                                                                                   | La fonction `erreur()` appelée dans le routeur n'était pas encore définie ou importée.                                         | Création de la fonction `erreur()` dans `helpers.php`.                                                                                  | Définir les fonctions utilitaires dans un fichier commun et vérifier que celui-ci est chargé avant leur utilisation.              |
| `Warning: Constant RACINE already defined` ; `Warning: Constant DB_FILE already defined` ; `Warning: Constant NOM_APPLICATION already defined` ; `Warning: Constant BASE_URL already defined` | Le fichier `config.php` était importé plusieurs fois, entraînant la redéfinition des constantes.                               | Suppression des imports dupliqués.                                                                                                      | Utiliser `require_once` pour éviter de charger plusieurs fois un même fichier.                                                    |
| `Fatal error: Cannot redeclare chemin_courant()` dans `src/helpers.php:7`                                                                                                                     | Le fichier `helpers.php` était également chargé plusieurs fois, provoquant la redéclaration de la fonction `chemin_courant()`. | Suppression de l'importation dupliquée de `helpers.php`.                                                                                | Utiliser `require_once` pour les fichiers contenant des fonctions afin d'éviter leur déclaration multiple.                        |
| `Warning: include(.../templates/inc/header.php): Failed to open stream: No such file or directory` dans `templates/layout.php:13`                                                             | Le chemin indiqué pour inclure le fichier `header.php` ne correspondait pas à son emplacement réel.                            | Modification du chemin d'accès et de l'emplacement du fichier `header.php`.                                                             | Vérifier l'organisation des dossiers et utiliser des chemins fiables avec `__DIR__`.                                              |
| `Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 no such table: equipements` dans `src/actions.php:17`                                                                  | La table `equipements` n'existait pas dans la base de données SQLite utilisée par l'application.                               | Vérifier la base de données utilisée et créer la table `equipements` si elle n'existe pas, en exécutant le script SQL d'initialisation. | Vérifier que le bon fichier de base de données est utilisé et exécuter les scripts de création des tables avant les requêtes SQL. |

**Petite remarque :** pour la dernière erreur, la cause exacte reste à confirmer : il peut s'agir d'une table non créée ou d'une connexion vers un mauvais fichier SQLite.

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** : À préciser (A, B, C ou D).
- **Démarche suivie** : Mise en place de la gestion des sessions PHP avec `session_start()` dans `public/index.php`. Création des fonctions `definir_flash()` et `recuperer_flash()` pour enregistrer temporairement un message dans `$_SESSION`, puis le récupérer et le supprimer après son affichage. J'ai rajouter un bou de code dans le vue, pour recuperer ces flashs.
- **Résultat** : Les fonctions de gestion des messages flash ont été corrigées et la session est initialisée au début de chaque requête. Captures à ajouter dans `journal/seance-03/captures/`.
- **Limites constatées** : Les messages flash nécessitent une session active. Ils sont temporaires et ne peuvent être récupérés qu'une seule fois, car ils sont supprimés après leur lecture. Le fonctionnement doit également être vérifié dans le navigateur.
---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> le point d'entre unique (dossier /public) , est la partie qui centralise l'interception des requetes de l'application, il permet de securer les fichiers importants et non exposable au public 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> il est le seul dossier exposer par le server car lors du lancement du server c'est le seul inque comme public 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> $_SERVER['REQUEST_URI'] est l'url complet envoyer depuis le navigateur  , pour isoler le chemin il faut separer le parametre en utilisant parse_url 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 indique vraiment un fichier ou url introuvable , tandis que 405 declare une non conformite des regles ou non autorisation

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() permet de garder en memoire tampon (buffer) des donness, ob_get_clean permet de les recuperer et nettoyer le tampon 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 
- la persisence des donnees sont melanger avec l'action 
- manque de service pour le traitement des donneess

---

## 9. Bilan

- **Une notion maintenant claire** : j'ai totalement compris comment on gere les routes dans un framework ainsi que l'affichage des vues
- **Une notion encore floue** : c'est surtout l'utilsiation de quelque fonciton comme `preg_match`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
aucune pour le moment
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. augmentation des modules pourrait rendre complexe le suivi de code 
  2. il n'y a pas encore de 
  3. il n'y a pas encore de modele
- **Question à poser en début de séance 4** : comment on va integrer le controller et modele

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
