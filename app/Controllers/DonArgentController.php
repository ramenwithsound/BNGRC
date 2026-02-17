<?php
/**
 * Contrôleur DonArgent — BNGRC
 * Gestion des dons en argent
 */

namespace App\Controllers;

use App\Models\DonArgent;
use App\Models\Ville;
use Flight;

class DonArgentController
{
    /**
     * Affiche la page des dons en argent
     */
    public static function index(): void
    {
        $dons = DonArgent::getAll();
        $donsByVille = DonArgent::getByVille();
        $villes = Ville::getAll();
        $totalRecu = DonArgent::getTotalRecu();
        $totalDispatche = DonArgent::getTotalDispatche();
        $solde = DonArgent::getSolde();

        Flight::render('dons_argent', [
            'dons'            => $dons,
            'donsByVille'     => $donsByVille,
            'villes'          => $villes,
            'totalRecu'       => $totalRecu,
            'totalDispatche'  => $totalDispatche,
            'solde'           => $solde,
            'pageTitle'       => 'Dons en Argent',
            'currentPage'     => 'dons-argent',
        ]);
    }

    /**
     * Enregistre un nouveau don en argent
     */
    public static function store(): void
    {
        $idVille  = !empty($_POST['id_ville']) ? (int) $_POST['id_ville'] : null;
        $montant  = (float) ($_POST['montant'] ?? 0);
        $dateDon  = $_POST['date_don'] ?? '';
        $donateur = trim($_POST['donateur'] ?? '');

        // Validation
        if ($montant <= 0 || empty($dateDon)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs obligatoires.'];
            Flight::redirect('/dons-argent');
            return;
        }

        // Validation format date
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDon)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Format de date invalide.'];
            Flight::redirect('/dons-argent');
            return;
        }

        $result = DonArgent::create($idVille, $montant, $dateDon, $donateur);
        $_SESSION['flash'] = ['type' => $result['success'] ? 'success' : 'error', 'message' => $result['message']];
        Flight::redirect('/dons-argent');
    }
}
