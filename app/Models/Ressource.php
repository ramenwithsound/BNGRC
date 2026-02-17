<?php
/**
 * Modèle Ressource — BNGRC
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Ressource
{
    /**
     * Récupère toutes les ressources avec leur type
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT r.id_ressource, r.nom_ressource, r.prix_unitaire, t.id_type, t.nom_type, t.unites
            FROM ressources r
            JOIN type_ressources t ON r.id_type = t.id_type
            ORDER BY t.nom_type, r.nom_ressource
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère les ressources par type
     */
    public static function getByType(int $idType): array
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            SELECT r.id_ressource, r.nom_ressource, r.prix_unitaire, t.unites
            FROM ressources r
            JOIN type_ressources t ON r.id_type = t.id_type
            WHERE r.id_type = :id_type
            ORDER BY r.nom_ressource
        ');
        $stmt->execute([':id_type' => $idType]);
        return $stmt->fetchAll();
    }

    /**
     * Mise à jour du prix d'une ressource
     */
    public static function updatePrix(int $idRessource, float $prix): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            UPDATE ressources
            SET prix_unitaire = :prix
            WHERE id_ressource = :id
        ');
        return $stmt->execute([
            ':prix' => $prix,
            ':id'   => $idRessource,
        ]);
    }

    /**
     * Création d'une nouvelle ressource
     */
    public static function create(string $nomRessource, int $idType, float $prix): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            INSERT INTO ressources (nom_ressource, id_type, prix_unitaire)
            VALUES (:nom, :id_type, :prix)
        ');
        return $stmt->execute([
            ':nom'     => $nomRessource,
            ':id_type' => $idType,
            ':prix'    => $prix,
        ]);
    }

    /**
     * Vérifier si une ressource peut être supprimée (pas utilisée)
     */
    public static function canDelete(int $idRessource): bool
    {
        $db = Database::getInstance();
        
        // Vérifier dans besoins
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM besoins WHERE id_ressource = :id');
        $stmt->execute([':id' => $idRessource]);
        $besoins = $stmt->fetch()['count'];

        // Vérifier dans dons
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM don WHERE id_ressource = :id');
        $stmt->execute([':id' => $idRessource]);
        $dons = $stmt->fetch()['count'];

        // Vérifier dans achats
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM achat WHERE id_ressource = :id');
        $stmt->execute([':id' => $idRessource]);
        $achats = $stmt->fetch()['count'];

        // Vérifier dans stock
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM stock WHERE id_ressource = :id');
        $stmt->execute([':id' => $idRessource]);
        $stock = $stmt->fetch()['count'];

        return $besoins == 0 && $dons == 0 && $achats == 0 && $stock == 0;
    }

    /**
     * Suppression d'une ressource
     */
    public static function deleteRessource(int $idRessource): bool
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('DELETE FROM ressources WHERE id_ressource = :id');
        return $stmt->execute([':id' => $idRessource]);
    }

    /**
     * Récupère une ressource par ID
     */
    public static function getById(int $idRessource): array|false
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('
            SELECT r.id_ressource, r.nom_ressource, r.prix_unitaire, r.id_type, t.nom_type, t.unites
            FROM ressources r
            JOIN type_ressources t ON r.id_type = t.id_type
            WHERE r.id_ressource = :id
        ');
        $stmt->execute([':id' => $idRessource]);
        return $stmt->fetch();
    }
}
