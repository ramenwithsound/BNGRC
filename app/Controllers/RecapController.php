<?php
/**
 * Contrôleur Recap — BNGRC
 * Page de récapitulation avec actualisation Ajax
 */

namespace App\Controllers;

use App\Models\Besoin;
use App\Models\DonArgent;
use App\Models\Achat;
use Flight;

class RecapController
{
    /**
     * Affiche la page de récapitulation
     */
    public static function index(): void
    {
        $recap   = Besoin::getRecapMontants();
        $totalRecu      = DonArgent::getTotalRecu();
        $totalDispatche = DonArgent::getTotalDispatche();
        $achatsByVille  = Achat::getTotalByVille();

        Flight::render('recap', [
            'besoinsTotalAr'      => $recap['besoins_total_ar'],
            'besoinsSatisfaitsAr' => $recap['besoins_satisfaits_ar'],
            'donsRecusAr'         => $totalRecu,
            'donsDispatchesAr'    => $totalDispatche,
            'achatsByVille'       => $achatsByVille,
            'pageTitle'           => 'Récapitulation',
            'currentPage'         => 'recap',
        ]);
    }

    /**
     * Endpoint API JSON pour actualisation Ajax
     * GET /api/recap
     */
    public static function apiData(): void
    {
        $recap   = Besoin::getRecapMontants();
        $totalRecu      = DonArgent::getTotalRecu();
        $totalDispatche = DonArgent::getTotalDispatche();
        $achatsByVille  = Achat::getTotalByVille();

        header('Content-Type: application/json');
        echo json_encode([
            'besoins_total_ar'      => (float) $recap['besoins_total_ar'],
            'besoins_satisfaits_ar' => (float) $recap['besoins_satisfaits_ar'],
            'dons_recus_ar'         => $totalRecu,
            'dons_dispatches_ar'    => $totalDispatche,
            'achats_par_ville'      => $achatsByVille,
        ]);
    }
}
