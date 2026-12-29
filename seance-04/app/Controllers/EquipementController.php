<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $equipements = Equipement::tous();

        $this->vue('equipements/liste', [
            'equipements' => $equipements
        ]);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404);
            return;
        }

        $this->vue('equipements/detail', [
            'equipement' => $equipement
        ]);
    }
}
