
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($titre) ?> | Prêt de matériel</title>

    <script>
        const themeEnregistre = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', themeEnregistre);
    </script>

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
                    <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                       href="index.html">Accueil</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>"
                       href="liste.php">Équipements</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                       href="formulaire.php">Nouveau prêt</a>
                </li>

            </ul>

            <button id="themeToggle" class="btn btn-outline-secondary ms-md-3">
                Mode sombre
            </button>
        </nav>
    </header>

    <script>
        const boutonTheme = document.getElementById('themeToggle');

        function actualiserBoutonTheme() {
            const theme = document.documentElement.getAttribute('data-bs-theme');

            boutonTheme.textContent =
                theme === 'dark' ? 'Mode clair' : 'Mode sombre';
        }

        actualiserBoutonTheme();

        boutonTheme.addEventListener('click', () => {
            const themeActuel = document.documentElement.getAttribute('data-bs-theme');
            const nouveauTheme = themeActuel === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-bs-theme', nouveauTheme);
            localStorage.setItem('theme', nouveauTheme);

            actualiserBoutonTheme();
        });
    </script>
