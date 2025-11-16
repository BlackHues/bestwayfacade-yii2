# Complete installation and server start script

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Bestway Facade - Install & Run" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Add PHP to PATH if XAMPP exists
if (Test-Path "C:\xampp\php\php.exe") {
    $env:Path += ";C:\xampp\php"
    Write-Host "[OK] PHP added to PATH" -ForegroundColor Green
}

# Check if vendor folder exists and has Yii2
$yii2Path = "vendor\yiisoft\yii2\Yii.php"

if (-not (Test-Path $yii2Path)) {
    Write-Host ""
    Write-Host "[INFO] Installing Yii2 dependencies..." -ForegroundColor Yellow
    Write-Host ""
    
    # Allow yii2-composer plugin
    php composer.phar config --no-plugins allow-plugins.yiisoft/yii2-composer true | Out-Null
    
    # Install dependencies
    php composer.phar install --no-interaction
    
    if ($LASTEXITCODE -ne 0) {
        Write-Host ""
        Write-Host "[ERROR] Composer install failed!" -ForegroundColor Red
        Write-Host "Please check the errors above." -ForegroundColor Yellow
        pause
        exit 1
    }
    
    Write-Host ""
    Write-Host "[OK] Dependencies installed successfully!" -ForegroundColor Green
} else {
    Write-Host "[OK] Yii2 already installed" -ForegroundColor Green
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Starting Yii2 Development Server..." -ForegroundColor Yellow
Write-Host "Server URL: http://localhost:8080" -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop" -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Start the server
php yii serve

