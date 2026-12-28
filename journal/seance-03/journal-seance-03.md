# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU005830 |
| **Nom et prénom** |  RASAMIARIMANANA Zo Tsilavina|
| **Date** |  24/12/26|
| **Durée réelle** | 8h|
| **Dépôt public** |  https://github.com/Tsilavina-Zo/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 221d854c096dfc990e334850b7dd1922509708eb|
| **Système et version de PHP** |  Windows11 et PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ✅ | ☐ |
| Écrire une expression régulière simple | ☐ | ✅ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ✅ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ✅ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ✅ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
  1. Répétition du code
  2. Mélange PHP, SQL et HTML.
  3. Maintenance difficile.
--- 

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 7:57| 1 | Création de public/index.php, démarrage du serveur PHP local, test de différentes URL, observation des requêtes HTTP et manipulation des variables $_SERVER et de parse_url()| | |
|8:49 | 2 | Définition des routes, création du routeur, gestion des erreurs HTTP 404/405, création des actions provisoires et tests des URL|Fonction `erreur()` non définie, provoquant une erreur fatale lors des tests des routes inconnues | Implémenter la fonction erreur() dans helpers.php |
|9:50 | 3 | Migration des pages, création du routeur, séparation actions/templates, gestion des erreurs, validations et redirections| | |
| 13:12| 4 | test de route| le retour ne se comporte pas comme ce que l'on attendait| modification de router.php|
| 13:23| 5 | Exposition de la base SQLite, tests d'accès aux fichiers, restauration de l'architecture sécurisée.| | |
|13:45 | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant `rtrim` : `/equipements` et `/equipements/` sont considérés comme deux chemins différents, puis après `rtrim`: ils deviennent identiques (/equipements)
> Pourquoi `public/`? Pour exposer uniquement les fichiers accessibles au navigateur et protéger les fichiers internes du projet comme src, inc, data

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` : permet de transmettre les paramètres individuellement à la fonction. `404` : adresse introuvable ; `405` : méthode HTTP non autorisée. `intval` : convertit les paramètres en entiers pour garantir le type attendu par les actions.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier et c'est `public/index.php`. Les anciennes pages ont été remplacées par une architecture centralisée : un routeur, des actions et des templates réutilisables

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, les mots de passe et les bases de données doivent être placés en dehors du dossier public/ afin d'empêcher leur accès direct depuis le navigateur et de protéger les données sensibles

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200| OUi|
| `GET /equipements/` |200 | OUi|
| `GET /equipements/3?q=x` |200| OUi|
| `GET /equipements/999` | 404| OUi|
| `GET /equipements/abc` | 404| OUi|
| `POST /equipements` | 405| OUi|
| `GET /prets/3/retour` | 405| OUi|
| `POST /prets/3/retour` (prêt déjà rendu) | 400|OUi |
| `GET /index.php` | 404| OUi|

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite  --- téléchargement réussi de pret.sqlite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois adresses
- **Explication du risque** :Accès public à la base de données et risque de fuite des données
- **Règle d'architecture retenue** : Garder les fichiers sensibles en dehors du dossier public/

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 - niveau2
- **Essai seul avant le prompt (durée, résultat)** :20min, tentative de créations du layout
- **Prompt envoyé** : comment intéger le contenu de différernts pages dans une mise en page commune avec layout.php en utilisant ob_start et ob_get_clean
- **Réponse retenue (résumé)** :Création d'un layout commun regroupant le header, la navigation, le contenu dynamique et le footer, avec une fonction `vue()` pour afficher les pages
- **Réponse rejetée ou modifiée, avec la raison** :Suppression des anciens fichiers séparés `header.php` et `footer.php`, car leurs contenus sont désormais intégrés dans `layout.php`
- **Vérification effectuée (documentation, test, relecture du code)** : Relecture du code et préparation d'un test temporaire pour vérifier l'affichage du layout
- **Apprentissage (une phrase, avec vos mots)** :J'ai compris comment centraliser les éléments communs des pages dans `layout.php` et y intégrer dynamiquement le contenu de chaque page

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

- **Défi choisi** (A, B, C ou D) : B - message de confirmation
- **Démarche suivie** :Utilisation des sessions PHP, création des fonctions flash() et afficher_flash(), affichage après ou un retour réussi
- **Résultat** (captures dans `journal/seance-03/captures/`) : Messages de confirmation affichés une seule fois après chaque opération
- **Limites constatées** : Compréhension difficile du fonctionnement de session_start() et des sessions PHP

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique (public/index.php) centralise les requêtes et évite la multiplication des fichiers PHP de la séance 2

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour protéger les fichiers sensibles contre les accès directs depuis le navigateur

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']` contient l'url demandé. Pour l'isoler en utilise parse_url

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404: la page demandée n'existe pas et 405 : la page existe mais la méthode http (get ou post) n'est pas autorisée

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() capture le contenu HTML et ob_get_clean() le recupère sous forme de chaîne pour l'intégrer dans le layout

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Fonctions globales, risque de conflits de noms. Requêtes SQL directement dans les actions

---

## 9. Bilan

- **Une notion maintenant claire** : comment php affiche les pages
- **Une notion encore floue** : le fonctionnement de session_start() dans le défis B
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : ob_get_clean() dans src/helpers.php
- **Part du travail assistée par l'IA** (estimation en %) : 10%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.code parfois répétitif
  2.organisation du code à améliorer
  3.compréhension des sessions à renforcer
- **Question à poser en début de séance 4** : comment mieux organiser mon code php?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ✅ |
| Écrire une expression régulière simple | ☐ | ☐ | ✅ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ✅ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ✅ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ✅ |

---

## 10. Liste de contrôle avant rendu

- [✅ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ✅] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ✅] Numéro ETU renseigné en tête de journal
- [✅ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ✅] Captures dans `journal/seance-03/captures/`
- [ ✅] Sources placées dans `seance-03/`, commits poussés
- [ ✅] Tag `seance-03` créé et poussé
