# PowerShell Setup Guide

## 🚀 Quick Start - Run Server

### Method 1: Use the Smart Script (Recommended)

**Right-click `start-server.ps1` → "Run with PowerShell"**

This script will:
- ✅ Automatically detect XAMPP PHP
- ✅ Add PHP to PATH for the session
- ✅ Start the Yii2 server

### Method 2: Manual Setup

**Step 1:** Add PHP to PATH for this session:
```powershell
$env:Path += ";C:\xampp\php"
```

**Step 2:** Verify PHP works:
```powershell
php --version
```

**Step 3:** Run the server:
```powershell
php yii serve
```

### Method 3: Use Full Path

```powershell
C:\xampp\php\php.exe yii serve
```

## 📝 One-Time Setup Script

Run `setup-php-path.ps1` to add PHP to PATH for current session:
```powershell
.\setup-php-path.ps1
```

Then you can use:
```powershell
php yii serve
```

## 🎯 Quick Command Menu

Run `run-commands.ps1` for an interactive menu:
```powershell
.\run-commands.ps1
```

## ⚙️ Permanent Solution (Add PHP to System PATH)

If you want PHP to work in all PowerShell sessions:

1. **Open Environment Variables:**
   - Press `Win + X` → System
   - Click "Advanced system settings"
   - Click "Environment Variables"

2. **Edit Path:**
   - Under "System variables", find "Path"
   - Click "Edit"
   - Click "New"
   - Add: `C:\xampp\php`
   - Click "OK" on all windows

3. **Restart PowerShell** and verify:
   ```powershell
   php --version
   ```

## 🔍 Troubleshooting

### "php is not recognized"

**Solution 1:** Add to PATH for current session:
```powershell
$env:Path += ";C:\xampp\php"
```

**Solution 2:** Use full path:
```powershell
C:\xampp\php\php.exe yii serve
```

**Solution 3:** Run the setup script:
```powershell
.\setup-php-path.ps1
```

### "yii is not recognized"

Make sure you're in the project root directory:
```powershell
cd "E:\Work Hub\bestwayfc-yii2"
```

### "Permission Denied"

Run PowerShell as Administrator:
- Right-click PowerShell → "Run as Administrator"

## 📋 Common Commands

```powershell
# Add PHP to PATH (current session only)
$env:Path += ";C:\xampp\php"

# Check PHP version
php --version

# Start Yii2 server
php yii serve

# Start on custom port
php yii serve --port=8000

# Run composer install
php composer.phar install

# Check project directory
Get-Location
```

## ✅ Verification Checklist

- [ ] PHP is installed (XAMPP/WAMP)
- [ ] PHP path added to session or system PATH
- [ ] You're in project root: `E:\Work Hub\bestwayfc-yii2`
- [ ] `vendor/` folder exists (run `composer install` if not)
- [ ] `public_html/index.php` exists
- [ ] `yii` file exists in project root

