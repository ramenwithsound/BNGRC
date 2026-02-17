<?php
/**
 * Contrôleur Achat — BNGRC
 * Acheter des besoins via les dons en argent
 */

namespace App\Controllers;

use App\Models\Achat;
use App\Models\Besoin;
use App\Models\Banque;
use App\Models\Ville;
use Flight;

class AchatController
{
    /**
     * Affiche la page achats (formulaire + liste filtrable par ville)
     */
    public static function index(): void
    {
        $idVille = isset($_GET['ville']) && $_GET['ville'] !== '' ? (int) $_GET['ville'] : null;

        $achats = Achat::getByVille($idVille);
        $villes = Ville::getAll();
        $solde  = Banque::getSolde();

        // Besoins non satisfaits (reste > 0)
        $tousBesoins = Besoin::getAll();
        $besoinsNonSatisfaits = array_filter($tousBesoins, fn($b) => $b['reste_a_satisfaire'] > 0);

        Flight::render('achats', [
            'achats'               => $achats,
            'villes'               => $villes,
            'solde'                => $solde,
            'besoinsNonSatisfaits' => $besoinsNonSatisfaits,
            'villeFiltre'          => $idVille,
            'pageTitle'            => 'Achats',
            'currentPage'          => 'achats',
        ]);
    }

    /**
     * Effectue un achat depuis les dons en argent
     */
    public static function store(): void
    {
        $idBesoin = (int) ($_POST['id_besoin'] ?? 0);
        $quantite = (int) ($_POST['quantite'] ?? 0);

        if ($idBesoin <= 0 || $quantite <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Données invalides.'];
            Flight::redirect('/achats');
            return;
        }

        $result = Achat::create($idBesoin, $quantite);
        $_SESSION['flash'] = ['type' => $result['success'] ? 'success' : 'error', 'message' => $result['message']];
        Flight::redirect('/achats');
    }
}
