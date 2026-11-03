<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Utilisateur.php';

Auth::exigerConnexion();
$utilisateurSession = Auth::utilisateur();

$donnees = json_decode(file_get_contents('php://input'), true);
$ancienMdp = $donnees['ancien_mdp'] ?? '';
$nouveauMdp = $donnees['nouveau_mdp'] ?? '';

if (strlen($ancienMdp) < 1 || strlen($nouveauMdp) < 4) {
    Response::erreur('Données invalides. Le nouveau mot de passe doit faire au moins 4 caractères.', 400);
}

// On récupère l'utilisateur en base pour vérifier l'ancien mot de passe
$userDb = Utilisateur::trouverParLogin($utilisateurSession['login']);

if (!$userDb || !password_verify($ancienMdp, $userDb['mot_de_passe'])) {
    Response::erreur('L\'ancien mot de passe est incorrect.', 400);
}

// On hache le nouveau mot de passe et on l'enregistre
$nouveauHash = password_hash($nouveauMdp, PASSWORD_DEFAULT);
Utilisateur::modifierMotDePasse($userDb['id_utilisateur'], $nouveauHash);

Response::json(['message' => 'Mot de passe modifié avec succès.']);