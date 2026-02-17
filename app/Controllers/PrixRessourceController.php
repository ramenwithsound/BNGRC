<?php
/**
 * Contrôleur Prix Ressource — BNGRC
 * Gestion des prix unitaires des ressources (CRUD)
 */

namespace App\Controllers;

use App\Models\Ressource;
use App\Models\TypeRessource;
use Flight;

class PrixRessourceController
{
    /**
     * Affiche la page de gestion des prix des ressources
     */
    public static function index(): void
    {
        $ressources = Ressource::getAll();
        $types = TypeRessource::getAll();

        Flight::render('prix_ressource', [
            'ressources'  => $ressources,
            'types'       => $types,
            'pageTitle'   => 'Gestion des Prix',
            'currentPage' => 'prix_ressource',
        ]);
    }

    /**
     * Mise à jour du prix d'une ressource
     * POST /prix-ressource/update/:id
     */
    public static function update(int $id): void
    {
        $prix = Flight::request()->data->prix ?? null;

        if (!$prix || !is_numeric($prix) || $prix < 0) {
            $_SESSION['error'] = 'Prix invalide';
            Flight::redirect('/prix-ressource');
            return;
        }

        if (Ressource::updatePrix($id, (float)$prix)) {
            $_SESSION['success'] = 'Prix mis à jour avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la mise à jour du prix';
        }

        Flight::redirect('/prix-ressource');
    }

    /**
     * Création d'une nouvelle ressource
     * POST /prix-ressource/store
     */
    public static function store(): void
    {
        $nomRessource = Flight::request()->data->nom_ressource ?? null;
        $idType = Flight::request()->data->id_type ?? null;
        $prix = Flight::request()->data->prix ?? null;

        // Validation
        if (!$nomRessource || !$idType || !$prix) {
            $_SESSION['error'] = 'Tous les champs sont obligatoires';
            Flight::redirect('/prix-ressource');
            return;
        }

        if (!is_numeric($prix) || $prix < 0) {
            $_SESSION['error'] = 'Prix invalide';
            Flight::redirect('/prix-ressource');
            return;
        }

        if (Ressource::create($nomRessource, (int)$idType, (float)$prix)) {
            $_SESSION['success'] = 'Ressource créée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la création de la ressource';
        }

        Flight::redirect('/prix-ressource');
    }

    /**
     * Suppression d'une ressource
     * POST /prix-ressource/delete/:id
     */
    public static function delete(int $id): void
    {
        // Vérifier que la ressource ne soit pas utilisée dans les besoins ou dons
        if (!Ressource::canDelete($id)) {
            $_SESSION['error'] = 'Impossible de supprimer cette ressource : elle est utilisée dans des besoins ou dons';
            Flight::redirect('/prix-ressource');
            return;
        }

        if (Ressource::deleteRessource($id)) {
            $_SESSION['success'] = 'Ressource supprimée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression de la ressource';
        }

        Flight::redirect('/prix-ressource');
    }
}
