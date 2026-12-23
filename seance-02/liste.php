<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    ?>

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

    <footer class="text-center text-muted border-top py-4">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
</body>

</html>