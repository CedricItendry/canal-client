<?php
require_once __DIR__ . '/Response.php';


class Auth
{
    public static function demarrerSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function connecter(array $utilisateur): void
    {
        self::demarrerSession();
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id' => $utilisateur['id_utilisateur'],
            'login' => $utilisateur['login'],
            'nom' => $utilisateur['nom_complet'],
        ];
    }
    public static function exigerConnexion(): void
    {
        if (self::utilisateur() === null) {
            Response::erreur('Connexion requise.', 401);
        }
    }
    
    public static function deconnecter(): void
    {
        self::demarrerSession();
        $_SESSION = [];
        session_destroy();
    }

    public static function utilisateur(): ?array
    {
        self::demarrerSession();
        return $_SESSION['utilisateur'] ?? null;
    }
}