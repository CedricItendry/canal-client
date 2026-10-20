<?php
require_once __DIR__ . '/../config/database.php';

class Bouquet
{
    public static function lister(): array
    {
        $sql = 'SELECT codebq, libelle, nb_chaines, prix FROM bouquet ORDER BY prix';
        return connecter()->query($sql)->fetchAll();
    }
        public static function trouver(string $codebq): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT codebq, libelle, nb_chaines, prix FROM bouquet WHERE codebq = ?'
        );
        $stmt->execute([$codebq]);

        return $stmt->fetch() ?: null;
    }
}