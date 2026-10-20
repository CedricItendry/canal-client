<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Client.php';

Auth::exigerConnexion();

$texte = trim((string) ($_GET['q'] ?? ''));

try {
    Response::json(Client::rechercher($texte));
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}