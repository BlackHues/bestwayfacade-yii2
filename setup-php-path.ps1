# PowerShell script to add PHP to PATH for current session
# Run this script before using 'php' command

Write-Host "Setting up PHP PATH for current session..." -ForegroundColor Green
Write-Host ""

# XAMPP PHP Path
$xamppPath = "C:\xampp\php"

if (Test-Path "$xamppPath\php.exe") {
    # Add to current session PATH
    $env:Path += ";$xamppPath"
    Write-Host "[OK] Added XAMPP PHP to PATH: $xamppPath" -ForegroundColor Green
    
    # Verify it works
    $phpVersion = php --version 2>&1 | Select-Object -First 1
    Write-Host "[OK] PHP is now available: $phpVersion" -ForegroundColor Green
    Write-Host ""
    Write-Host "You can now use 'php' command in this PowerShell session" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Run the server with:" -ForegroundColor Yellow
    Write-Host "  php yii serve" -ForegroundColor White
    Write-Host ""
} else {
    Write-Host "[ERROR] XAMPP PHP not found at: $xamppPath" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please check your PHP installation path and update this script." -ForegroundColor Yellow
}

