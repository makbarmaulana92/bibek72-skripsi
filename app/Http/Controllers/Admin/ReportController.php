<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    /**
     * Display transactions and sales report with filters.
     */
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());
        $paymentMethod = $request->input('payment_method');
        $status = $request->input('status');

        $query = $this->buildReportQuery($startDate, $endDate, $paymentMethod, $status);

        // Calculate summary metrics for the filtered period
        $filteredOrders = (clone $query)->get();
        $totalOrders = $filteredOrders->count();
        $totalRevenue = $filteredOrders->where('status', '!=', OrderStatus::Dibatalkan)
            ->whereNotNull('payment')
            ->sum('total_amount');
        $completedOrdersCount = $filteredOrders->where('status', OrderStatus::Selesai)->count();
        $averageOrderValue = $totalOrders > 0 ? (int) round($totalRevenue / max(1, $filteredOrders->whereNotNull('payment')->count())) : 0;

        $orders = $query->paginate(20)->withQueryString();

        $paymentMethods = PaymentMethod::cases();
        $orderStatuses = OrderStatus::cases();

        return view('admin.reports.index', compact(
            'orders',
            'startDate',
            'endDate',
            'paymentMethod',
            'status',
            'totalOrders',
            'totalRevenue',
            'completedOrdersCount',
            'averageOrderValue',
            'paymentMethods',
            'orderStatuses'
        ));
    }

    /**
     * Export transaction reports to PDF format.
     */
    public function export(Request $request): Response
    {
        $startDate = $request->input('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());
        $paymentMethod = $request->input('payment_method');
        $status = $request->input('status');

        $orders = $this->buildReportQuery($startDate, $endDate, $paymentMethod, $status)->get();

        $totalRevenue = $orders->where('status', '!=', OrderStatus::Dibatalkan)
            ->whereNotNull('payment')
            ->sum('total_amount');

        $filename = 'laporan-transaksi-'.Carbon::parse($startDate)->format('Ymd').'-'.Carbon::parse($endDate)->format('Ymd').'.pdf';

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'orders' => $orders,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'paymentMethod' => $paymentMethod,
            'status' => $status,
            'totalRevenue' => $totalRevenue,
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    /**
     * Build the filtered report Eloquent query.
     */
    private function buildReportQuery(string $startDate, string $endDate, ?string $paymentMethod, ?string $status)
    {
        $query = Order::with(['table', 'payment.cashier', 'items.menu'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest('created_at');

        if ($paymentMethod) {
            $query->whereHas('payment', function ($pq) use ($paymentMethod): void {
                $pq->where('payment_method', $paymentMethod);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query;
    }
}
