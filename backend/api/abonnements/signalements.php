<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/SignalementService.php';

Auth::exigerConnexion();

try {
    Response::json(SignalementService::listerSignalements(date('Y-m-d')));
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}