<?php

namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = Equipement::tous($recherche);

        Flight::render('liste', [
            'equipements' => $equipements,
            'q' => $recherche
        ], 'contenu');

        Flight::render('layout', [
            'titre' => 'Liste des équipements',
            'pageActive' => 'liste',
            'contenu' => Flight::view()->get('contenu')
        ]);
    }

    public function api(): void
    {
        $equipements = Equipement::tous();

        Flight::json($equipements);
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            Flight::halt(404);
            return;
        }

        $prets = Pret::deEquipement($id);

        Flight::render('detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'contenu');

        Flight::render('layout', [
            'titre' => 'Détail de l’équipement',
            'pageActive' => 'liste',
            'contenu' => Flight::view()->get('contenu')
        ]);
    }
}
