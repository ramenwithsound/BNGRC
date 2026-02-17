<?php
/**
 * Modèle Stock — BNGRC
 * Gestion du stock de ressources
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Stock
{
    /**
     * Récupère tout le stock avec détails ressource
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                s.id_stock, s.quantite_stock,
                r.id_ressource, r.nom_ressource,
                t.nom_type, t.unites
            FROM stock s
            JOIN ressources r ON s.id_ressource = r.id_ressource
            JOIN type_ressources t ON r.id_type = t.id_type
            ORDER BY t.nom_type, r.nom_ressource
        ');
        return $stmt->fetchAll();
    }

    /**
     * Stock agrégé par catégorie (type de ressource)
     */
    public static function getByCategory(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                t.nom_type,
                t.unites,
                SUM(s.quantite_stock) AS total_stock
            FROM stock s
            JOIN ressources r ON s.id_ressource = r.id_ressource
            JOIN type_ressources t ON r.id_type = t.id_type
            GROUP BY t.id_type, t.nom_type, t.unites
            ORDER BY t.nom_type
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère le stock pour une ressource donnée
     */
    public static function getByRessource(int $idRessource): int
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            SELECT COALESCE(quantite_stock, 0) AS qte
            FROM stock WHERE id_ressource = :id
        ');
        $stmt->execute([':id' => $idRessource]);
        $row = $stmt->fetch();
        return $row ? (int) $row['qte'] : 0;
    }

    /**
     * Déduire du stock (lors d'une attribution)
     */
    public static function deduire(int $idRessource, int $quantite): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            UPDATE stock SET quantite_stock = quantite_stock - :quantite
            WHERE id_ressource = :id AND quantite_stock >= :quantite2
        ');
        $stmt->execute([
            ':quantite'  => $quantite,
            ':quantite2' => $quantite,
            ':id'        => $idRessource,
        ]);
        return $stmt->rowCount() > 0;
    }
}
