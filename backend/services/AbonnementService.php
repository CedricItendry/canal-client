<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Abonnement.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Bouquet.php';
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
        // Calcule les dates d'un nouvel abonnement selon le dernier abonnement du client
    public static function calculerDates(?array $dernier, int $nombrePeriodes, string $aujourdhui): array
    {
        // Dernier abonnement sans dates : l'installation n'est pas confirmée
        if ($dernier !== null && $dernier['date_fin'] === null) {
            return [null, null];
        }

        $jours = DUREE_PERIODE_JOURS * $nombrePeriodes;
        $base = new DateTimeImmutable($aujourdhui);

        // Dernier abonnement encore en cours : les jours restants s'additionnent
        if ($dernier !== null && $dernier['date_fin'] >= $aujourdhui) {
            $base = new DateTimeImmutable($dernier['date_fin']);
        }

        return [$aujourdhui, $base->modify("+$jours days")->format('Y-m-d')];
    }

    // Opération 4 : réabonnement d'un client existant
    public static function reabonner(int $numclient, string $codebq, $periodes, float $montantRecu): array
    {
        if (!Validator::estEntierPositif($periodes)) {
            throw new InvalidArgumentException("Le nombre de périodes doit être un entier d'au moins 1.");
        }
        $periodes = (int) $periodes;

        if (Client::trouver($numclient) === null) {
            throw new InvalidArgumentException('Client introuvable.');
        }

        $bouquet = Bouquet::trouver($codebq);
        if ($bouquet === null) {
            throw new InvalidArgumentException('Bouquet inconnu.');
        }

        $montantDu = round((float) $bouquet['prix'] * $periodes, 2);
        if (abs($montantRecu - $montantDu) > 0.001) {
            throw new InvalidArgumentException("Le paiement doit être intégral : $montantDu.");
        }

        $aujourdhui = date('Y-m-d');
        $dernier = Abonnement::dernierDuClient($numclient);
        [$debut, $fin] = self::calculerDates($dernier, $periodes, $aujourdhui);

        $numab = Abonnement::creer($numclient, $codebq, $periodes, $montantDu, $debut, $fin);

        return [
            'numab' => $numab,
            'numclient' => $numclient,
            'bouquet' => ['codebq' => $bouquet['codebq'], 'libelle' => $bouquet['libelle']],
            'nombre_periodes' => $periodes,
            'montant_paye' => $montantDu,
            'date_debut' => $debut,
            'date_fin' => $fin,
        ];
    }
}
