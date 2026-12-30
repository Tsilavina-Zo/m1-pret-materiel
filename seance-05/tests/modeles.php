<?php

use App\Models\Equipement;
use App\Models\Pret;

define('RACINE', dirname(__DIR__));
define('DB_FILE', sys_get_temp_dir() . '/pret_test.sqlite');

require RACINE . '/config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/Core/Database.php';
require RACINE . '/app/Models/Equipement.php';
require RACINE . '/app/Models/Pret.php';

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "OK : $message\n";
    } else {
        echo "ÉCHEC : $message\n";
        $echecs++;
    }
}

$pdo = new PDO('sqlite:' . DB_FILE);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schema = file_get_contents(RACINE . '/schema.sql');
$pdo->exec($schema);

echo "Base temporaire créée avec succès.\n";

// Test 1 : tous les équipements sans recherche
$equipements = Equipement::tous();

verifier(
    count($equipements) === 4,
    'Afficher tous les équipements'
);

// Test 2 : recherche d'un équipement
$resultat = Equipement::tous('VP-001');

verifier(
    count($resultat) === 1 &&
    $resultat[0]['reference'] === 'VP-001',
    'Rechercher un équipement'
);

// Test 3 : trouver un équipement existant
$equipement = Equipement::trouver(1);

verifier(
    $equipement !== false,
    'Trouver un équipement existant'
);

// Test 4 : trouver un équipement inexistant
$equipement = Equipement::trouver(999);

verifier(
    $equipement === false,
    'Ne pas trouver un équipement inexistant'
);

// Test 5 : récupérer les équipements disponibles
$disponibles = Equipement::disponible();

verifier(
    count($disponibles) === 2,
    'Afficher les équipements disponibles'
);

$valeurs = [
    'equipement_id' => 1,
    'emprunteur' => 'Jean',
    'email' => 'jean@example.com',
    'date_sortie' => '2026-12-29',
    'date_retour_prevue' => '2027-01-05',
    'remarques' => ''
];

// Test 6 : validation avec des données valides
$erreurs = Pret::valider($valeurs);

verifier(
    empty($erreurs),
    'Valider un prêt avec des données correctes'
);

// Test 7 : validation avec un email invalide
$valeurs['email'] = 'email-invalide';

$erreurs = Pret::valider($valeurs);

verifier(
    !empty($erreurs),
    'Refuser un email invalide'
);

// Test 8 : validation avec un équipement déjà prêté
$valeurs['email'] = 'jean@example.com';
$valeurs['equipement_id'] = 2;

$erreurs = Pret::valider($valeurs);

verifier(
    !empty($erreurs),
    'Refuser un équipement déjà prêté'
);

// TEST 9 : enregistrer un nouveau prêt
$valeurs = [
    'equipement_id' => 3,
    'emprunteur' => 'Test Utilisateur',
    'email' => 'test@example.com',
    'date_sortie' => '2026-12-29',
    'date_retour_prevue' => '2027-01-05',
    'remarques' => 'Test automatique'
];

Pret::enregistrer($valeurs);

$equipement = Equipement::trouver(3);

verifier(
    $equipement['etat'] === 'Prêté',
    'Enregistrer un prêt et changer l’état de l’équipement'
);

// TEST 10 : rendre un équipement
$pdo = App\Core\Database::connexion();

$stmt = $pdo->query(
    'SELECT id FROM prets
     WHERE equipement_id = 3
     ORDER BY id DESC
     LIMIT 1'
);

$pretId = (int) $stmt->fetchColumn();

Pret::rendre($pretId);

$equipement = Equipement::trouver(3);

verifier(
    $equipement['etat'] === 'Disponible',
    'Rendre un équipement et le rendre disponible'
);

// TEST 11 : vérifier que la date de retour effective est enregistrée
$stmt = $pdo->prepare(
    'SELECT date_retour_effective FROM prets WHERE id = :id'
);
$stmt->execute([':id' => $pretId]);

$dateRetour = $stmt->fetchColumn();

verifier(
    !empty($dateRetour),
    'Enregistrer la date de retour effective'
);

// TEST 12 : accepter un prêt de 14 jours
$valeurs = [
    'equipement_id' => 1,
    'emprunteur' => 'Jean',
    'email' => 'jean@example.com',
    'date_sortie' => '2026-12-01',
    'date_retour_prevue' => '2026-12-15'
];

$erreurs = Pret::valider($valeurs);

verifier(
    empty($erreurs),
    'Accepter un prêt de 14 jours'
);

// TEST 13 : refuser un prêt de plus de 14 jours
$valeurs['date_retour_prevue'] = '2026-12-16';

$erreurs = Pret::valider($valeurs);

verifier(
    !empty($erreurs),
    'Refuser un prêt de plus de 14 jours'
);


// NETTOYAGE DE LA BASE TEMPORAIRE
$stmt = null;

$pdo = null;
App\Core\Database::fermer();

gc_collect_cycles();

if (file_exists(DB_FILE)) {
    if (unlink(DB_FILE)) {
        echo "Base temporaire supprimée avec succès.\n";
    } else {
        echo "Attention : impossible de supprimer la base temporaire.\n";
    }
}

if ($echecs > 0) {
    echo "$echecs test(s) échoué(s).\n";
    exit(1);
}

echo "Tous les tests sont réussis !\n";
exit(0);