# Server Run Commands

## Quick Start Commands

### Windows

**Option 1: Using Yii Console (Recommended)**
```cmd
php yii serve
```

**Option 2: Double-click script**
```
run-server.bat
```

**Option 3: PHP Built-in Server**
```cmd
cd public_html
php -S localhost:8080
```

### Linux/Mac

**Option 1: Using Yii Console (Recommended)**
```bash
php yii serve
```

**Option 2: Run script**
```bash
chmod +x run-server.sh
./run-server.sh
```

**Option 3: PHP Built-in Server**
```bash
cd public_html
php -S localhost:8080
```

## Server Configuration

### Default Settings
- **Host**: localhost
- **Port**: 8080
- **URL**: http://localhost:8080

### Custom Port

**Using Yii Console:**
```bash
php yii serve --port=8000
```

**Using PHP Built-in Server:**
```bash
cd public_html
php -S localhost:8000
```

### Custom Host and Port

**Using Yii Console:**
```bash
php yii serve localhost 8000
```

**Using PHP Built-in Server:**
```bash
cd public_html
php -S 0.0.0.0:8000
```

## Accessing the Application

Once the server is running, access the application at:
- **Homepage**: http://localhost:8080
- **About Us**: http://localhost:8080/aboutus
- **Products**: http://localhost:8080/our-products
- **Projects**: http://localhost:8080/projects
- **Contact**: http://localhost:8080/contactus
- **Careers**: http://localhost:8080/careers
- **Divisions**: http://localhost:8080/our-division

## Stopping the Server

Press `Ctrl + C` in the terminal where the server is running.

## Troubleshooting

### Port Already in Use
If port 8080 is already in use, use a different port:
```bash
php yii serve --port=8081
```

### Permission Denied
Make sure `runtime/` and `public_html/assets/` directories are writable.

### Database Connection Error
Check `config/db.php` and ensure MySQL is running and credentials are correct.

