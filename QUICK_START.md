# 🚀 SOLEFIT - Quick Start Guide

## ⚡ 5-Minute Setup

### Step 1: Install Dependencies
```bash
cd Capstone
composer install
npm install
```

### Step 2: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 3: Database Setup (SQLite - Easiest)
The project is already configured for SQLite. Just run:
```bash
php artisan migrate:fresh --seed
```

### Step 4: Build & Run
```bash
npm run build
php artisan serve
```

**Done!** Visit: http://localhost:8000

---

## 🔑 Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@solefit.com | password |
| **Staff** | staff@solefit.com | password |
| **Customer** | customer@solefit.com | password |

---

## 🎯 Quick Test Workflow

### As Customer:
1. Login with `customer@solefit.com`
2. Browse Shop → Add products to cart
3. Checkout → Fill shipping info
4. Select "Cash on Delivery"
5. Place Order → View order details

### As Staff:
1. Login with `staff@solefit.com`
2. Go to Staff Panel
3. View orders → Update order status
4. Customer receives notification

### As Admin:
1. Login with `admin@solefit.com`
2. View Dashboard statistics
3. Manage Products → Add/Edit/Delete
4. View all orders and reports

---

## 📦 What's Included

### ✅ Complete Features:
- Homepage with featured products
- Product catalog with filters
- Shopping cart
- Checkout process
- Order management
- Payment integration (Stripe ready)
- Admin dashboard
- Product management
- Inventory tracking (FIFO)
- Real-time notifications
- Role-based access control

### 📊 Sample Data:
- 3 User roles (Admin, Staff, Customer)
- 3 Test users
- 5 Product categories
- 12 Sample products with images
- All products have stock

---

## 🔧 Configuration Options

### Use MySQL Instead of SQLite:
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solefit
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run:
```bash
php artisan migrate:fresh --seed
```

### Enable Stripe Payments:
1. Get API keys from [stripe.com](https://stripe.com)
2. Add to `.env`:
```env
STRIPE_KEY=pk_test_your_key
STRIPE_SECRET=sk_test_your_secret
```
3. Add to `config/services.php`:
```php
'stripe' => [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
],
```
4. Install Stripe SDK:
```bash
composer require stripe/stripe-php
```

---

## 🎨 Design System

The UI matches the reference design with:
- **Brand**: SOLEFIT
- **Theme**: Dark (#0c0c0c background)
- **Accent**: Orange-Red (#ff3d00)
- **Font**: Inter
- **Fully Responsive**: Mobile-first design

---

## 📱 Key Pages

### Public:
- `/` - Homepage with hero & featured products
- `/shop` - Product catalog with filters
- `/shop/{slug}` - Product details

### Customer (Auth Required):
- `/cart` - Shopping cart
- `/checkout` - Checkout page
- `/orders` - Order history
- `/orders/{id}` - Order details

### Admin (Admin Only):
- `/admin/dashboard` - Statistics & reports
- `/admin/products` - Product management
- `/admin/orders` - Order management

### Staff (Staff/Admin):
- `/admin/orders` - View & update orders

---

## 🐛 Common Issues & Fixes

### Issue: "Class not found"
```bash
composer dump-autoload
```

### Issue: "Permission denied" on storage
```bash
chmod -R 775 storage bootstrap/cache
```

### Issue: Products not showing
```bash
php artisan db:seed --class=ProductSeeder
```

### Issue: Styles not loading
```bash
npm run build
php artisan view:clear
```

---

## 📚 Project Structure

```
Capstone/
├── app/
│   ├── Http/Controllers/     # All controllers
│   ├── Models/               # Eloquent models
│   ├── Policies/             # Authorization policies
│   └── Http/Middleware/      # Custom middleware
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Sample data
├── resources/views/
│   ├── layouts/              # Layout templates
│   ├── store/                # Customer views
│   └── admin/                # Admin views
└── routes/
    └── web.php               # All routes
```

---

## 🔐 Security Features

✅ Password hashing (bcrypt)
✅ CSRF protection
✅ Input validation
✅ SQL injection prevention
✅ XSS protection
✅ Role-based access control
✅ Secure authentication
✅ Database transactions

---

## 📈 Next Steps

After setup, you can:
1. Customize product images
2. Add more categories
3. Configure email notifications
4. Set up Stripe payments
5. Add more products
6. Customize branding
7. Deploy to production

---

## 💡 Tips

- **Test Payments**: Use Stripe test card `4242 4242 4242 4242`
- **Low Stock Alert**: Products with stock < 10 show warning
- **Featured Products**: Toggle in admin to show on homepage
- **Order Status**: Updates trigger customer notifications
- **Inventory Logs**: All stock changes are tracked

---

## 📞 Support

Check these files for detailed information:
- `README.md` - Complete documentation
- `SETUP_INSTRUCTIONS.md` - Detailed setup guide
- `ARCHITECTURE.md` - System architecture (if exists)

---

## ✨ Features Highlight

### Customer Experience:
- Clean, modern UI
- Easy product browsing
- Quick add to cart
- Secure checkout
- Order tracking

### Admin Power:
- Real-time dashboard
- Easy product management
- Order status updates
- Inventory tracking
- Sales reports

### Technical Excellence:
- Laravel 11
- Bootstrap 5
- FIFO inventory
- Payment integration
- Role-based security

---

**SOLEFIT** - Step into Style and Comfort 👟

Built with ❤️ using Laravel
