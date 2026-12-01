<?php

namespace App\Http\Controllers\Kasir;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Kasir\ProcessPaymentRequest;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Show payment form/modal details for a specific order.
     */
    public function show(Order $order): View|RedirectResponse
    {
        if ($order->status !== OrderStatus::MenungguPembayaran) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Pesanan ini sudah dibayar atau tidak dalam status menunggu pembayaran.');
        }

        $order->load(['table', 'items.menu']);

        return view('kasir.payment', compact('order'));
    }

    /**
     * Process order payment and forward the order to kitchen queue.
     */
    public function process(ProcessPaymentRequest $request, Order $order): RedirectResponse
    {
        if ($order->status !== OrderStatus::MenungguPembayaran) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Pesanan ini sudah tidak dapat diproses pembayarannya.');
        }

        $paymentMethod = PaymentMethod::from($request->string('payment_method')->value());
        $amountPaid = (int) $request->input('amount_paid');

        // For non-cash payments (QRIS / Debit), amount paid equals total amount and change is 0
        if ($paymentMethod !== PaymentMethod::Tunai) {
            $amountPaid = $order->total_amount;
            $changeAmount = 0;
        } else {
            $changeAmount = max(0, $amountPaid - $order->total_amount);
        }

        DB::transaction(function () use ($order, $paymentMethod, $amountPaid, $changeAmount): void {
            Payment::create([
                'order_id' => $order->id,
                'cashier_id' => auth()->id(),
                'payment_method' => $paymentMethod,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'payment_status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ]);

            // Forward order to kitchen queue
            $order->update([
                'status' => OrderStatus::AntreanDapur,
            ]);
        });

        return redirect()
            ->route('kasir.orders.receipt', $order)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan diteruskan ke antrean dapur.');
    }

    /**
     * Display printable thermal receipt for an order.
     */
    /**
     * Kasir menyetujui klaim pembayaran QRIS dari pelanggan.
     */
    public function verify(Order $order): RedirectResponse
    {
        if ($order->status !== OrderStatus::MenungguVerifikasi) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Pesanan ini tidak sedang menunggu verifikasi pembayaran.');
        }

        $payment = $order->payment()->first();

        if (! $payment) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Data pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($order, $payment): void {
            $payment->update([
                'cashier_id' => auth()->id(),
                'payment_status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ]);

            $order->update([
                'status' => OrderStatus::AntreanDapur,
            ]);
        });

        return redirect()
            ->route('kasir.dashboard')
            ->with('success', "Pembayaran {$order->order_code} terverifikasi. Pesanan diteruskan ke dapur.");
    }

    /**
     * Kasir menolak klaim pembayaran QRIS karena dana tidak ditemukan.
     */
    public function reject(Order $order): RedirectResponse
    {
        if ($order->status !== OrderStatus::MenungguVerifikasi) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Pesanan ini tidak sedang menunggu verifikasi pembayaran.');
        }

        DB::transaction(function () use ($order): void {
            $order->payment()->first()?->update([
                'cashier_id' => auth()->id(),
                'payment_status' => PaymentStatus::Failed,
                'paid_at' => null,
            ]);

            $order->update([
                'status' => OrderStatus::MenungguPembayaran,
            ]);
        });

        return redirect()
            ->route('kasir.dashboard')
            ->with('success', "Klaim pembayaran {$order->order_code} ditolak. Pesanan kembali ke antrean bayar.");
    }

    /**
     * Batalkan pesanan yang belum dibayar, lalu bebaskan mejanya.
     */
    public function cancel(Order $order): RedirectResponse
    {
        if ($order->status !== OrderStatus::MenungguPembayaran) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Hanya pesanan yang belum dibayar yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($order): void {
            $order->update([
                'status' => OrderStatus::Dibatalkan,
            ]);

            $order->releaseTableIfIdle();
        });

        return redirect()
            ->route('kasir.dashboard')
            ->with('success', "Pesanan {$order->order_code} telah dibatalkan.");
    }

    public function receipt(Order $order): View|RedirectResponse
    {
        $order->load(['table', 'items.menu', 'payment.cashier']);

        if (! $order->payment) {
            return redirect()
                ->route('kasir.dashboard')
                ->with('error', 'Struk belum tersedia karena pesanan belum dibayar.');
        }

        return view('kasir.receipt', compact('order'));
    }

    /**
     * Display daily cashier transactions recap.
     */
    public function rekap(Request $request): View
    {
        $selectedDate = $request->input('date', Carbon::today()->toDateString());

        $paymentsQuery = Payment::with(['order.table', 'cashier'])
            ->whereDate('paid_at', $selectedDate)
            ->latest('paid_at');

        $payments = $paymentsQuery->get();

        $totalRevenue = $payments->sum(fn ($p) => $p->order->total_amount ?? ($p->amount_paid - $p->change_amount));
        $totalTunai = $payments->where('payment_method', PaymentMethod::Tunai)->sum(fn ($p) => $p->order->total_amount ?? ($p->amount_paid - $p->change_amount));
        $totalQris = $payments->where('payment_method', PaymentMethod::Qris)->sum(fn ($p) => $p->order->total_amount ?? 0);
        $totalDebit = $payments->where('payment_method', PaymentMethod::Debit)->sum(fn ($p) => $p->order->total_amount ?? 0);
        $totalTransactions = $payments->count();

        return view('kasir.rekap', compact(
            'payments',
            'selectedDate',
            'totalRevenue',
            'totalTunai',
            'totalQris',
            'totalDebit',
            'totalTransactions'
        ));
    }
}
