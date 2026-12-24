<?php
require __DIR__ . '/inc/db.php';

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

$titre = "Équipements";
$pageActive = "liste";

require __DIR__ . '/inc/header.php';
?>

<main class="container my-5">
    <form method="GET" action="liste.php" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Rechercher un équipement..."
                value="<?= e($q) ?>"
            >
            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>
        </div>
    </form>
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <?php if (empty($equipements)) { ?>

                <tr>
                    <td colspan="4" class="text-center">
                        Aucun équipement
                    </td>
                 </tr>

            <?php } else { ?>

                <?php foreach ($equipements as $eq) { ?>

                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td>
                            <?php
                            if ($eq['etat'] == 'Disponible') {
                                echo '<span class="badge rounded-pill bg-success">Disponible</span>';
                            }
                            if ($eq['etat'] == 'Prêté') {
                                echo '<span class="badge rounded-pill bg-warning text-dark">Prêté</span>';
                            }
                            if ($eq['etat'] == 'En panne') {
                                echo '<span class="badge rounded-pill bg-danger">En panne</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm"
                            href="detail.php?id=<?= (int) $eq['id'] ?>">
                                Voir
                            </a>
                        </td>
                    </tr>

                <?php } ?>

            <?php } ?>

        </tbody>
    </table>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>