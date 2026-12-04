<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/AbonnementService.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);

$numclient = (int)($donnees['numclient'] ?? 0);
$codebq = $donnees['codebq'] ?? '';
$nombrePeriodes = (int)($donnees['nombre_periodes'] ?? 0);
$montantRecu = (float)($donnees['montant_recu'] ?? 0);
$dateDebut = $donnees['date_debut'] ?? null; // La nouvelle date
$dateFin = $donnees['date_fin'] ?? null;

if (!$numclient || !$codebq || $nombrePeriodes < 1 || !$dateDebut) {
    Response::erreur('Données invalides ou incomplètes.', 400);
}

try {
    AbonnementService::reabonner($numclient, $codebq, $nombrePeriodes, $montantRecu, $dateDebut, $dateFin);
    Response::json(['message' => 'Réabonnement réussi.'], 201);
    } catch (Throwable $e) { // Throwable attrape TOUTES les erreurs en PHP 7/8
    Response::erreur('Erreur serveur : ' . $e->getMessage(), 400);
}