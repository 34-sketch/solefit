<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Sales Overview Data (Last 30 days)
        $salesData = $this->getSalesOverview();
        
        // 2. Orders Count by Status
        $ordersData = $this->getOrdersByStatus();
        
        // 3. Inventory/Stock Levels
        $inventoryData = $this->getInventoryLevels();
        
        // 4. Summary Statistics
        $stats = $this->getSummaryStats();
        
        return view('admin.reports', compact('salesData', 'ordersData', 'inventoryData', 'stats'));
    }
    
    /**
     * Get sales data for the last 30 days
     * Returns dates and total sales amount per day
     */
    private function getSalesOverview()
    {
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();
        
        // Get daily sales for the last 30 days
        $sales = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total_sales')
            )
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        
        // Create array with all dates (fill missing dates with 0)
        $dates = [];
        $amounts = [];
        
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            $dates[] = $date->format('M d');
            
            // Find sales for this date
            $daySales = $sales->firstWhere('date', $dateStr);
            $amounts[] = $daySales ? (float) $daySales->total_sales : 0;
        }
        
        return [
            'labels' => $dates,
            'data' => $amounts,
        ];
    }
    
    /**
     * Get order counts grouped by status
     */
    private function getOrdersByStatus()
    {
        $orders = Order::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();
        
        // Define all possible statuses with labels
        $statusLabels = [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ];
        
        $labels = [];
        $counts = [];
        
        foreach ($statusLabels as $status => $label) {
            $labels[] = $label;
            $orderCount = $orders->firstWhere('status', $status);
            $counts[] = $orderCount ? $orderCount->count : 0;
        }
        
        return [
            'labels' => $labels,
            'data' => $counts,
        ];
    }
    
    /**
     * Get inventory levels for all products
     * Highlights low stock items (stock < 10)
     */
    private function getInventoryLevels()
    {
        // Get top 15 products by stock level (including low stock items)
        $products = Product::select('name', 'stock')
            ->where('is_active', true)
            ->orderBy('stock', 'asc')
            ->limit(15)
            ->get();
        
        $labels = [];
        $stockLevels = [];
        $backgroundColors = [];
        
        foreach ($products as $product) {
            $labels[] = strlen($product->name) > 20 
                ? substr($product->name, 0, 20) . '...' 
                : $product->name;
            $stockLevels[] = $product->stock;
            
            // Color code: red for low stock (< 10), orange for medium (< 20), green for good
            if ($product->stock < 10) {
                $backgroundColors[] = 'rgba(244, 67, 54, 0.7)'; // Red
            } elseif ($product->stock < 20) {
                $backgroundColors[] = 'rgba(255, 193, 7, 0.7)'; // Orange
            } else {
                $backgroundColors[] = 'rgba(76, 175, 80, 0.7)'; // Green
            }
        }
        
        return [
            'labels' => $labels,
            'data' => $stockLevels,
            'colors' => $backgroundColors,
        ];
    }
    
    /**
     * Get summary statistics for dashboard cards
     */
    private function getSummaryStats()
    {
        // Total sales (all time)
        $totalSales = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->sum('total');
        
        // Sales this month
        $monthlySales = Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total');
        
        // Total orders
        $totalOrders = Order::count();
        
        // Pending orders
        $pendingOrders = Order::where('status', 'pending')->count();
        
        // Low stock products (stock < 10)
        $lowStockCount = Product::where('stock', '<', 10)
            ->where('is_active', true)
            ->count();
        
        // Total products
        $totalProducts = Product::where('is_active', true)->count();
        
        return [
            'total_sales' => $totalSales,
            'monthly_sales' => $monthlySales,
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'low_stock_count' => $lowStockCount,
            'total_products' => $totalProducts,
        ];
    }
}
