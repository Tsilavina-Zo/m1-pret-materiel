
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = $_GET['id'] ?? '';

$sql = "SELECT * FROM equipements WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$equipement = $stmt->fetch();

if (!$equipement) {
    http_response_code(404);
    exit("Erreur 404 : équipement introuvable.");
}

$sql = "SELECT * FROM prets
        WHERE equipement_id = :id
        ORDER BY date_sortie DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$prets = $stmt->fetchAll();

$titre = "Détail de l'équipement";
$pageActive = "liste";

require __DIR__ . '/inc/header.php';
?>

        <button id="themeToggle" class="btn btn-outline-secondary">
            Mode sombre
        </button>

    <main class="my-5">
        <a href="liste.php"> <button> <- Retour à la liste</button></a>

        <div class="container border border-2 m-5 p-4">
            <div class="row">
                <div class="col">
                    <?= e($equipement['reference']) ?>
                </div>

                <div class="col">
                    <?= e($equipement['designation']) ?>
                </div>

                <div class="col">
                    [<?= e($equipement['etat']) ?>]
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    Salle B12
                </div>
                <div class="col-6">
                    acheté en 2023
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <?php if ($equipement['etat'] === 'Disponible'): ?>
                        <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
                        class="btn btn-primary">
                            Emprunter
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h3>Historique des prêts</h3>

        <?php if (!empty($prets)): ?>

            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?>
                        : <?= e($pret['date_sortie']) ?>
                        -- <?= e($pret['date_retour_prevue']) ?>

                        <?php if (!empty($pret['date_retour_effective'])): ?>
                            (Retourné le <?= e($pret['date_retour_effective']) ?>)
                        <?php else: ?>
                            (Pas encore retourné)
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        <?php else: ?>

            <p>Aucun historique de prêt pour cet équipement.</p>

        <?php endif; ?>

    </main>

    <script>
        const bouton = document.getElementById("themeToggle");

        bouton.addEventListener("click", () => {
            const html = document.documentElement;
            const theme = html.getAttribute("data-bs-theme");
            const nouveauTheme = theme === "dark" ? "light" : "dark";

            html.setAttribute("data-bs-theme", nouveauTheme);
            bouton.textContent = nouveauTheme === "dark"
                ? "Mode clair" : "Mode sombre";
        });
    </script>

<?php require __DIR__ . '/inc/footer.php'; ?>