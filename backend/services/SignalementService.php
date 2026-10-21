<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Abonnement.php';

class SignalementService
{
    // Opération 6 : établit les listes A (à prévenir) et B (à rappeler). Ne modifie rien.
    public static function listerSignalements(string $aujourdhui): array
    {
        $aujourdhui = new DateTimeImmutable($aujourdhui);
        $aPrevenir = [];
        $aRappeler = [];

        foreach (Abonnement::derniersAvecDates() as $ligne) {
            $fin = new DateTimeImmutable($ligne['date_fin']);
            // Positif si la fin est dans le futur, négatif si elle est passée
            $jours = (int) $aujourdhui->diff($fin)->format('%r%a');

            if (in_array($jours, JOURS_AVERTISSEMENT, true)) {
                $ligne['jours_restants'] = $jours;
                $aPrevenir[] = $ligne;
            } elseif ($jours === -JOURS_RAPPEL) {
                $aRappeler[] = $ligne;
            }
        }

        return ['a_prevenir' => $aPrevenir, 'a_rappeler' => $aRappeler];
    }
}