# Reports Dashboard Documentation

## Overview
The Reports Dashboard provides visual analytics and insights for your Web-Based Shopping and Stock Management System. It includes interactive charts for sales analysis, order tracking, and inventory monitoring.

---

## Features Implemented

### 1. **Sales Overview Chart** (Line Chart)
- **Purpose**: Visualize daily sales trends over the last 30 days
- **Data Source**: `orders` table
- **Metrics**: Sum of `total` column grouped by date
- **Filters**: Only includes orders with status: `paid`, `processing`, `shipped`, `completed`
- **Visualization**: Line chart with filled area showing daily sales amounts

### 2. **Order Status Distribution Chart** (Bar Chart)
- **Purpose**: Display the count of orders by their current status
- **Data Source**: `orders` table
- **Metrics**: Count of orders grouped by `status`
- **Statuses Tracked**:
  - Pending (Yellow)
  - Paid (Green)
  - Processing (Blue)
  - Shipped (Purple)
  - Completed (Dark Green)
  - Cancelled (Red)
- **Visualization**: Vertical bar chart with color-coded status bars

### 3. **Inventory Levels Chart** (Horizontal Bar Chart)
- **Purpose**: Monitor stock levels and identify low-stock products
- **Data Source**: `products` table
- **Metrics**: Current `stock` quantity for each product
- **Display**: Top 15 products with lowest stock levels
- **Color Coding**:
  - 🔴 **Red**: Low stock (< 10 units)
  - 🟠 **Orange**: Medium stock (< 20 units)
  - 🟢 **Green**: Good stock (≥ 20 units)
- **Visualization**: Horizontal bar chart for easy product name reading

### 4. **Summary Statistics Cards**
Four key metric cards at the top of the dashboard:
- **Total Sales**: All-time sales revenue from completed orders
- **Monthly Sales**: Current month's sales revenue
- **Total Orders**: Total number of orders with pending count
- **Low Stock Items**: Count of products with stock < 10

---

## Technical Implementation

### Backend (Controller)

**File**: `app/Http/Controllers/Admin/ReportController.php`

#### Key Methods:

1. **`index()`**
   - Main controller method that prepares all data for the view
   - Calls private methods to aggregate data
   - Returns view with all datasets

2. **`getSalesOverview()`**
   - Queries orders from last 30 days
   - Groups by date and sums total sales
   - Fills missing dates with zero values
   - Returns formatted arrays for Chart.js

3. **`getOrdersByStatus()`**
   - Groups orders by status
   - Counts orders in each status category
   - Returns labels and counts for bar chart

4. **`getInventoryLevels()`**
   - Fetches top 15 products with lowest stock
   - Applies color coding based on stock levels
   - Returns product names, stock quantities, and colors

5. **`getSummaryStats()`**
   - Calculates summary metrics for dashboard cards
   - Aggregates sales, orders, and inventory data
   - Returns array of statistics

#### Database Queries Used:

```php
// Sales Overview
Order::select(
    DB::raw('DATE(created_at) as date'),
    DB::raw('SUM(total) as total_sales')
)
->where('created_at', '>=', $startDate)
->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
->groupBy('date')
->orderBy('date', 'asc')
->get();

// Orders by Status
Order::select('status', DB::raw('COUNT(*) as count'))
->groupBy('status')
->get();

// Inventory Levels
Product::select('name', 'stock')
->where('is_active', true)
->orderBy('stock', 'asc')
->limit(15)
->get();
```

### Frontend (Blade View)

**File**: `resources/views/admin/reports.blade.php`

#### Structure:
1. **Summary Cards Section**: 4 metric cards with icons
2. **Sales Chart Section**: Full-width line chart
3. **Orders & Inventory Section**: Two-column layout with bar charts
4. **Information Section**: Explanatory notes about the reports

#### Chart.js Integration:

**Library Version**: Chart.js 4.4.0 (loaded via CDN)

**Global Configuration**:
```javascript
Chart.defaults.color = '#d4d4d4';
Chart.defaults.borderColor = 'rgba(255,255,255,.08)';
Chart.defaults.font.family = 'Inter, sans-serif';
```

