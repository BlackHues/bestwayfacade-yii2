# PowerShell script to run Yii2 server with XAMPP PHP

Write-Host "Starting Yii2 Development Server with XAMPP PHP..." -ForegroundColor Green
Write-Host ""

# Check for XAMPP PHP
$xamppPhp = "C:\xampp\php\php.exe"

if (Test-Path $xamppPhp) {
    Write-Host "Using XAMPP PHP: $xamppPhp" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Server will be available at: http://localhost:8080" -ForegroundColor Cyan
    Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow
    Write-Host ""
    
    & $xamppPhp yii serve
} else {
    Write-Host "XAMPP PHP not found at: $xamppPhp" -ForegroundColor Red
    Write-Host "Trying to find PHP in PATH..." -ForegroundColor Yellow
    
    $phpPath = Get-Command php -ErrorAction SilentlyContinue | Select-Object -ExpandProperty Source
    
    if ($phpPath) {
        Write-Host "Found PHP at: $phpPath" -ForegroundColor Green
        Write-Host ""
        & $phpPath yii serve
    } else {
        Write-Host "PHP not found in PATH. Please install PHP or add it to PATH." -ForegroundColor Red
        Write-Host ""
        Write-Host "Quick fix: Add PHP to PATH for this session:" -ForegroundColor Yellow
        Write-Host '$env:Path += ";C:\xampp\php"' -ForegroundColor Cyan
        pause
    }
}

