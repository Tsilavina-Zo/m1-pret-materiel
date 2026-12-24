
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

$titre = "Nouveau prêt";
$pageActive = "formulaire";

require __DIR__ . '/inc/header.php';
?>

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

<?php require __DIR__ . '/inc/footer.php'; ?>
