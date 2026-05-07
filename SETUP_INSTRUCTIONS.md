# SOLEFIT E-Commerce System - Setup Instructions

## Overview
This is a complete e-commerce and inventory management system built with Laravel, featuring:
- Role-based access control (Admin, Staff, Customer)
- Product catalog with categories and filtering
- Shopping cart and checkout
- Payment gateway integration (Stripe/PayPal)
- Real-time order tracking
- Inventory management with FIFO logging
- Responsive UI based on the provided reference design

## System Requirements
- PHP 8.2+
- Composer
- MySQL/SQLite
- Node.js & NPM

## Installation Steps

### 1. Install Dependencies
```bash
cd Capstone
composer install
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solefit
DB_USERNAME=root
DB_PASSWORD=
```

Or use SQLite (already configured):
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/Capstone/database/database.sqlite
```

### 4. Configure Stripe (Optional)
Add to `.env`:
```env
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
```

Add to `config/services.php`:
```php
'stripe' => [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
],
```

### 5. Run Migrations and Seeders
```bash
php artisan migrate:fresh --seed
```

This will create:
- **Admin User**: admin@solefit.com / password
- **Staff User**: staff@solefit.com / password
- **Customer User**: customer@solefit.com / password
- 5 Categories
- 12 Sample Products

### 6. Install Stripe PHP SDK (if using Stripe)
```bash
composer require stripe/stripe-php
```

### 7. Build Assets
```bash
npm run build
```

### 8. Start Development Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## User Roles & Access

### Customer (role_id: 3)
- Browse products
- Add to cart
- Checkout and place orders
- Track order status
- Receive notifications

### Staff (role_id: 2)
- View all orders
- Update order status
- Monitor inventory

### Admin (role_id: 1)
- Full system access
- Manage products
- Manage inventory
- View reports
- Manage users

## Key Features Implemented

### 1. Homepage (/)
- Hero section with "SOLEFIT" branding
- Featured products (8 products with is_featured = true)
- Only shows products with stock > 0
- Features section (Fast Delivery, Authentic Products, 24/7 Support)

### 2. Shop Page (/shop)
- Product grid with pagination
- Advanced filters:
  - Search by name/description/brand
  - Category filter
  - Brand filter
  - Price range (min/max)
  - Sort options (newest, price, name)
- Only shows products with stock > 0

### 3. Product Detail Page (/shop/{slug})
- Full product information
- Stock availability check
- Add to cart functionality
- Related products
- Quantity selector

### 4. Shopping Cart (/cart)
- View cart items
- Update quantities
- Remove items
- Clear cart
- Real-time subtotal calculation

### 5. Checkout (/checkout)
- Shipping information form
- Order summary
- Payment method selection (Stripe/PayPal/Cash)
- Stock validation before order creation

### 6. Order Management
- Order history for customers
- Order details with status tracking
- Real-time status updates
- Notifications on status changes

### 7. Payment Integration
- Stripe Checkout integration
- PayPal placeholder (ready for implementation)
- Cash on Delivery option
- Secure transaction handling

### 8. Admin Dashboard (/admin/dashboard)
- Sales statistics
- Recent orders
- Top products
- Low stock alerts
- Revenue tracking

### 9. Product Management (/admin/products)
- Create/Edit/Delete products
- Stock management
- Featured product toggle
- Category assignment
- Automatic inventory logging

### 10. Order Management (/admin/orders)
- View all orders
- Filter by status
- Search orders
- Update order status
- Automatic customer notifications

### 11. Inventory System
- FIFO stock tracking
- Automatic stock deduction on purchase
- Inventory logs for all stock changes
- Low stock alerts

### 12. Security (CIA Triad)
- **Confidentiality**: Password hashing, secure authentication
- **Integrity**: Input validation, CSRF protection, database transactions
- **Availability**: Error handling, stock validation, proper indexing

## Database Schema

### Tables Created:
1. `roles` - User roles (Admin, Staff, Customer)
2. `users` - User accounts with role_id
3. `categories` - Product categories
4. `products` - Product catalog
5. `orders` - Customer orders
6. `order_items` - Order line items
7. `payments` - Payment records
8. `inventory_logs` - Stock movement tracking (FIFO)
9. `notifications` - User notifications
10. `cart_items` - Shopping cart

## API Endpoints

### Public Routes
- `GET /` - Homepage
- `GET /shop` - Shop page
- `GET /shop/{slug}` - Product details

### Authenticated Routes
- `GET /cart` - View cart
- `POST /cart/add/{product}` - Add to cart
- `PATCH /cart/{cartItem}` - Update cart item
- `DELETE /cart/{cartItem}` - Remove from cart
- `GET /checkout` - Checkout page
- `POST /checkout` - Process order
- `GET /orders` - Order history
- `GET /orders/{order}` - Order details

### Admin Routes
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/products` - Product list
- `POST /admin/products` - Create product
- `PUT /admin/products/{product}` - Update product
- `DELETE /admin/products/{product}` - Delete product

