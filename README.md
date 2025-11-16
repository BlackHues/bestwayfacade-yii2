# Bestway Facade Co. L.L.C - Yii2 Application

This is a Yii2 framework-based web application for Bestway Facade Co. L.L.C website.

## Project Structure

```
bestwayfc-yii2/
├── assets/              # Asset bundles (AppAsset.php)
├── commands/            # Console commands
├── config/              # Configuration files
│   ├── console.php      # Console application configuration
│   ├── db.php           # Database configuration
│   ├── params.php       # Application parameters
│   └── web.php          # Web application configuration
├── controllers/         # Controller classes
├── models/              # Model classes
├── runtime/             # Runtime files (logs, cache)
├── vendor/              # Composer dependencies
├── views/               # View files
├── public_html/         # Web root (public folder)
│   ├── assets/          # Static assets (images, CSS, JS)
│   ├── styles/          # CSS files
│   ├── javascript/      # JavaScript files
│   ├── index.php        # Entry script
│   └── .htaccess        # URL rewriting rules
├── composer.json        # Composer dependencies
├── yii                  # Yii console script
├── yii.bat             # Yii console script (Windows)
├── run-server.bat      # Quick server start (Windows)
└── run-server.sh       # Quick server start (Linux/Mac)
```

## Installation

1. **Install Composer dependencies:**
   ```bash
   composer install
   ```

2. **Configure Database:**
   - Edit `config/db.php` with your database credentials

3. **Set Permissions:**
   - Ensure `runtime/` and `public_html/assets/` directories are writable

4. **Configure Application:**
   - Update `config/params.php` with your settings
   - Update `config/web.php` cookie validation key for production

## Running the Server

### Option 1: Using Yii Built-in Server (Recommended for Development)

**Windows:**
```bash
php yii serve
```

Or simply double-click `run-server.bat`

**Linux/Mac:**
```bash
php yii serve
```

Or run:
```bash
chmod +x run-server.sh
./run-server.sh
```

The server will start at: **http://localhost:8080**

### Option 2: Using PHP Built-in Server

**Windows:**
```bash
cd public_html
php -S localhost:8080
```

**Linux/Mac:**
```bash
cd public_html
php -S localhost:8080
```

### Option 3: Using XAMPP/WAMP/MAMP

1. Point your web server document root to the `public_html/` directory
2. Ensure mod_rewrite is enabled (Apache)
3. Access via: `http://localhost/` or `http://localhost:8080/`

## Configuration

### Database Configuration
Edit `config/db.php`:
```php
return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=bestway_facade',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
];
```

### URL Configuration
The application uses pretty URLs. Make sure your web server is configured correctly:
- Apache: Enable mod_rewrite
- Nginx: Configure URL rewriting rules

## Controllers

- **SiteController**: Homepage
- **AboutusController**: About Us page
- **OurProductsController**: Products listing and category pages
- **ProjectsController**: Projects showcase
- **ContactusController**: Contact form handling
- **CareersController**: Careers page
- **OurDivisionController**: Company divisions page

## Models

- **ContactForm**: Handles contact form submissions using PHPMailer

## Features

- MVC architecture with Yii2 framework
- Clean URL routing
- Contact form with email functionality
- Responsive design
- Asset management
- Security features (CSRF protection, XSS prevention)

## Requirements

- PHP >= 7.4.0
- Composer
- MySQL/MariaDB (optional, for user management)

## Production Deployment

1. Point your web server document root to `public_html/` directory
2. Update `config/web.php`:
   - Set `YII_DEBUG` to `false`
   - Update `cookieValidationKey`
   - Configure proper database credentials
3. Set proper file permissions:
   - `runtime/` and `public_html/assets/` must be writable
4. Enable URL rewriting in your web server configuration

## License

BSD-3-Clause
