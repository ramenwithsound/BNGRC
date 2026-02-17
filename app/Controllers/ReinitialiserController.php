<?php

namespace App\Controllers;

use App\Config\Database;

class ReinitialiserController {
    public static function reinitialiser() {
        // Réinitialiser les données de la base de données
        $db = Database::getInstance();
        $db->query("DROP DATABASE bngrc");

        // Lire le contenu du fichier SQL
        $sqlFile = __DIR__ . '/../../database/bngrc_complete.sql';
        $sqlContent = file_get_contents($sqlFile);
        
        if ($sqlContent === false) {
            die('Erreur : Impossible de lire le fichier SQL');
        }
        
        // Exécuter les requêtes SQL
        $queries = explode(';', $sqlContent);
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                $db->query($query);
            }
        }
        
        // Rediriger vers la page d'accueil après réinitialisation
        header('Location: /');
        exit();
    }
}
