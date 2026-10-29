<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Bouquet.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);

$codebq = $donnees['codebq'] ?? '';
$nbChaines = (int)($donnees['nb_chaines'] ?? 0);
$prix = (float)($donnees['prix'] ?? 0);

if (!$codebq || $prix <= 0 || $nbChaines < 0) {
    Response::erreur('Données invalides. Le prix doit être positif.', 400);
}

try {
    Bouquet::modifier($codebq, $nbChaines, $prix);
    Response::json(['message' => 'Bouquet modifié avec succès.']);
} catch (Throwable $e) {
    Response::erreur('Erreur serveur : ' . $e->getMessage(), 500);
}