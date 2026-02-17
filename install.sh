#!/bin/bash

# ============================================================================
# Script d'installation automatisé BNGRC
# Plateforme: Linux/macOS
# Version: 1.0
# ============================================================================

set -e

echo "============================================================================"
echo "  BNGRC — Installation Automatisée"
echo "============================================================================"
echo ""

# Vérifier les prérequis
echo "📋 Vérification des prérequis..."
echo ""

# Vérifier PHP
if ! command -v php &> /dev/null; then
    echo "❌ PHP n'est pas installé. Veuillez installer PHP 8.0+"
    exit 1
fi
echo "✓ PHP trouvé: $(php --version | head -n1)"

# Vérifier MySQL
if ! command -v mysql &> /dev/null; then
    echo "❌ MySQL n'est pas installé. Veuillez installer MySQL 5.7+"
    exit 1
fi
echo "✓ MySQL trouvé: $(mysql --version)"

# Vérifier Composer
if ! command -v composer &> /dev/null; then
    echo "❌ Composer n'est pas installé."
    echo "   Installation: https://getcomposer.org/download/"
    exit 1
fi
echo "✓ Composer trouvé"

echo ""
echo "============================================================================"
echo "  ÉTAPE 1: Installation des dépendances PHP"
echo "============================================================================"
echo ""

# Obtenir le répertoire du projet
PROJECT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"

cd "$PROJECT_DIR"
composer install

echo ""
echo "✓ Dépendances installées avec succès"
echo ""

# Configuration des permissions
echo "============================================================================"
echo "  ÉTAPE 2: Configuration des permissions"
echo "============================================================================"
echo ""

chmod 755 public/
chmod 755 app/
chmod 644 app/**/*.php 2>/dev/null || true

echo "✓ Permissions configurées"
echo ""

# Configuration MySQL
echo "============================================================================"
echo "  ÉTAPE 3: Configuration de la base de données"
echo "============================================================================"
echo ""

read -p "Entrer le mot de passe root MySQL (laisser vide si pas de mot de passe): " MYSQL_ROOT_PASS

if [ -z "$MYSQL_ROOT_PASS" ]; then
    MYSQL_CMD="mysql -u root"
else
    MYSQL_CMD="mysql -u root -p$MYSQL_ROOT_PASS"
fi

# Vérifier la connexion MySQL
if ! $MYSQL_CMD -e "SELECT 1" > /dev/null 2>&1; then
    echo "❌ Impossible de se connecter à MySQL"
    echo "   Vérifiez que MySQL est lancé et le mot de passe est correct"
    exit 1
fi

echo "✓ Connexion à MySQL établie"
echo ""

# Créer la base de données et l'utilisateur
echo "Création de la base de données et de l'utilisateur..."

$MYSQL_CMD << EOF
CREATE DATABASE IF NOT EXISTS bngrc;
CREATE USER IF NOT EXISTS 'bngrc'@'localhost' IDENTIFIED BY 'bngrc123';
GRANT ALL PRIVILEGES ON bngrc.* TO 'bngrc'@'localhost';
FLUSH PRIVILEGES;
EOF

echo "✓ Base de données et utilisateur créés"
echo ""

# Importer les données
echo "Importation de la structure de la base de données..."

mysql -u bngrc -pbngrc123 bngrc < "$PROJECT_DIR/don.sql" 2>/dev/null || true
mysql -u bngrc -pbngrc123 bngrc < "$PROJECT_DIR/database/schema_achats.sql" 2>/dev/null || true
mysql -u bngrc -pbngrc123 bngrc < "$PROJECT_DIR/insert.sql" 2>/dev/null || true

echo "✓ Données importées avec succès"
echo ""

# Vérifier les tables
TABLE_COUNT=$(mysql -u bngrc -pbngrc123 bngrc -N -e "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'bngrc';" 2>/dev/null)

if [ "$TABLE_COUNT" -gt 0 ]; then
    echo "✓ Base de données validée ($TABLE_COUNT tables)"
else
    echo "⚠ Attention: Aucune table trouvée"
fi

echo ""
echo "============================================================================"
echo "  ✅ INSTALLATION COMPLÈTE"
echo "============================================================================"
echo ""
echo "Prochaines étapes:"
echo ""
echo "1. Lancer le serveur PHP:"
echo "   cd $PROJECT_DIR"
echo "   php -S localhost:8888 -t public/"
echo ""
echo "2. Ouvrir le navigateur:"
echo "   http://localhost:8888"
echo ""
echo "Configuration de la base de données:"
echo "  • Host: localhost"
echo "  • Base: bngrc"
echo "  • User: bngrc"
echo "  • Pass: bngrc123"
echo ""
echo "⚠ IMPORTANT: Changer les identifiants MySQL par défaut en production!"
echo ""
