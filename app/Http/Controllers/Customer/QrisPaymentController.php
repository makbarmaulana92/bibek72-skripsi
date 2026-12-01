<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class QrisPaymentController extends Controller
{
    /**
     * Pelanggan menyatakan sudah membayar lewat QRIS statis restoran.
     *
     * Pembayaran belum dianggap lunas di sini. Barisnya dibuat dengan status
     * pending dan tanpa kasir, lalu menunggu verifikasi manual oleh kasir.
     */
    public function claim(string $order_code): RedirectResponse
    {
        $order = Order::where('order_code', $order_code)->firstOrFail();

        if (! Setting::qrisReady()) {
            return back()->with('error', 'Pembayaran QRIS belum tersedia. Silakan bayar di kasir.');
        }

        if ($order->status !== OrderStatus::MenungguPembayaran) {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        DB::transaction(function () use ($order): void {
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'cashier_id' => null,
                    'payment_method' => PaymentMethod::Qris,
                    'amount_paid' => $order->total_amount,
                    'change_amount' => 0,
                    'payment_status' => PaymentStatus::Pending,
                    'paid_at' => null,
                ]
            );

            $order->update([
                'status' => OrderStatus::MenungguVerifikasi,
            ]);
        });

        return back()->with('success', 'Terima kasih. Pembayaran Anda sedang diperiksa kasir.');
    }
}
