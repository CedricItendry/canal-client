<?php
date_default_timezone_set('Indian/Antananarivo');

// Paramètres de l'application (valeur de l'équipement : test, à remplacer)
// Prix de l'équipement seul (80 000 total - 39 000 Access = 41 000)
const PRIX_EQUIPEMENT_COMPLET = 41000; 
const DUREE_PERIODE_JOURS = 30;
const BOUQUET_MINIMUM = 'A';
const JOURS_AVERTISSEMENT = [1, 2];
const JOURS_RAPPEL = 1;
const LONGUEUR_NUMERO_CARTE = 14;

// Connexion à la base : fichier local, non versionné
$local = __DIR__ . '/config.local.php';
if (!file_exists($local)) {
    http_response_code(500);
    exit('Fichier config.local.php manquant.');
}
require_once $local;