# MySQL Setup Guide

## Problem
The error "No connection could be made because the target machine actively refused it" means MySQL is not running.

## Solution 1: Start MySQL via XAMPP Control Panel (Recommended)

1. **Open XAMPP Control Panel:**
   - Press `Windows + R`
   - Type: `C:\xampp\xampp-control.exe`
   - Press Enter

2. **Start MySQL:**
   - In XAMPP Control Panel, find the "MySQL" row
   - Click the "Start" button
   - Wait until the status shows "Running" (green background)

3. **Verify the database exists:**
   - Click "Admin" button next to MySQL (opens phpMyAdmin)
   - Or go to: `http://localhost/phpmyadmin`
   - Check if database `bestway_facade` exists
   - If not, create it:
     - Click "New" in the left sidebar
     - Database name: `bestway_facade`
     - Collation: `utf8mb4_unicode_ci`
     - Click "Create"

## Solution 2: Start MySQL via Command Line

### Option A: Using Batch File
```cmd
start-mysql.bat
```

### Option B: Using PowerShell
```powershell
.\start-mysql.ps1
```

### Option C: Manual Start
```powershell
# Check MySQL service status
Get-Service MySQL

# Start MySQL service
Start-Service MySQL

# Or start via XAMPP
C:\xampp\mysql_start.bat
```

## Solution 3: Start MySQL Service Directly

If MySQL is installed as a Windows service:

```powershell
# As Administrator
net start MySQL
```

Or:
```powershell
# As Administrator
Start-Service MySQL
```

## Verify Connection

After starting MySQL, test the connection:

```powershell
php test-db-connection.php
```

You should see:
```
✓ Connection successful!
✓ MySQL is running and accessible.
```

## Run Migrations

Once MySQL is running and database exists:

```powershell
php yii migrate
```

This will create all the necessary tables.

## Import Existing Data

After migrations:

```powershell
php yii import-data
```

## Troubleshooting

### Port 3306 Already in Use
If port 3306 is busy, you can:
1. Stop the service using port 3306
2. Or change MySQL port in `C:\xampp\mysql\bin\my.ini` (skip this if unsure)

### Can't Find XAMPP
- Check if XAMPP is installed: `C:\xampp`
- If not installed, download from: https://www.apachefriends.org/
- Or use MySQL installed separately

### Permission Denied
- Run PowerShell/Command Prompt as Administrator
- Right-click → "Run as administrator"

