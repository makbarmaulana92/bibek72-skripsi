@extends('layouts.app')

@section('title', 'Struk Pembayaran #' . $order->order_code)

@section('content')
<div class="max-w-lg mx-auto space-y-6">
    <!-- Non-print Action & Breadcrumb Bar -->
    <div class="print:hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        <a href="{{ route('kasir.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Antrean Kasir
        </a>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs shadow-xs transition cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Struk</span>
            </button>
        </div>
    </div>

    <!-- Thermal POS Receipt Container -->
    <div class="flex justify-center">
        <div id="printableReceipt" class="receipt-paper w-full bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 font-mono text-xs text-slate-800 shadow-md">
            <!-- Receipt Branding Header -->
            <div class="text-center pb-4">
                <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-900 text-white font-bold text-base mb-2 print:border print:border-black">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h1 class="text-base font-bold text-slate-900 tracking-tight uppercase">Bibek72</h1>
                <p class="text-[11px] text-slate-600 mt-0.5">Sistem Pemesanan Restoran Berbasis QR Code</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Jl. Kuliner Rasa No. 10 &bull; Telp. (021) 555-0199</p>
            </div>

            <!-- Dashed Divider -->
            <div class="receipt-divider border-t border-dashed border-slate-300 my-2"></div>

            <!-- Transaction Metadata -->
            <div class="py-2 space-y-1.5 text-[11px]">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500">No. Struk</span>
                    <span class="font-bold text-slate-900 tracking-wider">{{ $order->order_code }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Tanggal</span>
                    <span class="text-slate-800">{{ $order->payment?->paid_at ? $order->payment->paid_at->format('d/m/Y H:i:s') : $order->created_at->format('d/m/Y H:i:s') }} WIB</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Kasir</span>
                    <span class="font-medium text-slate-800">{{ $order->payment?->cashier?->name ?? 'Kasir Utama' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Meja</span>
                    <span class="font-bold text-slate-900 px-2 py-0.5 rounded bg-slate-100 print:bg-transparent print:p-0">{{ $order->table->table_number ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500">Pelanggan</span>
                    <span class="font-semibold text-slate-800">{{ $order->customer_name }}</span>
                </div>
            </div>

            <!-- Dashed Divider -->
            <div class="receipt-divider border-t border-dashed border-slate-300 my-2"></div>

            <!-- Items Breakdown Table Header -->
            <div class="pt-1 pb-1">
                <div class="flex justify-between text-[10px] font-bold text-slate-500 uppercase tracking-wider pb-1">
                    <span>Menu / Kuantitas</span>
                    <span>Subtotal</span>
                </div>
            </div>

            <!-- Items Breakdown Rows -->
            <div class="space-y-2.5 py-1">
                @foreach ($order->items as $item)
                    <div class="space-y-0.5">
                        <div class="flex justify-between items-start gap-2">
                            <span class="font-bold text-slate-900 text-xs">
                                {{ $item->menu->name ?? 'Menu' }}
                            </span>
                            <span class="font-bold text-slate-900 shrink-0 text-xs">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-[10px] text-slate-500">
                            <span>{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                        </div>
                        @if ($item->special_request)
                            <p class="text-[10px] text-slate-600 italic bg-slate-50 px-1.5 py-0.5 rounded print:bg-transparent print:p-0">
                                Catatan: {{ $item->special_request }}
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Dashed Divider -->
            <div class="receipt-divider border-t border-dashed border-slate-300 my-2"></div>

            <!-- Financial Totals -->
            <div class="py-1 space-y-1.5 text-xs">
                <div class="flex justify-between items-center text-slate-600 text-[11px]">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-slate-600 text-[11px]">
                    <span>Pajak Restoran (PB1)</span>
                    <span class="text-[10px] text-slate-500">Termasuk</span>
                </div>
                <div class="flex justify-between items-center font-bold text-slate-900 pt-1.5 text-sm border-t border-slate-200 print:border-black">
                    <span class="tracking-wide">TOTAL</span>
                    <span class="text-base font-extrabold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-[11px] pt-1 text-slate-600">
                    <span>Metode Bayar</span>
                    <span class="font-bold text-slate-800 uppercase px-2 py-0.5 rounded bg-slate-100 text-[10px] print:bg-transparent print:p-0">
                        {{ $order->payment?->payment_method?->label() ?? 'Tunai' }}
                    </span>
                </div>
                <div class="flex justify-between items-center text-[11px] text-slate-600">
                    <span>Diterima</span>
                    <span>Rp {{ number_format($order->payment?->amount_paid ?? $order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-[11px] font-bold text-slate-900">
                    <span>Kembalian</span>
                    <span>Rp {{ number_format($order->payment?->change_amount ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Dashed Divider -->
            <div class="receipt-divider border-t border-dashed border-slate-300 my-3"></div>

            <!-- Decorative Clean Barcode (Vector SVG) -->
            <div class="flex flex-col items-center justify-center pt-1 pb-2">
                <div class="flex items-center gap-[3px] h-9 overflow-hidden">
                    @php
                        $codeHash = md5($order->order_code);
                        $widths = [2, 1, 3, 1, 2, 4, 1, 3, 2, 1, 2, 3, 1, 4, 2, 1, 3, 2, 1, 3, 1, 2, 4, 1, 2, 3, 1, 2, 3, 1];
                    @endphp
                    @foreach ($widths as $idx => $w)
                        <div class="h-full bg-slate-800 print:bg-black" style="width: {{ $w }}px;"></div>
                        @if ($idx % 3 === 0)
                            <div style="width: 2px;"></div>
                        @endif
                    @endforeach
                </div>
                <span class="text-[9px] tracking-widest text-slate-500 mt-1 font-mono uppercase">{{ $order->order_code }}</span>
            </div>

            <!-- Receipt Footer Messages -->
            <div class="text-center pt-2 space-y-1 text-[11px] text-slate-500">
                <p class="font-bold text-slate-800 text-xs">Terima Kasih Atas Kunjungan Anda!</p>
                <p class="text-[10px]">Silakan menikmati hidangan Anda.</p>
                <p class="text-[9px] text-slate-400 pt-0.5">Simpan struk ini sebagai bukti transaksi resmi.</p>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    @page {
        size: auto;
        margin: 5mm;
    }

    html, body {
        background: #ffffff !important;
        color: #000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        min-height: 100% !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Hide non-print areas */
    header, footer, nav, .print\:hidden {
        display: none !important;
    }

    main {
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
        width: 100% !important;
    }

    /* Center receipt horizontally on the printed sheet */
    .receipt-paper {
        width: 78mm !important;
        max-width: 78mm !important;
        margin: 0 auto !important;
        padding: 4mm 6mm !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: transparent !important;
        font-size: 11px !important;
        line-height: 1.35 !important;
        color: #000000 !important;
    }

    .receipt-paper * {
        color: #000000 !important;
    }

    .receipt-divider {
        border-top: 1px dashed #000000 !important;
        margin-top: 6px !important;
        margin-bottom: 6px !important;
    }
}
</style>
@endsection

