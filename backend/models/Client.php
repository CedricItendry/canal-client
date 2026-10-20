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
}