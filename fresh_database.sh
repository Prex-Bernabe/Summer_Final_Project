#!/bin/bash

# Fresh Database Script for Linux/Mac
# This script resets your database to a fresh state

echo ""
echo "========================================"
echo " FRESH DATABASE RESET"
echo "========================================"
echo ""
echo "This script will:"
echo "  - Delete ALL bookings"
echo "  - Delete ALL users"
echo "  - Delete ALL notifications"
echo "  - Keep categories and products"
echo "  - Restore admin account"
echo ""

# Run the custom artisan command
php artisan db:fresh-production

echo ""
echo "========================================"
echo " DONE!"
echo "========================================"
echo ""
echo "You can now login with:"
echo "  Email: admin@subohotel.com"
echo "  Password: Admin@12345"
echo ""
