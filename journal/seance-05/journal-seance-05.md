# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU005830 |
| **Nom et prénom** | RASAMIARIMANANA Zo Tsilavina |
| **Date** | 30/12/26 |
| **Durée réelle** | 5h|
| **Dépôt public** | https://github.com/Tsilavina-Zo/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | 54e484a1e1c18605dfcfe685ae9199037fab1e59|
| **Système et version de Composer et PHP** | Windows11 et PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ✅ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ✅ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ✅ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ✅ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ✅ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. Le routage des URL
  2. Chargment automatique des classes
  3. gestion des requete http
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|14:06 | 1 | Installation de composer, remplacer autoloader par celle du composer|Comment fonctionne PSR-4 | Lire une documentation `https://www.php-fig.org/psr/psr-4/` |
| 15:10| 2 | migration du routage, adaptation des contrôleurs, suppression de l'ancien routeur| | |
| 15:53| 3 | Migration vers flight php, adaptation des requêtes http, navigation dynamique, gestion des erreurs 404| compréhension du fonctionnement de FlightPHP|consulter la documentation officielle de FlightPHP |
|1638 | 4 | remplissage du tableau | | |
|16:56 | 5 | Lire le code source | | |
| 5:24| 6 | défi A - ajouter apiDetail| | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :`composer.lock` contient les versions de chaque dépendances installées, on le versionne pour que tous ce qui utilise le code source ont la même environnements. `composer install` installe les versions vérouillées et `composer update` recheche ce qui ont une nouvelle version compatibles et l'installe

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c'est Flight. Flight transmet sous forme de chaîne (string) donc il faut le déclarer en string puis le caster (int) $id

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| **Fonction** | **Séance 4 (code écrit par vous)** | **Séance 5 (Flight)** | **Lignes de code supprimées (estimation)** |
|---|---|---|---:|
| Lecture de la méthode et du chemin | `$_SERVER['REQUEST_METHOD']` et `chemin_courant()` avec `$_SERVER['REQUEST_URI']` et `parse_url()` | `Flight::request()` | À estimer |
| Correspondance des routes | `repartir($methode, $chemin, $routes)` | `Flight::route('GET /equipements', [EquipementController::class, 'liste'])` | À estimer |
| Paramètres d'URL | Extraction et transmission manuelles des paramètres par le routeur | `Flight::route('GET /equipements/@id:[0-9]+', ...)` | À estimer |
| Lecture de GET et POST | `$_GET['q']` et `$_POST[...]` | `Flight::request()->query` et `Flight::request()->data` | À estimer |
| Rendu des vues | `vue($gabarit, $donnees, $titre)` | `Flight::render()` | À estimer |
| Réponses 404 et 405 | `erreur($code, $message)` dans le système personnalisé | `Flight::map('notFound', ...)` et `Flight::response()->status()` | À estimer |
| Redirection | `rediriger()` | `Flight::redirect('/equipements')` | À estimer |
| Chargement des classes | Chargement manuel des classes avec `require_once` | `vendor/autoload.php` et autoload PSR-4 | À estimer |

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : flight automatise le routage contrairement à notre routeur de la séance 4. la lecture du code source me permet de comprendre comment flight transforme les paramètres des routes en expréssions régulières

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | Page d'accueil affichée (200 OK)| Oui|
| `GET /equipements/2` | détail de l'équipement affiché|Oui |
| `GET /equipements/abc` | Page 404| Oui |
| `GET /equipements/999` | Page 404|Oui |
| `POST /prets/nouveau` avec des données invalides |formulaire réafficher avec les erreurs |Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | redirection vers `/equipements`| Oui|
| `GET /prets/3/retour` (route déclarée en POST seulement) | Erreur 404| Oui|
| `php tests/modeles.php` | 13 tests réussis| Oui|

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : Fichier Route.php ligne 152
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : Fichier Engine.php fonction methodNotFound() , dans la partie qui vérifie si l’URL correspond à une route mais que la méthode HTTP ne correspond pas. FOnction _start() ligne 702
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : Flight utilise par défaut 303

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

- **Défi choisi** (A, B, C ou D) : A - api json
- **Démarche suivie** :ajout de route api, création de la méthode apidetail(), gestion des erreurs 404
- **Résultat** (captures dans `journal/seance-05/captures/`) :![alt text](captures/json-s5.png)
- **Limites constatées** : api en lecture seule

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> gérer l'autoloading des classes php

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Pour conserver les mêmes versions des dépendances sans versionner les fichiers des bibliothèques

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Avec `Flight::route()`, qui associe une URL et une méthode HTTP à une méthode du contrôleur

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight distingue les erreurs 404 et 405 selon que la route existe ou que la méthode HTTP est incorrecte

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> La logique métier (EquipementController) et les modèles de données (Equipement)

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> raison d'utilisier: simplifier le routage avec Flight::route(). raison de s'en passer: garder un contrôle total sur l'architecture

---

## 9. Bilan

- **Une notion maintenant claire** : Le fonctionnement du routage avec Flight
- **Une notion encore floue** : regexp
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :Flight::render() dans helpers.php
- **Part du travail assistée par l'IA** (estimation en %) : 5%
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. À compléter après installation.
  2. À compléter après vérification.
  3. À compléter après test.
- **Question à poser en début de séance 6** : Comment utiliser Docker pour exécuter notre application PHP avec ses dépendances ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | 	✅ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | 	✅ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | 	✅ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | 	✅ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | 	✅ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [✅ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ✅] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [✅ ] Numéro ETU renseigné en tête de journal
- [✅ ] Journal placé dans `journal/seance-05/` du dépôt public
- [✅ ] Captures dans `journal/seance-05/captures/`
- [✅ ] Sources placées dans `seance-05/`, commits poussés
- [✅ ] Tag `seance-05` créé et poussé
