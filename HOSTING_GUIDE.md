# Hosting Guide for Hostinger

## Step-by-Step Guide to Deploy Your Yii2 Application on Hostinger

### Prerequisites
- Hostinger hosting account (cPanel access)
- FTP credentials or File Manager access
- Database credentials from Hostinger

---

## Part 1: Export Your Local Database

### Option A: Using phpMyAdmin (Easiest)

1. **Access Local phpMyAdmin**
   - Open `http://localhost/phpmyadmin` in your browser
   - Login with your local MySQL credentials

2. **Select Database**
   - Click on `bestway_facade` database in the left sidebar

3. **Export Database**
   - Click on the **"Export"** tab at the top
   - Select **"Quick"** export method
   - Format: **SQL**
   - Click **"Go"** button
   - The SQL file will download to your computer

### Option B: Using Command Line

```bash
# Navigate to your project directory
cd "E:\Work Hub\bestwayfc-yii2"

# Export database (replace username and password)
mysqldump -u root -p bestway_facade > database_export.sql

# Enter your MySQL password when prompted
```

---

## Part 2: Upload Files to Hostinger

### Option A: Using File Manager (cPanel)

1. **Access cPanel**
   - Login to your Hostinger account
   - Click on **"File Manager"** or **"Website"** → **"File Manager"**

2. **Navigate to Public HTML**
   - Go to `public_html` folder (this is your website root)

3. **Delete Default Files** (if any)
   - Delete `index.html` or other default files

