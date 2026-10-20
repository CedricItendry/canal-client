<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../core/Validator.php';
require_once __DIR__ . '/../../models/Client.php';

Auth::exigerConnexion();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::erreur('Méthode non autorisée.', 405);
}

$donnees = json_decode(file_get_contents('php://input'), true) ?? [];
$numclient = (int) ($donnees['numclient'] ?? 0);

$infos = [];
foreach (['nom', 'prenom', 'adresse', 'telephone'] as $champ) {
    $valeur = trim((string) ($donnees[$champ] ?? ''));
    if (!Validator::champObligatoire($valeur)) {
        Response::erreur("Le champ « $champ » est obligatoire.", 400);
    }
    $infos[$champ] = $valeur;
}
if (!Validator::estTelephone($infos['telephone'])) {
    Response::erreur('Le numéro de téléphone est invalide.', 400);
}

try {
    if (Client::trouver($numclient) === null) {
        Response::erreur('Client introuvable.', 404);
    }

    Client::modifier($numclient, $infos);
    Response::json(Client::trouver($numclient));
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}