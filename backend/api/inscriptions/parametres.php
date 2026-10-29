<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Parametre.php';

Auth::exigerConnexion();

Response::json([
    'prix_equipement' => (int) Parametre::get('prix_equipement', 41000)
]);