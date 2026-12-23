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
    <header class="navbar navbar-expand-md px-3">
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
        <button id="themeToggle" class="btn btn-outline-secondary">
            Mode sombre
        </button>
    </header>

    <main class="my-5">
        <a href="liste.html"> <button> <- Retour à la liste</button></a>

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

    <footer class="text-center text-muted border-top py-4">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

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
</body>

</html>