<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    require_once __DIR__ . '/db.php';

    $pdo = connecter();

    $q = $_GET['q'] ?? '';

    $sql = "SELECT * FROM equipements
            WHERE designation LIKE :q
            ORDER BY reference";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':q' => '%' . $q . '%'
    ]);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Équipements');
}

function action_detail(int $id): void
{
    require_once __DIR__ . '/db.php';

    $pdo = connecter();

    $sql = "SELECT * FROM equipements WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $sql = "SELECT * FROM prets
            WHERE equipement_id = :id
            ORDER BY date_sortie DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $prets = $stmt->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets
    ], 'Détail de l\'équipement');
}


function action_formulaire(): void
{
    echo 'action_formulaire';
}

function action_enregistrer(): void
{
    echo 'action_enregistrer';
}

function action_retour(int $id): void
{
    echo 'action_retour : ' . $id;
}
