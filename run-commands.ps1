# All-in-one PowerShell commands for Bestway Facade Yii2 Project

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Bestway Facade - Quick Commands" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Add PHP to PATH if XAMPP exists
if (Test-Path "C:\xampp\php\php.exe") {
    $env:Path += ";C:\xampp\php"
    Write-Host "[OK] PHP added to PATH for this session" -ForegroundColor Green
    Write-Host ""
}

# Menu
Write-Host "Available Commands:" -ForegroundColor Yellow
Write-Host "  1. Start Development Server (php yii serve)" -ForegroundColor White
Write-Host "  2. Check PHP Version" -ForegroundColor White
Write-Host "  3. Run Composer Install" -ForegroundColor White
Write-Host "  4. Exit" -ForegroundColor White
Write-Host ""

$choice = Read-Host "Enter your choice (1-4)"

switch ($choice) {
    "1" {
        Write-Host ""
        Write-Host "Starting Yii2 Development Server..." -ForegroundColor Green
        Write-Host "Server will be at: http://localhost:8080" -ForegroundColor Cyan
        Write-Host "Press Ctrl+C to stop" -ForegroundColor Yellow
        Write-Host ""
        php yii serve
    }
    "2" {
        Write-Host ""
        php --version
        Write-Host ""
        pause
    }
    "3" {
        Write-Host ""
        Write-Host "Running composer install..." -ForegroundColor Green
        Write-Host ""
        php composer.phar install
        Write-Host ""
        pause
    }
    "4" {
        Write-Host "Goodbye!" -ForegroundColor Green
        exit
    }
    default {
        Write-Host "Invalid choice!" -ForegroundColor Red
        pause
    }
}

