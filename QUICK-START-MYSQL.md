# Quick Start MySQL Guide

## The Problem
MySQL is not running. You need to start it before running migrations.

## Quick Solution

### Method 1: XAMPP Control Panel (Easiest)

1. **Open XAMPP Control Panel:**
   ```
   Press Windows + R
   Type: C:\xampp\xampp-control.exe
   Press Enter
   ```

2. **Start MySQL:**
   - Click the "Start" button next to "MySQL"
   - Wait until it shows "Running" (green)

3. **Verify Database:**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Check if database `bestway_facade` exists
   - If not, create it:
     ```
     Click "New" → Database name: bestway_facade → Create
     ```

4. **Test Connection:**
   ```powershell
   php test-db-connection.php
   ```

5. **Run Migrations:**
   ```powershell
   php yii migrate
   ```

### Method 2: Command Line

```powershell
# Open XAMPP Control Panel
Start-Process "C:\xampp\xampp-control.exe"

# Then manually click Start next to MySQL in the control panel
```

### Method 3: Direct Service Start (If MySQL is a Windows Service)

```powershell
# Run PowerShell as Administrator, then:
Start-Service MySQL
```

## After MySQL is Running

1. **Test connection:**
   ```powershell
   php test-db-connection.php
   ```

2. **Run migrations:**
   ```powershell
   php yii migrate
   ```

3. **Import data:**
   ```powershell
   php yii import-data
   ```

## Common Issues

- **Port 3306 in use:** Another MySQL instance might be running
- **Permission denied:** Run PowerShell as Administrator
- **XAMPP not found:** Install XAMPP or use your MySQL installation path

## Need Help?

Check `README-MYSQL-SETUP.md` for detailed troubleshooting.

