@extends('layouts.app')

@section('title', 'Laporan Transaksi & Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan Transaksi &amp; Penjualan</h1>
            <p class="text-sm text-slate-500 mt-1">Riwayat lengkap penjualan, status pemesanan, dan ekspor data transaksi restoran</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.export', request()->all()) }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-green-600 hover:bg-green-700 text-white font-semibold text-xs shadow-xs transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Ekspor ke PDF
            </a>
        </div>
    </div>

    <!-- Filter Control Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <!-- Start Date -->
            <div>
                <label for="start_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                    class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-orange-500">
            </div>

            <!-- End Date -->
            <div>
                <label for="end_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                    class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-orange-500">
            </div>

            <!-- Payment Method -->
            <div>
                <label for="payment_method" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Metode Bayar</label>
                <select name="payment_method" id="payment_method"
                    class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-orange-500">
                    <option value="">Semua Metode</option>
                    @foreach ($paymentMethods as $pm)
                        <option value="{{ $pm->value }}" {{ $paymentMethod === $pm->value ? 'selected' : '' }}>
                            {{ $pm->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Order Status -->
            <div>
                <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Status Pesanan</label>
                <select name="status" id="status"
                    class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-orange-500">
                    <option value="">Semua Status</option>
                    @foreach ($orderStatuses as $st)
                        <option value="{{ $st->value }}" {{ $status === $st->value ? 'selected' : '' }}>
                            {{ $st->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="flex-1 py-2 px-3.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs shadow-xs transition text-center cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('admin.reports.index') }}" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Filtered Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Pendapatan Periode -->
        <div class="p-5 rounded-2xl bg-orange-50 border border-orange-200 shadow-xs">
            <span class="text-xs font-semibold text-orange-700 uppercase tracking-wide block">Total Pendapatan</span>
            <p class="text-2xl font-extrabold text-orange-600 mt-2">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="text-xs text-orange-700 mt-1">Sesuai filter tanggal</p>
        </div>

        <!-- Volume Pesanan -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">Total Pesanan</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $totalOrders }}</p>
            <p class="text-xs text-slate-500 mt-1">Transaksi masuk</p>
        </div>

        <!-- Pesanan Selesai -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">Pesanan Selesai</span>
            <p class="text-2xl font-extrabold text-green-600 mt-2">{{ $completedOrdersCount }}</p>
            <p class="text-xs text-green-700 mt-1">Telah disajikan</p>
        </div>

        <!-- Rata-rata per Pesanan -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">Rata-rata Tagihan</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">
                Rp {{ number_format($averageOrderValue, 0, ',', '.') }}
            </p>
            <p class="text-xs text-slate-500 mt-1">Per transaksi lunas</p>
        </div>
    </div>

    <!-- Transactions Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Data Transaksi Terfilter
            </h3>
            <span class="text-xs text-slate-500 font-medium">{{ $orders->total() }} Pesanan</span>
        </div>

        @if ($orders->isEmpty())
            <div class="p-12 text-center text-xs text-slate-500">
                Tidak ada data transaksi yang cocok dengan kriteria filter yang dipilih.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Kode Pesanan</th>
                            <th class="py-3 px-4">Meja</th>
                            <th class="py-3 px-4">Pelanggan</th>
                            <th class="py-3 px-4">Rincian Menu</th>
                            <th class="py-3 px-4">Metode Bayar</th>
                            <th class="py-3 px-4">Kasir</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Total Tagihan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    {{ $order->created_at->format('d/m/Y') }}
                                    <span class="block text-[10px] text-slate-400">{{ $order->created_at->format('H:i') }} WIB</span>
                                </td>

                                <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                                    {{ $order->order_code }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                        {{ $order->table->table_number ?? '-' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 font-medium text-slate-800 whitespace-nowrap">
                                    {{ $order->customer_name }}
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="space-y-0.5 max-w-xs">
                                        @foreach ($order->items->take(2) as $item)
                                            <div class="text-[11px] text-slate-700">
                                                <strong>{{ $item->quantity }}x</strong> {{ $item->menu->name ?? 'Menu' }}
                                            </div>
                                        @endforeach
                                        @if ($order->items->count() > 2)
                                            <span class="text-[10px] text-slate-400">+{{ $order->items->count() - 2 }} lainnya</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($order->payment)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold
                                            {{ $order->payment->payment_method->value === 'tunai' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                            {{ $order->payment->payment_method->value === 'qris' ? 'bg-orange-50 text-orange-700 border border-orange-200' : '' }}
                                            {{ $order->payment->payment_method->value === 'debit' ? 'bg-purple-50 text-purple-700 border border-purple-200' : '' }}">
                                            {{ $order->payment->payment_method->label() }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-[11px]">Belum Bayar</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $order->payment?->cashier?->name ?? '-' }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold
                                        {{ $order->status->value === 'selesai' ? 'bg-green-50 text-green-700 border border-green-200' : '' }}
                                        {{ $order->status->value === 'dimasak' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : '' }}
                                        {{ $order->status->value === 'antrean_dapur' ? 'bg-orange-50 text-orange-700 border border-orange-200' : '' }}
                                        {{ $order->status->value === 'siap_saji' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : '' }}
                                        {{ $order->status->value === 'menunggu_pembayaran' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                        {{ $order->status->value === 'dibatalkan' ? 'bg-red-50 text-red-700 border border-red-200' : '' }}">
                                        {{ $order->status->label() }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-right font-extrabold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

