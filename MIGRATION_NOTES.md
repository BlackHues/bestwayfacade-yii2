# Migration Notes - PHP to Yii2 Framework

This document outlines the migration from plain PHP to Yii2 framework structure.

## What Was Changed

### 1. Directory Structure
- **Before**: Flat PHP files with `include` statements
- **After**: Yii2 MVC structure:
  - `controllers/` - All controller classes
  - `models/` - Data models
  - `views/` - View templates organized by controller
  - `config/` - Configuration files
  - `web/` - Public web root (entry point)

### 2. File Organization

#### Controllers Created:
- `SiteController.php` - Homepage
- `AboutusController.php` - About Us page
- `OurProductsController.php` - Products listing and category pages
- `ProjectsController.php` - Projects showcase
- `ContactusController.php` - Contact form handling
- `CareersController.php` - Careers page
- `OurDivisionController.php` - Company divisions

#### Models Created:
- `ContactForm.php` - Contact form model with PHPMailer integration
- `User.php` - User model (for future authentication)

#### Views Structure:
- `views/layouts/main.php` - Main layout
- `views/layouts/navbar.php` - Navigation bar component
- `views/layouts/footer.php` - Footer component
- `views/site/index.php` - Homepage
- `views/aboutus/index.php` - About Us page
- `views/our-products/index.php` - Products listing
- `views/our-products/category.php` - Product category page
- `views/projects/index.php` - Projects page
- `views/contactus/index.php` - Contact form
- `views/careers/index.php` - Careers page
- `views/our-division/index.php` - Divisions page

### 3. Key Changes in Code

#### Routing
- **Before**: Direct file access (`/aboutus/index.php`)
- **After**: Yii2 routing (`/aboutus` via URL manager)

#### Includes
- **Before**: `<?php include '../components/navbar.php' ?>`
- **After**: `<?= $this->render('//layouts/navbar') ?>`

#### URLs
- **Before**: `<?= $root ?>/our-products`
- **After**: `<?= Url::to(['/our-products/index']) ?>`

#### Assets
- **Before**: Relative paths like `../assets/logo/`
- **After**: Yii2 asset management with `Yii::$app->request->baseUrl`

#### Forms
- **Before**: Plain HTML forms with direct POST handling
- **After**: Yii2 ActiveForm with model validation

### 4. Configuration Files

#### `config/web.php`
- Main web application configuration
- URL routing rules
- Component configuration (mailer, cache, etc.)

#### `config/db.php`
- Database connection configuration

#### `config/params.php`
- Application parameters (admin email, etc.)

#### `config/console.php`
- Console application configuration

### 5. Entry Point

#### `web/index.php`
- Bootstrap file for web requests
- Loads Yii2 framework
- Initializes application

### 6. Assets Management

#### Asset Bundle (`assets/AppAsset.php`)
- Centralized CSS/JS management
- Proper dependency handling

### 7. Features Maintained

✅ All original functionality preserved:
- Homepage slider
- About Us page with partners
- Products listing and category pages
- Projects showcase
- Contact form with email functionality
- Careers page
- Divisions page
- Responsive design
- Google Analytics integration

### 8. Security Improvements

- CSRF protection via Yii2
- XSS prevention through Html::encode()
- SQL injection protection via Active Record
- Input validation through models

### 9. Next Steps

1. **Install Dependencies:**
   ```bash
   composer install
   ```

2. **Configure Database:**
   - Update `config/db.php` with your credentials

3. **Set Permissions:**
   - Ensure `runtime/` and `web/assets/` are writable

4. **Test Application:**
   - Run `php yii serve` for development
   - Point web server to `web/` directory for production

5. **Update .htaccess:**
   - Ensure mod_rewrite is enabled (Apache)
   - Configure URL rewriting (Nginx)

### 10. Breaking Changes

⚠️ **URL Structure:**
- Old URLs may not work directly
- Update any bookmarks/external links to new Yii2 routes

⚠️ **File Paths:**
- Static assets should be in `web/assets/`
- All file paths updated to use Yii2 helpers

⚠️ **Direct File Access:**
- PHP files in root are no longer accessible
- All requests go through `web/index.php`

### 11. Benefits of Yii2 Structure

- ✅ Better code organization
- ✅ MVC separation of concerns
- ✅ Built-in security features
- ✅ URL management
- ✅ Asset management
- ✅ Form validation
- ✅ Database abstraction (if needed)
- ✅ Easy to extend and maintain
- ✅ Better error handling
- ✅ Logging capabilities

## Support

For Yii2 documentation, visit: https://www.yiiframework.com/doc/guide/2.0/en

