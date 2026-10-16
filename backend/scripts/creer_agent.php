<?php
// Usage : php backend/scripts/creer_agent.php login motdepasse "Nom complet"
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/../config/database.php';

if ($argc !== 4) {
    exit("Usage : php backend/scripts/creer_agent.php login motdepasse \"Nom complet\"\n");
}

[, $login, $motDePasse, $nom] = $argv;

$stmt = connecter()->prepare(
    'INSERT INTO utilisateur (login, mot_de_passe, nom_complet) VALUES (?, ?, ?)'
);
$stmt->execute([$login, password_hash($motDePasse, PASSWORD_DEFAULT), $nom]);

echo "Agent créé : $login\n";