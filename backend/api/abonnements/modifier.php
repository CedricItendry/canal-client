<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Abonnement.php';
require_once __DIR__ . '/../../models/Bouquet.php';
require_once __DIR__ . '/../../config/config.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);

$numab = (int)($donnees['numab'] ?? 0);
$codebq = $donnees['codebq'] ?? '';
$nombrePeriodes = (int)($donnees['nombre_periodes'] ?? 0);
$montantPaye = (float)($donnees['montant_paye'] ?? 0);

if (!$numab || !$codebq || $nombrePeriodes < 1) {
    Response::erreur('Données invalides.', 400);
}

$bouquet = Bouquet::trouver($codebq);
if (!$bouquet) {
    Response::erreur('Bouquet inconnu.', 404);
}

// Vérification du montant
if (abs($montantPaye - ($bouquet['prix'] * $nombrePeriodes)) > 0.01) {
    Response::erreur('Le montant payé est incorrect.', 400);
}

$abonnementActuel = Abonnement::trouverParId($numab);
if (!$abonnementActuel) {
    Response::erreur('Abonnement introuvable.', 404);
}

// 1. Mise à jour des données de base
Abonnement::modifier($numab, $codebq, $nombrePeriodes, $montantPaye);

// 2. Recalcul des dates si l'abonnement était déjà démarré (a une date de fin)
if ($abonnementActuel['date_fin']) {
    $ancienneDateFin = new DateTime($abonnementActuel['date_fin']);
    $anciennesPeriodes = (int)$abonnementActuel['nombre_periodes'];
    
    // Différence de périodes (ex: on passe de 1 à 2 périodes = +30 jours)
    $diffPeriodes = $nombrePeriodes - $anciennesPeriodes;
    
    if ($diffPeriodes !== 0) {
        $joursAAjouter = $diffPeriodes * DUREE_PERIODE_JOURS;
        $nouvelleDateFin = $ancienneDateFin->modify("$joursAAjouter days")->format('Y-m-d');
        Abonnement::modifierDateFin($numab, $nouvelleDateFin);
    }
}

Response::json(['message' => 'Abonnement modifié avec succès.']);