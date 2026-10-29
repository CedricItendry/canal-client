<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Parametre.php';

Auth::exigerConnexion();
$donnees = json_decode(file_get_contents('php://input'), true);
$prix = (int)($donnees['prix_equipement'] ?? 0);

if ($prix < 0) {
    Response::erreur('Le prix ne peut pas être négatif.', 400);
}

Parametre::set('prix_equipement', (string)$prix);
Response::json(['message' => 'Prix de l\'équipement mis à jour.']);