4. **Upload Project Files**
   - Click **"Upload"** button
   - Upload all project files EXCEPT:
     - `composer.json` and `composer.lock` (we'll install dependencies on server)
     - `.git` folder (if present)
     - `node_modules` (if present)
     - Development files

5. **Extract Files** (if uploaded as ZIP)
   - Select the ZIP file
   - Click **"Extract"**
   - Move files from extracted folder to `public_html`

### Option B: Using FTP Client (FileZilla, WinSCP)

1. **Get FTP Credentials**
   - From Hostinger cPanel → **"FTP Accounts"**
   - Note: FTP Host, Username, Password, Port (usually 21)

2. **Connect via FTP**
   - Use FileZilla or WinSCP
   - Enter FTP credentials
   - Connect to server

3. **Navigate to public_html**
   - Go to `public_html` directory

4. **Upload Files**
   - Upload all project files from your local directory
   - Wait for upload to complete

---

## Part 3: Create Database on Hostinger

1. **Access MySQL Databases**
   - In cPanel, find **"MySQL Databases"** or **"Databases"**

2. **Create Database**
   - Click **"Create Database"**
   - Database name: `bestway_facade` (or use suggested name)
   - Click **"Create"**
   - **Note the full database name** (usually `username_bestway_facade`)

3. **Create Database User**
   - Scroll to **"MySQL Users"** section
   - Create new user with strong password
   - **Note username and password**

4. **Add User to Database**
   - Scroll to **"Add User to Database"**
   - Select user and database
   - Click **"Add"**
   - Check **"ALL PRIVILEGES"**
   - Click **"Make Changes"**

---

## Part 4: Import Database

1. **Access phpMyAdmin on Hostinger**
   - In cPanel, click **"phpMyAdmin"**

2. **Select Database**
   - Click on your created database (`username_bestway_facade`)

3. **Import SQL File**
   - Click **"Import"** tab
   - Click **"Choose File"**
   - Select your exported `database_export.sql` file
   - Click **"Go"**
   - Wait for import to complete (may take a few minutes)

---

## Part 5: Update Configuration Files

### 1. Update Database Configuration

Edit `config/db.php` on the server:

```php
<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=username_bestway_facade', // Use your Hostinger database name
    'username' => 'username_dbuser', // Your Hostinger database username
    'password' => 'your_password', // Your Hostinger database password
    'charset' => 'utf8mb4',
    
    // Schema cache options
    'enableSchemaCache' => true,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
```

### 2. Update Web Configuration

Edit `config/web.php`:

```php
<?php

return [
    'id' => 'bestway-facade',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'name' => 'Bestway Facade Co.',
    
    // Update baseUrl if needed
    'baseUrl' => '', // Leave empty or set to your domain
    // ...
];
```

### 3. Set File Permissions

In File Manager or via SSH:

```bash
# Set permissions for runtime and assets
chmod 755 runtime
chmod 755 web/assets
chmod -R 777 runtime
chmod -R 777 web/assets
```

---

## Part 6: Install Dependencies (if needed)

### Via SSH (if SSH access available)

```bash
# Navigate to project directory
cd ~/public_html

# Install Composer dependencies
php composer.phar install --no-dev --optimize-autoloader
```

### Via cPanel Terminal (if available)

Same commands as above.

---

## Part 7: Update .htaccess (if needed)

Create or update `.htaccess` in `public_html`:

```apache
RewriteEngine on

# If a directory or a file exists, use it directly
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Otherwise forward it to index.php
RewriteRule . index.php
```

---

## Part 8: Point Domain to public_html

1. **In cPanel**
   - Go to **"Domains"** or **"Addon Domains"**
   - Point your domain to `public_html` directory
   - Or use **"Subdomain"** if using subdomain

---

## Part 9: Test Your Website

1. **Visit Your Domain**
   - Open `https://yourdomain.com` in browser
   - Check if website loads correctly

2. **Test Admin Panel**
   - Visit `https://yourdomain.com/admin`
   - Login with admin credentials

3. **Check Errors**
   - If errors occur, check:
     - File permissions
     - Database connection in `config/db.php`
     - `.htaccess` file exists
     - PHP version (Yii2 requires PHP 7.4+)

---

## Common Issues & Solutions

### Issue 1: 500 Internal Server Error
**Solution:**
- Check file permissions (`runtime` and `web/assets` should be writable)
- Check `.htaccess` file exists
- Check `config/db.php` database credentials

### Issue 2: Database Connection Failed
**Solution:**
- Verify database credentials in `config/db.php`
- Ensure database user has proper privileges
- Check database host (usually `localhost` on Hostinger)

### Issue 3: CSS/JS Not Loading
**Solution:**
- Clear browser cache
- Check `web/assets` folder permissions (should be 777)
- Verify file paths in `config/web.php`

### Issue 4: Images Not Displaying
**Solution:**
- Check image file paths
- Verify `public_html/assets` folder exists and has correct permissions
- Check image file names (case-sensitive on Linux servers)

---

## Important Notes

1. **PHP Version**: Ensure Hostinger uses PHP 7.4 or higher
   - In cPanel → **"Select PHP Version"**

2. **File Structure**: On Hostinger, your structure should be:
   ```
   public_html/
   ├── assets/
   ├── config/
   ├── models/
   ├── views/
   ├── controllers/
   ├── runtime/
   ├── vendor/
   ├── .htaccess
   └── index.php
   ```

3. **Security**: 
   - Never commit `config/db.php` with real credentials to Git
   - Keep `runtime` and `web/assets` writable but secure
   - Use strong database passwords

4. **Backup**: Always backup before making changes on production

---

## Quick Checklist

- [ ] Database exported from local
- [ ] Files uploaded to Hostinger
- [ ] Database created on Hostinger
- [ ] Database imported successfully
- [ ] `config/db.php` updated with Hostinger credentials
- [ ] File permissions set correctly
- [ ] `.htaccess` file in place
- [ ] Domain pointed to correct directory
- [ ] Website tested and working
- [ ] Admin panel accessible

---

## Need Help?

If you encounter issues:
1. Check Hostinger error logs in cPanel
2. Check Yii2 error logs in `runtime/logs/`
3. Enable debug mode temporarily in `config/web.php`:
   ```php
   'bootstrap' => ['log', 'debug'],
   'modules' => [
       'debug' => [
           'class' => 'yii\debug\Module',
       ],
   ],
   ```

Good luck with your deployment! 🚀

