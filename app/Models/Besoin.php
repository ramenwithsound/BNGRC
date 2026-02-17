<?php
/**
 * Modèle Besoin — BNGRC
 * Gestion des besoins (demandes) par ville et type de ressource
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Besoin
{
    /**
     * Récupère tous les besoins avec jointures complètes
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                b.id_besoin,
                v.id_ville, v.nom_ville,
                t.id_type, t.nom_type,
                r.id_ressource, r.nom_ressource, t.unites,
                q.demande,
                q.dons AS dons_cumules,
                (q.demande - q.dons) AS reste_a_satisfaire
            FROM besoins b
            JOIN ville v ON b.id_ville = v.id_ville
            JOIN type_ressources t ON b.id_type = t.id_type
            JOIN ressources r ON b.id_ressource = r.id_ressource
            JOIN quantite_dm q ON b.id_quantite_dm = q.id_quantite_dm
            ORDER BY v.nom_ville, t.nom_type, r.nom_ressource
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère les besoins groupés par ville
     */
    public static function getByVille(): array
    {
        $besoins = self::getAll();
        $grouped = [];
        foreach ($besoins as $b) {
            $grouped[$b['nom_ville']][] = $b;
        }
        return $grouped;
    }

    /**
     * Récupère les besoins groupés par type
     */
    public static function getByType(): array
    {
        $besoins = self::getAll();
        $grouped = [];
        foreach ($besoins as $b) {
            $grouped[$b['nom_type']][] = $b;
        }
        return $grouped;
    }

    /**
     * Total des demandes agrégé par catégorie (type de ressource)
     */
    public static function getDemandesByCategory(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                t.nom_type,
                t.unites,
                SUM(q.demande) AS total_demande
            FROM besoins b
            JOIN type_ressources t ON b.id_type = t.id_type
            JOIN quantite_dm q ON b.id_quantite_dm = q.id_quantite_dm
            GROUP BY t.id_type, t.nom_type, t.unites
            ORDER BY t.nom_type
        ');
        return $stmt->fetchAll();
    }

    /**
     * Insère un nouveau besoin
     */
    public static function create(int $idVille, int $idType, int $idRessource, int $quantite): bool
    {
        $db = Database::getInstance();

        // 1. Créer l'entrée quantite_dm
        $stmt = $db->prepare('INSERT INTO quantite_dm (demande, dons) VALUES (:demande, 0)');
        $stmt->execute([':demande' => $quantite]);
        $idQuantiteDm = (int) $db->lastInsertId();

        // 2. Créer le besoin
        $stmt = $db->prepare('
            INSERT INTO besoins (id_ville, id_type, id_ressource, id_quantite_dm)
            VALUES (:id_ville, :id_type, :id_ressource, :id_quantite_dm)
        ');
        return $stmt->execute([
            ':id_ville'       => $idVille,
            ':id_type'        => $idType,
            ':id_ressource'   => $idRessource,
            ':id_quantite_dm' => $idQuantiteDm,
        ]);
    }

    /**
     * Récupère un besoin par ID
     */
    public static function getById(int $id): array|false
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            SELECT 
                b.id_besoin,
                v.nom_ville,
                t.nom_type,
                r.id_ressource, r.nom_ressource, t.unites,
                q.id_quantite_dm, q.demande, q.dons AS dons_cumules,
                (q.demande - q.dons) AS reste_a_satisfaire
            FROM besoins b
            JOIN ville v ON b.id_ville = v.id_ville
            JOIN type_ressources t ON b.id_type = t.id_type
            JOIN ressources r ON b.id_ressource = r.id_ressource
            JOIN quantite_dm q ON b.id_quantite_dm = q.id_quantite_dm
            WHERE b.id_besoin = :id
        ');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Récupère les besoins par ville avec comparaison stock/dons
     * pour la page d'attribution
     */
    public static function getBesoinsVsDons(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                b.id_besoin,
                v.id_ville, v.nom_ville,
                t.nom_type, t.unites,
                r.id_ressource, r.nom_ressource,
                q.demande,
                q.dons AS total_dons,
                (q.demande - q.dons) AS reste,
                COALESCE(s.quantite_stock, 0) AS stock_disponible,
                CASE 
                    WHEN q.dons >= q.demande THEN \'satisfait\'
                    WHEN COALESCE(s.quantite_stock, 0) >= (q.demande - q.dons) THEN \'stock_suffisant\'
                    ELSE \'insuffisant\'
                END AS statut
            FROM besoins b
            JOIN ville v ON b.id_ville = v.id_ville
            JOIN type_ressources t ON b.id_type = t.id_type
            JOIN ressources r ON b.id_ressource = r.id_ressource
            JOIN quantite_dm q ON b.id_quantite_dm = q.id_quantite_dm
            LEFT JOIN stock s ON r.id_ressource = s.id_ressource
            ORDER BY v.nom_ville, t.nom_type
        ');
        $result = $stmt->fetchAll();

        // Grouper par ville
        $grouped = [];
        foreach ($result as $row) {
            $grouped[$row['nom_ville']][] = $row;
        }
        return $grouped;
    }

    /**
     * Récapitulatif en montant (Ar) : besoins totaux et besoins satisfaits
     */
    public static function getRecapMontants(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                COALESCE(SUM(q.demande * r.prix_unitaire), 0) AS besoins_total_ar,
                COALESCE(SUM(q.dons * r.prix_unitaire), 0) AS besoins_satisfaits_ar
            FROM besoins b
            JOIN ressources r ON b.id_ressource = r.id_ressource
            JOIN quantite_dm q ON b.id_quantite_dm = q.id_quantite_dm
        ');
        return $stmt->fetch();
    }
}
