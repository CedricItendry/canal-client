<?php
require_once __DIR__ . '/../config/database.php';

class Abonnement
{
    public static function creer(
        int $numclient,
        string $codebq,
        int $nombrePeriodes,
        float $montantPaye,
        ?string $dateDebut = null,
        ?string $dateFin = null
    ): int {
        $stmt = connecter()->prepare(
            'INSERT INTO abonnement
               (nombre_periodes, montant_paye, date_debut, date_fin, numclient, codebq)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$nombrePeriodes, $montantPaye, $dateDebut, $dateFin, $numclient, $codebq]);

        return (int) connecter()->lastInsertId();
    }
}