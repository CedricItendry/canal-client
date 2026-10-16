<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Utilisateur.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::erreur('Méthode non autorisée.', 405);
}

$donnees = json_decode(file_get_contents('php://input'), true) ?? [];
$login = trim($donnees['login'] ?? '');
$motDePasse = $donnees['mot_de_passe'] ?? '';

if ($login === '' || $motDePasse === '') {
    Response::erreur('Login et mot de passe obligatoires.', 400);
}

try {
    $utilisateur = Utilisateur::trouverParLogin($login);

    if ($utilisateur === null || !Utilisateur::verifierMotDePasse($utilisateur, $motDePasse)) {
        Response::erreur('Login ou mot de passe incorrect.', 401);
    }

    Auth::connecter($utilisateur);
    Response::json(Auth::utilisateur());
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}