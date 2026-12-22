# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | ETU003252|
| **Système** (Windows, macOS, Linux et version) | Windows|
| **Méthode d'installation** | Archive officielle de PHP |
| **Durée de l'installation** | 0 min, deja present dans l'environement|


## Résultats des tests


**Test 1, `php -v` :**

- PHP 8.2.12 (cli) (built: Oct 24 2023 21:15:15) (ZTS Visual C++ 2019 x64)
- Copyright (c) The PHP Group
- Zend Engine v4.2.12, Copyright (c) Zend Technologies

**Test 2, extensions `php -m | Select-String -Pattern "pdo_sqlite|sqlite3|mbstring"`:**
- mbstring
- pdo_sqlite
- sqlite3

**Test 3, `php test.php` :**
- PHP 8.2.12 fonctionne
- SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) :
- Oui

## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| [Tue Dec 22 10:06:36 2026] [::1]:63604 [404]: GET / - No such file or directory| Je n'ai pas lancer le server dans le propre repertoire|lancer dans le repertoire correcte |


## Usage de l'IA (si utilisée)

- Aucune IA utilisée
