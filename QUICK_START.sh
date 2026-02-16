#!/bin/bash

# Script de démarrage rapide pour Rifliving
# Usage: ./QUICK_START.sh

echo "🚀 Démarrage du projet Rifliving..."
echo ""

# Couleurs
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Fonction pour vérifier les prérequis
check_requirements() {
    echo "📋 Vérification des prérequis..."
    
    # Vérifier PHP
    if ! command -v php &> /dev/null; then
        echo -e "${RED}❌ PHP n'est pas installé${NC}"
        exit 1
    fi
    echo -e "${GREEN}✅ PHP installé: $(php -v | head -n 1)${NC}"
    
    # Vérifier Composer
    if ! command -v composer &> /dev/null; then
        echo -e "${RED}❌ Composer n'est pas installé${NC}"
        exit 1
    fi
    echo -e "${GREEN}✅ Composer installé${NC}"
    
    # Vérifier Node.js
    if ! command -v node &> /dev/null; then
        echo -e "${YELLOW}⚠️  Node.js n'est pas installé (optionnel pour le frontend)${NC}"
    else
        echo -e "${GREEN}✅ Node.js installé: $(node -v)${NC}"
    fi
    
    # Vérifier MySQL
    if ! command -v mysql &> /dev/null; then
        echo -e "${YELLOW}⚠️  MySQL n'est pas installé ou pas dans le PATH${NC}"
    else
        echo -e "${GREEN}✅ MySQL installé${NC}"
    fi
    
    echo ""
}

# Installation Backend
setup_backend() {
    echo "🔧 Configuration du Backend Laravel..."
    cd backend || exit 1
    
    # Installer les dépendances
    if [ ! -d "vendor" ]; then
        echo "Installation des dépendances Composer..."
        composer install
    fi
    
    # Créer .env si nécessaire
    if [ ! -f ".env" ]; then
        echo "Création du fichier .env..."
        if [ -f ".env.example" ]; then
            cp .env.example .env
        else
            echo "APP_NAME=Rifliving
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rifliving
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync" > .env
        fi
        echo -e "${YELLOW}⚠️  Veuillez configurer le fichier .env avec vos paramètres de base de données${NC}"
    fi
    
    # Générer la clé
    if ! grep -q "APP_KEY=base64:" .env 2>/dev/null; then
        echo "Génération de la clé d'application..."
        php artisan key:generate
    fi
    
    echo -e "${GREEN}✅ Backend configuré${NC}"
    echo ""
    cd ..
}

# Installation Frontend
setup_frontend() {
    if [ -d "frontend" ]; then
        echo "🌐 Configuration du Frontend Next.js..."
        cd frontend || exit 1
        
        if [ ! -d "node_modules" ]; then
            echo "Installation des dépendances npm..."
            npm install
        fi
        
        # Créer .env.local si nécessaire
        if [ ! -f ".env.local" ]; then
            echo "NEXT_PUBLIC_API_URL=http://localhost:8000/api" > .env.local
            echo "NEXT_PUBLIC_APP_URL=http://localhost:3000" >> .env.local
        fi
        
        echo -e "${GREEN}✅ Frontend configuré${NC}"
        echo ""
        cd ..
    else
        echo -e "${YELLOW}⚠️  Dossier frontend non trouvé (optionnel)${NC}"
    fi
}

# Installation Mobile
setup_mobile() {
    if [ -d "mobile" ]; then
        echo "📱 Configuration de l'application Mobile Flutter..."
        cd mobile || exit 1
        
        if [ ! -d ".dart_tool" ]; then
            echo "Installation des dépendances Flutter..."
            flutter pub get
        fi
        
        echo -e "${GREEN}✅ Mobile configuré${NC}"
        echo ""
        cd ..
    else
        echo -e "${YELLOW}⚠️  Dossier mobile non trouvé${NC}"
    fi
}

# Menu principal
show_menu() {
    echo "=========================================="
    echo "  RIFLIVING - Menu de Démarrage"
    echo "=========================================="
    echo ""
    echo "1. Démarrer le Backend (Laravel)"
    echo "2. Démarrer le Frontend (Next.js)"
    echo "3. Démarrer le Mobile (Flutter)"
    echo "4. Démarrer tout (Backend + Frontend)"
    echo "5. Installer/Mettre à jour les dépendances"
    echo "6. Exécuter les migrations"
    echo "7. Quitter"
    echo ""
    read -p "Choisissez une option (1-7): " choice
    
    case $choice in
        1)
            echo "🚀 Démarrage du Backend..."
            cd backend && php artisan serve
            ;;
        2)
            if [ -d "frontend" ]; then
                echo "🚀 Démarrage du Frontend..."
                cd frontend && npm run dev
            else
                echo -e "${RED}❌ Dossier frontend non trouvé${NC}"
            fi
            ;;
        3)
            if [ -d "mobile" ]; then
                echo "🚀 Démarrage de l'application Mobile..."
                cd mobile && flutter run
            else
                echo -e "${RED}❌ Dossier mobile non trouvé${NC}"
            fi
            ;;
        4)
            echo "🚀 Démarrage de tout..."
            echo "Backend: http://localhost:8000"
            echo "Frontend: http://localhost:3000"
            echo ""
            echo "Ouvrez deux terminaux séparés pour Backend et Frontend"
            ;;
        5)
            setup_backend
            setup_frontend
            setup_mobile
            echo -e "${GREEN}✅ Toutes les dépendances sont à jour${NC}"
            ;;
        6)
            echo "🔄 Exécution des migrations..."
            cd backend && php artisan migrate
            cd ..
            ;;
        7)
            echo "Au revoir !"
            exit 0
            ;;
        *)
            echo -e "${RED}❌ Option invalide${NC}"
            ;;
    esac
}

# Main
main() {
    check_requirements
    
    # Vérifier si c'est la première installation
    if [ ! -f "backend/.env" ]; then
        echo "📦 Première installation détectée..."
        setup_backend
        setup_frontend
        setup_mobile
        echo ""
        echo -e "${GREEN}✅ Installation terminée !${NC}"
        echo ""
        echo -e "${YELLOW}⚠️  IMPORTANT:${NC}"
        echo "1. Configurez le fichier backend/.env avec vos paramètres de base de données"
        echo "2. Créez la base de données MySQL: CREATE DATABASE rifliving;"
        echo "3. Exécutez les migrations: cd backend && php artisan migrate"
        echo ""
    fi
    
    show_menu
}

# Exécuter
main
