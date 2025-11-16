# Quick Start Server Script for Bestway Facade Yii2 Application
# This script automatically detects and uses XAMPP PHP

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Bestway Facade - Yii2 Server" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Common PHP installation paths
$phpPaths = @(
    "C:\xampp\php\php.exe",
    "C:\wamp64\bin\php\php*\php.exe",
    "C:\php\php.exe",
    "C:\Program Files\PHP\php.exe"
)

$phpExe = $null

# Check for XAMPP first (most common)
if (Test-Path "C:\xampp\php\php.exe") {
    $phpExe = "C:\xampp\php\php.exe"
    Write-Host "[OK] Found XAMPP PHP" -ForegroundColor Green
    
    # Add to PATH for current session so 'php' command works
    $env:Path += ";C:\xampp\php"
}
# Check WAMP
elseif (Test-Path "C:\wamp64\bin\php") {
    $wampPhp = Get-ChildItem "C:\wamp64\bin\php\php*\php.exe" -ErrorAction SilentlyContinue | Select-Object -First 1 -ExpandProperty FullName
    if ($wampPhp) {
        $phpExe = $wampPhp
        $wampPhpDir = Split-Path $wampPhp -Parent
        $env:Path += ";$wampPhpDir"
        Write-Host "[OK] Found WAMP PHP" -ForegroundColor Green
    }
}
# Try system PHP
else {
    try {
        $systemPhp = Get-Command php -ErrorAction Stop | Select-Object -ExpandProperty Source
        if ($systemPhp -and (Test-Path $systemPhp)) {
            $phpExe = $systemPhp
            Write-Host "[OK] Found PHP in PATH" -ForegroundColor Green
        }
    } catch {
        # PHP not in PATH, continue checking
    }
}

if (-not $phpExe) {
    Write-Host "[ERROR] PHP not found!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP or add it to PATH:" -ForegroundColor Yellow
    Write-Host "1. Install XAMPP: https://www.apachefriends.org/" -ForegroundColor Cyan
    Write-Host "2. Or add PHP to PATH permanently:" -ForegroundColor Cyan
    Write-Host "   - Right-click This PC → Properties" -ForegroundColor White
    Write-Host "   - Advanced System Settings → Environment Variables" -ForegroundColor White
    Write-Host "   - Add C:\xampp\php to Path" -ForegroundColor White
    Write-Host ""
    Write-Host "For this session only, run:" -ForegroundColor Yellow
    Write-Host '   $env:Path += ";C:\xampp\php"' -ForegroundColor Cyan
    Write-Host ""
    pause
    exit 1
}

Write-Host "PHP Path: $phpExe" -ForegroundColor Gray
Write-Host ""

# Verify PHP works
try {
    $phpVersion = & $phpExe --version 2>&1 | Select-Object -First 1
    Write-Host "PHP Version: $phpVersion" -ForegroundColor Gray
} catch {
    Write-Host "Warning: Could not verify PHP version" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Starting Yii2 Server..." -ForegroundColor Yellow
Write-Host "Server URL: http://localhost:8080" -ForegroundColor Cyan
Write-Host "Press Ctrl+C to stop" -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Run the server
try {
    & $phpExe yii serve
} catch {
    Write-Host ""
    Write-Host "[ERROR] Failed to start server: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Troubleshooting:" -ForegroundColor Yellow
    Write-Host "1. Make sure you're in the project directory" -ForegroundColor White
    Write-Host "2. Run: composer install" -ForegroundColor White
    Write-Host "3. Check that yii file exists in project root" -ForegroundColor White
    Write-Host ""
    pause
    exit 1
}
