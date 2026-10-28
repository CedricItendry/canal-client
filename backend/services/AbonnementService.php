<?php
require_once __DIR__ . '/../models/Abonnement.php';
require_once __DIR__ . '/../models/Bouquet.php';
require_once __DIR__ . '/../config/config.php';

class AbonnementService
{
    // Démarrage des abonnements à l'installation (avec la date libre)
    public static function demarrerAbonnements(int $numclient, string $dateDebut): void
    {
        $abonnementsEnAttente = Abonnement::listerSansDates($numclient);
        
        if (empty($abonnementsEnAttente)) {
            return; 
        }

        $dateCouranteDebut = new DateTime($dateDebut);

        foreach ($abonnementsEnAttente as $abonnement) {
            $dateFin = clone $dateCouranteDebut;
            $dateFin->modify('+' . ($abonnement['nombre_periodes'] * DUREE_PERIODE_JOURS) . ' days');

            Abonnement::fixerDates(
                $abonnement['numab'],
                $dateCouranteDebut->format('Y-m-d'),
                $dateFin->format('Y-m-d')
            );

            $dateCouranteDebut = clone $dateFin;
        }
    }

    // Réabonnement avec date libre
    public static function reabonner(
        int $numclient, 
        string $codebq, 
        int $nombrePeriodes, 
        float $montantRecu, 
        string $dateDebut
    ): void {
        $bouquet = Bouquet::trouver($codebq);
        if (!$bouquet) {
            throw new Exception('Bouquet inconnu.');
        }

        $montantDu = $bouquet['prix'] * $nombrePeriodes;
        if (abs($montantRecu - $montantDu) > 0.01) {
            throw new Exception("Le paiement doit être intégral : $montantDu Ar.");
        }

        // Calcul de la date de fin : dateDebut + (30 * nombrePeriodes)
        $dateFinObj = new DateTime($dateDebut);
        $dateFinObj->modify('+' . ($nombrePeriodes * DUREE_PERIODE_JOURS) . ' days');
        $dateFin = $dateFinObj->format('Y-m-d');

        // On crée directement l'abonnement avec les dates fournies
        Abonnement::creer(
            $numclient,
            $codebq,
            $nombrePeriodes,
            $montantRecu,
            $dateDebut,
            $dateFin
        );
    }
}