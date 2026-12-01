<?php

namespace App\Http\Controllers\Kasir;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the cashier operational dashboard.
     */
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'unpaid');
        $search = $request->input('search');

        // Order counts for quick stat badges
        $unpaidCount = Order::where('status', OrderStatus::MenungguPembayaran)->count();
        $verifyCount = Order::where('status', OrderStatus::MenungguVerifikasi)->count();
        $kitchenCount = Order::whereIn('status', [OrderStatus::AntreanDapur, OrderStatus::Dimasak])->count();
        $readyCount = Order::where('status', OrderStatus::SiapSaji)->count();
        $todayPaidCount = Payment::whereDate('paid_at', Carbon::today())->count();
        $todayRevenue = Order::whereHas('payment', function ($query): void {
            $query->whereDate('paid_at', Carbon::today());
        })->sum('total_amount');

        // Query orders based on active tab
        $ordersQuery = Order::with(['table', 'items.menu', 'payment.cashier']);

        if ($search) {
            $ordersQuery->where(function ($q) use ($search): void {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhereHas('table', function ($tq) use ($search): void {
                        $tq->where('table_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($tab === 'unpaid') {
            $ordersQuery->where('status', OrderStatus::MenungguPembayaran)
                ->oldest('created_at');
        } elseif ($tab === 'verify') {
            $ordersQuery->where('status', OrderStatus::MenungguVerifikasi)
                ->oldest('created_at');
        } elseif ($tab === 'kitchen') {
            $ordersQuery->whereIn('status', [OrderStatus::AntreanDapur, OrderStatus::Dimasak, OrderStatus::SiapSaji])
                ->latest('updated_at');
        } elseif ($tab === 'history') {
            $ordersQuery->whereHas('payment', function ($query): void {
                $query->whereDate('paid_at', Carbon::today());
            })->latest('updated_at');
        }

        $orders = $ordersQuery->paginate(15)->withQueryString();

        return view('kasir.dashboard', compact(
            'orders',
            'tab',
            'search',
            'unpaidCount',
            'verifyCount',
            'kitchenCount',
            'readyCount',
            'todayPaidCount',
            'todayRevenue'
        ));
    }
}
