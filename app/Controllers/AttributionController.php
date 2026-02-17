<?php
/**
 * Contrôleur Attribution — BNGRC
 * Affichage des besoins par ville + satisfaction depuis le stock
 */

namespace App\Controllers;

use App\Models\Besoin;
use App\Models\Stock;
use App\Models\Achat;
use App\Config\Database;
use Flight;

class AttributionController
{
    /**
     * Affiche la page d'attribution : besoins par ville vs stock
     */
    public static function index(): void
    {
        $besoinsVsDons = Besoin::getBesoinsVsDons();

        // Calcul des statistiques globales
        $totalDemande = 0;
        $totalDons    = 0;
        $totalReste   = 0;

        foreach ($besoinsVsDons as $ville => $besoins) {
            foreach ($besoins as $b) {
                $totalDemande += $b['demande'];
                $totalDons    += $b['total_dons'];
                $totalReste   += max(0, $b['reste']);
            }
        }

        // Stock par catégorie et demandes par catégorie
        $stockByCategory    = Stock::getByCategory();
        $demandesByCategory = Besoin::getDemandesByCategory();
        $achatsByVille      = Achat::getTotalByVille();

        Flight::render('attribution', [
            'besoinsVsDons'      => $besoinsVsDons,
            'totalDemande'       => $totalDemande,
            'totalDons'          => $totalDons,
            'totalReste'         => $totalReste,
            'stockByCategory'    => $stockByCategory,
            'demandesByCategory' => $demandesByCategory,
            'achatsByVille'      => $achatsByVille,
            'pageTitle'          => 'Attribution Dons → Besoins',
            'currentPage'        => 'attribution',
        ]);
    }

    /**
     * Attribuer du stock à un besoin
     */
    public static function attribuer(): void
    {
        $idBesoin = (int) ($_POST['id_besoin'] ?? 0);
        $quantite = (int) ($_POST['quantite'] ?? 0);

        if ($idBesoin <= 0 || $quantite <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Données invalides.'];
            Flight::redirect('/attribution');
            return;
        }

        // Récupérer le besoin
        $besoin = Besoin::getById($idBesoin);
        if (!$besoin) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Besoin introuvable.'];
            Flight::redirect('/attribution');
            return;
        }

        $reste = (int) $besoin['reste_a_satisfaire'];
        if ($reste <= 0) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Ce besoin est déjà satisfait.'];
            Flight::redirect('/attribution');
            return;
        }

        if ($quantite > $reste) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => "Quantité demandée ($quantite) dépasse le reste à satisfaire ($reste)."];
            Flight::redirect('/attribution');
            return;
        }

        // Vérifier le stock disponible
        $stockDispo = Stock::getByRessource((int) $besoin['id_ressource']);
        if ($quantite > $stockDispo) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => "Stock insuffisant ! Disponible: $stockDispo, Demandé: $quantite."];
            Flight::redirect('/attribution');
            return;
        }

        $db = Database::getInstance();
        try {
            $db->beginTransaction();

            // 1. Déduire du stock
            $ok = Stock::deduire((int) $besoin['id_ressource'], $quantite);
            if (!$ok) {
                throw new \Exception('Erreur lors de la déduction du stock.');
            }

            // 2. Mettre à jour quantite_dm.dons (cumuler les dons attribués)
            $stmt = $db->prepare('
                UPDATE quantite_dm 
                SET dons = dons + :quantite 
                WHERE id_quantite_dm = :id_qdm
            ');
            $stmt->execute([
                ':quantite' => $quantite,
                ':id_qdm'   => $besoin['id_quantite_dm'],
            ]);

            $db->commit();
            $_SESSION['flash'] = ['type' => 'success', 'message' => "Attribution réussie : $quantite unités attribuées à {$besoin['nom_ville']} ({$besoin['nom_ressource']})."];

        } catch (\Exception $e) {
            $db->rollBack();
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Erreur: ' . $e->getMessage()];
        }

        Flight::redirect('/attribution');
    }
}
