================================================================================
  BNGRC — Système de Gestion des Crises et Dons
  Madagascar Bureau National de Gestion des Risques et Catastrophes
================================================================================

## 📋 TABLE DES MATIÈRES
1. Configuration requise
2. Installation étape par étape
3. Configuration de la base de données
4. Lancement du serveur
5. Accès à l'application
6. Dépannage
7. Structure du projet

================================================================================
## 1️⃣  CONFIGURATION REQUISE
================================================================================

SYSTÈME D'EXPLOITATION:
- Linux (Ubuntu 20.04+, Debian 11+) OU
- Windows 10/11 avec WSL2 OU
- macOS 10.15+

LOGICIELS OBLIGATOIRES:
- PHP 8.0 ou supérieur
- MySQL 5.7 ou supérieur (OU MariaDB 10.3+)
- Composer (gestionnaire de dépendances PHP)
- Git (optionnel, pour cloner le projet)

NAVIGATEUR WEB:
- Firefox, Chrome, Safari, Edge (versions récentes)

ESPACE DISQUE:
- Minimum 500 MB pour le projet + dépendances

================================================================================
## 2️⃣  INSTALLATION ÉTAPE PAR ÉTAPE
================================================================================

### ÉTAPE 1: Vérifier PHP et MySQL

  Linux/macOS:
    php --version
    mysql --version

  Windows (Command Prompt en tant qu'admin):
    php -v
    mysql -v

  ✓ PHP doit être en version 8.0 ou supérieure
  ✓ MySQL doit être en version 5.7 ou supérieure

### ÉTAPE 2: Installer les dépendances PHP avec Composer

  1. Naviguer dans le répertoire du projet:
     cd chemin/vers/BNGRC

  2. Installer les dépendances:
     composer install

     Cela créera automatiquement:
     - Dossier /vendor avec Flight et autoloader
     - Fichier composer.lock (ne pas modifier)

### ÉTAPE 3: Configurer les permissions (Linux/macOS uniquement)

  chmod 755 public/
  chmod 755 app/
  chmod 644 app/**/*.php

================================================================================
## 3️⃣  CONFIGURATION DE LA BASE DE DONNÉES
================================================================================

### ÉTAPE 1: Démarrer MySQL

  Linux:
    sudo systemctl start mysql
    ou
    sudo /etc/init.d/mysql start

  Windows:
    Utiliser MySQL Command Line Client
    ou
    Open a new command prompt and type: mysql -u root -p

  macOS:
    mysql.server start
    ou
    brew services start mysql

### ÉTAPE 2: Créer la base de données et l'utilisateur

  1. Se connecter à MySQL:
     mysql -u root -p
     (entrer le mot de passe root si défini)

  2. Exécuter les commandes SQL:
     
     CREATE DATABASE bngrc;
     CREATE USER 'bngrc'@'localhost' IDENTIFIED BY 'bngrc123';
     GRANT ALL PRIVILEGES ON bngrc.* TO 'bngrc'@'localhost';
     FLUSH PRIVILEGES;
     EXIT;

### ÉTAPE 3: Importer la structure de la base de données

  Dans le répertoire du projet, importer les fichiers SQL:

    mysql -u bngrc -pbngrc123 bngrc < don.sql
    mysql -u bngrc -pbngrc123 bngrc < database/schema_achats.sql
    mysql -u bngrc -pbngrc123 bngrc < insert.sql

  Commandes optionnelles pour mettre à jour les prix:
    mysql -u bngrc -pbngrc123 bngrc < database/alter.sql

  ✓ Vérifier que l'import s'est bien déroulé:
    mysql -u bngrc -pbngrc123 bngrc -e "SHOW TABLES;"

    Résultat attendu (10 tables):
    - achat
    - besoins
    - don
    - don_argent
    - quantite_dm
    - region
    - ressources
    - stock
    - type_ressources
    - ville

================================================================================
## 4️⃣  LANCEMENT DU SERVEUR
================================================================================

### Option A: Serveur PHP Intégré (Développement)

  1. Naviguer dans le répertoire du projet:
     cd chemin/vers/BNGRC

  2. Lancer le serveur sur le port 8888:
     php -S localhost:8888 -t public/

  3. Le serveur affichera:
     [jour date heure] PHP 8.x.x Development Server started at http://localhost:8888

  ✓ Le serveur reste actif tant que le terminal est ouvert
  ✓ Appuyer sur Ctrl+C pour arrêter le serveur

### Option B: Apache (Production)

  1. Copier le projet dans le DocumentRoot:
     sudo cp -r BNGRC /var/www/html/bngrc

  2. Configurer les permissions:
     sudo chown -R www-data:www-data /var/www/html/bngrc
     sudo chmod -R 755 /var/www/html/bngrc

  3. Créer un Virtual Host dans Apache:
     sudo nano /etc/apache2/sites-available/bngrc.conf

     Contenu:
     <VirtualHost *:80>
         ServerName bngrc.local
         DocumentRoot /var/www/html/bngrc/public
         <Directory /var/www/html/bngrc/public>
             AllowOverride All
             Require all granted
         </Directory>
     </VirtualHost>

  4. Activer le site:
     sudo a2ensite bngrc.conf
     sudo a2enmod rewrite
     sudo systemctl restart apache2

  5. Ajouter au fichier /etc/hosts:
     127.0.0.1 bngrc.local

  6. Accéder via: http://bngrc.local

### Option C: Nginx (Production alternative)

  Contacter l'administrateur système pour la configuration Nginx.

================================================================================
## 5️⃣  ACCÈS À L'APPLICATION
================================================================================

Une fois le serveur lancé:

  1. Ouvrir un navigateur web

  2. Accéder à l'URL:
     http://localhost:8888

  3. Vous serez redirigé vers:
     http://localhost:8888/attribution

  4. L'application est maintenant accessible !

PAGES DISPONIBLES:
  - http://localhost:8888/attribution      (Besoins vs Dons - Page d'accueil)
  - http://localhost:8888/besoins          (Gestion des besoins)
  - http://localhost:8888/dons             (Gestion des dons en nature)
  - http://localhost:8888/dons-argent      (Gestion des dons en argent)
  - http://localhost:8888/achats           (Gestion des achats)
  - http://localhost:8888/prix-ressource   (Gestion des prix)
  - http://localhost:8888/recap            (Récapitulation)

================================================================================
## 6️⃣  DÉPANNAGE
================================================================================

### ERREUR: "Connection refused" - MySQL

  Problème: MySQL n'est pas lancé

  Solution:
    Linux:
      sudo systemctl start mysql
    macOS:
      mysql.server start
    Windows:
      Vérifier le service MySQL dans Services.msc

### ERREUR: "Class not found" - Flight

  Problème: Composer n'a pas installé les dépendances

  Solution:
    cd chemin/vers/BNGRC
    composer install

### ERREUR: "Access denied for user 'bngrc'"

  Problème: Les identifiants MySQL ne correspondent pas

  Vérifier:
    1. Username: bngrc
    2. Password: bngrc123
    3. Host: localhost (127.0.0.1)
    4. Database: bngrc

  Modifier si nécessaire dans: app/Config/Database.php

### ERREUR: "Port 8888 already in use"

  Solution: Utiliser un autre port
    php -S localhost:8889 -t public/

### ERREUR: "No such file or directory" - php

  Problème: PHP n'est pas dans le PATH

  Solution:
    1. Vérifier l'installation de PHP: php --version
    2. Si non trouvé, ajouter PHP au PATH
    3. Ou utiliser le chemin complet: /usr/bin/php -S localhost:8888 -t public/

### ERREUR: "Permission denied"

  Problem: Permissions insuffisantes

  Solution (Linux/macOS):
    chmod 755 -R public/
    chmod 644 -R app/

================================================================================
## 7️⃣  STRUCTURE DU PROJET
================================================================================

BNGRC/
├── public/                          # Racine web (point d'entrée)
│   ├── index.php                   # Routeur principal (Flight)
│   ├── css/
│   │   └── style.css              # Feuille de styles
│   └── js/
│       └── app.js                 # Logique JavaScript client
│
├── app/                            # Code applicatif (PSR-4: App\)
│   ├── Config/
│   │   └── Database.php           # Connexion MySQL (singleton PDO)
│   ├── Controllers/               # Contrôleurs MVC
│   │   ├── AttributionController.php
│   │   ├── BesoinController.php
│   │   ├── DonController.php
│   │   ├── DonArgentController.php
│   │   ├── AchatController.php
│   │   ├── RecapController.php
│   │   ├── PrixRessourceController.php
│   │   └── ApiController.php
│   ├── Models/                    # Modèles de données
│   │   ├── Besoin.php
│   │   ├── Don.php
│   │   ├── DonArgent.php
│   │   ├── Achat.php
│   │   ├── Stock.php
│   │   ├── Ressource.php
│   │   ├── TypeRessource.php
│   │   └── Ville.php
│   └── views/                     # Vues (templates PHP)
│       ├── layout.php             # Mise en page principale
│       ├── attribution.php
│       ├── besoins.php
│       ├── dons.php
│       ├── dons_argent.php
│       ├── achats.php
│       ├── prix_ressource.php
│       └── recap.php
│
├── database/                       # Fichiers de schéma
│   ├── schema_achats.sql
│   └── alter.sql
│
├── vendor/                         # Dépendances (géré par Composer)
│   ├── autoload.php
│   ├── composer/
│   └── mikecao/flight/
│
├── composer.json                   # Configuration Composer
├── composer.lock                   # Verrouillage des versions
├── don.sql                         # Script d'initialisation BD
├── insert.sql                      # Données initiales
├── To do.txt                       # Liste des tâches
└── README.txt                      # Ce fichier

================================================================================
## 📚 CONFIGURATION IMPORTANTE
================================================================================

### Base de données (app/Config/Database.php)

  Si vous devez modifier les identifiants MySQL:

    private const DB_HOST = '127.0.0.1';      // Serveur MySQL
    private const DB_NAME = 'bngrc';          // Nom de la BD
    private const DB_USER = 'bngrc';          // Utilisateur MySQL
    private const DB_PASS = 'bngrc123';       // Mot de passe

### Sessions PHP

  L'application utilise les sessions PHP natives.
  Les variables de session sont stockées temporairement pendant les opérations.

### Sécurité en production

  1. Changer les identifiants MySQL par défaut
  2. Ajouter une validation CSRF sur les formulaires
  3. Activer HTTPS (SSL/TLS)
  4. Mettre en place des sauvegardes régulières

================================================================================
## 🔄 FLUX DE TRAVAIL RECOMMANDÉ
================================================================================

1. INSTALLATION (15 minutes):
   ✓ Installer PHP et MySQL
   ✓ Cloner/copier le projet
   ✓ Lancer: composer install

2. CONFIGURATION BD (10 minutes):
   ✓ Créer la BD et l'utilisateur
   ✓ Importer les fichiers SQL

3. LANCEMENT (1 minute):
   ✓ Démarrer le serveur PHP
   ✓ Ouvrir http://localhost:8888

4. TEST (5 minutes):
   ✓ Vérifier l'accès à toutes les pages
   ✓ Tester un formulaire (création de besoin)
   ✓ Vérifier les récapitulatifs

================================================================================
## 📞 SUPPORT & CONTACT
================================================================================

Pour tout problème ou question:

  1. Vérifier le dépannage (Section 6)
  2. Consulter les logs PHP/MySQL
  3. Vérifier la syntaxe avec: php -l app/Models/Modele.php
  4. Valider la BD avec: mysql -u bngrc -pbngrc123 bngrc -e "SHOW TABLES;"

================================================================================
## 📝 NOTES IMPORTANTES
================================================================================

✓ Le projet utilise PHP Flight (micro-framework léger)
✓ Les données sont stockées en temps réel dans MySQL
✓ Les prix des ressources doivent être mis à jour manuellement
✓ Les sauvegardes de BD recommandées quotidiennement
✓ Le serveur PHP intégré ne convient qu'au développement
✓ Pour la production, utiliser Apache ou Nginx

================================================================================
## 📅 VERSION & HISTORIQUE
================================================================================

VERSION: 1.0
DATE: 17 février 2026
AUTEURS: Dahmyan, Bryan, Yohan

FONCTIONNALITÉS IMPLÉMENTÉES:
✓ Gestion des besoins
✓ Gestion des dons en nature
✓ Gestion des dons en argent
✓ Gestion des achats
✓ Système d'attribution
✓ Récapitulatif financier
✓ Gestion des prix des ressources
✓ API AJAX pour chargement dynamique

================================================================================
FIN DU DOCUMENT
================================================================================
