<?php
/**
 * Modèle Vente — BNGRC
 * Gestion des ventes de ressources non utilisées
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Vente
{
    /**
     * Ressources disponibles pour la vente (stock > 0 et pas de besoin)
     */
    public static function getRessourcesDisponibles(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                s.id_stock, s.quantite_stock,
                r.id_ressource, r.nom_ressource, r.prix_unitaire,
                t.nom_type, t.unites
            FROM stock s
            JOIN ressources r ON s.id_ressource = r.id_ressource
            JOIN type_ressources t ON r.id_type = t.id_type
            WHERE s.id_ressource NOT IN (
                SELECT DISTINCT id_ressource FROM besoins
            )
            AND s.quantite_stock > 0
            ORDER BY t.nom_type, r.nom_ressource
        ');
        return $stmt->fetchAll();
    }

    /**
     * Récupère toutes les ventes enregistrées
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                v.id_vente,
                v.quantite_vendue,
                v.prix_unitaire_vente,
                v.montant_total,
                v.date_vente,
                r.nom_ressource,
                t.nom_type, t.unites
            FROM vente v
            JOIN ressources r ON v.id_ressource = r.id_ressource
            JOIN type_ressources t ON r.id_type = t.id_type
            ORDER BY v.date_vente DESC
        ');
        return $stmt->fetchAll();
    }

    /**
     * Enregistrer une vente (avec application de la commission)
     * Ajoute automatiquement l'argent à la banque
     */
    public static function create(int $idRessource, int $quantite): array
    {
        $db = Database::getInstance();
        
        try {
            $db->beginTransaction();

            // 1. Récupérer le prix unitaire et vérifier le stock
            $stmt = $db->prepare('
                SELECT r.prix_unitaire, s.quantite_stock
                FROM ressources r
                LEFT JOIN stock s ON r.id_ressource = s.id_ressource
                WHERE r.id_ressource = :id_ressource
            ');
            $stmt->execute([':id_ressource' => $idRessource]);
            $ressource = $stmt->fetch();

            if (!$ressource) {
                return ['success' => false, 'message' => 'Ressource non trouvée.'];
            }

            if (!$ressource['quantite_stock'] || $ressource['quantite_stock'] < $quantite) {
                return ['success' => false, 'message' => 'Stock insuffisant pour cette vente.'];
            }

            // 2. Calcul du montant brut et application de la commission
            $prixUnitaire = (float) $ressource['prix_unitaire'];
            $montantBrut = $quantite * $prixUnitaire;
            
            // Charger la commission et calculer le montant net
            $commission = new Commission();
            $montantNet = $commission->calculerMontantNet($montantBrut);

            // 3. Insérer la vente
            $stmt = $db->prepare('
                INSERT INTO vente (id_ressource, quantite_vendue, prix_unitaire_vente, 
                                   montant_total, date_vente)
                VALUES (:id_ressource, :quantite, :prix, :montant, :date)
            ');
            $stmt->execute([
                ':id_ressource' => $idRessource,
                ':quantite'     => $quantite,
                ':prix'         => $prixUnitaire,
                ':montant'      => $montantNet,
                ':date'         => date('Y-m-d'),
            ]);

            // 4. Déduire du stock
            $stmt = $db->prepare('
                UPDATE stock SET quantite_stock = quantite_stock - :quantite
                WHERE id_ressource = :id_ressource
            ');
            $stmt->execute([
                ':quantite'     => $quantite,
                ':id_ressource' => $idRessource,
            ]);

            // 5. Ajouter l'argent à la banque
            $banque = new Banque();
            $banque->ajouter($montantNet);

            $db->commit();
            
            $commissionMontant = $montantBrut - $montantNet;
            $message = 'Vente effectuée ! ✓ ' . number_format($montantNet, 0, ',', ' ') . ' Ar reçu';
            
            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        }
    }

    /**
     * Total des revenus de ventes
     */
    public static function getTotalRevenu(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT COALESCE(SUM(montant_total), 0) AS total FROM vente');
        return (float) $stmt->fetch()['total'];
    }

    /**
     * Nombre total de ventes
     */
    public static function getNbVentes(): int
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT COUNT(*) as count FROM vente');
        return (int) $stmt->fetch()['count'];
    }

    /**
     * Revenus groupés par type de ressource
     */
    public static function getRevenusParType(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                t.nom_type,
                SUM(v.montant_total) AS revenu_total,
                COUNT(v.id_vente) AS nb_ventes,
                SUM(v.quantite_vendue) AS quantite_totale
            FROM vente v
            JOIN ressources r ON v.id_ressource = r.id_ressource
            JOIN type_ressources t ON r.id_type = t.id_type
            GROUP BY t.id_type, t.nom_type
            ORDER BY revenu_total DESC
        ');
        return $stmt->fetchAll();
    }
}
