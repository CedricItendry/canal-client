<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../core/Validator.php';
require_once __DIR__ . '/../../models/Equipement.php';
require_once __DIR__ . '/../../config/config.php';

Auth::exigerConnexion();

$donnees = json_decode(file_get_contents('php://input'), true);
$numclient = (int)($donnees['numclient'] ?? 0);
$type = $donnees['type_equipement'] ?? '';
$numero = trim($donnees['numero'] ?? '');

$typesValides = ['carte', 'decodeur', 'kit', 'parabole'];
if (!$numclient || !in_array($type, $typesValides) || $numero === '') {
    Response::erreur('Données invalides.', 400);
}

// Validation spécifique pour la carte (14 chiffres)
if ($type === 'carte' && !Validator::estNumeroCarte($numero)) {
    Response::erreur('Le numéro de carte doit comporter exactement 14 chiffres.', 400);
}

// Vérifier si le numéro existe déjà (pour n'importe quel client)
if (Equipement::existe($numero)) {
    Response::erreur("Le numéro $numero existe déjà en base de données.", 400);
}

try {
    Equipement::creer($numero, $type, $numclient);
    Response::json(['message' => 'Équipement ajouté avec succès.']);
} catch (Throwable $e) {
    Response::erreur('Erreur serveur : ' . $e->getMessage(), 500);
}