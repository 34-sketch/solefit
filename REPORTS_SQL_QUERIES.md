# Reports Dashboard - SQL Queries Reference

This document provides the raw SQL queries used in the Reports Dashboard for reference and debugging.

---

## 1. Sales Overview Query

**Purpose**: Get daily sales totals for the last 30 days

**Laravel Query**:
```php
Order::select(
    DB::raw('DATE(created_at) as date'),
    DB::raw('SUM(total) as total_sales')
)
->where('created_at', '>=', $startDate)
->where('created_at', '<=', $endDate)
->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
->groupBy('date')
->orderBy('date', 'asc')
->get();
```

**Raw SQL**:
```sql
SELECT 
    DATE(created_at) as date,
    SUM(total) as total_sales
FROM orders
WHERE created_at >= '2026-04-08 00:00:00'
  AND created_at <= '2026-05-07 23:59:59'
  AND status IN ('paid', 'processing', 'shipped', 'completed')
GROUP BY DATE(created_at)
ORDER BY date ASC;
```

**Expected Output**:
```
+------------+-------------+
| date       | total_sales |
+------------+-------------+
| 2026-04-08 |      450.00 |
| 2026-04-09 |      320.50 |
| 2026-04-10 |      780.25 |
| ...        |         ... |
+------------+-------------+
```

---

## 2. Orders by Status Query

**Purpose**: Count orders grouped by their current status

**Laravel Query**:
```php
Order::select('status', DB::raw('COUNT(*) as count'))
->groupBy('status')
->get();
```

**Raw SQL**:
```sql
SELECT 
    status,
    COUNT(*) as count
FROM orders
GROUP BY status;
```

**Expected Output**:
```
+------------+-------+
| status     | count |
+------------+-------+
| pending    |    15 |
| paid       |    42 |
| processing |    18 |
| shipped    |    25 |
| completed  |   156 |
| cancelled  |     8 |
+------------+-------+
```

---

## 3. Inventory Levels Query

**Purpose**: Get top 15 products with lowest stock levels

**Laravel Query**:
```php
Product::select('name', 'stock')
->where('is_active', true)
->orderBy('stock', 'asc')
->limit(15)
->get();
```

**Raw SQL**:
```sql
SELECT 
    name,
    stock
FROM products
WHERE is_active = 1
ORDER BY stock ASC
LIMIT 15;
```

**Expected Output**:
```
+-------------------------+-------+
| name                    | stock |
+-------------------------+-------+
| Nike Air Max 270        |     3 |
| Adidas Ultraboost 22    |     5 |
| Puma RS-X               |     7 |
| New Balance 990v5       |     8 |
| ...                     |   ... |
+-------------------------+-------+
```

---

## 4. Total Sales Query

**Purpose**: Calculate all-time sales revenue

**Laravel Query**:
```php
Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
->sum('total');
```

**Raw SQL**:
```sql
SELECT SUM(total) as total_sales
FROM orders
WHERE status IN ('paid', 'processing', 'shipped', 'completed');
```

**Expected Output**:
```
+-------------+
| total_sales |
+-------------+
|   45678.50  |
+-------------+
```

---

## 5. Monthly Sales Query

**Purpose**: Calculate current month's sales revenue

**Laravel Query**:
```php
Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
->whereMonth('created_at', Carbon::now()->month)
->whereYear('created_at', Carbon::now()->year)
->sum('total');
```

**Raw SQL**:
```sql
SELECT SUM(total) as monthly_sales
FROM orders
WHERE status IN ('paid', 'processing', 'shipped', 'completed')
  AND MONTH(created_at) = 5
  AND YEAR(created_at) = 2026;
```

**Expected Output**:
```
+---------------+
| monthly_sales |
+---------------+
|     3456.75   |
+---------------+
```

---

## 6. Total Orders Count Query

**Purpose**: Count all orders in the system

**Laravel Query**:
```php
Order::count();
```

**Raw SQL**:
```sql
SELECT COUNT(*) as total_orders
FROM orders;
```

**Expected Output**:
```
+--------------+
| total_orders |
+--------------+
|          264 |
+--------------+
```

---

## 7. Pending Orders Count Query

**Purpose**: Count orders awaiting payment

**Laravel Query**:
```php
Order::where('status', 'pending')->count();
```

**Raw SQL**:
```sql
SELECT COUNT(*) as pending_orders
FROM orders
WHERE status = 'pending';
```

**Expected Output**:
```
+----------------+
| pending_orders |
+----------------+
|             15 |
+----------------+
```

---

## 8. Low Stock Products Count Query

**Purpose**: Count products with stock below threshold (< 10)

**Laravel Query**:
```php
Product::where('stock', '<', 10)
->where('is_active', true)
->count();
```

**Raw SQL**:
```sql
SELECT COUNT(*) as low_stock_count
FROM products
WHERE stock < 10
  AND is_active = 1;
```

**Expected Output**:
```
+-----------------+
| low_stock_count |
+-----------------+
|              12 |
+-----------------+
```

---

## 9. Total Active Products Query

**Purpose**: Count all active products

**Laravel Query**:
```php
Product::where('is_active', true)->count();
```

**Raw SQL**:
```sql
SELECT COUNT(*) as total_products
FROM products
WHERE is_active = 1;
```

**Expected Output**:
```
+----------------+
| total_products |
+----------------+
|             85 |
+----------------+
```

---

