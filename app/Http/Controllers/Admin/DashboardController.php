<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TableStatus;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the comprehensive business admin dashboard.
     */
    public function index(): View
    {
        $today = Carbon::today();

        // 1. Business Summary Metrics
        $totalRevenue = Order::has('payment')->sum('total_amount');
        $todayRevenue = Order::whereDate('created_at', $today)->has('payment')->sum('total_amount');
        $todayOrdersCount = Order::whereDate('created_at', $today)->count();
        $activeTablesCount = RestaurantTable::where('status', TableStatus::Terisi)->count();
        $totalTablesCount = RestaurantTable::count();
        $totalMenusCount = Menu::where('is_available', true)->count();
        $totalStaffCount = User::count();

        // 2. Daily Sales Chart Data (Last 7 Days)
        $dailySales = [];
        $maxDailyRevenue = 1; // Prevent division by zero

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->toDateString();
            $dayRevenue = Order::whereDate('created_at', $dateStr)
                ->has('payment')
                ->sum('total_amount');

            $dayOrders = Order::whereDate('created_at', $dateStr)->count();

            if ($dayRevenue > $maxDailyRevenue) {
                $maxDailyRevenue = $dayRevenue;
            }

            $dailySales[] = [
                'date' => $dateStr,
                'day_name' => $date->translatedFormat('D'),
                'short_date' => $date->translatedFormat('d M'),
                'revenue' => $dayRevenue,
                'orders_count' => $dayOrders,
            ];
        }

        // Add percentage height for CSS bar chart
        foreach ($dailySales as &$day) {
            $day['bar_percent'] = $maxDailyRevenue > 0 ? max(8, round(($day['revenue'] / $maxDailyRevenue) * 100)) : 8;
        }
        unset($day);

        // 3. Monthly Sales Chart Data (Last 6 Months)
        $monthlySales = [];
        for ($m = 5; $m >= 0; $m--) {
            $month = Carbon::today()->subMonths($m);
            $monthRevenue = Order::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->has('payment')
                ->sum('total_amount');

            $monthlySales[] = [
                'month_name' => $month->translatedFormat('M Y'),
                'revenue' => $monthRevenue,
            ];
        }

        // 4. Top Selling Menu Items
        $topSellingMenus = OrderItem::with('menu.category')
            ->select('menu_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('menu_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // 5. Recent 5 Orders for Live Oversight
        $recentOrders = Order::with(['table', 'payment'])->latest('created_at')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'todayRevenue',
            'todayOrdersCount',
            'activeTablesCount',
            'totalTablesCount',
            'totalMenusCount',
            'totalStaffCount',
            'dailySales',
            'monthlySales',
            'topSellingMenus',
            'recentOrders'
        ));
    }
}
