<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Inscription.php';
require_once __DIR__ . '/../models/Equipement.php';
require_once __DIR__ . '/../models/Abonnement.php';
require_once __DIR__ . '/../models/Bouquet.php';
require_once __DIR__ . '/AbonnementService.php';
require_once __DIR__ . '/../models/Parametre.php';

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

            // Si c'est la parabole et qu'elle est vide, on l'ignore et on passe à la suite
            if ($type === 'parabole' && $numero === '') {
                continue; 
            }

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
        // --- C'EST ICI QUE LA MAGIE OPÈRE POUR LES PROMOS ---
        // On récupère le prix de l'équipement depuis la table 'parametre' (valeur dynamique)
        // S'il n'y a pas de valeur, on met 41000 par défaut.
        $montantEquipement = (float) Parametre::get('prix_equipement', 41000); 
        
        // On calcule le prix du bouquet (qui vient aussi de la base de données)
        $montantAbonnement = round((float) $bouquet['prix'] * $periodes, 2);
        
        // Le total dû
        $total = $montantEquipement + $montantAbonnement;
        
        // On vérifie que l'agent a saisi exactement ce total
        if (abs($montantRecu - $total) > 0.001) {
            throw new InvalidArgumentException("Le montant reçu doit être exactement égal à : $total Ar.");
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
    public static function confirmerInstallation(int $numclient, string $dateDebut, ?string $dateFin = null): void
    {
        $inscription = Inscription::trouver($numclient);
        
        if (!$inscription) {
            throw new Exception('Inscription introuvable.');
        }
        if ((int)$inscription['installe'] === 1) {
            throw new Exception('Installation déjà confirmée.');
        }

        // 1. On marque l'installation comme faite (aujourd'hui)
        Inscription::confirmer($numclient, date('Y-m-d'));

        // 2. On démarre les abonnements avec la date choisie (et la date de fin si modifiée)
        AbonnementService::demarrerAbonnements($numclient, $dateDebut, $dateFin);
    }
}