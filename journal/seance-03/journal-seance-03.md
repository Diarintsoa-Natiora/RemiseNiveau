# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |  ETU003252|
| **Nom et prénom** | ANDRIANSOLO Diarintsoa Natiora |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Diarintsoa-Natiora/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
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
| 20:19 | 5 | | | |
| | 6 | | | |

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

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
