<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Enums\TableStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CreateOrderRequest;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Show customer menu ordering catalog via QR token.
     */
    public function menu(string $qr_token): View
    {
        $table = RestaurantTable::where('qr_token', $qr_token)->firstOrFail();

        // Remember active table in customer session
        session([
            'customer_table_id' => $table->id,
            'customer_table_number' => $table->table_number,
            'customer_qr_token' => $table->qr_token,
        ]);

        $categories = Category::with([
            'menus' => function ($query): void {
                $query->where('is_available', true)->orderBy('name');
            },
        ])
            ->whereHas('menus', function ($query): void {
                $query->where('is_available', true);
            })
            ->orderBy('name')
            ->get();

        return view('customer.menu', [
            'table' => $table,
            'categories' => $categories,
            'myOrders' => $this->activeOrdersOfThisDevice($table),
            'isOpen' => Setting::isOpenNow(),
            'operatingHours' => Setting::operatingHoursLabel(),
        ]);
    }

    /**
     * Process customer checkout without account registration.
     */
    public function checkout(CreateOrderRequest $request, string $qr_token): JsonResponse|RedirectResponse
    {
        $table = RestaurantTable::where('qr_token', $qr_token)->firstOrFail();

        if (! Setting::isOpenNow()) {
            $hours = Setting::operatingHoursLabel();

            return back()->with('error', "Restoran sedang tutup. Jam operasional {$hours}.");
        }

        $itemsInput = $request->input('items', []);
        $menuIds = array_column($itemsInput, 'menu_id');
        $menus = Menu::whereIn('id', $menuIds)->where('is_available', true)->get()->keyBy('id');

        if ($menus->isEmpty()) {
            return back()->withErrors(['items' => 'Menu yang dipilih saat ini tidak tersedia.']);
        }

        $order = DB::transaction(function () use ($request, $table, $itemsInput, $menus): Order {
            $totalAmount = 0;
            $itemsData = [];

            foreach ($itemsInput as $item) {
                $menuId = (int) $item['menu_id'];
                if (! isset($menus[$menuId])) {
                    continue;
                }

                $menu = $menus[$menuId];
                $quantity = max(1, (int) $item['quantity']);
                $subtotal = $menu->price * $quantity;
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $quantity,
                    'unit_price' => $menu->price,
                    'subtotal' => $subtotal,
                    'special_request' => ! empty($item['special_request']) ? trim((string) $item['special_request']) : null,
                ];
            }

            // Generate unique human-readable order code: ORD-YYYYMMDD-XXXX
            $orderCode = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
            while (Order::where('order_code', $orderCode)->exists()) {
                $orderCode = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
            }

            $order = Order::create([
                'order_code' => $orderCode,
                'table_id' => $table->id,
                'customer_name' => $request->string('customer_name')->trim(),
                'status' => OrderStatus::MenungguPembayaran,
                'total_amount' => $totalAmount,
                'notes' => $request->input('notes'),
            ]);

            foreach ($itemsData as $itemRecord) {
                $order->items()->create($itemRecord);
            }

            // Mark table status as occupied (terisi)
            $table->update([
                'status' => TableStatus::Terisi,
            ]);

            return $order;
        });

        $this->rememberOrderOnThisDevice($order->order_code);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Pesanan berhasil dibuat.',
                'order_code' => $order->order_code,
                'redirect' => route('customer.order.status', $order->order_code),
            ]);
        }

        return redirect()
            ->route('customer.order.status', $order->order_code)
            ->with('success', 'Pesanan Anda berhasil dikirim! Silakan lakukan pembayaran di kasir.');
    }

    /**
     * Simpan kode pesanan ke session agar pelanggan dapat menemukannya kembali
     * bila tab tertutup. Disimpan per perangkat, jadi tidak bocor ke pelanggan lain.
     */
    protected function rememberOrderOnThisDevice(string $orderCode): void
    {
        $codes = session('customer_order_codes', []);
        $codes[] = $orderCode;

        // Cukup simpan beberapa pesanan terakhir.
        session(['customer_order_codes' => array_slice(array_unique($codes), -10)]);
    }

    /**
     * Pesanan yang masih berjalan dan memang dibuat dari perangkat ini.
     *
     * @return \Illuminate\Support\Collection<int, Order>
     */
    protected function activeOrdersOfThisDevice(RestaurantTable $table): Collection
    {
        $codes = session('customer_order_codes', []);

        if ($codes === []) {
            return collect();
        }

        return Order::whereIn('order_code', $codes)
            ->where('table_id', $table->id)
            ->whereIn('status', Order::activeStatuses())
            ->latest('id')
            ->get();
    }
}
