# Quick Start Guide

## 🚀 Running the Server

### Option 1: PowerShell Script (Recommended)

**Right-click on `start-server.ps1` → "Run with PowerShell"**

Or in PowerShell:
```powershell
.\start-server.ps1
```

### Option 2: Batch File (Easy)

**Double-click `run-server-xampp.bat`**

### Option 3: Manual Command

If you have PHP in PATH:
```cmd
php yii serve
```

If using XAMPP:
```cmd
C:\xampp\php\php.exe yii serve
```

## 🔧 If PHP Not Found

### Quick Fix (Temporary - Current Session Only)

**PowerShell:**
```powershell
$env:Path += ";C:\xampp\php"
php yii serve
```

**Command Prompt:**
```cmd
set PATH=%PATH%;C:\xampp\php
php yii serve
```

### Permanent Fix

1. **Right-click "This PC" → Properties**
2. **Advanced System Settings → Environment Variables**
3. **Under "System Variables", find "Path" → Edit**
4. **Add:** `C:\xampp\php`
5. **Click OK and restart terminal**

## 📍 Server Access

Once running, access:
- **Homepage**: http://localhost:8080
- **About Us**: http://localhost:8080/aboutus
- **Products**: http://localhost:8080/our-products
- **Projects**: http://localhost:8080/projects
- **Contact**: http://localhost:8080/contactus

## 🛑 Stopping the Server

Press `Ctrl + C` in the terminal

