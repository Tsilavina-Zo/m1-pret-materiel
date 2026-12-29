<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);

    vue('erreur', [
        'code' => $code,
        'message' => $message
    ], 'Erreur ' . $code);
}
function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'bg-success';
    }

    if ($etat === 'Prêté') {
        return 'bg-warning';
    }

    if ($etat === 'En panne') {
        return 'bg-danger';
    }
    
    return 'bg-secondary';
}
function url(string $chemin = '/'): string
{
    return $chemin;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();

    require __DIR__ . '/../templates/' . $gabarit . '.php';

    $contenu = ob_get_clean();

    $pageActive = match (chemin_courant()) {
        '/' => 'accueil',
        '/equipements' => 'liste',
        '/prets/nouveau' => 'formulaire',
        default => ''
    };

    require __DIR__ . '/../templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function afficher_flash(): void
{
    if (!isset($_SESSION['flash'])) {
        return;
    }

    $message = $_SESSION['flash'];

    unset($_SESSION['flash']);

    echo '<div class="alert alert-success">';
    echo e($message);
    echo '</div>';
}