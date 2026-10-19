<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Bouquet.php';

Auth::exigerConnexion();

try {
    Response::json(Bouquet::lister());
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}