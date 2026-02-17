<?php
/**
 * Modèle Achat — BNGRC
 * Gestion des achats de besoins via dons en argent
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Achat
{
    /**
     * Récupère tous les achats avec jointures complètes
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                a.id_achat,
                a.quantite,
                a.prix_unitaire,
                a.montant_total,
                a.date_achat,
                v.id_ville, v.nom_ville,
                r.nom_ressource,
                t.nom_type, t.unites,
                b.id_besoin
            FROM achat a
            JOIN ville v ON a.id_ville = v.id_ville
            JOIN ressources r ON a.id_ressource = r.id_ressource
            JOIN besoins b ON a.id_besoin = b.id_besoin
            JOIN type_ressources t ON r.id_type = t.id_type
            ORDER BY a.date_achat DESC
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère les achats filtrés par ville
     */
    public static function getByVille(?int $idVille = null): array
    {
        if ($idVille === null) {
            return self::getAll();
        }

        $db = Database::getInstance();
        $stmt = $db->prepare('
            SELECT 
                a.id_achat,
                a.quantite,
                a.prix_unitaire,
                a.montant_total,
                a.date_achat,
                v.id_ville, v.nom_ville,
                r.nom_ressource,
                t.nom_type, t.unites,
                b.id_besoin
            FROM achat a
            JOIN ville v ON a.id_ville = v.id_ville
            JOIN ressources r ON a.id_ressource = r.id_ressource
            JOIN besoins b ON a.id_besoin = b.id_besoin
            JOIN type_ressources t ON r.id_type = t.id_type
            WHERE a.id_ville = :id_ville
            ORDER BY a.date_achat DESC
        ');
        $stmt->execute([':id_ville' => $idVille]);
        return $stmt->fetchAll();
    }

    /**
     * Montants totaux d'achat groupés par ville
     */
    public static function getTotalByVille(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                v.id_ville,
                v.nom_ville,
                COALESCE(SUM(a.montant_total), 0) AS total_achats,
                COUNT(a.id_achat) AS nb_achats
            FROM ville v
            LEFT JOIN achat a ON v.id_ville = a.id_ville
            GROUP BY v.id_ville, v.nom_ville
            HAVING total_achats > 0
            ORDER BY total_achats DESC
        ');
        return $stmt->fetchAll();
    }

    /**
     * Créer un achat : déduire du solde dons argent et satisfaire un besoin
     */
    public static function create(int $idBesoin, int $quantite): array
    {
        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            // 1. Récupérer le besoin avec son prix unitaire
            $stmt = $db->prepare('
                SELECT 
                    b.id_besoin, b.id_ville, b.id_ressource,
                    r.prix_unitaire, r.nom_ressource,
                    q.id_quantite_dm, q.demande, q.dons AS dons_cumules,
                    (q.demande - q.dons) AS reste
                FROM besoins b
                JOIN ressources r ON b.id_ressource = r.id_ressource
                JOIN quantite_dm q ON b.id_quantite_dm = q.id_quantite_dm
                WHERE b.id_besoin = :id
            ');
            $stmt->execute([':id' => $idBesoin]);
            $besoin = $stmt->fetch();

            if (!$besoin) {
                throw new \Exception('Besoin introuvable.');
            }

            $reste = (int) $besoin['reste'];
            if ($reste <= 0) {
                throw new \Exception('Ce besoin est déjà satisfait.');
            }
            if ($quantite > $reste) {
                throw new \Exception("Quantité ($quantite) dépasse le reste à satisfaire ($reste).");
            }

            $prixUnitaire = (float) $besoin['prix_unitaire'];
            $montantTotal = $quantite * $prixUnitaire;

            // 2. Vérifier le solde de la banque
            $solde = Banque::getSolde();
            if ($montantTotal > $solde) {
                throw new \Exception(
                    "Solde insuffisant ! Solde Banque: " . number_format($solde, 0, ',', ' ') . 
                    " Ar — Montant requis: " . number_format($montantTotal, 0, ',', ' ') . " Ar."
                );
            }

            // 3. Insérer l'achat
            $stmt = $db->prepare('
                INSERT INTO achat (id_besoin, id_ville, id_ressource, quantite, prix_unitaire, montant_total, date_achat)
                VALUES (:id_besoin, :id_ville, :id_ressource, :quantite, :prix_unitaire, :montant_total, CURDATE())
            ');
            $stmt->execute([
                ':id_besoin'     => $idBesoin,
                ':id_ville'      => $besoin['id_ville'],
                ':id_ressource'  => $besoin['id_ressource'],
                ':quantite'      => $quantite,
                ':prix_unitaire' => $prixUnitaire,
                ':montant_total' => $montantTotal,
            ]);

            // 4. Déduire l'argent de la banque
            if (!Banque::retirer($montantTotal, "Achat pour: $besoin[nom_ressource]")) {
                throw new \Exception("Impossible de débiter la banque. Solde insuffisant.");
            }

            // 5. Mettre à jour quantite_dm.dons (cumuler les achats comme attributions)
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
            return [
                'success' => true,
                'message' => "Achat effectué : $quantite unités pour " . number_format($montantTotal, 0, ',', ' ') . " Ar."
            ];

        } catch (\Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        }
    }

    /**
     * Total des achats (montant)
     */
    public static function getTotal(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT COALESCE(SUM(montant_total), 0) AS total FROM achat');
        return (float) $stmt->fetch()['total'];
    }
}
