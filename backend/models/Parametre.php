<?php
require_once __DIR__ . '/../config/database.php';

class Parametre
{
    public static function get(string $cle, $defaut = null)
    {
        $stmt = connecter()->prepare('SELECT valeur FROM parametre WHERE cle = ?');
        $stmt->execute([$cle]);
        $res = $stmt->fetch();
        return $res ? $res['valeur'] : $defaut;
    }

    public static function set(string $cle, string $valeur): void
    {
        $stmt = connecter()->prepare(
            'INSERT INTO parametre (cle, valeur) VALUES (?, ?) 
             ON DUPLICATE KEY UPDATE valeur = ?'
        );
        $stmt->execute([$cle, $valeur, $valeur]);
    }
}