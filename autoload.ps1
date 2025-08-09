Write-Host "========================================" -ForegroundColor Cyan
Write-Host "    Laravel Autoload Optimization" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "[1/4] Generating optimized autoload files..." -ForegroundColor Yellow
composer install --optimize-autoloader --ignore-platform-req=ext-zip

Write-Host ""
Write-Host "[2/4] Clearing configuration cache..." -ForegroundColor Yellow
php artisan config:clear

Write-Host ""
Write-Host "[3/4] Clearing route cache..." -ForegroundColor Yellow
php artisan route:clear

Write-Host ""
Write-Host "[4/4] Clearing view cache..." -ForegroundColor Yellow
php artisan view:clear

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "    Autoload optimization completed!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

Read-Host "Press Enter to continue" 