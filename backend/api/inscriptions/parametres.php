<?php
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../config/config.php';

Auth::exigerConnexion();

Response::json(['prix_equipement' => PRIX_EQUIPEMENT_COMPLET]);