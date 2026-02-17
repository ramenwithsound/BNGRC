<?php
/**
 * Modèle TypeRessource — BNGRC
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class TypeRessource
{
    /**
     * Récupère tous les types de ressources
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT * FROM type_ressources ORDER BY nom_type');
        return $stmt->fetchAll();
    }
}
