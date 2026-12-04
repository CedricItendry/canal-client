<?php
require_once __DIR__ . '/../models/Abonnement.php';
require_once __DIR__ . '/../models/Bouquet.php';
require_once __DIR__ . '/../config/config.php';

class AbonnementService
{
    // --- MISE A JOUR POUR L'INSTALLATION ---
    public static function demarrerAbonnements(int $numclient, string $dateDebut, ?string $dateFin = null): void
    {
        $abonnementsEnAttente = Abonnement::listerSansDates($numclient);
        
        if (empty($abonnementsEnAttente)) {
            return; 
        }

        $dateCouranteDebut = new DateTime($dateDebut);

        foreach ($abonnementsEnAttente as $index => $abonnement) {
            // Si l'agent a modifié la date de fin du premier abonnement, on l'utilise
            if ($index === 0 && $dateFin) {
                $fin = new DateTime($dateFin);
            } else {
                // Sinon, on calcule avec 29 jours (DUREE_PERIODE_JOURS)
                $fin = clone $dateCouranteDebut;
                $fin->modify('+' . ($abonnement['nombre_periodes'] * DUREE_PERIODE_JOURS) . ' days');
            }

            Abonnement::fixerDates(
                $abonnement['numab'],
                $dateCouranteDebut->format('Y-m-d'),
                $fin->format('Y-m-d')
            );

            // S'il y a plusieurs abonnements en attente, le suivant commence à la fin du précédent
            $dateCouranteDebut = clone $fin;
        }
    }

    // --- MISE A JOUR POUR LE REABONNEMENT ---
    public static function reabonner(
        int $numclient, 
        string $codebq, 
        int $nombrePeriodes, 
        float $montantRecu, 
        string $dateDebut,
        ?string $dateFin = null // <-- Nouveau paramètre
    ): void {
        $bouquet = Bouquet::trouver($codebq);
        if (!$bouquet) {
            throw new Exception('Bouquet inconnu.');
        }

        $montantDu = $bouquet['prix'] * $nombrePeriodes;
        if (abs($montantRecu - $montantDu) > 0.01) {
            throw new Exception("Le paiement doit être intégral : $montantDu Ar.");
        }

        // Si l'agent a modifié la date de fin manuellement, on l'utilise
        if ($dateFin) {
            $fin = $dateFin;
        } else {
            // Sinon, on calcule avec 29 jours
            $dateFinObj = new DateTime($dateDebut);
            $dateFinObj->modify('+' . ($nombrePeriodes * DUREE_PERIODE_JOURS) . ' days');
            $fin = $dateFinObj->format('Y-m-d');
        }

        Abonnement::creer(
            $numclient,
            $codebq,
            $nombrePeriodes,
            $montantRecu,
            $dateDebut,
            $fin
        );
    }
}