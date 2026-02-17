<?php
/**
 * BNGRC — Point d'entrée principal
 * PHP Flight Router avec MVC
 */

// Autoloader Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Session
session_start();

// Imports
use App\Controllers\HomeController;
use App\Controllers\BesoinController;
use App\Controllers\DonController;
use App\Controllers\AttributionController;
use App\Controllers\ApiController;
use App\Controllers\DonArgentController;
use App\Controllers\AchatController;
use App\Controllers\RecapController;
use App\Controllers\PrixRessourceController;
use App\Controllers\VenteController;
use App\Controllers\CommissionController;
use App\Controllers\ReinitialiserController;
use App\Controllers\SynchroniserBanqueController;

// ==============================
// Configuration Flight : Vues
// ==============================
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// ==============================
// Méthode de rendu avec layout
// ==============================
Flight::map('render', function(string $view, array $data = []) {
    // Extraire les données dans le scope
    extract($data);

    // Capturer le contenu de la vue
    ob_start();
    include Flight::get('flight.views.path') . '/' . $view . '.php';
    $content = ob_get_clean();

    // Injecter dans le layout
    include Flight::get('flight.views.path') . '/layout.php';
});

// ==============================
// Routes
// ==============================

// Page d'accueil avec carousel
Flight::route('GET /', function() { HomeController::index(); });

// Besoins vs Dons (ancienne page d'accueil)
Flight::route('GET /attribution', function() { AttributionController::index(); });

// Besoins
Flight::route('GET /besoins', function() { BesoinController::index(); });
Flight::route('POST /besoins/store', function() { BesoinController::store(); });
Flight::route('POST /besoins/store', function() { BesoinController::store(); });

// Dons (en nature)
Flight::route('GET /dons', function() { DonController::index(); });
Flight::route('POST /dons/store', function() { DonController::store(); });

// Dons en argent
Flight::route('GET /dons-argent', function() { DonArgentController::index(); });
Flight::route('POST /dons-argent/store', function() { DonArgentController::store(); });

// Achats (acheter des besoins via dons argent)
Flight::route('GET /achats', function() { AchatController::index(); });
Flight::route('POST /achats/store', function() { AchatController::store(); });

// Ventes (vendre des ressources non utilisées)
Flight::route('GET /ventes', function() { VenteController::index(); });
Flight::route('POST /ventes/store', function() { VenteController::store(); });

// Attribution (besoins vs dons par ville)
Flight::route('GET /attribution', function() { AttributionController::index(); });
Flight::route('POST /attribution/attribuer', function() { AttributionController::attribuer(); });

// Récapitulation
Flight::route('GET /recap', function() { RecapController::index(); });

// Gestion des Prix des Ressources
Flight::route('GET /prix-ressource', function() { PrixRessourceController::index(); });
Flight::route('POST /prix-ressource/store', function() { PrixRessourceController::store(); });
Flight::route('POST /prix-ressource/update/@id', function($id) { PrixRessourceController::update((int)$id); });
Flight::route('POST /prix-ressource/delete/@id', function($id) { PrixRessourceController::delete((int)$id); });

//reinitialiser les donnees
Flight::route('/reinitialiser', function() { ReinitialiserController::reinitialiser(); });

// Commission
Flight::route('GET /commission', function() { CommissionController::index(); });
Flight::route('POST /commission/update', function() { CommissionController::update(); });

// Synchronisation Banque (intégrer dons existants)
Flight::route('GET /sync_banque', function() { SynchroniserBanqueController::index(); });
Flight::route('POST /sync_banque/execute', function() { SynchroniserBanqueController::execute(); });

// API (AJAX)
Flight::route('GET /api/ressources', function() { ApiController::getRessourcesByType(); });
Flight::route('GET /api/recap', function() { RecapController::apiData(); });

// ==============================
// Lancement
// ==============================
Flight::start();
