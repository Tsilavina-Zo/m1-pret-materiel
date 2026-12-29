<?php

namespace App\Models;

use App\Core\Database;

class Pret{

    public static function deEquipement(int $id): array|false
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE id = :id'
        );

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (empty($valeurs['equipement_id'])) {
            $erreurs[] = "Veuillez sélectionner un équipement.";
        }

        if (empty(trim($valeurs['emprunteur'] ?? ''))) {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (empty(trim($valeurs['email'] ?? ''))) {
            $erreurs[] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email n'est pas valide.";
        }

        if (empty($valeurs['date_sortie'])) {
            $erreurs[] = "La date de sortie est obligatoire.";
        }

        if (empty($valeurs['date_retour_prevue'])) {
            $erreurs[] = "La date de retour prévue est obligatoire.";
        } elseif (
            !empty($valeurs['date_sortie']) &&
            $valeurs['date_retour_prevue'] < $valeurs['date_sortie']
        ) {
            $erreurs[] = "La date de retour prévue doit être après la date de sortie.";
        }

        return $erreurs;
    }

}