<?php
/**
 * Modèle Don — BNGRC
 * Gestion des dons reçus (alimentent le stock)
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Don
{
    /**
     * Récupère tous les dons avec jointures (incluant ceux sans ville)
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                d.id_don,
                d.quantite_donnee,
                d.date_don,
                d.donateur,
                v.nom_ville,
                t.nom_type, t.unites,
                r.nom_ressource
            FROM don d
            LEFT JOIN ville v ON d.id_ville = v.id_ville
            JOIN type_ressources t ON d.id_type = t.id_type
            JOIN ressources r ON d.id_ressource = r.id_ressource
            ORDER BY d.date_don DESC
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère les dons groupés par ville (y compris ceux sans ville)
     */
    public static function getByVille(): array
    {
        $dons = self::getAll();
        $grouped = [];
        foreach ($dons as $d) {
            $ville = $d['nom_ville'] ?? 'Non spécifié';
            $grouped[$ville][] = $d;
        }
        return $grouped;
    }

    /**
     * Récupère les dons groupés par type
     */
    public static function getByType(): array
    {
        $dons = self::getAll();
        $grouped = [];
        foreach ($dons as $d) {
            $grouped[$d['nom_type']][] = $d;
        }
        return $grouped;
    }

    /**
     * Insère un nouveau don et met à jour le stock
     * Le don alimente le stock BNGRC
     */
    public static function create(?int $idVille, int $idType, int $idRessource, int $quantite, string $dateDon, string $donateur = ''): array
    {
        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            // 1. Insérer le don
            $stmt = $db->prepare('
                INSERT INTO don (id_ville, id_type, id_ressource, quantite_donnee, date_don, donateur)
                VALUES (:id_ville, :id_type, :id_ressource, :quantite, :date_don, :donateur)
            ');
            $stmt->execute([
                ':id_ville'     => $idVille ?: null,
                ':id_type'      => $idType,
                ':id_ressource' => $idRessource,
                ':quantite'     => $quantite,
                ':date_don'     => $dateDon,
                ':donateur'     => $donateur ?: null,
            ]);

            // 2. Mettre à jour le stock (ajouter la quantité)
            $stmt = $db->prepare('
                SELECT id_stock FROM stock WHERE id_ressource = :id_ressource
            ');
            $stmt->execute([':id_ressource' => $idRessource]);
            $stock = $stmt->fetch();

            if ($stock) {
                // Stock existant → incrémenter
                $stmt = $db->prepare('
                    UPDATE stock SET quantite_stock = quantite_stock + :quantite
                    WHERE id_ressource = :id_ressource
                ');
                $stmt->execute([
                    ':quantite'     => $quantite,
                    ':id_ressource' => $idRessource,
                ]);
            } else {
                // Pas de stock → créer
                $stmt = $db->prepare('
                    INSERT INTO stock (id_ressource, quantite_stock)
                    VALUES (:id_ressource, :quantite)
                ');
                $stmt->execute([
                    ':id_ressource' => $idRessource,
                    ':quantite'     => $quantite,
                ]);
            }

            $db->commit();
            return ['success' => true, 'message' => 'Don enregistré et stock mis à jour.'];

        } catch (\Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        }
    }
}
