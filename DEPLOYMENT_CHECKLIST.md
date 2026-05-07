# 🚀 SOLEFIT Deployment Checklist

## Pre-Deployment Checklist

### ✅ Local Development Setup
- [ ] Run `composer install`
- [ ] Run `npm install`
- [ ] Copy `.env.example` to `.env`
- [ ] Run `php artisan key:generate`
- [ ] Configure database in `.env`
- [ ] Run `php artisan migrate:fresh --seed`
- [ ] Run `npm run build`
- [ ] Test all features locally

### ✅ Environment Configuration
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set proper `APP_URL`
- [ ] Configure database credentials
- [ ] Set up mail configuration (optional)
- [ ] Add Stripe keys (if using Stripe)

### ✅ Security Checks
- [ ] All passwords are hashed
- [ ] CSRF protection enabled
- [ ] Input validation on all forms
- [ ] SQL injection prevention (using Eloquent)
- [ ] XSS protection (Blade escaping)
- [ ] HTTPS configured (production)

### ✅ Database
- [ ] Backup existing data (if any)
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Seed initial data: `php artisan db:seed --force`
- [ ] Verify all tables created
- [ ] Test database connections

### ✅ File Permissions
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
```

### ✅ Optimization
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
npm run build
```

### ✅ Testing
- [ ] Test user registration
- [ ] Test user login
- [ ] Test product browsing
- [ ] Test add to cart
- [ ] Test checkout process
- [ ] Test order placement
- [ ] Test admin dashboard
- [ ] Test product management
- [ ] Test order management
- [ ] Test payment gateway (if configured)

---

## Production Deployment Steps

### Option 1: Shared Hosting (cPanel)

1. **Upload Files**
   - Upload all files except `node_modules` and `vendor`
   - Upload to `public_html` or subdirectory

2. **Install Dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

3. **Configure Environment**
   - Rename `.env.example` to `.env`
   - Update all environment variables
   - Run `php artisan key:generate`

4. **Setup Database**
   - Create MySQL database in cPanel
   - Update `.env` with database credentials
   - Run migrations via SSH or cPanel terminal

5. **Configure Document Root**
   - Point domain to `/public` folder
   - Or move contents of `/public` to root

6. **Set Permissions**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

7. **Optimize**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

### Option 2: VPS (DigitalOcean, AWS, etc.)

1. **Server Setup**
   ```bash
   # Update system
   sudo apt update && sudo apt upgrade -y
   
   # Install PHP 8.2
   sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip
   
   # Install Composer
   curl -sS https://getcomposer.org/installer | php
   sudo mv composer.phar /usr/local/bin/composer
   
   # Install Node.js
   curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
   sudo apt install -y nodejs
   
   # Install Nginx
   sudo apt install nginx
   
   # Install MySQL
   sudo apt install mysql-server
   ```

2. **Clone Repository**
   ```bash
   cd /var/www
   git clone your-repo-url solefit
   cd solefit
   ```

3. **Install Dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install
   npm run build
   ```

4. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   # Edit .env with your settings
   ```

5. **Setup Database**
   ```bash
   mysql -u root -p
   CREATE DATABASE solefit;
   CREATE USER 'solefit'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON solefit.* TO 'solefit'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   
   php artisan migrate --force
   php artisan db:seed --force
   ```

6. **Configure Nginx**
   ```nginx
   server {
       listen 80;
       server_name yourdomain.com;
       root /var/www/solefit/public;
   
       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";
   
       index index.php;
   
       charset utf-8;
   
       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }
   
       location = /favicon.ico { access_log off; log_not_found off; }
       location = /robots.txt  { access_log off; log_not_found off; }
   
       error_page 404 /index.php;
   
       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }
   
       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

7. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/solefit
   sudo chmod -R 775 /var/www/solefit/storage
   sudo chmod -R 775 /var/www/solefit/bootstrap/cache
   ```

