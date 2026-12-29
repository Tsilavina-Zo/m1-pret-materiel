# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU005830 |
| **Nom et prénom** | RASAMIARIMANANA Zo Tsilavina |
| **Date** | 29/12/26 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Tsilavina-Zo/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** |b27ecec941359349083cfb38cb05dfdcba027de1 |
| **Système et version de PHP** | Windows11 et PHP 8.5.14 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ✅ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ✅ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ✅ | ☐ |
| Écrire un test automatisé simple | ☐ | ✅ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ✅ | ☐ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
- Organisation de code à améliorer
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|8:10 | 1 | connection database créée, et création de quelque fonctions dans le modéle equipement| | |
| 9:01| 2 |chargement et test du fichier autoload et  | Fonctionnement de autoload| Lire une documentation dans php |
|9:36 | 3 |Mise en place du routage, migration des vues, créations des controleurs, gestion de pret et des retours | | |
| 14:17| 4 |Tests automatisés des modèles, validation des prêts, vérification des équipements et nettoyage de la base temporaire | | |
| 14:57| 5 | Modification de la règle des 14 jours, ajout de tests automatisés, audit des dépendances, vérification des routes HTTP| | |
|16:00 | 6 | Défi C| | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` permet d'appeler une méthode sans créer d'objet. En fait, une propriété statique permet de conserver une seule connexion à la base de données. `self::` accède aux éléments de la classe par contre `$this->` accède aux éléments de l'objet

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse :PHP appelle la fonction du chargeur lorsqu'une classe est utilisé. lorsque le nom du fichier ne correspond pas au nom de la classe , le require ne marche pas et déclenche une erreur comme class not found

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` permet aux contrôlleurs d'afficher les erreurs HTTP. Regrouper la validation dans le modèle évite les répétitions 

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : L'affichage des pages et les interfaces utilisateur sans utiliser un navigateur

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : 2 fichiers : tests/modeles.php et Models/Pret.php. Cette organisation est plus simple et plus facile à maintenir par rapport à la séance2

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 13 vérifications, 13 réussies|Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune|Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` |Aucune | Oui|
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` |Aucune | Oui|
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Ouui|Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 2 fichiers modifiées
- **Même modification dans la séance 2 : fichiers concernés** :
- **Conclusion sur la séparation des responsabilités** : facile à maintenir

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 - Architecture MVC
- **Essai seul avant le prompt (durée, résultat)** : Tentative de mise en place du MVC, quelques erreurs rencontrées
- **Prompt envoyé** : Demande d'aide pour corriger et organiser les classes, contrôleurs et modèles PHP
- **Réponse retenue (résumé)** : Corrections progressives du code et accompagnement dans les tests
- **Réponse rejetée ou modifiée, avec la raison** : Suggestions de modifications non conformes à la structure demandée
- **Vérification effectuée (documentation, test, relecture du code)** : Tests des routes, des prêts, des retours et des erreurs HTTP 404 et 405
- **Apprentissage (une phrase, avec vos mots)** : J'ai appris à organiser une application PHP avec l'architecture MVC et à séparer les responsabilités

### Échange n° 2

- **Partie / niveau** : Partie 4 – Niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : Tentative de suppression de la base temporaire, échec.
- **Prompt envoyé** : Pourquoi la base temporaire ne peut-elle pas être supprimée ?
- **Réponse retenue (résumé)** : Fermeture des connexions PDO et libération des requêtes SQL avant la suppression
- **Réponse rejetée ou modifiée, avec la raison** : Première solution insuffisante, car une connexion restait ouverte
- **Vérification effectuée (documentation, test, relecture du code)** : Exécution de php tests/modeles.php, suppression finalement réussie
- **Apprentissage (une phrase, avec vos mots)** : Il faut fermer toutes les connexions à la base de données avant de supprimer un fichier SQLite

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Ajout d'une méthode json() dans le contrôleur de base, création d'une méthode API dans EquipementController, puis ajout de la route /api/equipements
- **Résultat** (captures dans `journal/seance-04/captures/`) : ![alt text](captures/json.png)
- **Limites constatées** : L'API permet uniquement de consulter la liste des équipements. Elle ne permet pas encore d'ajouter, de modifier ou de supprimer des équipements

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Model sert à éffectuer les requêtes sql, vue pour le coté visuel des utilisateur et controleur sert à recevoir les requêtes, appeler le modèle et transmettre les données à la

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le contrôleur appelle les modèles pour récupérer ou modifier les données, puis transmet les résultats aux vues pour l'affichage  

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique évite de répéter le chemin de chaque fichier en chargeant automatiquement la classe correspondante

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> c'est pour vérifier ce que fait le modèle

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> - une méthode `static` appelle directement avec le nom de la classe
> - une méthode d'instance nécessite de créer un objet pour l'utiliser

**6. Deux limites de ce MVC fait maison**

> - Limité en fonctionnalités
> - Il faut gérer soi même la sécurité et toutes les erreurs

---

## 9. Bilan

- **Une notion maintenant claire** : MVC avec php
- **Une notion encore floue** : le fonctionnement de autoload
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : tous ce qui est autoload
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage des URL
  2. Chargment automatique des classes
  3. gestion des requete http
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ✅ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ✅ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ✅ |
| Écrire un test automatisé simple | ☐ | ☐ | ✅ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ✅ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ✅] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [✅ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [✅ ] Numéro ETU renseigné en tête de journal
- [ ✅] Journal placé dans `journal/seance-04/` du dépôt public
- [ ✅] Captures dans `journal/seance-04/captures/`
- [ ✅] Sources placées dans `seance-04/`, commits poussés
- [ ✅] Tag `seance-04` créé et poussé
