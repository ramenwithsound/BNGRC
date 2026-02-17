<?php
/**
 * Contrôleur Commission — BNGRC
 * Gestion du pourcentage de commission
 */

namespace App\Controllers;

use App\Models\Commission;

class CommissionController
{
    /**
     * Affiche la page de gestion de la commission
     */
    public static function index()
    {
        $data = [
            'currentPage' => 'commission',
            'pageTitle' => 'Gestion de la Commission',
            'commission' => Commission::get(),
        ];

        \Flight::render('commission', $data);
    }

    /**
     * Met à jour la commission
     */
    public static function update()
    {
        $pourcentage = \Flight::request()->data->pourcentage ?? null;
        $description = \Flight::request()->data->description ?? '';

        if ($pourcentage === null || $pourcentage < 0 || $pourcentage > 100) {
            $result = ['success' => false, 'message' => 'Le pourcentage doit être entre 0 et 100.'];
        } else {
            $result = Commission::update((float)$pourcentage, $description);
        }

        Header('Content-Type: application/json');
        echo json_encode($result);
    }
}
