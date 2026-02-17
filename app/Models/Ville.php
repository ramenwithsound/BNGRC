<?php
/**
 * Modèle Ville — BNGRC
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Ville
{
    /**
     * Récupère toutes les villes avec leur région
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT v.id_ville, v.nom_ville, r.nom_region
            FROM ville v
            JOIN region r ON v.id_region = r.id_region
            ORDER BY v.nom_ville
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère une ville par ID
     */
    public static function getById(int $id): array|false
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('SELECT * FROM ville WHERE id_ville = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}
