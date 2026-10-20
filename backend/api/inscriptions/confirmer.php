<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/InscriptionService.php';

Auth::exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::erreur('Méthode non autorisée.', 405);
}

$donnees = json_decode(file_get_contents('php://input'), true) ?? [];
$numclient = (int) ($donnees['numclient'] ?? 0);

try {
    Response::json(InscriptionService::confirmerInstallation($numclient));
} catch (InvalidArgumentException $e) {
    Response::erreur($e->getMessage(), 400);
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}