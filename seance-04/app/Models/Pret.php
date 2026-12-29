<?php

namespace App\Models;

use App\Core\Database;
use App\Models\Equipement;

class Pret{

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets
            WHERE equipement_id = :id
            ORDER BY date_sortie DESC'
        );

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if (empty($valeurs['equipement_id'])) {
            $erreurs[] = "Veuillez sélectionner un équipement.";
        }

        if (
            !empty($valeurs['equipement_id']) &&
            !Equipement::estDisponible((int) $valeurs['equipement_id'])
        ) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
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

        if (
            !empty($valeurs['date_sortie']) &&
            !empty($valeurs['date_retour_prevue']) &&
            $valeurs['date_retour_prevue'] >= $valeurs['date_sortie']
        ) {
            $sortie = new \DateTime($valeurs['date_sortie']);
            $retour = new \DateTime($valeurs['date_retour_prevue']);

            $duree = $sortie->diff($retour)->days;

            if ($duree > 14) {
                $erreurs[] = "La durée du prêt ne peut pas dépasser 14 jours.";
            }
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                    equipement_id,
                    emprunteur,
                    email,
                    date_sortie,
                    date_retour_prevue,
                    remarques
                ) VALUES (
                    :equipement_id,
                    :emprunteur,
                    :email,
                    :date_sortie,
                    :date_retour_prevue,
                    :remarques
                )'
            );

            $stmt->execute([
                ':equipement_id' => $valeurs['equipement_id'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email' => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour_prevue' => $valeurs['date_retour_prevue'],
                ':remarques' => $valeurs['remarques'] ?? null
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id"
            );

            $stmt->execute([
                ':id' => $valeurs['equipement_id']
            ]);

            $pdo->commit();

        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function rendre(int $id): void
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'UPDATE prets
                SET date_retour_effective = :date
                WHERE id = :id'
            );

            $stmt->execute([
                ':date' => date('Y-m-d'),
                ':id' => $id
            ]);

            $stmt = $pdo->prepare(
                "UPDATE equipements
                SET etat = 'Disponible'
                WHERE id = (
                    SELECT equipement_id
                    FROM prets
                    WHERE id = :id
                )"
            );

            $stmt->execute([':id' => $id]);

            $pdo->commit();

        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

}