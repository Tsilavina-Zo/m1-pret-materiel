<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin = '/'): string
{
    return $chemin;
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

function afficher(string $gabarit, array $donnees, string $titre): void
{
    Flight::render($gabarit, $donnees, 'contenu');

    $chemin = Flight::request()->url;

    if ($chemin === '/') {
        $pageActive = 'accueil';
    } elseif ($chemin === '/equipements' || preg_match('#^/equipements/\d+$#', $chemin)) {
        $pageActive = 'liste';
    } elseif ($chemin === '/prets/nouveau') {
        $pageActive = 'formulaire';
    } else {
        $pageActive = '';
    }

    Flight::render('layout', [
        'titre' => $titre,
        'contenu' => Flight::view()->get('contenu'),
        'pageActive' => $pageActive
    ]);
}

function erreur(int $code, string $message): void
{
    Flight::response()->status($code);

    afficher('erreur', [
        'code' => $code,
        'message' => $message
    ], 'Erreur ' . $code);
}