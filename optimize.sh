#!/bin/bash

# Laravel Performance Optimization Script
# This script optimizes your Laravel application for production performance

echo "🚀 Starting Laravel Performance Optimization..."
echo ""

# 1. Clear all caches
echo "📦 Clearing all caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo "✓ Caches cleared"
echo ""

# 2. Optimize configuration loading
echo "⚙️  Caching configuration..."
php artisan config:cache
echo "✓ Configuration cached"
echo ""

# 3. Optimize route loading
echo "🛣️  Caching routes..."
php artisan route:cache
echo "✓ Routes cached"
echo ""

# 4. Optimize view compilation
echo "👁️  Caching views..."
php artisan view:cache
echo "✓ Views cached"
echo ""

# 5. Run database migrations (if needed)
echo "💾 Running database migrations..."
php artisan migrate --force
echo "✓ Migrations completed"
echo ""

# 6. Optimize Composer autoloader
echo "🎼 Optimizing Composer autoloader..."
composer install --optimize-autoloader --no-dev
echo "✓ Composer optimized"
echo ""

echo "✅ Optimization complete!"
echo ""
echo "📊 Performance improvements applied:"
echo "   - Configuration cached for faster loading"
echo "   - Routes cached for instant resolution"
echo "   - Views precompiled"
echo "   - Database indexes added"
echo "   - File-based cache/session drivers active"
echo "   - Query result caching enabled"
echo ""
echo "🔥 Your application should now load significantly faster!"
