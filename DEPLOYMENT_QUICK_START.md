# Deployment Quick Start Guide

## 🚀 Push to GitHub & Deploy to InfinityFree

This quick guide will help you deploy your SOLEFIT project in the fastest way possible.

---

## Part 1: Push to GitHub (5 minutes)

### Step 1: Check Git Status
```bash
cd /Users/jansen/Desktop/Captone3/Capstone
git status
```

### Step 2: Add & Commit All Changes
```bash
# Add all files
git add .

# Commit with message
git commit -m "Complete SOLEFIT e-commerce system with reports, UI enhancements, and search"
```

### Step 3: Create GitHub Repository
1. Go to [github.com](https://github.com)
2. Click **"+"** → **"New repository"**
3. Name: `solefit-ecommerce`
4. Click **"Create repository"**

### Step 4: Connect & Push
```bash
# Add remote (replace YOUR_USERNAME)
git remote add origin https://github.com/YOUR_USERNAME/solefit-ecommerce.git

# Push to GitHub
git branch -M main
git push -u origin main
```

✅ **Done! Your code is on GitHub!**

---

## Part 2: Deploy to InfinityFree (30 minutes)

### Step 1: Sign Up for InfinityFree
1. Go to [infinityfree.net](https://infinityfree.net)
2. Create account
3. Create hosting account
4. Wait 5-10 minutes for activation

### Step 2: Get Credentials
In InfinityFree Control Panel, note:
- **FTP Host**: `ftpupload.net`
- **FTP Username**: `if0_XXXXXXXX`
- **FTP Password**: Your password
- **MySQL Host**: `sqlXXX.infinityfree.com`
- **Database Name**: `if0_XXXXXXXX_dbname`
- **Database User**: `if0_XXXXXXXX_user`
- **Database Password**: Your password

### Step 3: Prepare Files
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

### Step 4: Update `.env` for Production
Create `.env.production`:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.infinityfreeapp.com

DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com
DB_DATABASE=if0_XXXXXXXX_dbname
DB_USERNAME=if0_XXXXXXXX_user
DB_PASSWORD=your_password

QUEUE_CONNECTION=sync
SESSION_DRIVER=file
```

### Step 5: Upload Files via FTP

**Using FileZilla:**

1. **Connect**:
   - Host: `ftpupload.net`
   - Username: `if0_XXXXXXXX`
   - Password: Your password
   - Port: `21`

2. **Upload Structure**:
   ```
   Server Structure:
   /
   ├── htdocs/              ← Upload public/* here
   │   ├── index.php
   │   ├── css/
   │   ├── js/
   │   └── .htaccess
   ├── laravel/             ← Upload everything else here
   │   ├── app/
   │   ├── bootstrap/
   │   ├── config/
   │   ├── database/
   │   ├── resources/
   │   ├── routes/
   │   ├── storage/
   │   ├── vendor/
   │   └── ...
   └── .env                 ← Upload .env.production as .env
   ```

3. **Upload Files**:
   - Upload `public/*` to `htdocs/`
   - Upload rest to `laravel/`
   - Upload `.env.production` as `.env` to root

### Step 6: Fix `index.php`

Edit `htdocs/index.php` (via File Manager or FTP):

Change paths from:
```php
require __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../bootstrap/app.php';
```

To:
```php
require __DIR__.'/../laravel/vendor/autoload.php';
require_once __DIR__.'/../laravel/bootstrap/app.php';
```

### Step 7: Import Database

1. Export local database:
```bash
php artisan db:seed  # If needed
mysqldump -u root -p database_name > database.sql
```

2. Import to InfinityFree:
   - Go to phpMyAdmin
   - Select your database
   - Click "Import"
   - Upload `database.sql`

### Step 8: Generate App Key

Create `htdocs/setup.php`:
```php
<?php
require __DIR__.'/../laravel/vendor/autoload.php';
$app = require_once __DIR__.'/../laravel/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

// Generate key
$kernel->call('key:generate', ['--force' => true]);
echo "Key generated!<br>";

// Run migrations
$kernel->call('migrate', ['--force' => true]);
echo "Migrations completed!<br>";

// Clear caches
$kernel->call('cache:clear');
$kernel->call('config:clear');
$kernel->call('route:clear');
$kernel->call('view:clear');
echo "Caches cleared!<br>";

echo "<br>Setup complete! Delete this file now.";
?>
```

Visit: `https://yourdomain.infinityfreeapp.com/setup.php`

**Delete `setup.php` after running!**

### Step 9: Test Your Site

Visit: `https://yourdomain.infinityfreeapp.com`

Test:
- [ ] Homepage loads
- [ ] Shop page works
- [ ] Login works
- [ ] Admin panel accessible
- [ ] Database queries work

✅ **Done! Your site is live!**

---

## 🐛 Quick Troubleshooting

### 500 Error?
- Check `.htaccess` exists in `htdocs/`
- Verify `index.php` paths
- Check `.env` configuration

### Database Error?
- Verify database credentials in `.env`
- Check database imported correctly
- Test with phpMyAdmin

### CSS Not Loading?
- Check `APP_URL` in `.env`
- Verify files in `htdocs/css/`
- Clear browser cache

---

## 📝 Quick Commands Reference

### GitHub:
```bash
# Check status
git status

# Add & commit
git add .
git commit -m "Your message"

# Push
git push

# Pull latest
git pull
```

### Laravel:
```bash
# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📚 Full Documentation

For detailed guides, see:
- **`GITHUB_DEPLOYMENT_GUIDE.md`** - Complete GitHub guide
- **`INFINITYFREE_DEPLOYMENT_GUIDE.md`** - Complete hosting guide

---

## ✅ Deployment Checklist

### GitHub:
- [ ] Code committed
- [ ] Repository created
- [ ] Code pushed
- [ ] Repository is public/private as desired

### InfinityFree:
- [ ] Account created
- [ ] FTP credentials obtained
- [ ] Database created
- [ ] Files uploaded correctly
- [ ] `.env` configured
- [ ] `index.php` updated
- [ ] Database imported
- [ ] App key generated
- [ ] Site tested
- [ ] Setup scripts deleted

---

## 🎉 Success!

Your SOLEFIT e-commerce system is now:
- ✅ Backed up on GitHub
- ✅ Live on the internet
- ✅ Ready for users!

**Share your site**: `https://yourdomain.infinityfreeapp.com`

---

## 🚀 Next Steps

1. **Test thoroughly** on live site
2. **Monitor for errors** in first few days
3. **Collect user feedback**
4. **Consider upgrading** to paid hosting for production
5. **Keep GitHub updated** with changes

---

**Estimated Time**: 
- GitHub: 5 minutes
- InfinityFree: 30 minutes
- **Total: ~35 minutes**

**Difficulty**: Beginner-Intermediate

---

**Last Updated**: May 7, 2026  
**Status**: ✅ Ready to Deploy!
