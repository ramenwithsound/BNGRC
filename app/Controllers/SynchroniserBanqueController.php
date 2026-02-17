<?php
/**
 * Synchroniser les données existantes avec la banque
 * Intègre les dons d'argent existants dans la banque
 */

namespace App\Controllers;

use App\Models\Banque;
use App\Models\DonArgent;
use App\Models\Don;
use App\Models\Achat;
use App\Models\Vente;
use App\Config\Database;

class SynchroniserBanqueController
{
    /**
     * Synchronise tous les dons d'argent existants vers la banque
     */
    public static function synchroniserDons()
    {
        try {
            $db = Database::getInstance();
            $db->beginTransaction();

            // 1. Récupérer le total des dons en argent existants
            $totalDonsArgent = DonArgent::getTotalRecu();

            // 2. Récupérer le total des achats existants
            $totalAchats = Achat::getTotal();

            // 3. Récupérer le total des ventes existantes
            $totalVentes = Vente::getTotalRevenu();

            // 4. Calculer le solde final = dons - achats + ventes
            $soldeFinal = $totalDonsArgent - $totalAchats + $totalVentes;

            // 5. Mettre à jour la banque au solde calculé
            $stmt = $db->prepare('UPDATE banque SET solde = :solde WHERE id_banque = 1');
            $stmt->execute([':solde' => max(0, $soldeFinal)]);

            $db->commit();

            return [
                'success' => true,
                'message' => "Synchronisation réussie!",
                'details' => [
                    'dons_argent_total' => number_format($totalDonsArgent, 0, ',', ' ') . ' Ar',
                    'achats_total' => number_format($totalAchats, 0, ',', ' ') . ' Ar',
                    'ventes_total' => number_format($totalVentes, 0, ',', ' ') . ' Ar',
                    'solde_banque' => number_format(max(0, $soldeFinal), 0, ',', ' ') . ' Ar'
                ]
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Page de synchronisation
     */
    public static function index()
    {
        $pageTitle = 'Synchronisation Banque';
        $currentPage = 'sync';

        $data = [
            'pageTitle' => $pageTitle,
            'currentPage' => $currentPage
        ];

        \Flight::render('sync_banque', $data);
    }

    /**
     * API endpoint pour synchroniser
     */
    public static function execute()
    {
        $result = self::synchroniserDons();
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
}
?>
