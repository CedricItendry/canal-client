<?php
require_once __DIR__ . '/../config/database.php';

class Inscription
{
    public static function creer(int $numclient, string $dateInscription, float $montantEquipement): void
    {
        $stmt = connecter()->prepare(
            'INSERT INTO inscription (numclient, date_inscription, montant_equipement)
             VALUES (?, ?, ?)'
        );
        $stmt->execute([$numclient, $dateInscription, $montantEquipement]);
    }
}