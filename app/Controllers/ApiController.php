<?php
/**
 * Contrôleur API — BNGRC
 * Endpoints AJAX pour les formulaires dynamiques
 */

namespace App\Controllers;

use App\Models\Ressource;
use Flight;

class ApiController
{
    /**
     * Retourne les ressources d'un type donné (JSON)
     */
    public static function getRessourcesByType(): void
    {
        $idType = (int) ($_GET['id_type'] ?? 0);

        if ($idType <= 0) {
            Flight::json(['error' => 'Type invalide'], 400);
            return;
        }

        $ressources = Ressource::getByType($idType);
        Flight::json($ressources);
    }
}
