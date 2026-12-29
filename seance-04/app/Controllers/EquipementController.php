<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');

        $equipements = Equipement::tous($q);

        $this->vue('liste', [
            'equipements' => $equipements,
            'q' => $q
        ]);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404);
            return;
        }

        $this->vue('detail', [
            'equipement' => $equipement
        ]);
    }
}
