@echo off
echo ========================================
echo    Laravel Autoload Optimization
echo ========================================
echo.

echo [1/4] Generating optimized autoload files...
composer install --optimize-autoloader --ignore-platform-req=ext-zip

echo.
echo [2/4] Clearing configuration cache...
php artisan config:clear

echo.
echo [3/4] Clearing route cache...
php artisan route:clear

echo.
echo [4/4] Clearing view cache...
php artisan view:clear

echo.
echo ========================================
echo    Autoload optimization completed!
echo ========================================
echo.
pause 