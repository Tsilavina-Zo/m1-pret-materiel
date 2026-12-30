<?php

namespace App\Controllers;

use Flight;
use App\Models\Equipement;
use App\Models\Pret;

class PretController
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponible();

        Flight::render('formulaire', [
            'equipements' => $equipements
        ], 'contenu');

        Flight::render('layout', [
            'titre' => 'Nouveau prêt',
            'pageActive' => 'formulaire',
            'contenu' => Flight::view()->get('contenu')
        ]);
    }

    public function enregistrer(): void
    {
        $donnees = Flight::request()->data;

        $valeurs = [
            'equipement_id' => $donnees->equipement_id,
            'emprunteur' => $donnees->emprunteur,
            'email' => $donnees->email,
            'date_sortie' => $donnees->date_sortie,
            'date_retour_prevue' => $donnees->date_retour_prevue,
            'remarques' => $donnees->remarques
        ];

        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $equipements = Equipement::disponible();

            Flight::render('formulaire', [
                'equipements' => $equipements,
                'erreurs' => $erreurs,
                'valeurs' => $valeurs
            ], 'contenu');

            Flight::render('layout', [
                'titre' => 'Nouveau prêt',
                'pageActive' => 'formulaire',
                'contenu' => Flight::view()->get('contenu')
            ]);

            return;
        }

        Pret::enregistrer($valeurs);

        Flight::redirect('/equipements');
    }

    public function retour(string $id): void
    {
        Pret::rendre((int) $id);

        Flight::redirect('/equipements');
    }
}
