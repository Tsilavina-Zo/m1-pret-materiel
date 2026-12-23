<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$sql = "SELECT etat, COUNT(*) AS total
        FROM equipements
        GROUP BY etat";

$stats = $pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);

$titre = "Tableau de bord";
$pageActive = "accueil";

require __DIR__ . '/inc/header.php';
?>

<main class="container my-5">

    <h2>Tableau de bord</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Etat</th>
                <th>Count</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($stats as $etat => $total): ?>
                <tr>
                    <td><?= e($etat) ?></td>
                    <td><?= (int) $total ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</main>

<?php require __DIR__ . '/inc/footer.php'; ?>