**Chart Configurations**:

1. **Sales Chart**:
   - Type: `line`
   - Tension: 0.4 (smooth curves)
   - Fill: true (area under line)
   - Point styling with hover effects
   - Custom tooltip formatting for currency

2. **Orders Chart**:
   - Type: `bar`
   - Color-coded bars by status
   - Integer step size for y-axis
   - Custom tooltip formatting

3. **Inventory Chart**:
   - Type: `bar` with `indexAxis: 'y'` (horizontal)
   - Dynamic background colors based on stock levels
   - Truncated product names for readability

### Routing

**File**: `routes/web.php`

```php
// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
});
```

**Route Details**:
- **URL**: `/admin/reports`
- **Name**: `admin.reports`
- **Middleware**: `auth`, `admin`
- **Access**: Admin users only

### Navigation

**File**: `resources/views/layouts/admin.blade.php`

Added navigation link in the admin sidebar:
```blade
@if(auth()->user()->isAdmin())
    <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" 
       href="{{ route('admin.reports') }}">
        <i class="fas fa-chart-line me-2"></i> Reports
    </a>
@endif
```

---

## Access Control

### Security Implementation:
- **Middleware**: `admin` middleware applied to route
- **User Check**: Only users with `isAdmin()` method returning `true` can access
- **Navigation**: Reports link only visible to admin users
- **Unauthorized Access**: Returns 403 Forbidden error

### Access Levels:
- ✅ **Admin**: Full access to Reports Dashboard
- ❌ **Staff**: No access (can be enabled by changing middleware to `staff`)
- ❌ **Customer**: No access

---

## Data Computation Logic

### Sales Calculation:
```php
// Only includes orders that have been paid
$totalSales = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
    ->sum('total');
```

### Date Range Handling:
```php
// Last 30 days including today
$startDate = Carbon::now()->subDays(29)->startOfDay();
$endDate = Carbon::now()->endOfDay();

// Fill missing dates with zero values
for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
    // Create entry for each date
}
```

### Low Stock Detection:
```php
// Products with stock less than 10 units
$lowStockCount = Product::where('stock', '<', 10)
    ->where('is_active', true)
    ->count();
```

---

## UI/UX Features

### Responsive Design:
- Bootstrap 5.3.3 grid system
- Mobile-friendly chart sizing
- Responsive card layout

### Dark Theme:
- Consistent with existing admin panel design
- Custom CSS variables for colors
- Chart.js theme customization

### Visual Indicators:
- Color-coded status badges
- Icon-based metric cards
- Traffic light system for inventory (red/orange/green)

### Interactive Elements:
- Hover tooltips on all charts
- Formatted currency and number displays
- Active navigation highlighting

---

## Performance Optimization

### Query Optimization:
- Uses `GROUP BY` for aggregation
- `SUM()` and `COUNT()` functions at database level
- Limited result sets (e.g., top 15 products)
- Indexed columns used in WHERE clauses

### Frontend Optimization:
- Chart.js loaded from CDN (cached)
- Minimal JavaScript execution
- No AJAX calls (data loaded on page load)
- Efficient canvas rendering

---

## Usage Instructions

### Accessing the Dashboard:
1. Log in as an Admin user
2. Navigate to Admin Panel
3. Click "Reports" in the sidebar
4. View real-time analytics

### Understanding the Charts:

**Sales Overview**:
- Hover over points to see exact daily sales
- Trend line shows sales patterns
- Filled area emphasizes volume

**Order Status**:
- Bar height indicates order count
- Colors match status severity
- Compare distribution across statuses

**Inventory Levels**:
- Red bars require immediate attention
- Orange bars should be monitored
- Green bars indicate healthy stock

### Business Insights:
- **Sales Trends**: Identify peak sales days and patterns
- **Order Management**: Monitor pending orders requiring action
- **Inventory Planning**: Restock low-inventory items proactively
- **Performance Tracking**: Compare monthly vs. total sales

---

## Customization Options

### Extending the Dashboard:

1. **Add More Charts**:
   - Revenue by product category
   - Customer acquisition trends
   - Average order value over time

