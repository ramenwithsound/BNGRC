<?php
/**
 * Contrôleur Vente — BNGRC
 * Gestion des ventes de ressources
 */

namespace App\Controllers;

use App\Models\Vente;
use App\Models\Commission;
use App\Models\Banque;

class VenteController
{
    /**
     * Page des ventes
     */
    public static function index()
    {
        $data = [
            'currentPage' => 'ventes',
            'pageTitle' => 'Ventes de Ressources',
            'ressourcesDisponibles' => Vente::getRessourcesDisponibles(),
            'ventesEnregistrees' => Vente::getAll(),
            'totalRevenu' => Vente::getTotalRevenu(),
            'nbVentes' => Vente::getNbVentes(),
            'revenusParType' => Vente::getRevenusParType(),
            'commission' => Commission::get(),
            'soldebanque' => Banque::getSolde(),
        ];

        \Flight::render('ventes', $data);
    }

    /**
     * Effectuer une vente directement
     */
    public static function store()
    {
        $idRessource = \Flight::request()->data->id_ressource ?? null;
        $quantite = \Flight::request()->data->quantite ?? null;

        if (!$idRessource || !$quantite) {
            $result = ['success' => false, 'message' => 'Données manquantes.'];
        } else {
            $result = Vente::create((int)$idRessource, (int)$quantite);
        }

        Header('Content-Type: application/json');
        echo json_encode($result);
    }
}
