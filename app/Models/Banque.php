<?php
/**
 * Modèle Banque — BNGRC
 * Gestion du solde total de l'entreprise
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Banque
{
    /**
     * Récupère le solde actuel de la banque
     */
    public static function getSolde(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT solde FROM banque LIMIT 1');
        $row = $stmt->fetch();
        return $row ? (float) $row['solde'] : 0;
    }

    /**
     * Ajoute de l'argent à la banque (ventes, dons)
     */
    public static function ajouter(float $montant, string $description = ''): bool
    {
        if ($montant <= 0) return false;
        
        $db = Database::getInstance();
        $stmt = $db->prepare('
            UPDATE banque SET solde = solde + :montant WHERE id_banque = 1
        ');
        return $stmt->execute([':montant' => $montant]);
    }

    /**
     * Retire de l'argent de la banque (achats)
     */
    public static function retirer(float $montant, string $description = ''): bool
    {
        if ($montant <= 0) return false;
        
        $db = Database::getInstance();
        
        // Vérifier qu'il y a assez d'argent
        $soldeActuel = self::getSolde();
        if ($soldeActuel < $montant) {
            return false;
        }
        
        $stmt = $db->prepare('
            UPDATE banque SET solde = solde - :montant WHERE id_banque = 1
        ');
        return $stmt->execute([':montant' => $montant]);
    }

    /**
     * Récupère l'historique des transactions (facultatif)
     */
    public static function getHistorique(): array
    {
        $db = Database::getInstance();
        
        // Ventes
        $ventes = $db->query('
            SELECT 
                \'Vente\' as type,
                montant_total as montant,
                date_vente as date,
                nom_ressource as description
            FROM vente v
            JOIN ressources r ON v.id_ressource = r.id_ressource
            ORDER BY date_vente DESC
        ')->fetchAll();
        
        // Dons en argent
        $dons = $db->query('
            SELECT 
                \'Don\' as type,
                montant,
                date_don as date,
                CONCAT(donateur, \' - \', (SELECT nom_ville FROM ville WHERE id_ville = don_argent.id_ville)) as description
            FROM don_argent
            ORDER BY date_don DESC
        ')->fetchAll();
        
        // Achats
        $achats = $db->query('
            SELECT 
                \'Achat\' as type,
                -montant_total as montant,
                date_achat as date,
                nom_ressource as description
            FROM achat a
            JOIN ressources r ON a.id_ressource = r.id_ressource
            ORDER BY date_achat DESC
        ')->fetchAll();
        
        $transactions = array_merge($ventes, $dons, $achats);
        usort($transactions, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        return $transactions;
    }
}
