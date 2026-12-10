<?php
require_once __DIR__ . '/../config/database.php';

class Client
{
        public static function compter(): int
    {
        return (int) connecter()->query('SELECT COUNT(*) FROM client')->fetchColumn();
    }
       public static function creer(array $donnees): int
    {
        // Si l'adresse n'est pas fournie, on met "Non renseignée"
        $adresse = $donnees['adresse'] ?? 'Non renseignée';

        $stmt = connecter()->prepare(
            'INSERT INTO client (nom, prenom, adresse, telephone, numero_abonne) 
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $donnees['nom'], 
            $donnees['prenom'], 
            $adresse, 
            $donnees['telephone'], 
            $donnees['numero_abonne'] ?? null
        ]);
        return (int) connecter()->lastInsertId();
    }

    public static function rechercher(string $texte): array
    {
        $texte = '%' . $texte . '%';
        $stmt = connecter()->prepare(
            'SELECT numclient, nom, prenom, telephone, adresse, numero_abonne 
             FROM client 
             WHERE CAST(numclient AS CHAR) LIKE ? 
                OR nom LIKE ? 
                OR prenom LIKE ? 
                OR numero_abonne LIKE ?
                OR telephone LIKE ?
                OR EXISTS (
                    SELECT 1 FROM equipement e 
                    WHERE e.numclient = client.numclient 
                    AND e.type_equipement = "carte" 
                    AND e.numero LIKE ?
                )
             ORDER BY nom ASC, prenom ASC LIMIT 50'
        );
        $stmt->execute([$texte, $texte, $texte, $texte, $texte, $texte]);
        return $stmt->fetchAll();
    }

    public static function modifier(int $numclient, array $d): void
    {
        $stmt = connecter()->prepare(
            'UPDATE client SET nom = ?, prenom = ?, adresse = ?, telephone = ?, numero_abonne = ? WHERE numclient = ?'
        );
        $stmt->execute([
            $d['nom'], $d['prenom'], $d['adresse'], $d['telephone'], $d['numero_abonne'] ?? null, $numclient
        ]);
    }
        public static function trouver(int $numclient): ?array
    {
        $stmt = connecter()->prepare(
            'SELECT numclient, nom, prenom, adresse, telephone FROM client WHERE numclient = ?'
        );
        $stmt->execute([$numclient]);

        return $stmt->fetch() ?: null;
    }

}