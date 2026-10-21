<?php
require_once __DIR__ . '/../config/database.php';

class Equipement
{
    public static function existe(string $numero): bool
    {
        $stmt = connecter()->prepare('SELECT 1 FROM equipement WHERE numero = ?');
        $stmt->execute([$numero]);

        return $stmt->fetchColumn() !== false;
    }

    public static function creer(string $numero, string $type, int $numclient): void
    {
        $stmt = connecter()->prepare(
            'INSERT INTO equipement (numero, type_equipement, numclient) VALUES (?, ?, ?)'
        );
        $stmt->execute([$numero, $type, $numclient]);
    }
        public static function trouver(string $numero): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT numero, type_equipement, numclient FROM equipement WHERE numero = ?'
        );
        $stmt->execute([$numero]);

        return $stmt->fetch() ?: null;
    }

    public static function changerProprietaire(string $numero, int $numclient): void
    {
        $stmt = connecter()->prepare('UPDATE equipement SET numclient = ? WHERE numero = ?');
        $stmt->execute([$numclient, $numero]);
    }
        public static function listerParClient(int $numclient): array
    {
        $stmt = connecter()->prepare(
            "SELECT numero, type_equipement FROM equipement
             WHERE numclient = ?
             ORDER BY FIELD(type_equipement, 'carte', 'decodeur', 'kit', 'parabole')"
        );
        $stmt->execute([$numclient]);

        return $stmt->fetchAll();
    }
}