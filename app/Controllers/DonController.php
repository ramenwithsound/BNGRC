<?php
/**
 * Contrôleur Dons — BNGRC
 * Insertion de dons qui alimentent le stock
 */

namespace App\Controllers;

use App\Models\Don;
use App\Models\Ville;
use App\Models\TypeRessource;
use App\Models\Ressource;
use Flight;

class DonController
{
    /**
     * Affiche la page des dons (liste + formulaire)
     */
    public static function index(): void
    {
        $dons         = Don::getAll();
        $donsByVille  = Don::getByVille();
        $donsByType   = Don::getByType();
        $villes       = Ville::getAll();
        $types        = TypeRessource::getAll();
        $ressources   = Ressource::getAll();

        Flight::render('dons', [
            'dons'         => $dons,
            'donsByVille'  => $donsByVille,
            'donsByType'   => $donsByType,
            'villes'       => $villes,
            'types'        => $types,
            'ressources'   => $ressources,
            'pageTitle'    => 'Gestion des Dons',
            'currentPage'  => 'dons',
        ]);
    }

    /**
     * Traite l'insertion d'un nouveau don → alimente le stock
     */
    public static function store(): void
    {
        $idVille     = !empty($_POST['id_ville']) ? (int) $_POST['id_ville'] : null;
        $idType      = (int) ($_POST['id_type'] ?? 0);
        $idRessource = (int) ($_POST['id_ressource'] ?? 0);
        $quantite    = (int) ($_POST['quantite'] ?? 0);
        $dateDon     = trim($_POST['date_don'] ?? '');
        $donateur    = trim($_POST['donateur'] ?? '');

        // Validation
        if ($idType <= 0 || $idRessource <= 0 || $quantite <= 0 || empty($dateDon)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tous les champs obligatoires doivent être remplis.'];
            Flight::redirect('/dons');
            return;
        }

        // Validation date
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDon)) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Format de date invalide.'];
            Flight::redirect('/dons');
            return;
        }

        $result = Don::create($idVille, $idType, $idRessource, $quantite, $dateDon, $donateur);

        $_SESSION['flash'] = [
            'type'    => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
        ];

        Flight::redirect('/dons');
    }
}
