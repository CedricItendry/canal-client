<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/SignalementService.php';

Auth::exigerConnexion();

try {
    $aujourdhui = date('Y-m-d');
    $resultat = SignalementService::listerSignalements($aujourdhui);
    Response::json($resultat);
} catch (Throwable $e) {
    // Si une erreur PHP survient, on l'attrape et on l'affiche
    Response::erreur('Erreur serveur : ' . $e->getMessage(), 500);
}