## Query Optimization Tips

### 1. **Indexes**
Ensure these columns are indexed for optimal performance:
```sql
-- Orders table
CREATE INDEX idx_orders_created_at ON orders(created_at);
CREATE INDEX idx_orders_status ON orders(status);

-- Products table
CREATE INDEX idx_products_stock ON products(stock);
CREATE INDEX idx_products_is_active ON products(is_active);
```

### 2. **Composite Indexes**
For queries filtering by multiple columns:
```sql
CREATE INDEX idx_orders_status_created ON orders(status, created_at);
CREATE INDEX idx_products_active_stock ON products(is_active, stock);
```

### 3. **Query Caching**
Cache expensive queries in the controller:
```php
use Illuminate\Support\Facades\Cache;

$totalSales = Cache::remember('total_sales', 3600, function () {
    return Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
        ->sum('total');
});
```

---

## Testing Queries Directly

### Using Laravel Tinker:
```bash
php artisan tinker
```

```php
// Test sales query
DB::table('orders')
    ->select(DB::raw('DATE(created_at) as date, SUM(total) as total_sales'))
    ->where('created_at', '>=', now()->subDays(30))
    ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
    ->groupBy('date')
    ->get();

// Test orders by status
DB::table('orders')
    ->select('status', DB::raw('COUNT(*) as count'))
    ->groupBy('status')
    ->get();

// Test low stock products
DB::table('products')
    ->where('stock', '<', 10)
    ->where('is_active', true)
    ->count();
```

### Using MySQL/SQLite CLI:
```bash
# For MySQL
mysql -u username -p database_name

# For SQLite
sqlite3 database/database.sqlite
```

Then run the raw SQL queries provided above.

---

## Performance Benchmarks

Expected query execution times (approximate):

| Query                    | Records | Time (ms) |
|--------------------------|---------|-----------|
| Sales Overview (30 days) | ~30     | 10-20     |
| Orders by Status         | ~6      | 5-10      |
| Inventory Levels         | 15      | 5-10      |
| Total Sales              | 1       | 5-15      |
| Monthly Sales            | 1       | 5-15      |
| Order Counts             | 1       | 2-5       |
| Low Stock Count          | 1       | 5-10      |

**Total Page Load**: ~50-100ms for all queries combined

---

## Troubleshooting Query Issues

### No Results Returned:
```sql
-- Check if orders exist
SELECT COUNT(*) FROM orders;

-- Check order statuses
SELECT DISTINCT status FROM orders;

-- Check date range
SELECT MIN(created_at), MAX(created_at) FROM orders;
```

### Slow Query Performance:
```sql
-- Analyze query execution plan
EXPLAIN SELECT 
    DATE(created_at) as date,
    SUM(total) as total_sales
FROM orders
WHERE created_at >= '2026-04-08'
  AND status IN ('paid', 'processing', 'shipped', 'completed')
GROUP BY DATE(created_at);
```

### Data Integrity Check:
```sql
-- Check for NULL values
SELECT COUNT(*) FROM orders WHERE total IS NULL;
SELECT COUNT(*) FROM orders WHERE status IS NULL;
SELECT COUNT(*) FROM products WHERE stock IS NULL;

-- Check for negative values
SELECT COUNT(*) FROM orders WHERE total < 0;
SELECT COUNT(*) FROM products WHERE stock < 0;
```

---

## Advanced Query Examples

### Sales by Month (Last 12 Months):
```sql
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    SUM(total) as total_sales,
    COUNT(*) as order_count
FROM orders
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
  AND status IN ('paid', 'processing', 'shipped', 'completed')
GROUP BY DATE_FORMAT(created_at, '%Y-%m')
ORDER BY month ASC;
```

### Top 10 Best-Selling Products:
```sql
SELECT 
    p.name,
    SUM(oi.quantity) as total_sold,
    SUM(oi.quantity * oi.price) as revenue
FROM products p
JOIN order_items oi ON p.id = oi.product_id
JOIN orders o ON oi.order_id = o.id
WHERE o.status IN ('paid', 'processing', 'shipped', 'completed')
GROUP BY p.id, p.name
ORDER BY total_sold DESC
LIMIT 10;
```

### Average Order Value:
```sql
SELECT 
    AVG(total) as avg_order_value,
    MIN(total) as min_order,
    MAX(total) as max_order
FROM orders
WHERE status IN ('paid', 'processing', 'shipped', 'completed');
```

### Products Needing Restock (Stock < 10):
```sql
SELECT 
    name,
    stock,
    price,
    (10 - stock) as units_needed,
    (10 - stock) * price as restock_cost
FROM products
WHERE stock < 10
  AND is_active = 1
ORDER BY stock ASC;
```

---

## Database Schema Reference

### Orders Table:
```sql
CREATE TABLE orders (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT,
    order_number VARCHAR(255),
    status VARCHAR(50),
    subtotal DECIMAL(10,2),
    tax DECIMAL(10,2),
    shipping DECIMAL(10,2),
    total DECIMAL(10,2),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Products Table:
```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    category_id BIGINT,
    name VARCHAR(255),
    slug VARCHAR(255),
    description TEXT,
    brand VARCHAR(255),
    price DECIMAL(10,2),
    stock INT,
    image VARCHAR(255),
    is_featured BOOLEAN,
    is_active BOOLEAN,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

---

**Last Updated**: May 7, 2026
**Version**: 1.0.0
