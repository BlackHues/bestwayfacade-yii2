# PowerShell script to start MySQL/XAMPP

Write-Host "Checking XAMPP MySQL status..." -ForegroundColor Cyan

$xamppPath = "C:\xampp"
$mysqlPath = "$xamppPath\mysql\bin\mysqld.exe"
$controlPanelPath = "$xamppPath\xampp-control.exe"

# Check if XAMPP exists
if (Test-Path $xamppPath) {
    Write-Host "✓ XAMPP found at $xamppPath" -ForegroundColor Green
    
    # Check if MySQL service is running
    $mysqlService = Get-Service -Name "MySQL" -ErrorAction SilentlyContinue
    if ($mysqlService) {
        if ($mysqlService.Status -eq "Running") {
            Write-Host "✓ MySQL service is already running!" -ForegroundColor Green
            exit 0
        } else {
            Write-Host "MySQL service found but not running. Starting..." -ForegroundColor Yellow
            try {
                Start-Service -Name "MySQL" -ErrorAction Stop
                Write-Host "✓ MySQL service started successfully!" -ForegroundColor Green
                exit 0
            } catch {
                Write-Host "✗ Failed to start MySQL service: $_" -ForegroundColor Red
            }
        }
    }
    
    # Try to start via XAMPP Control Panel
    if (Test-Path $controlPanelPath) {
        Write-Host "Opening XAMPP Control Panel..." -ForegroundColor Cyan
        Write-Host "Please start MySQL from the Control Panel" -ForegroundColor Yellow
        Start-Process $controlPanelPath
    } elseif (Test-Path $mysqlPath) {
        Write-Host "Starting MySQL directly..." -ForegroundColor Cyan
        try {
            Start-Process $mysqlPath -ArgumentList "--standalone" -NoNewWindow
            Write-Host "✓ MySQL started!" -ForegroundColor Green
        } catch {
            Write-Host "✗ Failed to start MySQL: $_" -ForegroundColor Red
            Write-Host "Please start MySQL from XAMPP Control Panel manually" -ForegroundColor Yellow
        }
    }
} else {
    Write-Host "✗ XAMPP not found at $xamppPath" -ForegroundColor Red
    Write-Host "Please install XAMPP or start MySQL manually" -ForegroundColor Yellow
}

Write-Host "`nTesting connection..." -ForegroundColor Cyan
Start-Sleep -Seconds 2
& php test-db-connection.php

