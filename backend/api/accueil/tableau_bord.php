<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/SignalementService.php';
require_once __DIR__ . '/../../models/Inscription.php';
require_once __DIR__ . '/../../models/Client.php';

Auth::exigerConnexion();

try {
    $listes = SignalementService::listerSignalements(date('Y-m-d'));

    Response::json([
        'abonnes' => Client::compter(),
        'a_prevenir' => count($listes['a_prevenir']),
        'a_rappeler' => count($listes['a_rappeler']),
        'installations_en_attente' => count(Inscription::listerEnAttente()),
    ]);
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}