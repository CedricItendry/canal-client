<?php
require_once __DIR__ . '/../config/database.php';

class Client
{
    public static function creer(array $donnees): int
    {
        $stmt = connecter()->prepare(
            'INSERT INTO client (nom, prenom, adresse, telephone) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $donnees['nom'],
            $donnees['prenom'],
            $donnees['adresse'],
            $donnees['telephone'],
        ]);

        return (int) connecter()->lastInsertId();
    }
        public static function compter(): int
    {
        return (int) connecter()->query('SELECT COUNT(*) FROM client')->fetchColumn();
    }
        public static function rechercher(string $texte): array
    {
        $motif = '%' . $texte . '%';
        $stmt = connecter()->prepare(
            "SELECT DISTINCT c.numclient, c.nom, c.prenom, c.telephone
             FROM client c
             LEFT JOIN equipement e
               ON e.numclient = c.numclient AND e.type_equipement = 'carte'
             WHERE c.numclient = ?
                OR c.nom LIKE ?
                OR c.prenom LIKE ?
                OR e.numero = ?
             ORDER BY c.nom, c.prenom
             LIMIT 50"
        );
        $stmt->execute([ctype_digit($texte) ? (int) $texte : 0, $motif, $motif, $texte]);

        return $stmt->fetchAll();
    }

    public static function trouver(int $numclient): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT numclient, nom, prenom, adresse, telephone FROM client WHERE numclient = ?'
        );
        $stmt->execute([$numclient]);

        return $stmt->fetch() ?: null;
    }

    public static function modifier(int $numclient, array $donnees): void
    {
        $stmt = connecter()->prepare(
            'UPDATE client SET nom = ?, prenom = ?, adresse = ?, telephone = ?
             WHERE numclient = ?'
        );
        $stmt->execute([
            $donnees['nom'],
            $donnees['prenom'],
            $donnees['adresse'],
            $donnees['telephone'],
            $numclient,
        ]);
    }
}