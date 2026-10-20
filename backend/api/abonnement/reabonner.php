<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../services/AbonnementService.php';

Auth::exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::erreur('Méthode non autorisée.', 405);
}

$donnees = json_decode(file_get_contents('php://input'), true) ?? [];

try {
    Response::json(AbonnementService::reabonner(
        (int) ($donnees['numclient'] ?? 0),
        (string) ($donnees['codebq'] ?? ''),
        $donnees['nombre_periodes'] ?? 0,
        (float) ($donnees['montant_recu'] ?? 0)
    ), 201);
} catch (InvalidArgumentException $e) {
    Response::erreur($e->getMessage(), 400);
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}