### Staff Routes
- `GET /admin/orders` - Order list
- `GET /admin/orders/{order}` - Order details
- `PATCH /admin/orders/{order}/status` - Update order status

## Design System

The UI follows the reference design with:
- **Colors**: Dark theme (#0c0c0c background, #ff3d00 accent)
- **Typography**: Inter font family
- **Components**: Cards, buttons, forms matching reference
- **Responsive**: Mobile-first design
- **Branding**: SOLEFIT throughout

## Real-Time Features

### Implemented:
- Cart count updates
- Order status notifications
- Stock availability checks

### Ready for Enhancement:
- Livewire components for real-time cart updates
- WebSocket integration for live order tracking
- Push notifications

## Payment Gateway Setup

### Stripe (Recommended)
1. Create account at stripe.com
2. Get API keys from Dashboard
3. Add to `.env` file
4. Test with card: 4242 4242 4242 4242

### PayPal
1. Create developer account
2. Get client ID and secret
3. Implement PayPal SDK
4. Update PaymentController

## Testing

### Test Accounts:
```
Admin:
Email: admin@solefit.com
Password: password

Staff:
Email: staff@solefit.com
Password: password

Customer:
Email: customer@solefit.com
Password: password
```

### Test Workflow:
1. Login as customer
2. Browse shop
3. Add products to cart
4. Proceed to checkout
5. Complete order
6. Login as staff to update order status
7. Check notifications

## Troubleshooting

### Issue: Migration fails
**Solution**: Check database connection in `.env`

### Issue: Products not showing
**Solution**: Run `php artisan db:seed --class=ProductSeeder`

### Issue: Cart count not updating
**Solution**: Clear cache with `php artisan cache:clear`

### Issue: Stripe payment fails
**Solution**: Verify API keys and use test card numbers

## Next Steps

### Recommended Enhancements:
1. Add product images upload functionality
2. Implement PayPal integration
3. Add email notifications
4. Create admin reports page
5. Add product reviews
6. Implement wishlist feature
7. Add order tracking page
8. Create invoice generation
9. Add export functionality for reports
10. Implement advanced search with Algolia/Meilisearch

## File Structure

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
│   ├── migrations/
│   │   ├── 2025_01_01_000001_create_roles_table.php
│   │   ├── 2025_01_01_000002_create_categories_table.php
│   │   ├── 2025_01_01_000003_create_products_table.php
│   │   ├── 2025_01_01_000004_create_orders_table.php
│   │   ├── 2025_01_01_000005_create_order_items_table.php
│   │   ├── 2025_01_01_000006_create_payments_table.php
│   │   ├── 2025_01_01_000007_create_inventory_logs_table.php
│   │   ├── 2025_01_01_000008_create_notifications_table.php
│   │   └── 2025_01_01_000009_create_cart_items_table.php
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       ├── CategorySeeder.php
│       └── ProductSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── store.blade.php
│       ├── store/
│       │   ├── home.blade.php
│       │   ├── shop.blade.php
│       │   └── product.blade.php
│       └── admin/
│           └── (admin views)
└── routes/
    └── web.php
```

## Support

For issues or questions:
1. Check Laravel documentation: https://laravel.com/docs
2. Review this setup guide
3. Check error logs in `storage/logs/`

## License

This project is built for educational purposes as part of a capstone project.
