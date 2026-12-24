# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU005830 |
| **Nom et prénom** | RASAMIARIMANANA Zo Tsilavina|
| **Date** | 23/12/26|
| **Durée réelle** | 7h10min|
| **Dépôt public** | https://github.com/Tsilavina-Zo/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | f426e10267213d147098308b06175408942e1410|
| **Système et version de PHP** | Windows 11 et PHP 8.5.14|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ✅ |
| Connexion et requêtes avec PDO | ✅ | ☐ | ☐ | ☐ |
| Requêtes préparées | ✅ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ✅ | ☐ | ☐ |
| Échappement et failles XSS | ✅ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:31| 1 | Initialisation de la base de données SQLite, connexion à la base et création des tables à partir de schema.sql  | Connection PDO ATTR_ERRMODE | Documentation dans php.net|
| 09:47| 2 | Avoir les données  par une requête SQL, Pastille dynamic| Coder en php en utilisant `<?= ... ?>` et `<?php echo ... ?>` | Faire des petites exercices pour les différencié|
| 10:20| 3 |Récupération des données POST, validation des champs, vérification de disponibilité, enregistrement du prêt, mise à jour de l'état de l'équipement, transaction SQL, redirection après succès. | Comprendre l'utilisation des requêtes SQL préparées avec PDO pour transmettre les valeurs du formulaire| Utiliser prepare() pour préparer la requête et execute() pour transmettre les valeurs avec un tableau associatif ou des paramètres ?|
|11:54 | 4 |Affichage des détails et de l'historique, gestion des erreurs 404, sécurisation SQL, emprunt conditionnel, redirection après emprunt. | | |
| 13:33| 5 | Factorisation du header/footer, titre dynamique, navigation active, réutilisation des fichiers communs avec require| | |
| 14:15| 6 |Tests et correction des failles SQL et XSS, sécurisation des données. | | |
| 15:07| 7 | Création du tableau de bord, comptage des équipements par état avec SQL, affichage des statistiques, mise à jour de la navigation.| | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Au premier exécution, le fichier sqlite est créer puis les tables sont initialisées. A la deuxième exécution, elle recrée les tables s'il n'existe pas encore mais s'il existe il efface tous et recrée les tables
>`PDO::ERRMODE_EXCEPTION` : il permet de déclencher une exception PHP lorsqu'une erreur SQL survient
>`.sqlite` n'est pas versionné car il a été mentionné dans le gitignore `data/*.sqlite`

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :`<?= ... ?>` pour afficher rapidement une variable, `<?php echo ... ?>` lorsqu'on écris du code PHP avec des conditions
> `(int)` est devant `$eq['id']` car on veut convertir le type de id en int, c'est ce qu'on appelle CAST

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après un enregistrement, la redirection vers liste.php évite de soumettre à nouveau le formulaire avec F5 ; sans redirection, le prêt risque d'être enregistré plusieurs fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 14 lignes identiques. Include affiche un avertissement et continue, tandis que require arrête le script si le fichier est introuvable. Le partage de variables est fragile car une variable absente, mal nommée ou modifiée peut provoquer des erreurs.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :Non. La requête préparée protège contre les injections SQL, tandis que l'échappement HTML protège contre les attaques XSS. Elles sont complémentaires et non interchangeables.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation = '$q' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : Vidéoprojecteur
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : 
>REQUETE OBTENUE: SELECT * FROM equipements WHERE designation = '' OR '1'='1' ORDER BY reference;. 
>RESULTAT AFFICHE: tous les équipements sont affichés. >EXPLICATION: la condition '1'='1' est toujours vraie. L'injection modifie donc la logique de la requête SQL. 
- **Correction appliquée** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation = :q ORDER BY reference";
$stmt = $pdo->prepare($sql);
$stmt->execute([':q' => $q]);
$equipements = $stmt->fetchAll();
- **Résultat après correction** : La saisie ' OR '1'='1 est considérée comme une simple valeur de recherche. Aucun équipement ne correspond à cette désignation, donc aucun résultat n'est affiché. L'injection SQL est neutralisée.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <?= $pret['emprunteur'] ?>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : Une fenêtre JavaScript affichant « XSS » apparaît automatiquement.
- **Explication** : Sans échappement HTML, le navigateur interprète et exécute le code JavaScript injecté.
- **Correction appliquée et résultat** : <?= e($pret['emprunteur']) ?> Le code est désormais affiché comme du texte et n'est plus exécuté.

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

- **Défi choisi** (A, B, C ou D) : D - tableau de bord
- **Démarche suivie** : Création d'une requête SQL avec GROUP BY et COUNT() pour compter les équipements par état, puis affichage des résultats dans un tableau HTML.
- **Résultat** (captures dans `journal/seance-02/captures/`) :journal\seance-02\captures\dashboard.png
- **Limites constatées** : Affichage limité aux statistiques du nombre d'équipements par état, sans graphiques ni filtres.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET permet d'obtenir une valeur, POST sauvegarde une valeur comme dans notre formulaire

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée sépare les données du code SQL

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars() transforme les caractères spéciaux HTML pour empêcher l'exécution de code malveillant dans le navigateur

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter la soumission répétée du formulaire lors de l'actualisation de la page et permet d'afficher le résultat de l'opération.

**5. Différence entre `include` et `require`**

> include permet d'inclure un fichier sans arrêter le script en cas d'erreur, tandis que require arrête l'exécution si le fichier est introuvable

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le code est répétitif et difficile à maintenir, car chaque page contient ses propres éléments communs. La factorisation avec include ou require permet de mieux organiser et réutiliser le code.

---

## 9. Bilan

- **Une notion maintenant claire** : pdo
- **Une notion encore floue** : L'échappement des données avec htmlspecialchars()
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 12%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Répétition du code (header, footer).
  2. Mélange PHP, SQL et HTML.
  3. Maintenance difficile.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ✅ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ✅ | ☐ |
| Requêtes préparées | ☐ | ☐ | ✅ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ✅ | ☐ |
| Échappement et failles XSS | ☐ | ✅ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [✅ ] `php init.php` recrée la base sans erreur
- [✅ ] Numéro ETU renseigné en tête de journal
- [ ✅] Journal placé dans `journal/seance-02/` du dépôt public
- [✅ ] Captures dans `journal/seance-02/captures/`
- [ ✅] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ✅] Tag `seance-02` créé et poussé
