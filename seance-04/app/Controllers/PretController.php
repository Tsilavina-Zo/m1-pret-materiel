<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();

        $this->vue('prets/formulaire', [
            'equipements' => $equipements
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'equipement_id' => $this->requete->post('equipement_id'),
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour_prevue' => $this->requete->post('date_retour_prevue'),
            'remarques' => $this->requete->post('remarques')
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $equipements = Equipement::disponibles();

            $this->vue('prets/formulaire', [
                'equipements' => $equipements,
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ]);

            return;
        }

        Pret::enregistrer($valeurs);

        $this->rediriger('/equipements');
    }

    public function retour(int $id): void
    {
        Pret::rendre($id);

        $this->rediriger('/equipements');
    }
}
