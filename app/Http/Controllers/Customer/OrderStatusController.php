<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OrderStatusController extends Controller
{
    /**
     * Display the order tracking page for a customer.
     */
    public function show(string $order_code): View
    {
        $order = Order::with(['table', 'items.menu.category'])
            ->where('order_code', $order_code)
            ->firstOrFail();

        return view('customer.status', [
            'order' => $order,
            'qrisImagePath' => Setting::get(Setting::QRIS_IMAGE),
            'qrisMerchantName' => Setting::get(Setting::QRIS_MERCHANT),
        ]);
    }

    /**
     * Poll order status via JSON for live status updates without full page reload.
     */
    public function check(string $order_code): JsonResponse
    {
        $order = Order::where('order_code', $order_code)->firstOrFail();

        return response()->json([
            'order_code' => $order->order_code,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'status_description' => $order->status->description(),
            'step_index' => $order->status->stepIndex(),
        ]);
    }
}
