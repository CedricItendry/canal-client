<?php
require_once __DIR__ . '/../config/database.php';

class SignalementService
{
    public static function listerSignalements(string $aujourdhui): array
    {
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
        $dateAujourdhui->setTime(0, 0, 0);

        $aPrevenir = [];
        $aRappeler = [];

        foreach ($derniers as $ab) {
            $dateFin = new DateTime($ab['date_fin']);
            $dateFin->setTime(0, 0, 0);

            if ($dateFin >= $dateAujourdhui) {
                $diff = $dateAujourdhui->diff($dateFin);
                $joursRestants = (int)$diff->format('%a');
                
                if ($joursRestants >= 0 && $joursRestants <= 2) {
                    $ab['jours_restants'] = $joursRestants;
                    $aPrevenir[] = $ab;
                }
            } else {
                $diff = $dateFin->diff($dateAujourdhui);
                $joursRetard = (int)$diff->format('%a');
                
                $ab['jours_retard'] = $joursRetard;
                $aRappeler[] = $ab;
            }
        }

        usort($aPrevenir, function($a, $b) {
            return $a['jours_restants'] - $b['jours_restants'];
        });

        usort($aRappeler, function($a, $b) {
            return $b['jours_retard'] - $a['jours_retard'];
        });

        return [
            'a_prevenir' => $aPrevenir,
            'a_rappeler' => $aRappeler
        ];
    }
}