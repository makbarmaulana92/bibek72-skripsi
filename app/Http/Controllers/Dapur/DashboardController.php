<?php

namespace App\Http\Controllers\Dapur;

use App\Enums\OrderLockStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderLock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Kitchen Display System (KDS) dashboard.
     */
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'all');
        $search = $request->input('search');

        // Order count metrics
        $queueCount = Order::where('status', OrderStatus::AntreanDapur)->count();
        $cookingCount = Order::where('status', OrderStatus::Dimasak)->count();
        $readyCount = Order::where('status', OrderStatus::SiapSaji)->count();
        $myTasksCount = Order::whereHas('activeLock', function ($query): void {
            $query->where('user_id', auth()->id());
        })->whereIn('status', [OrderStatus::AntreanDapur, OrderStatus::Dimasak])->count();

        $ordersQuery = Order::with(['table', 'items.menu.category', 'activeLock.chef'])
            ->whereIn('status', [OrderStatus::AntreanDapur, OrderStatus::Dimasak, OrderStatus::SiapSaji])
            ->oldest('created_at'); // FIFO: Oldest order first

        if ($search) {
            $ordersQuery->where(function ($q) use ($search): void {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhereHas('table', function ($tq) use ($search): void {
                        $tq->where('table_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($tab === 'queue') {
            $ordersQuery->where('status', OrderStatus::AntreanDapur);
        } elseif ($tab === 'cooking') {
            $ordersQuery->where('status', OrderStatus::Dimasak);
        } elseif ($tab === 'ready') {
            $ordersQuery->where('status', OrderStatus::SiapSaji);
        } elseif ($tab === 'my_tasks') {
            $ordersQuery->whereHas('activeLock', function ($query): void {
                $query->where('user_id', auth()->id());
            });
        }

        $orders = $ordersQuery->get();

        return view('dapur.dashboard', compact(
            'orders',
            'tab',
            'search',
            'queueCount',
            'cookingCount',
            'readyCount',
            'myTasksCount'
        ));
    }

    /**
     * Claim / lock an order for the current kitchen staff member.
     * Prevents race-conditions using DB transaction and exclusive lock checking.
     */
    public function claim(Order $order): RedirectResponse
    {
        if ($order->status !== OrderStatus::AntreanDapur && $order->status !== OrderStatus::Dimasak) {
            return back()->with('error', 'Pesanan ini tidak dapat diambil karena status pesanan sudah berubah.');
        }

        $userId = auth()->id();

        $lockResult = DB::transaction(function () use ($order, $userId): bool {
            // Check for existing active lock on this order
            $existingLock = OrderLock::with('chef')
                ->where('order_id', $order->id)
                ->where('status', OrderLockStatus::Locked)
                ->lockForUpdate()
                ->first();

            if ($existingLock) {
                if ($existingLock->user_id === $userId) {
                    return true; // Already claimed by current user
                }

                return false; // Claimed by someone else
            }

            OrderLock::create([
                'order_id' => $order->id,
                'user_id' => $userId,
                'locked_at' => now(),
                'status' => OrderLockStatus::Locked,
            ]);

            return true;
        });

        if (! $lockResult) {
            $holder = $order->fresh(['activeLock.chef'])->activeLock?->chef?->name ?? 'petugas lain';

            return back()->with('error', "Pesanan {$order->order_code} sudah diambil oleh {$holder}.");
        }

        return back()->with('success', "Pesanan {$order->order_code} berhasil Anda ambil.");
    }

    /**
     * Release an active lock on an order so another kitchen staff member can take it.
     */
    public function release(Order $order): RedirectResponse
    {
        $activeLock = $order->activeLock;

        if (! $activeLock) {
            return back()->with('error', 'Pesanan ini tidak dalam status terkunci.');
        }

        if (! $order->isLockedBy(auth()->user()) && ! auth()->user()->isAdmin()) {
            return back()->with('error', 'Anda tidak memiliki hak untuk melepaskan kuncian pesanan petugas lain.');
        }

        DB::transaction(function () use ($order, $activeLock): void {
            $activeLock->update([
                'status' => OrderLockStatus::Released,
            ]);

            // If the order was already in cooking status, revert to queue so someone else can cook it
            if ($order->status === OrderStatus::Dimasak) {
                $order->update([
                    'status' => OrderStatus::AntreanDapur,
                ]);
            }
        });

        return back()->with('success', "Kuncian pesanan {$order->order_code} berhasil dilepaskan.");
    }

    /**
     * Update order status to 'dimasak' (Cooking in progress).
     */
    public function startCooking(Order $order): RedirectResponse
    {
        $activeLock = $order->activeLock;

        // Auto claim if not locked yet
        if (! $activeLock) {
            OrderLock::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'locked_at' => now(),
                'status' => OrderLockStatus::Locked,
            ]);
        } elseif (! $order->isLockedBy(auth()->user()) && ! auth()->user()->isAdmin()) {
            return back()->with('error', "Pesanan ini sedang dikerjakan oleh {$activeLock->chef->name}.");
        }

        $order->update([
            'status' => OrderStatus::Dimasak,
        ]);

        return back()->with('success', "Pesanan {$order->order_code} mulai dimasak.");
    }

    /**
     * Update order status to 'siap_saji' (Cooking completed, ready to serve).
     */
    public function finishCooking(Order $order): RedirectResponse
    {
        $activeLock = $order->activeLock;

        if ($activeLock && ! $order->isLockedBy(auth()->user()) && ! auth()->user()->isAdmin()) {
            return back()->with('error', "Pesanan ini sedang dikerjakan oleh {$activeLock->chef->name}.");
        }

        DB::transaction(function () use ($order, $activeLock): void {
            $order->update([
                'status' => OrderStatus::SiapSaji,
            ]);

            if ($activeLock) {
                $activeLock->update([
                    'status' => OrderLockStatus::Completed,
                ]);
            }
        });

        return back()->with('success', "Pesanan {$order->order_code} selesai dimasak dan siap disajikan.");
    }

    /**
     * Mark order as served / completed.
     */
    public function complete(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order): void {
            $order->update([
                'status' => OrderStatus::Selesai,
            ]);

            // Bebaskan meja kalau tidak ada lagi pesanan aktif di meja tersebut.
            $order->releaseTableIfIdle();
        });

        return back()->with('success', "Pesanan {$order->order_code} telah disajikan dan selesai.");
    }
}
