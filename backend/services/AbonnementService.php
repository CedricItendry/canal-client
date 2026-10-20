<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Abonnement.php';

class AbonnementService
{
    // Opération 3 : démarre les abonnements en attente d'un client, dans l'ordre de création
    public static function demarrerAbonnements(int $numclient, string $dateReception): int
    {
        $enAttente = Abonnement::listerSansDates($numclient);
        $debut = new DateTimeImmutable($dateReception);
        $fin = null;

        foreach ($enAttente as $abonnement) {
            $jours = DUREE_PERIODE_JOURS * (int) $abonnement['nombre_periodes'];
            $fin = ($fin ?? $debut)->modify("+$jours days");
            Abonnement::fixerDates((int) $abonnement['numab'], $dateReception, $fin->format('Y-m-d'));
        }

        return count($enAttente);
    }
}
