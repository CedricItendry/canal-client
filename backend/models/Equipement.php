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
}