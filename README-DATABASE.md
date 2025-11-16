# Database Setup and Usage Guide

## Database Configuration

1. Create database manually in phpMyAdmin:
   - Database name: `bestway_facade`
   - Collation: `utf8mb4_unicode_ci`

2. Update `config/db.php` with your MySQL credentials:
   ```php
   'username' => 'root',  // Your MySQL username
   'password' => '',      // Your MySQL password
   ```

## Running Migrations

Run the following commands to create all database tables:

```bash
# Make sure PHP is in your PATH
$env:Path += ";C:\xampp\php"

# Run migrations
php yii migrate
```

This will create the following tables:
- `projects` - Project information
- `project_images` - Project gallery images
- `products` - Product catalog
- `product_images` - Product images
- `product_features` - Product features
- `careers` - Career opportunities

## Importing Existing Data

After running migrations, import existing content to database:

```bash
php yii import-data
```

This will import:
- 2 sample projects (Nad Al Sheba Gardens, Sportz by Danube)
- 3 sample products (Curtainwall, Doors & Windows, Louvers)
- 7 career positions

## Admin Backend

Access admin controllers at:
- Projects: `/admin/project/index`
- Products: `/admin/product/index`
- Careers: `/admin/career/index`

**Note:** You need to be logged in to access admin area. Set up authentication first.

## Frontend Display

The frontend automatically displays data from database:
- **Projects**: `/projects` - Shows all published projects
- **Products**: `/our-products` - Shows products grouped by category
- **Careers**: `/careers` - Shows all published career opportunities

If no data exists in database, the views will fallback to hardcoded content for backward compatibility.

