<?php
require_once __DIR__ . '/../config/database.php';

class Utilisateur
{
    public static function trouverParLogin(string $login): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT id_utilisateur, login, mot_de_passe, nom_complet
             FROM utilisateur WHERE login = ?'
        );
        $stmt->execute([$login]);
        $utilisateur = $stmt->fetch();

        return $utilisateur ?: null;
    }

    public static function verifierMotDePasse(array $utilisateur, string $motDePasse): bool
    {
        return password_verify($motDePasse, $utilisateur['mot_de_passe']);
    }
}