<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Validator.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Equipement.php';
require_once __DIR__ . '/../models/Abonnement.php';
require_once __DIR__ . '/../models/Bouquet.php';
require_once __DIR__ . '/AbonnementService.php';

class TransfertService
{
    // Opération 5 : transfert d'équipement à une nouvelle personne
    public static function transferer(array $donnees): array
    {
        // Numéros des éléments cédés (sans doublons ni valeurs vides)
        $numeros = [];
        foreach ((array) ($donnees['numeros'] ?? []) as $saisi) {
            $numero = trim((string) $saisi);
            if ($numero !== '' && !in_array($numero, $numeros, true)) {
                $numeros[] = $numero;
            }
        }
        if (count($numeros) === 0) {
            throw new InvalidArgumentException("Saisissez au moins un numéro d'équipement.");
        }

        // Les éléments existent et ont le même propriétaire
        $ancienProprietaire = null;
        foreach ($numeros as $numero) {
            $equipement = Equipement::trouver($numero);
            if ($equipement === null) {
                throw new InvalidArgumentException("L'équipement $numero n'existe pas.");
            }
            if ($ancienProprietaire === null) {
                $ancienProprietaire = (int) $equipement['numclient'];
            } elseif ($ancienProprietaire !== (int) $equipement['numclient']) {
                throw new InvalidArgumentException('Les équipements doivent avoir le même propriétaire.');
            }
        }

        // Informations du nouveau client
        $client = $donnees['client'] ?? [];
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

        // Premier abonnement du nouveau client
        $periodes = $donnees['nombre_periodes'] ?? 0;
        if (!Validator::estEntierPositif($periodes)) {
            throw new InvalidArgumentException("Le nombre de périodes doit être un entier d'au moins 1.");
        }
        $periodes = (int) $periodes;

        $codebq = (string) ($donnees['codebq'] ?? '');
        $bouquet = Bouquet::trouver($codebq);
        if ($bouquet === null) {
            throw new InvalidArgumentException('Bouquet inconnu.');
        }

        $montantDu = round((float) $bouquet['prix'] * $periodes, 2);
        $montantRecu = (float) ($donnees['montant_recu'] ?? 0);
        if (abs($montantRecu - $montantDu) > 0.001) {
            throw new InvalidArgumentException("Le paiement doit être intégral : $montantDu.");
        }

           // Le nouveau client n'a pas d'abonnement précédent : l'abonnement commence aujourd'hui
            $debut = date('Y-m-d');
            $dateFin = new DateTime($debut);
            $dateFin->modify('+' . ($periodes * DUREE_PERIODE_JOURS) . ' days');
            $fin = $dateFin->format('Y-m-d');
        // Enregistrement, en une seule transaction
        $pdo = connecter();
        $pdo->beginTransaction();
        try {
            $numclient = Client::creer($infosClient);
            foreach ($numeros as $numero) {
                Equipement::changerProprietaire($numero, $numclient);
            }
            $numab = Abonnement::creer($numclient, $codebq, $periodes, $montantDu, $debut, $fin);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return [
            'numclient' => $numclient,
            'ancien_proprietaire' => $ancienProprietaire,
            'equipements' => $numeros,
            'numab' => $numab,
            'bouquet' => ['codebq' => $bouquet['codebq'], 'libelle' => $bouquet['libelle']],
            'nombre_periodes' => $periodes,
            'montant_paye' => $montantDu,
            'date_debut' => $debut,
            'date_fin' => $fin,
        ];
    }
}