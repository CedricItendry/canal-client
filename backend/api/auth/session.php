<?php
require_once __DIR__ . '/../../core/Auth.php';

$utilisateur = Auth::utilisateur();

if ($utilisateur === null) {
    Response::erreur('Non connecté.', 401);
}

Response::json($utilisateur);