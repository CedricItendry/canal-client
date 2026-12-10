<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../config/database.php';

Auth::exigerConnexion();
$pdo = connecter();

$donnees = json_decode(file_get_contents('php://input'), true);
$dateDebut = $donnees['date_debut'] ?? null;
$dateFin = $donnees['date_fin'] ?? null;

if (!$dateDebut || !$dateFin) {
    Response::erreur('Veuillez fournir une date de début et une date de fin.', 400);
}

try {
    // 1. LISTE CHRONOLOGIQUE DES ACTIVITÉS (Inscriptions + Abonnements)
    $sqlActivites = "
        SELECT 
            i.date_inscription AS date_action,
            'Inscription' AS type_action,
            c.nom, c.prenom, c.telephone,
            'Équipement + 1er Abonnement' AS description,
            (i.montant_equipement + IFNULL((SELECT montant_paye FROM abonnement WHERE numclient = i.numclient ORDER BY numab ASC LIMIT 1), 0)) AS montant
        FROM inscription i
        JOIN client c ON i.numclient = c.numclient
        WHERE i.date_inscription BETWEEN ? AND ?

        UNION ALL

        SELECT 
            a.date_debut AS date_action,
            'Réabonnement' AS type_action,
            c.nom, c.prenom, c.telephone,
            CONCAT(b.libelle, ' (', a.nombre_periodes, ' période(s))') AS description,
            a.montant_paye AS montant
        FROM abonnement a
        JOIN client c ON a.numclient = c.numclient
        JOIN bouquet b ON a.codebq = b.codebq
        WHERE a.date_debut BETWEEN ? AND ? AND a.date_fin IS NOT NULL
          AND (a.numab <> (SELECT MIN(a0.numab) FROM abonnement a0 WHERE a0.numclient = a.numclient)
               OR NOT EXISTS (SELECT 1 FROM inscription i2 WHERE i2.numclient = a.numclient))

        ORDER BY date_action DESC
    ";
    $stmt = $pdo->prepare($sqlActivites);
    $stmt->execute([$dateDebut, $dateFin, $dateDebut, $dateFin]);
    $activites = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 2. TOTAUX POUR LE RÉSUMÉ
    // Nombre d'inscriptions
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM inscription WHERE date_inscription BETWEEN ? AND ?');
    $stmt->execute([$dateDebut, $dateFin]);
    $totalInscriptions = (int)$stmt->fetch()['total'];

    // Montant total des inscriptions (calculé à partir du tableau des activités)
    $montantInscriptions = 0;
    foreach ($activites as $act) {
        if ($act['type_action'] === 'Inscription') {
            $montantInscriptions += (float)$act['montant'];
        }
    }

    // Réabonnements par bouquet
    $stmt = $pdo->prepare(
        'SELECT b.libelle, COUNT(a.numab) as nb, SUM(a.montant_paye) as total_argent 
         FROM abonnement a
         JOIN bouquet b ON a.codebq = b.codebq
         WHERE a.date_debut BETWEEN ? AND ? AND a.date_fin IS NOT NULL
         GROUP BY b.codebq, b.libelle'
    );
    $stmt->execute([$dateDebut, $dateFin]);
    $reabonnements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Total général encaissé (abonnements + équipements)
    $stmt = $pdo->prepare('SELECT SUM(montant) as total FROM (
        SELECT (i.montant_equipement + IFNULL((SELECT montant_paye FROM abonnement WHERE numclient = i.numclient ORDER BY numab ASC LIMIT 1), 0)) as montant FROM inscription i WHERE i.date_inscription BETWEEN ? AND ?
        UNION ALL
        SELECT a.montant_paye as montant FROM abonnement a WHERE a.date_debut BETWEEN ? AND ? AND a.date_fin IS NOT NULL
    ) as total_table');
    $stmt->execute([$dateDebut, $dateFin, $dateDebut, $dateFin]);
    $totalGeneral = (float)$stmt->fetch()['total'];

    // 3. RÉPONSE JSON
    Response::json([
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
        'activites' => $activites,
        'total_inscriptions' => $totalInscriptions,
        'montant_inscriptions' => $montantInscriptions, // <-- N'oublie pas cette ligne
        'reabonnements' => $reabonnements,
        'total_general' => $totalGeneral
    ]);

} catch (Throwable $e) {
    Response::erreur('Erreur lors du calcul : ' . $e->getMessage(), 500);
}