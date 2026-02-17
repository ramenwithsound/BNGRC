<?php
/**
 * Modèle Commission — BNGRC
 * Gestion du pourcentage de commission sur les ventes
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class Commission
{
    /**
     * Récupère la commission actuelle
     */
    public static function get(): array|false
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT id_commission, pourcentage, description, date_mise_a_jour
            FROM commission
            LIMIT 1
        ');
        return $stmt->fetch();
    }

    /**
     * Récupère le pourcentage de commission
     */
    public static function getPourcentage(): float
    {
        $commission = self::get();
        return $commission ? (float) $commission['pourcentage'] : 10.00;
    }

    /**
     * Met à jour la commission
     */
    public static function update(float $pourcentage, string $description = ''): array
    {
        $db = Database::getInstance();

        try {
            $stmt = $db->prepare('
                UPDATE commission
                SET pourcentage = :pourcentage, description = :description
                WHERE id_commission = 1
            ');
            $stmt->execute([
                ':pourcentage' => $pourcentage,
                ':description' => $description ?: null,
            ]);

            return ['success' => true, 'message' => 'Commission mise à jour : ' . $pourcentage . '%'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        }
    }

    /**
     * Calcule le montant après déduction de la commission
     */
    public static function calculerMontantNet(float $montantBrut): float
    {
        $pourcentage = self::getPourcentage();
        return $montantBrut - ($montantBrut * $pourcentage / 100);
    }

    /**
     * Calcule le montant de la commission
     */
    public static function calculerCommission(float $montantBrut): float
    {
        $pourcentage = self::getPourcentage();
        return $montantBrut * $pourcentage / 100;
    }
}
