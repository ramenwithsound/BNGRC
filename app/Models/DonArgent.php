<?php
/**
 * Modèle DonArgent — BNGRC
 * Gestion des dons en argent (montants en Ar)
 */

namespace App\Models;

use App\Config\Database;
use PDO;

class DonArgent
{
    /**
     * Récupère tous les dons en argent (incluant ceux sans ville)
     */
    public static function getAll(): array
    {
        $db = Database::getInstance();
        $stmt = $db->query('
            SELECT 
                da.id_don_argent,
                da.montant,
                da.donateur,
                da.date_don,
                v.id_ville, v.nom_ville
            FROM don_argent da
            LEFT JOIN ville v ON da.id_ville = v.id_ville
            ORDER BY da.date_don DESC
        ');
        return $stmt->fetchAll();
    }

    /**
     * Dons en argent groupés par ville (y compris ceux sans ville)
     */
    public static function getByVille(): array
    {
        $dons = self::getAll();
        $grouped = [];
        foreach ($dons as $d) {
            $ville = $d['nom_ville'] ?? 'Non spécifié';
            $grouped[$ville][] = $d;
        }
        return $grouped;
    }

    /**
     * Insérer un don en argent et créditer la banque
     */
    public static function create(?int $idVille, float $montant, string $dateDon, string $donateur = ''): array
    {
        $db = Database::getInstance();

        try {
            $db->beginTransaction();

            // 1. Insérer le don en argent
            $stmt = $db->prepare('
                INSERT INTO don_argent (id_ville, montant, donateur, date_don)
                VALUES (:id_ville, :montant, :donateur, :date_don)
            ');
            $stmt->execute([
                ':id_ville' => $idVille ?: null,
                ':montant'  => $montant,
                ':donateur' => $donateur ?: null,
                ':date_don' => $dateDon,
            ]);

            // 2. Ajouter l'argent à la banque
            Banque::ajouter($montant, "Don en argent de " . ($donateur ?: "la ville"));

            $db->commit();
            return ['success' => true, 'message' => 'Don en argent enregistré : ' . number_format($montant, 0, ',', ' ') . ' Ar et crédité à la banque.'];
        } catch (\Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Erreur: ' . $e->getMessage()];
        }
    }

    /**
     * Somme totale des dons en argent reçus
     */
    public static function getTotalRecu(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT COALESCE(SUM(montant), 0) AS total FROM don_argent');
        return (float) $stmt->fetch()['total'];
    }

    /**
     * Somme totale des achats effectués (= dons dispatchés)
     */
    public static function getTotalDispatche(): float
    {
        $db = Database::getInstance();
        $stmt = $db->query('SELECT COALESCE(SUM(montant_total), 0) AS total FROM achat');
        return (float) $stmt->fetch()['total'];
    }

    /**
     * Solde disponible (dons reçus - achats effectués)
     */
    public static function getSolde(): float
    {
        return self::getTotalRecu() - self::getTotalDispatche();
    }
}
