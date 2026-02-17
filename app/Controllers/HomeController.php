<?php
/**
 * Contrôleur Home — BNGRC
 * Page d'accueil avec carousel d'images
 */

namespace App\Controllers;

use Flight;

class HomeController
{
    /**
     * Affiche la page d'accueil avec carousel
     */
    public static function index(): void
    {
        // Récupérer les images du dossier assets/images
        $imagesDir = __DIR__ . '/../../public/assets/images';
        $images = [];
        
        if (is_dir($imagesDir)) {
            $files = scandir($imagesDir);
            foreach ($files as $file) {
                if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file)) {
                    $images[] = '/assets/images/' . $file;
                }
            }
        }

        Flight::render('home', [
            'images'      => $images,
            'hideLayout'  => true,  // Ne pas afficher la sidebar
            'pageTitle'   => 'Accueil',
        ]);
    }
}
