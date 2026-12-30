<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $nom, array $donnees = [], string $titre = ''): void
    {
        extract($donnees, EXTR_SKIP);

        $titre = $titre ?: 'Accueil';

        $chemin = $this->requete->chemin;

        $pageActive = match ($chemin) {
            '/' => 'accueil',
            '/equipements' => 'liste',
            '/prets/nouveau' => 'formulaire',
            default => ''
        };

        ob_start();

        require RACINE . '/app/Views/' . $nom . '.php';

        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . $chemin);
        exit;
    }

    protected function erreur(int $code): void
    {
        http_response_code($code);

        echo $code === 404
            ? 'Page introuvable'
            : 'Méthode non autorisée';
    }

    // DEFI C
    protected function json(array $donnees, int $code = 200): void
    {
        http_response_code($code);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($donnees, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
