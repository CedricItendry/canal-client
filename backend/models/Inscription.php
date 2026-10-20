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
        public static function listerEnAttente(): array
    {
        $sql = 'SELECT i.numclient, c.nom, c.prenom, c.telephone, i.date_inscription
                FROM inscription i
                JOIN client c ON c.numclient = i.numclient
                WHERE i.installe = 0
                ORDER BY i.date_inscription, i.numclient';

        return connecter()->query($sql)->fetchAll();
    }

    public static function trouver(int $numclient): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT numclient, date_inscription, date_reception, installe, montant_equipement
             FROM inscription WHERE numclient = ?'
        );
        $stmt->execute([$numclient]);

        return $stmt->fetch() ?: null;
    }

    public static function confirmer(int $numclient, string $dateReception): void
    {
        $stmt = connecter()->prepare(
            'UPDATE inscription SET installe = 1, date_reception = ? WHERE numclient = ?'
        );
        $stmt->execute([$dateReception, $numclient]);
    }
}