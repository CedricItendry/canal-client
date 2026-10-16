<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../models/Bouquet.php';

try {
    Response::json(Bouquet::lister());
} catch (PDOException $e) {
    Response::erreur('Erreur de base de données.', 500);
}