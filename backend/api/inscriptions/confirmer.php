<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/InscriptionService.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);
$numclient = (int)($donnees['numclient'] ?? 0);
$dateDebut = $donnees['date_debut'] ?? date('Y-m-d');
$dateFin = $donnees['date_fin'] ?? null; // <-- Nouvelle ligne

if (!$numclient) {
    Response::erreur('Numéro client manquant.', 400);
}

try {
    // On passe la dateFin au service
    InscriptionService::confirmerInstallation($numclient, $dateDebut, $dateFin);
    Response::json(['message' => 'Installation confirmée.']);
} catch (Throwable $e) {
    Response::erreur($e->getMessage(), 400);
}