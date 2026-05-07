# SOLEFIT - E-Commerce & Inventory Management System

## 🎯 Project Overview

SOLEFIT is a complete web-based shopping and stock management system built with Laravel, featuring:

- **Customer Shopping Experience**: Browse products, add to cart, checkout with multiple payment options
- **Real-Time Order Tracking**: Live order status updates with notifications
- **Inventory Management**: FIFO-based stock tracking with automatic deductions
- **Role-Based Access**: Admin, Staff, and Customer roles with appropriate permissions
- **Payment Integration**: Stripe and PayPal support (sandbox ready)
- **Responsive Design**: Mobile-first UI matching the provided reference design
- **Security**: CIA Triad implementation (Confidentiality, Integrity, Availability)

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- MySQL or SQLite
- Node.js & NPM

### Installation

```bash
# 1. Navigate to project directory
cd Capstone

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Setup environment
cp .env.example .env
php artisan key:generate

# 5. Configure database in .env
# For SQLite (default):
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/Capstone/database/database.sqlite

# For MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solefit
DB_USERNAME=root
DB_PASSWORD=

# 6. Run migrations and seed data
php artisan migrate:fresh --seed

# 7. Build assets
npm run build

# 8. Start server
php artisan serve
```

Visit: **http://localhost:8000**

## 👥 Test Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@solefit.com | password |
| Staff | staff@solefit.com | password |
| Customer | customer@solefit.com | password |

## 📋 Features Implemented

### ✅ Customer Features
- [x] Homepage with hero section and featured products
- [x] Product catalog with advanced filtering
- [x] Product detail pages
- [x] Shopping cart management
- [x] Secure checkout process
- [x] Multiple payment methods (Stripe, PayPal, Cash)
- [x] Order history and tracking
- [x] Real-time notifications

### ✅ Staff Features
- [x] Order management dashboard
- [x] Order status updates
- [x] Customer notifications on status changes
- [x] Order search and filtering

### ✅ Admin Features
- [x] Complete dashboard with statistics
- [x] Product management (CRUD)
- [x] Inventory tracking
- [x] Stock management with FIFO logging
- [x] Sales reports
- [x] User management capabilities

### ✅ Technical Features
- [x] Role-based access control
- [x] FIFO inventory system
- [x] Automatic stock deduction
- [x] Payment gateway integration
- [x] Input validation & CSRF protection
- [x] Password hashing
- [x] Database transactions
- [x] Error handling
- [x] Responsive design

## 🗄️ Database Schema

### Tables
1. **roles** - User roles (Admin, Staff, Customer)
2. **users** - User accounts with role assignment
3. **categories** - Product categories
4. **products** - Product catalog with stock tracking
5. **orders** - Customer orders with status tracking
6. **order_items** - Order line items
7. **payments** - Payment records and transactions
8. **inventory_logs** - FIFO stock movement tracking
9. **notifications** - User notifications
10. **cart_items** - Shopping cart items

## 🎨 Design System

