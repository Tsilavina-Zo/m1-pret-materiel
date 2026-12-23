<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$erreurs = [];

$nom = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$equipement = $_POST['equipement'] ?? '';
$dateSortie = $_POST['date_sortie'] ?? '';
$dateRetour = $_POST['date_retour'] ?? '';
$remarques = $_POST['remarques'] ?? '';

$equipementSelectionne = $_POST['equipement'] ?? $_GET['equipement'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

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
                throw new RuntimeException("Cet équipement n'est plus disponible.");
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

            header('Location: detail.php?id=' . (int) $equipement);
            exit;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $erreurs[] = $e instanceof RuntimeException
                ? $e->getMessage()
                : "Erreur lors de l'enregistrement du prêt.";
        }
    }
}

$equipements = $pdo->query(
    "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();

$equipementSelectionne = $_GET['equipement'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body>
    <header class="navbar navbar-expand-md bg-light px-3">
        <h1 class="navbar-brand">Prêt de matériel</h1>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav-links">
            ☰
        </button>

        <nav id="nav-links" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.html">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="liste.html">Équipements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container my-5">
        <h2>Nouveau prêt</h2>

        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <form action="#" method="post">

            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="name" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="equipement" class="form-label">Équipement</label>
                <select class="form-select" id="equipement" name="equipement">
                    <?php foreach ($equipements as $eq): ?>

                        <option 
                            value="<?= (int) $eq['id'] ?>"
                            <?= $equipementSelectionne == $eq['id'] ? 'selected' : '' ?>
                        >
                            <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>

        </form>

    </main>

    <footer class="text-center text-muted border-top py-4">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
</body>

</html>