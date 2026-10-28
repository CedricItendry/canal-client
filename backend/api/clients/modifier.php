<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../core/Validator.php';
require_once __DIR__ . '/../../models/Client.php';

Auth::exigerConnexion();

// On récupère les données
$donnees = json_decode(file_get_contents('php://input'), true);

// Si le JSON est invalide, on arrête tout de suite
if (!$donnees) {
    Response::erreur('Données invalides.', 400);
}

$numclient = (int)($donnees['numclient'] ?? 0);

// On sécurise la récupération des variables avec ?? ''
$nom = trim($donnees['nom'] ?? '');
$prenom = trim($donnees['prenom'] ?? '');
$adresse = trim($donnees['adresse'] ?? '');
$telephone = trim($donnees['telephone'] ?? '');

// Vérifications
if (!$numclient) {
    Response::erreur('Numéro client manquant.', 400);
}
if (!Validator::champObligatoire($nom)) {
    Response::erreur('Le champ « nom » est obligatoire.', 400);
}
if (!Validator::champObligatoire($prenom)) {
    Response::erreur('Le champ « prénom » est obligatoire.', 400);
}
if (!Validator::estTelephone($telephone)) {
    Response::erreur('Numéro de téléphone invalide.', 400);
}

// On prépare le tableau de données pour le modèle
$donneesClient = [
    'nom' => $nom,
    'prenom' => $prenom,
    'adresse' => $adresse,
    'telephone' => $telephone
];

// On appelle la méthode du modèle (qui attend un tableau, comme dans ta doc)
Client::modifier($numclient, $donneesClient);

Response::json(['message' => 'Client modifié avec succès.']);