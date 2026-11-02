<?php
require_once __DIR__ . '/../config/database.php';

class SignalementService
{
    public static function listerSignalements(string $aujourdhui): array
    {
        // On récupère le dernier abonnement avec dates de chaque client
        $sql = 'SELECT c.numclient, c.nom, c.prenom, c.telephone, 
                       a.numab, a.codebq, b.libelle, a.date_fin
                FROM abonnement a
                JOIN client c ON c.numclient = a.numclient
                JOIN bouquet b ON b.codebq = a.codebq
                WHERE a.numab = (
                    SELECT MAX(a2.numab) FROM abonnement a2
                    WHERE a2.numclient = a.numclient AND a2.date_fin IS NOT NULL
                )';
        
        $derniers = connecter()->query($sql)->fetchAll();
        
        $dateAujourdhui = new DateTime($aujourdhui);
        $aPrevenir = [];
        $aRappeler = [];

        foreach ($derniers as $ab) {
            $dateFin = new DateTime($ab['date_fin']);
            $diff = $dateAujourdhui->diff($dateFin);

            if ($dateFin >= $dateAujourdhui) {
                // L'abonnement est encore en cours ou finit aujourd'hui
                $joursRestants = (int)$diff->format('%a');
                if ($joursRestants >= 1 && $joursRestants <= 2) {
                    $ab['jours_restants'] = $joursRestants;
                    $aPrevenir[] = $ab;
                }
            } else {
                // L'abonnement est expiré (date_fin < aujourd'hui)
                $joursRetard = (int)$diff->format('%a');
                $ab['jours_retard'] = $joursRetard;
                $aRappeler[] = $ab;
            }
        }

        return [
            'a_prevenir' => $aPrevenir,
            'a_rappeler' => $aRappeler
        ];
    }
}