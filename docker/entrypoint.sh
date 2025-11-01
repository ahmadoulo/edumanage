#!/bin/bash

# Script d'initialisation Laravel pour Docker
set -e

echo "🚀 Démarrage de l'application Laravel..."

# Attendre que MySQL soit prêt
echo "⏳ Attente de MySQL..."
while ! php artisan db:show 2>/dev/null; do
    echo "   MySQL n'est pas encore prêt, nouvelle tentative dans 2 secondes..."
    sleep 2
done
echo "✅ MySQL est prêt!"

# Générer la clé d'application si elle n'existe pas
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=" ]; then
    echo "🔑 Génération de la clé d'application..."
    php artisan key:generate --force
fi

# Créer le lien symbolique pour le storage
if [ ! -L /var/www/html/public/storage ]; then
    echo "🔗 Création du lien symbolique storage..."
    php artisan storage:link
fi

# Exécuter les migrations (uniquement si la table migrations n'existe pas)
if ! php artisan migrate:status 2>/dev/null | grep -q "Migration name"; then
    echo "📦 Exécution des migrations et seeders..."
    php artisan migrate --seed --force
else
    echo "ℹ️  Les migrations existent déjà, passage..."
fi

# Construire les assets frontend si le manifest n'existe pas
if [ ! -f /var/www/html/public/build/manifest.json ]; then
    echo "🎨 Installation des dépendances Node.js..."
    npm install --silent
    
    echo "🏗️  Construction des assets frontend..."
    npm run build
else
    echo "ℹ️  Les assets frontend existent déjà, passage..."
fi

# Nettoyer les caches
echo "🧹 Nettoyage des caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimiser pour la production si APP_ENV=production
if [ "$APP_ENV" = "production" ]; then
    echo "⚡ Optimisation pour la production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "✨ Application Laravel prête!"
echo "🌐 Accès: http://localhost:8000"
echo "👤 Email: saas@admin.com | Mot de passe: password123"
echo ""

# Démarrer PHP-FPM
exec php-fpm
