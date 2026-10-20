<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../models/Equipement.php';
require_once __DIR__ . '/../models/Abonnement.php';
require_once __DIR__ . '/../models/Bouquet.php';
require_once __DIR__ . '/AbonnementService.php';

class InscriptionService
{
    private const TYPES_EQUIPEMENT = ['carte', 'decodeur', 'kit', 'parabole'];

    public static function enregistrerInscription(array $donnees): array
    {
        $client = $donnees['client'] ?? [];
        $codebq = (string) ($donnees['codebq'] ?? '');
        $periodes = $donnees['nombre_periodes'] ?? 0;
        $equipements = $donnees['equipements'] ?? [];
        $montantRecu = (float) ($donnees['montant_recu'] ?? 0);

        // Contrôles de la saisie (actions 1 à 4 de l'opération 1)
        $infosClient = [];
        foreach (['nom', 'prenom', 'adresse', 'telephone'] as $champ) {
            $valeur = trim((string) ($client[$champ] ?? ''));
            if (!Validator::champObligatoire($valeur)) {
                throw new InvalidArgumentException("Le champ « $champ » est obligatoire.");
            }
            $infosClient[$champ] = $valeur;
        }
        if (!Validator::estTelephone($infosClient['telephone'])) {
            throw new InvalidArgumentException('Le numéro de téléphone est invalide.');
        }

        if (!Validator::estEntierPositif($periodes)) {
            throw new InvalidArgumentException("Le nombre de périodes doit être un entier d'au moins 1.");
        }
        $periodes = (int) $periodes;

        $bouquet = Bouquet::trouver($codebq);
        if ($bouquet === null) {
            throw new InvalidArgumentException('Bouquet inconnu.');
        }

        $numeros = [];
        foreach (self::TYPES_EQUIPEMENT as $type) {
            $numero = trim((string) ($equipements[$type] ?? ''));
            if ($numero === '') {
                throw new InvalidArgumentException("Le numéro du $type est obligatoire.");
            }
            if ($type === 'carte' && !Validator::estNumeroCarte($numero)) {
                throw new InvalidArgumentException(
                    'Le numéro de carte doit comporter ' . LONGUEUR_NUMERO_CARTE . ' chiffres.'
                );
            }
            if (in_array($numero, $numeros, true)) {
                throw new InvalidArgumentException("Les numéros d'équipement doivent être différents.");
            }
            if (Equipement::existe($numero)) {
                throw new InvalidArgumentException("Le numéro $numero existe déjà.");
            }
            $numeros[$type] = $numero;
        }

        $montantEquipement = PRIX_EQUIPEMENT_COMPLET;
        $montantAbonnement = round((float) $bouquet['prix'] * $periodes, 2);
        $total = $montantEquipement + $montantAbonnement;

        if (abs($montantRecu - $total) > 0.001) {
            throw new InvalidArgumentException("Le montant reçu doit être égal au montant dû : $total.");
        }

        // Enregistrement (actions 5 à 8), en une seule transaction
        $pdo = connecter();
        $pdo->beginTransaction();
        try {
            $numclient = Client::creer($infosClient);
            $dateInscription = date('Y-m-d');
            Inscription::creer($numclient, $dateInscription, $montantEquipement);
            foreach ($numeros as $type => $numero) {
                Equipement::creer($numero, $type, $numclient);
            }
            $numab = Abonnement::creer($numclient, $codebq, $periodes, $montantAbonnement);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        // Données du reçu (action 9)
        return [
            'numclient' => $numclient,
            'numab' => $numab,
            'client' => $infosClient,
            'date_inscription' => $dateInscription,
            'equipements' => $numeros,
            'bouquet' => ['codebq' => $bouquet['codebq'], 'libelle' => $bouquet['libelle']],
            'nombre_periodes' => $periodes,
            'montant_equipement' => $montantEquipement,
            'montant_abonnement' => $montantAbonnement,
            'total' => $total,
        ];
    }
        public static function confirmerInstallation(int $numclient): array
    {
        $inscription = Inscription::trouver($numclient);
        if ($inscription === null) {
            throw new InvalidArgumentException('Inscription introuvable.');
        }
        if ((int) $inscription['installe'] === 1) {
            throw new InvalidArgumentException('Installation déjà confirmée.');
        }

        $dateReception = date('Y-m-d');

        $pdo = connecter();
        $pdo->beginTransaction();
        try {
            Inscription::confirmer($numclient, $dateReception);
            $nombre = AbonnementService::demarrerAbonnements($numclient, $dateReception);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return [
            'numclient' => $numclient,
            'date_reception' => $dateReception,
            'abonnements_demarres' => $nombre,
        ];
    }
}