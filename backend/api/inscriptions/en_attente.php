<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Inscription.php';

Auth::exigerConnexion();

try {
    Response::json(Inscription::listerEnAttente());
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}