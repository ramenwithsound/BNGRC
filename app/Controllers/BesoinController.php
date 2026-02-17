<?php
/**
 * Contrôleur Besoins — BNGRC
 */

namespace App\Controllers;

use App\Models\Besoin;
use App\Models\Ville;
use App\Models\TypeRessource;
use App\Models\Ressource;
use Flight;

class BesoinController
{
    /**
     * Affiche la page des besoins (liste + formulaire)
     */
    public static function index(): void
    {
        $besoins     = Besoin::getAll();
        $besoinsByVille = Besoin::getByVille();
        $besoinsByType  = Besoin::getByType();
        $villes      = Ville::getAll();
        $types       = TypeRessource::getAll();
        $ressources  = Ressource::getAll();

        Flight::render('besoins', [
            'besoins'        => $besoins,
            'besoinsByVille'  => $besoinsByVille,
            'besoinsByType'   => $besoinsByType,
            'villes'         => $villes,
            'types'          => $types,
            'ressources'     => $ressources,
            'pageTitle'      => 'Gestion des Besoins',
            'currentPage'    => 'besoins',
        ]);
    }

    /**
     * Traite l'insertion d'un nouveau besoin
     */
    public static function store(): void
    {
        $idVille     = (int) ($_POST['id_ville'] ?? 0);
        $idType      = (int) ($_POST['id_type'] ?? 0);
        $idRessource = (int) ($_POST['id_ressource'] ?? 0);
        $quantite    = (int) ($_POST['quantite'] ?? 0);

        // Validation
        if ($idVille <= 0 || $idType <= 0 || $idRessource <= 0 || $quantite <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Tous les champs sont obligatoires et la quantité doit être positive.'];
            Flight::redirect('/besoins');
            return;
        }

        $result = Besoin::create($idVille, $idType, $idRessource, $quantite);

        if ($result) {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Besoin enregistré avec succès.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur lors de l\'enregistrement du besoin.'];
        }

        Flight::redirect('/besoins');
    }
}
