# Admin Panel Login Information

## Setup Instructions

### 1. Run Migrations (if not done already)

```powershell
# Make sure MySQL is running first!
php yii migrate
```

This will create the `user` table.

### 2. Create Admin User

Run this command to create the admin user:

```powershell
php yii create-admin-user
```

Or with a custom password:

```powershell
php yii create-admin-user "your-password-here"
```

### 3. Login Credentials

**Default Credentials:**
- **Username:** `admin`
- **Password:** `admin123`
- **Login URL:** `/admin/login` or `http://localhost/admin/login`

## Admin Panel Features

Once logged in, you can:

1. **Dashboard** - View statistics and quick actions
2. **Projects** - Add, edit, delete projects
   - `/admin/project/index` - List all projects
   - `/admin/project/create` - Create new project
   - `/admin/project/update?id=X` - Edit project
   - `/admin/project/delete?id=X` - Delete project

3. **Products** - Manage products
   - `/admin/product/index` - List all products
   - `/admin/product/create` - Create new product
   - `/admin/product/update?id=X` - Edit product
   - `/admin/product/delete?id=X` - Delete product

4. **Careers** - Manage career listings
   - `/admin/career/index` - List all careers
   - `/admin/career/create` - Create new career
   - `/admin/career/update?id=X` - Edit career
   - `/admin/career/delete?id=X` - Delete career

## Changing Password

To change the admin password, run:

```powershell
php yii create-admin-user "new-password-here"
```

This will update the existing admin user's password.

## Security Note

⚠️ **Important:** 
- Change the default password in production
- Keep your database credentials secure
- Use strong passwords
- Don't commit passwords to version control

## Troubleshooting

### Can't Login?
1. Make sure you ran migrations: `php yii migrate`
2. Make sure you created the admin user: `php yii create-admin-user`
3. Check database connection in `config/db.php`
4. Clear cache if needed

### Permission Denied?
- Make sure you're accessing `/admin/login` not `/admin`
- Check if user exists in database
- Verify password is correct