8. **Enable SSL (Let's Encrypt)**
   ```bash
   sudo apt install certbot python3-certbot-nginx
   sudo certbot --nginx -d yourdomain.com
   ```

9. **Optimize**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

10. **Setup Supervisor (for queues - optional)**
    ```bash
    sudo apt install supervisor
    sudo nano /etc/supervisor/conf.d/solefit.conf
    ```
    
    Add:
    ```ini
    [program:solefit-worker]
    process_name=%(program_name)s_%(process_num)02d
    command=php /var/www/solefit/artisan queue:work --sleep=3 --tries=3
    autostart=true
    autorestart=true
    user=www-data
    numprocs=1
    redirect_stderr=true
    stdout_logfile=/var/www/solefit/storage/logs/worker.log
    ```
    
    ```bash
    sudo supervisorctl reread
    sudo supervisorctl update
    sudo supervisorctl start solefit-worker:*
    ```

---

## Post-Deployment Verification

### ✅ Functionality Tests
- [ ] Homepage loads correctly
- [ ] Products display with images
- [ ] Search and filters work
- [ ] Cart functionality works
- [ ] Checkout process completes
- [ ] Orders are created
- [ ] Admin dashboard accessible
- [ ] Product management works
- [ ] Order management works
- [ ] Notifications work

### ✅ Performance Tests
- [ ] Page load times < 3 seconds
- [ ] Images load properly
- [ ] No console errors
- [ ] Mobile responsive
- [ ] Database queries optimized

### ✅ Security Tests
- [ ] HTTPS enabled
- [ ] Admin routes protected
- [ ] CSRF tokens working
- [ ] SQL injection prevented
- [ ] XSS protection active
- [ ] Password hashing working

---

## Maintenance Tasks

### Daily
- [ ] Check error logs: `storage/logs/laravel.log`
- [ ] Monitor order processing
- [ ] Check payment transactions

### Weekly
- [ ] Database backup
- [ ] Update low stock products
- [ ] Review customer feedback
- [ ] Check system performance

### Monthly
- [ ] Update dependencies: `composer update`
- [ ] Security patches
- [ ] Performance optimization
- [ ] Database optimization: `php artisan optimize`

---

## Backup Strategy

### Database Backup
```bash
# Manual backup
mysqldump -u username -p solefit > backup_$(date +%Y%m%d).sql

# Automated daily backup (cron)
0 2 * * * mysqldump -u username -p'password' solefit > /backups/solefit_$(date +\%Y\%m\%d).sql
```

### File Backup
```bash
# Backup entire application
tar -czf solefit_backup_$(date +%Y%m%d).tar.gz /var/www/solefit

# Backup only storage and uploads
tar -czf solefit_storage_$(date +%Y%m%d).tar.gz /var/www/solefit/storage
```

---

## Rollback Plan

If deployment fails:

1. **Restore Database**
   ```bash
   mysql -u username -p solefit < backup_YYYYMMDD.sql
   ```

2. **Restore Files**
   ```bash
   tar -xzf solefit_backup_YYYYMMDD.tar.gz -C /var/www/
   ```

3. **Clear Caches**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

4. **Restart Services**
   ```bash
   sudo systemctl restart nginx
   sudo systemctl restart php8.2-fpm
   ```

---

## Monitoring

### Log Files to Monitor
- `storage/logs/laravel.log` - Application errors
- `/var/log/nginx/error.log` - Nginx errors
- `/var/log/nginx/access.log` - Access logs

### Key Metrics
- Response time
- Error rate
- Order completion rate
- Payment success rate
- User registration rate

---

## Support Contacts

### Technical Issues
- Laravel Documentation: https://laravel.com/docs
- Stack Overflow: https://stackoverflow.com/questions/tagged/laravel

### Payment Gateway
- Stripe Support: https://support.stripe.com
- PayPal Support: https://www.paypal.com/support

---

## Emergency Procedures

### Site Down
1. Check server status
2. Check Nginx/Apache status
3. Check PHP-FPM status
4. Check database connection
5. Review error logs
6. Contact hosting support

### Database Issues
1. Check database connection
2. Verify credentials
3. Check disk space
4. Restart MySQL service
5. Restore from backup if needed

### Payment Issues
1. Check payment gateway status
2. Verify API keys
3. Check webhook endpoints
4. Review payment logs
5. Contact gateway support

---

**Deployment Status: Ready for Production** ✅

Follow this checklist step-by-step for a successful deployment.
