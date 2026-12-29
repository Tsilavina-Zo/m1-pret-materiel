<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $nom, array $donnees = []): void
    {
        extract($donnees);

        require RACINE . '/app/Views/' . $nom . '.php';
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
}
