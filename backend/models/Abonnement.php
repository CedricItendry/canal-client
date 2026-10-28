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

    public static function derniersAvecDates(): array
    {
        $sql = 'SELECT c.numclient, c.nom, c.prenom, c.adresse, c.telephone,
                       a.numab, a.codebq, a.date_fin
                FROM abonnement a
                JOIN client c ON c.numclient = a.numclient
                WHERE a.numab = (
                    SELECT MAX(a2.numab) FROM abonnement a2
                    WHERE a2.numclient = a.numclient AND a2.date_fin IS NOT NULL
                )';

        return connecter()->query($sql)->fetchAll();
    }

    public static function dernierDuClient(int $numclient): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT numab, date_debut, date_fin FROM abonnement
             WHERE numclient = ? ORDER BY numab DESC LIMIT 1'
        );
        $stmt->execute([$numclient]);

        return $stmt->fetch() ?: null;
    }

        public static function listerParClient(int $numclient): array
    {
        $stmt = connecter()->prepare(
            'SELECT a.numab, a.codebq, b.libelle, a.nombre_periodes,
                    a.montant_paye, a.date_debut, a.date_fin
             FROM abonnement a
             JOIN bouquet b ON b.codebq = a.codebq
             WHERE a.numclient = ?
             ORDER BY a.numab ASC' // <-- Changé en ASC (du plus ancien au plus récent)
        );
        $stmt->execute([$numclient]);

        return $stmt->fetchAll();
    }

    public static function listerSansDates(int $numclient): array
    {
        $stmt = connecter()->prepare(
            'SELECT numab, nombre_periodes FROM abonnement
             WHERE numclient = ? AND date_debut IS NULL
             ORDER BY numab'
        );
        $stmt->execute([$numclient]);

        return $stmt->fetchAll();
    }

    public static function fixerDates(int $numab, string $dateDebut, string $dateFin): void
    {
        $stmt = connecter()->prepare(
            'UPDATE abonnement SET date_debut = ?, date_fin = ? WHERE numab = ?'
        );
        $stmt->execute([$dateDebut, $dateFin, $numab]);
    }

    // --- NOUVELLES MÉTHODES POUR LA MODIFICATION ---

    public static function trouverParId(int $numab): ?array
    {
        $stmt = connecter()->prepare('SELECT * FROM abonnement WHERE numab = ?');
        $stmt->execute([$numab]);
        return $stmt->fetch() ?: null;
    }

    public static function modifier(int $numab, string $codebq, int $nombrePeriodes, float $montantPaye): void
    {
        $stmt = connecter()->prepare(
            'UPDATE abonnement 
             SET codebq = ?, nombre_periodes = ?, montant_paye = ? 
             WHERE numab = ?'
        );
        $stmt->execute([$codebq, $nombrePeriodes, $montantPaye, $numab]);
    }

    public static function modifierDateFin(int $numab, string $dateFin): void
    {
        $stmt = connecter()->prepare('UPDATE abonnement SET date_fin = ? WHERE numab = ?');
        $stmt->execute([$dateFin, $numab]);
    }
}