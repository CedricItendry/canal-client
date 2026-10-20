<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Client.php';
require_once __DIR__ . '/../../models/Inscription.php';
require_once __DIR__ . '/../../models/Equipement.php';
require_once __DIR__ . '/../../models/Abonnement.php';

Auth::exigerConnexion();

$numclient = (int) ($_GET['numclient'] ?? 0);

try {
    $client = Client::trouver($numclient);

    if ($client === null) {
        Response::erreur('Client introuvable.', 404);
    }

    Response::json([
        'client' => $client,
        'inscription' => Inscription::trouver($numclient),
        'equipements' => Equipement::listerParClient($numclient),
        'abonnements' => Abonnement::listerParClient($numclient),
    ]);
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}
