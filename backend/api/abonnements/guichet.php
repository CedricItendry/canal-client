<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Client.php';
require_once __DIR__ . '/../../models/Equipement.php';
require_once __DIR__ . '/../../models/Abonnement.php';
require_once __DIR__ . '/../../models/Bouquet.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);
$clientData = $donnees['client'] ?? null;
$codebq = $donnees['codebq'] ?? '';
$periodes = (int)($donnees['nombre_periodes'] ?? 0);
$dateDebut = $donnees['date_debut'] ?? '';
$dateFin = $donnees['date_fin'] ?? '';
$montantRecu = (float)($donnees['montant_recu'] ?? 0);
$carte = $donnees['numero_carte'] ?? null;

if (!$clientData || !$codebq || $periodes < 1 || !$dateDebut || !$dateFin) {
    Response::erreur('Données incomplètes.', 400);
}

$bouquet = Bouquet::trouver($codebq);
if (!$bouquet) Response::erreur('Bouquet inconnu.');

if (abs($montantRecu - ($bouquet['prix'] * $periodes)) > 0.01) {
    Response::erreur("Montant incorrect. Attendu : " . ($bouquet['prix'] * $periodes) . " Ar.", 400);
}

$pdo = connecter();
$pdo->beginTransaction();

try {
    // 1. Le client existe-t-il déjà ? (Si numclient est fourni)
    $numclient = (int)($clientData['numclient'] ?? 0);

    if ($numclient === 0) {
        // Client externe : on le crée
        $numclient = Client::creer($clientData);
        
        // Si une carte a été fournie, on la rattache
        if ($carte && !Equipement::existe($carte)) {
            Equipement::creer($carte, 'carte', $numclient);
        }
    }

    // 2. On crée l'abonnement (on ne crée PAS d'inscription !)
    Abonnement::creer($numclient, $codebq, $periodes, $montantRecu, $dateDebut, $dateFin);
    
    $pdo->commit();
    Response::json(['message' => 'Réabonnement au guichet enregistré avec succès.', 'numclient' => $numclient], 201);

} catch (Throwable $e) {
    $pdo->rollBack();
    Response::erreur('Erreur : ' . $e->getMessage(), 500);
}