The UI follows the reference design with:
- **Brand**: SOLEFIT
- **Colors**: Dark theme (#0c0c0c) with accent (#ff3d00)
- **Typography**: Inter font family
- **Components**: Matching reference cards, buttons, forms
- **Responsive**: Mobile-first approach

## 🔐 Security Implementation (CIA Triad)

### Confidentiality
- Password hashing with bcrypt
- Secure authentication system
- Protected routes with middleware
- HTTPS ready

### Integrity
- Input validation on all forms
- CSRF protection
- Database transactions
- Foreign key constraints
- Stock validation before purchase

### Availability
- Error handling throughout
- Database indexing
- Proper logging
- Stock availability checks

## 💳 Payment Gateway Setup

### Stripe Integration

1. **Get API Keys**
   - Sign up at [stripe.com](https://stripe.com)
   - Get test keys from Dashboard

2. **Configure Environment**
   ```env
   STRIPE_KEY=pk_test_your_key
   STRIPE_SECRET=sk_test_your_secret
   ```

3. **Add to config/services.php**
   ```php
   'stripe' => [
       'key' => env('STRIPE_KEY'),
       'secret' => env('STRIPE_SECRET'),
   ],
   ```

4. **Install Stripe SDK**
   ```bash
   composer require stripe/stripe-php
   ```

5. **Test Card Numbers**
   - Success: 4242 4242 4242 4242
   - Decline: 4000 0000 0000 0002

### PayPal Integration (Ready for Implementation)

The PayPal controller and views are ready. To complete:

1. Install PayPal SDK
2. Get API credentials
3. Update PaymentController@paypal method
4. Configure webhook endpoints

## 📱 API Routes

### Public
- `GET /` - Homepage
- `GET /shop` - Product listing
- `GET /shop/{slug}` - Product details

### Authenticated
- `GET /cart` - Shopping cart
- `POST /cart/add/{product}` - Add to cart
- `GET /checkout` - Checkout page
- `POST /checkout` - Process order
- `GET /orders` - Order history
- `GET /orders/{order}` - Order details

### Admin
- `GET /admin/dashboard` - Dashboard
- `GET /admin/products` - Product management
- `GET /admin/orders` - Order management

## 🔄 Order Status Flow

```
pending → paid → processing → shipped → completed
                    ↓
                cancelled
```

## 📊 Inventory System

### FIFO (First-In-First-Out) Logic

The system tracks all stock movements:
- **Stock In**: When products are added/restocked
- **Stock Out**: When orders are placed
- **Adjustments**: Manual stock corrections

Each movement is logged with:
- Product ID
- User ID (who made the change)
- Order ID (if related to an order)
- Quantity changed
- Stock before/after
- Timestamp and notes

## 🧪 Testing Workflow

1. **Customer Flow**
   ```
   Login → Browse Shop → Add to Cart → Checkout → Pay → Track Order
   ```

2. **Staff Flow**
   ```
   Login → View Orders → Update Status → Customer Notified
   ```

3. **Admin Flow**
   ```
   Login → Dashboard → Manage Products → View Reports → Manage Inventory
   ```

## 📁 Project Structure

```
Capstone/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ShopController.php
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── OrderController.php
│   │   │   ├── PaymentController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── ProductController.php
│   │   │       └── OrderController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── StaffMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Payment.php
│   │   ├── InventoryLog.php
│   │   ├── Notification.php
│   │   └── CartItem.php
│   └── Policies/
│       ├── OrderPolicy.php
│       └── CartItemPolicy.php
├── database/
│   ├── migrations/ (9 migration files)
│   └── seeders/ (4 seeder files)
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── store.blade.php
│       │   └── admin.blade.php
│       ├── store/
│       │   ├── home.blade.php
│       │   ├── shop.blade.php
│       │   ├── product.blade.php
│       │   ├── cart.blade.php
│       │   ├── checkout.blade.php
│       │   ├── orders.blade.php
│       │   ├── order-show.blade.php
│       │   ├── order-success.blade.php
│       │   ├── payment-stripe.blade.php
│       │   └── payment-paypal.blade.php
│       └── admin/
│           └── dashboard.blade.php
└── routes/
    └── web.php
```

## 🐛 Troubleshooting

### Common Issues

**Issue**: Migration fails
```bash
# Solution: Check database connection
php artisan config:clear
php artisan migrate:fresh --seed
```

**Issue**: Products not showing
```bash
# Solution: Reseed database
php artisan db:seed --class=ProductSeeder
```

**Issue**: Cart count not updating
```bash
# Solution: Clear cache
php artisan cache:clear
php artisan view:clear
```

**Issue**: Stripe payment fails
- Verify API keys in `.env`
- Use test card: 4242 4242 4242 4242
- Check Stripe dashboard for errors

## 🚧 Future Enhancements

- [ ] Product image upload functionality
- [ ] Complete PayPal integration
- [ ] Email notifications
- [ ] Advanced reporting dashboard
- [ ] Product reviews and ratings
- [ ] Wishlist feature
- [ ] Order tracking page with timeline
- [ ] Invoice PDF generation
- [ ] Export reports to Excel/CSV
- [ ] Advanced search with filters
- [ ] Multi-currency support
- [ ] Discount codes/coupons
- [ ] Product variants (sizes, colors)
- [ ] Customer reviews
- [ ] Live chat support

## 📝 Notes

- All product images use Unsplash URLs (placeholder images)
- Payment gateways are in sandbox/test mode
- Default shipping fee: ₱150.00
- Tax rate: 12%
- Low stock threshold: 10 units

## 📄 License

This project is built for educational purposes as part of a capstone project.

## 👨‍💻 Development

Built with:
- Laravel 11
- PHP 8.2
- Bootstrap 5.3
- Font Awesome 6.4
- Inter Font Family

---

**SOLEFIT** - Step into Style and Comfort
