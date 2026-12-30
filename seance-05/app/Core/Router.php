<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $action]) {

            if (preg_match($motif, $requete->chemin, $trouve) !== 1) {
                continue;
            }

            $chemin_connu = true;

            if ($methode_route !== $requete->methode) {
                continue;
            }

            $classe = $action[0];
            $methode = $action[1];

            $controleur = new $classe($requete);

            array_shift($trouve);

            $parametres = array_map('intval', $trouve);

            $controleur->$methode(...$parametres);

            return;
        }

        if ($chemin_connu) {
            http_response_code(405);
            echo 'Méthode non autorisée.';
            return;
        }

        http_response_code(404);
        echo 'Page introuvable.';
    }
}
