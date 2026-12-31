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

        afficher('liste', [
            'equipements' => $equipements,
            'q' => $recherche
        ], 'Liste des équipements');
    }

    public function api(): void
    {
        $equipements = Equipement::tous();

        Flight::json($equipements);
    }

    public function apiDetail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);

        if (!$equipement) {
            Flight::json([
                'erreur' => 'Équipement introuvable.'
            ], 404);

            return;
        }

        Flight::json($equipement);
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
            return;
        }

        $prets = Pret::deEquipement($id);

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => $prets
        ], 'Détail de l’équipement');
    }
}
