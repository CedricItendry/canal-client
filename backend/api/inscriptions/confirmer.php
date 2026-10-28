<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/InscriptionService.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);
$numclient = (int)($donnees['numclient'] ?? 0);
$dateDebut = $donnees['date_debut'] ?? date('Y-m-d');

if (!$numclient) {
    Response::erreur('Numéro client manquant.', 400);
}

try {
    InscriptionService::confirmerInstallation($numclient, $dateDebut);
    Response::json(['message' => 'Installation confirmée.']);
} catch (Exception $e) {
    Response::erreur($e->getMessage(), 400);
}