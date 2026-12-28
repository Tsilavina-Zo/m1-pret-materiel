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
            WHERE designation = :q
            ORDER BY reference";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':q' => $q
    ]);

    $equipements = $stmt->fetchAll();

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q
    ], 'Équipements');
}

function action_detail(int $id): void
{
    echo 'action_detail : ' . $id;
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
