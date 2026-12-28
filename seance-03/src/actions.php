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
    require_once __DIR__ . '/db.php';

    $pdo = connecter();

    $equipements = $pdo->query(
        "SELECT * FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    )->fetchAll();

    $equipementSelectionne = $_GET['equipement'] ?? '';

    vue('formulaire', [
        'equipements' => $equipements,
        'equipementSelectionne' => $equipementSelectionne,
        'erreurs' => [],
        'nom' => '',
        'email' => '',
        'dateSortie' => '',
        'dateRetour' => '',
        'remarques' => ''
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    require_once __DIR__ . '/db.php';

    $pdo = connecter();

    $erreurs = [];

    $nom = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $equipement = $_POST['equipement'] ?? '';
    $dateSortie = $_POST['date_sortie'] ?? '';
    $dateRetour = $_POST['date_retour'] ?? '';
    $remarques = $_POST['remarques'] ?? '';

    if (empty(trim($nom))) {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if (empty($dateSortie) || empty($dateRetour)) {
        $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($dateRetour < $dateSortie) {
        $erreurs[] = "La date de retour doit être après la date de sortie.";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté'
                 WHERE id = ? AND etat = 'Disponible'"
            );

            $stmt->execute([$equipement]);

            if ($stmt->rowCount() != 1) {
                throw new RuntimeException(
                    "Cet équipement n'est plus disponible."
                );
            }

            $stmt = $pdo->prepare(
                "INSERT INTO prets (
                    equipement_id, emprunteur, email,
                    date_sortie, date_retour_prevue, remarques
                ) VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $equipement,
                $nom,
                $email,
                $dateSortie,
                $dateRetour,
                $remarques
            ]);

            $pdo->commit();

            flash('Prêt enregistré avec succès !');
            rediriger('/equipements/' . (int) $equipement);

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = $e instanceof RuntimeException
                ? $e->getMessage()
                : "Erreur lors de l'enregistrement du prêt.";
        }
    }

    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'equipementSelectionne' => $equipement,
        'erreurs' => $erreurs,
        'nom' => $nom,
        'email' => $email,
        'dateSortie' => $dateSortie,
        'dateRetour' => $dateRetour,
        'remarques' => $remarques
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    require_once __DIR__ . '/db.php';

    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "SELECT equipement_id FROM prets
             WHERE id = ? AND date_retour_effective IS NULL"
        );

        $stmt->execute([$id]);

        $pret = $stmt->fetch();

        if (!$pret) {
            throw new RuntimeException(
                "Prêt introuvable ou déjà retourné."
            );
        }

        $stmt = $pdo->prepare(
            "UPDATE prets
             SET date_retour_effective = :date
             WHERE id = :id"
        );

        $stmt->execute([
            ':date' => date('Y-m-d'),
            ':id' => $id
        ]);

        $stmt = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Disponible'
             WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $pret['equipement_id']
        ]);

        $pdo->commit();

        flash('Retour effectué avec succès !');
        rediriger('/equipements/' . (int) $pret['equipement_id']);

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        erreur(
            400,
            $e instanceof RuntimeException
                ? $e->getMessage()
                : "Erreur lors du retour de l'équipement."
        );
    }
}