2. **Modify Date Ranges**:
   - Change from 30 days to custom periods
   - Add date range picker for user selection

3. **Export Functionality**:
   - Add PDF export for reports
   - CSV download for raw data

4. **Real-time Updates**:
   - Implement Livewire for auto-refresh
   - Add WebSocket for live data

5. **Staff Access**:
   - Change middleware from `admin` to `staff` in routes
   - Update navigation visibility condition

### Configuration Examples:

**Enable Staff Access**:
```php
// In routes/web.php
Route::middleware(['auth', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
});

// In layouts/admin.blade.php
@if(auth()->user()->isAdmin() || auth()->user()->isStaff())
    <a class="nav-link" href="{{ route('admin.reports') }}">
        <i class="fas fa-chart-line me-2"></i> Reports
    </a>
@endif
```

**Change Date Range to 90 Days**:
```php
// In ReportController.php getSalesOverview()
$startDate = Carbon::now()->subDays(89)->startOfDay();
```

**Adjust Low Stock Threshold**:
```php
// In ReportController.php getInventoryLevels()
if ($product->stock < 5) { // Changed from 10 to 5
    $backgroundColors[] = 'rgba(244, 67, 54, 0.7)';
}
```

---

## Testing Checklist

- [ ] Admin can access `/admin/reports`
- [ ] Staff cannot access reports (403 error)
- [ ] Customer cannot access reports (403 error)
- [ ] Sales chart displays last 30 days
- [ ] Orders chart shows all status categories
- [ ] Inventory chart displays top 15 products
- [ ] Summary cards show correct totals
- [ ] Charts are responsive on mobile
- [ ] Tooltips display formatted values
- [ ] Navigation highlights Reports when active
- [ ] No console errors in browser
- [ ] Page loads within 2 seconds

---

## Troubleshooting

### Common Issues:

**Charts Not Displaying**:
- Check browser console for JavaScript errors
- Verify Chart.js CDN is accessible
- Ensure canvas elements have proper IDs

**No Data in Charts**:
- Verify database has orders and products
- Check date range in controller
- Confirm order statuses match filter criteria

**Access Denied (403)**:
- Verify user has admin role
- Check middleware configuration
- Ensure `isAdmin()` method exists on User model

**Styling Issues**:
- Clear browser cache
- Check CSS variables in admin layout
- Verify Bootstrap CDN is loading

---

## Dependencies

### Backend:
- Laravel 11.x
- PHP 8.2+
- Carbon (date handling)

### Frontend:
- Bootstrap 5.3.3
- Chart.js 4.4.0
- Font Awesome 6.4.0
- Google Fonts (Inter)

### Database:
- MySQL/SQLite
- Tables: `orders`, `products`
- Columns: `created_at`, `status`, `total`, `stock`, `name`

---

## Future Enhancements

### Potential Features:
1. **Advanced Filters**: Date range picker, category filter
2. **Export Options**: PDF reports, Excel downloads
3. **Comparison Views**: Year-over-year, month-over-month
4. **Predictive Analytics**: Sales forecasting, stock predictions
5. **Email Reports**: Scheduled report delivery
6. **Custom Dashboards**: User-configurable widgets
7. **Drill-down Views**: Click chart to see detailed data
8. **Mobile App**: Native mobile reporting interface

---

## Support

For issues or questions:
1. Check this documentation
2. Review Laravel logs: `storage/logs/laravel.log`
3. Check browser console for JavaScript errors
4. Verify database queries in Laravel Debugbar

---

## Changelog

### Version 1.0.0 (Initial Release)
- ✅ Sales Overview Line Chart
- ✅ Order Status Bar Chart
- ✅ Inventory Levels Horizontal Bar Chart
- ✅ Summary Statistics Cards
- ✅ Admin-only access control
- ✅ Responsive design
- ✅ Dark theme integration
- ✅ Real-time data display

---

## License & Credits

- **Chart.js**: MIT License
- **Bootstrap**: MIT License
- **Font Awesome**: Font Awesome Free License
- **Laravel**: MIT License

---

**Last Updated**: May 7, 2026
**Version**: 1.0.0
**Author**: Senior Laravel Developer
