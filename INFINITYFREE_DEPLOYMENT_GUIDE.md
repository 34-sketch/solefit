# InfinityFree Deployment Guide

## 🌐 How to Deploy Your Laravel Project to InfinityFree

This comprehensive guide will help you deploy your SOLEFIT Laravel application to InfinityFree hosting.

---

## ⚠️ Important Notes About InfinityFree

### Limitations:
- **Free hosting** with some restrictions
- **No SSH access** (manual file upload required)
- **PHP version** may be limited
- **Database** MySQL only (no PostgreSQL)
- **File upload** via FTP/File Manager
- **Cron jobs** limited or unavailable
- **Performance** may be slower than paid hosting

### Recommended For:
- ✅ Testing and development
- ✅ Portfolio projects
- ✅ Learning deployments
- ❌ Production applications (consider paid hosting)

---

## 📋 Prerequisites

Before starting, you need:

1. **InfinityFree Account**
   - Sign up at [infinityfree.net](https://infinityfree.net)
   - Create a free hosting account
   - Note your FTP credentials

2. **FTP Client**
   - Download [FileZilla](https://filezilla-project.org) (recommended)
   - Or use InfinityFree's File Manager

3. **Your Laravel Project**
   - All files ready
   - Database exported
   - `.env` configured

---

## 🚀 Step-by-Step Deployment

### Step 1: Prepare Your Laravel Project

#### 1.1 Optimize for Production

```bash
cd /Users/jansen/Desktop/Captone3/Capstone

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Generate optimized autoload files
composer install --optimize-autoloader --no-dev
```

#### 1.2 Update `.env` for Production

Create a production `.env` file:

```bash
# Copy example
cp .env .env.production

# Edit for production
nano .env.production
```

**Production `.env` settings:**

```env
APP_NAME="SOLEFIT"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.infinityfreeapp.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Disable features not supported on free hosting
MAIL_MAILER=log
```

**Important**: 
- Set `APP_DEBUG=false` for production
- Use InfinityFree's MySQL credentials
- Keep `QUEUE_CONNECTION=sync` (no queue workers)

---

### Step 2: Prepare Files for Upload

#### 2.1 Create Deployment Package

```bash
# Create a deployment folder
mkdir ~/Desktop/solefit-deploy

# Copy necessary files (excluding vendor and node_modules)
rsync -av --exclude='vendor' \
          --exclude='node_modules' \
          --exclude='.git' \
          --exclude='storage/logs/*' \
          --exclude='storage/framework/cache/*' \
          --exclude='storage/framework/sessions/*' \
          --exclude='storage/framework/views/*' \
          --exclude='database/database.sqlite' \
          /Users/jansen/Desktop/Captone3/Capstone/ \
          ~/Desktop/solefit-deploy/
```

#### 2.2 Install Dependencies Locally

```bash
cd ~/Desktop/solefit-deploy

# Install production dependencies
composer install --optimize-autoloader --no-dev

# If you have frontend assets
npm install
npm run build
```

---

### Step 3: Setup InfinityFree Account

#### 3.1 Create Hosting Account

1. Go to [InfinityFree Control Panel](https://app.infinityfree.com)
2. Click **"Create Account"**
3. Choose a subdomain or use your own domain
4. Wait for account activation (5-10 minutes)

#### 3.2 Get FTP Credentials

1. In Control Panel, click **"FTP Details"**
2. Note down:
   - **FTP Hostname**: `ftpupload.net` or similar
   - **FTP Username**: `if0_XXXXXXXX`
   - **FTP Password**: Your password
   - **FTP Port**: `21`

#### 3.3 Create MySQL Database

1. In Control Panel, click **"MySQL Databases"**
2. Click **"Create Database"**
3. Note down:
   - **Database Name**: `if0_XXXXXXXX_dbname`
   - **Database User**: `if0_XXXXXXXX_dbuser`
   - **Database Password**: Your password
   - **Database Host**: `sqlXXX.infinityfree.com`

---

### Step 4: Upload Files via FTP

#### 4.1 Connect with FileZilla

1. Open FileZilla
2. Enter credentials:
   - **Host**: `ftpupload.net`
   - **Username**: `if0_XXXXXXXX`
   - **Password**: Your password
   - **Port**: `21`
3. Click **"Quickconnect"**

#### 4.2 Understand Directory Structure

InfinityFree structure:
```
/
├── htdocs/              ← Your public files go here
│   ├── index.php
│   ├── css/
│   ├── js/
│   └── images/
└── (other folders)      ← Private files go here
```

#### 4.3 Upload Laravel Files

**Important**: Laravel has a special structure!

1. **Upload `public/` contents to `htdocs/`**:
   - Upload everything from `public/` folder to `htdocs/`
   - This includes `index.php`, `css/`, `js/`, etc.

2. **Upload Laravel app to parent directory**:
   - Create folder `laravel` in root (same level as `htdocs/`)
   - Upload all other Laravel files to `laravel/`:
     - `app/`
     - `bootstrap/`
     - `config/`
     - `database/`
     - `resources/`
     - `routes/`
     - `storage/`
     - `vendor/`
     - `artisan`
     - `composer.json`
     - etc.

**Final structure on server:**
```
/
├── htdocs/
│   ├── index.php        ← From public/
│   ├── css/             ← From public/css/
│   ├── js/              ← From public/js/
│   └── .htaccess        ← From public/
├── laravel/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   └── ...
└── .env                 ← Upload here
```

---

### Step 5: Configure Laravel for InfinityFree

#### 5.1 Update `index.php`

Edit `htdocs/index.php` to point to correct paths:

```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../laravel/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../laravel/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../laravel/bootstrap/app.php')
    ->handleRequest(Request::capture());
```

**Key changes:**
- Change `__DIR__.'/../storage'` to `__DIR__.'/../laravel/storage'`
- Change `__DIR__.'/../vendor'` to `__DIR__.'/../laravel/vendor'`
- Change `__DIR__.'/../bootstrap'` to `__DIR__.'/../laravel/bootstrap'`

#### 5.2 Update `.htaccess`

Create/update `htdocs/.htaccess`:

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

#### 5.3 Set Storage Permissions

Create `htdocs/fix-permissions.php`:

```php
<?php
// Fix storage permissions
$storagePath = __DIR__ . '/../laravel/storage';
$bootstrapCachePath = __DIR__ . '/../laravel/bootstrap/cache';

function setPermissions($path) {
    if (is_dir($path)) {
        chmod($path, 0755);
        $items = scandir($path);
        foreach ($items as $item) {
            if ($item != '.' && $item != '..') {
                setPermissions($path . '/' . $item);
            }
        }
    } else {
        chmod($path, 0644);
    }
}

setPermissions($storagePath);
setPermissions($bootstrapCachePath);

echo "Permissions fixed!";
?>
```

Visit: `https://yourdomain.infinityfreeapp.com/fix-permissions.php`

Then delete the file for security.

---

### Step 6: Setup Database

#### 6.1 Export Local Database

```bash
# Export from SQLite (if using SQLite locally)
sqlite3 database/database.sqlite .dump > database_export.sql

# Or export from MySQL
mysqldump -u root -p database_name > database_export.sql
```

#### 6.2 Import to InfinityFree

1. Go to InfinityFree Control Panel
2. Click **"MySQL Databases"**
3. Click **"phpMyAdmin"**
4. Select your database
5. Click **"Import"** tab
6. Choose your `database_export.sql` file
7. Click **"Go"**

**Note**: If file is too large, split it or use smaller chunks.

#### 6.3 Run Migrations (Alternative)

If you can't import SQL, create a temporary migration script:

Create `htdocs/migrate.php`:

```php
<?php
require __DIR__.'/../laravel/vendor/autoload.php';

$app = require_once __DIR__.'/../laravel/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$status = $kernel->handle(
    $input = new Symfony\Component\Console\Input\ArrayInput([
        'command' => 'migrate',
        '--force' => true,
    ]),
    new Symfony\Component\Console\Output\BufferedOutput
);

echo "Migrations completed with status: " . $status;
?>
```

Visit: `https://yourdomain.infinityfreeapp.com/migrate.php`

**Delete this file after use for security!**

---

### Step 7: Configure Environment

#### 7.1 Upload `.env` File

1. Upload your `.env.production` file
2. Rename it to `.env` on the server
3. Place it in the root directory (same level as `laravel/` folder)

#### 7.2 Generate Application Key

Create `htdocs/generate-key.php`:

```php
<?php
require __DIR__.'/../laravel/vendor/autoload.php';

$app = require_once __DIR__.'/../laravel/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->call('key:generate', ['--force' => true]);

echo "Application key generated!";
?>
```

Visit: `https://yourdomain.infinityfreeapp.com/generate-key.php`

**Delete this file after use!**

---

### Step 8: Test Your Deployment

#### 8.1 Check Homepage

Visit: `https://yourdomain.infinityfreeapp.com`

You should see your SOLEFIT homepage.

#### 8.2 Test Key Features

- [ ] Homepage loads
- [ ] Shop page works
- [ ] Product details load
- [ ] Login/Register works
- [ ] Admin panel accessible
- [ ] Database queries work
- [ ] Images display correctly
- [ ] CSS/JS loads properly

#### 8.3 Check for Errors

If you see errors:

1. Check `.env` configuration
2. Verify database credentials
3. Check file permissions
4. Review error logs in `storage/logs/`

---

## 🐛 Troubleshooting

### Issue: "500 Internal Server Error"

**Solutions**:
1. Check `.htaccess` file exists in `htdocs/`
2. Verify `index.php` paths are correct
3. Check storage permissions
4. Review `.env` configuration
5. Check error logs

### Issue: "Database Connection Failed"

**Solutions**:
1. Verify database credentials in `.env`
2. Check database host (use InfinityFree's host)
3. Ensure database exists
4. Test connection with phpMyAdmin

### Issue: "CSS/JS Not Loading"

**Solutions**:
1. Check `APP_URL` in `.env`
2. Verify files uploaded to `htdocs/`
3. Check file paths in views
4. Clear browser cache

### Issue: "Storage Permission Denied"

**Solutions**:
1. Run the fix-permissions.php script
2. Check storage folder exists
3. Verify folder structure

### Issue: "Page Not Found (404)"

**Solutions**:
1. Check `.htaccess` file
2. Verify mod_rewrite is enabled
3. Check route definitions
4. Clear route cache

---

## 🔒 Security Checklist

After deployment:

- [ ] Delete temporary PHP scripts (`migrate.php`, `generate-key.php`, etc.)
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Remove any test/debug routes
- [ ] Verify `.env` is not publicly accessible
- [ ] Check file permissions
- [ ] Enable HTTPS if available
- [ ] Change default passwords
- [ ] Review security headers

---

## 📊 Performance Optimization

### For InfinityFree:

1. **Enable Caching**:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. **Optimize Autoloader**:
```bash
composer install --optimize-autoloader --no-dev
```

3. **Minimize Database Queries**:
- Use eager loading
- Cache frequently accessed data
- Optimize queries

4. **Compress Assets**:
```bash
npm run build
```

5. **Use CDN for Assets**:
- Host images on external CDN
- Use CDN for Bootstrap, jQuery, etc.

---

## 🔄 Updating Your Application

### When You Make Changes:

1. **Update locally**
2. **Test thoroughly**
3. **Upload changed files via FTP**
4. **Clear caches**:
   - Visit: `yourdomain.com/clear-cache.php`
   - (Create this script temporarily)

```php
<?php
// clear-cache.php
require __DIR__.'/../laravel/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->call('cache:clear');
$kernel->call('config:clear');
$kernel->call('route:clear');
$kernel->call('view:clear');

echo "Caches cleared!";
?>
```

---

## 📝 Deployment Checklist

### Pre-Deployment:
- [ ] Test locally
- [ ] Optimize for production
- [ ] Export database
- [ ] Configure `.env` for production
- [ ] Install production dependencies

### During Deployment:
- [ ] Upload files to correct directories
- [ ] Update `index.php` paths
- [ ] Configure `.htaccess`
- [ ] Import database
- [ ] Upload `.env` file
- [ ] Generate application key
- [ ] Set permissions

### Post-Deployment:
- [ ] Test all features
- [ ] Check for errors
- [ ] Delete temporary scripts
- [ ] Verify security settings
- [ ] Monitor performance

---

## 🎯 Alternative: Better Hosting Options

If InfinityFree doesn't meet your needs, consider:

### Free Alternatives:
- **Heroku** (with free tier)
- **Railway** (free tier available)
- **Render** (free tier available)

### Paid Options (Recommended for Production):
- **DigitalOcean** ($5/month)
- **Vultr** ($5/month)
- **Linode** ($5/month)
- **AWS Lightsail** ($3.50/month)
- **Hostinger** ($2/month)

---

## 📞 Need Help?

### Resources:
- [InfinityFree Forum](https://forum.infinityfree.net)
- [Laravel Deployment Docs](https://laravel.com/docs/deployment)
- [FileZilla Documentation](https://wiki.filezilla-project.org)

### Common Issues:
- Check InfinityFree status page
- Review error logs
- Ask in InfinityFree forum
- Check Laravel documentation

---

## ✅ Success!

If everything works:
- ✅ Your site is live!
- ✅ Database is connected
- ✅ All features work
- ✅ Ready for users!

**Your SOLEFIT application is now deployed! 🎉**

---

**Last Updated**: May 7, 2026  
**Status**: ✅ Complete Guide  
**Difficulty**: Intermediate

**Note**: For production applications, consider paid hosting for better performance, support, and features.
