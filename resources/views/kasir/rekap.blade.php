@extends('layouts.app')

@section('title', 'Rekap Transaksi Kasir')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('kasir.dashboard') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Antrean
                </a>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Rekap Transaksi Kasir</h1>
            <p class="text-sm text-slate-500 mt-0.5">Laporan ringkasan penerimaan pembayaran harian restoran</p>
        </div>

        <!-- Date Filter Form -->
        <form method="GET" action="{{ route('kasir.rekap') }}" class="flex items-center gap-2">
            <input type="date" name="date" value="{{ $selectedDate }}"
                class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 bg-white text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-orange-500">
            <button type="submit"
                class="px-3.5 py-2 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs shadow-xs transition">
                Filter
            </button>
            @if ($selectedDate !== now()->toDateString())
                <a href="{{ route('kasir.rekap') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                    Hari Ini
                </a>
            @endif
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Total Revenue -->
        <div class="col-span-2 sm:col-span-1 p-4 rounded-2xl bg-orange-50 border border-orange-200 shadow-xs">
            <span class="text-xs font-semibold text-orange-700 uppercase tracking-wide block">Total Pendapatan</span>
            <p class="text-xl font-extrabold text-orange-600 mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-orange-700 mt-0.5">{{ $totalTransactions }} transaksi berhasil</p>
        </div>

        <!-- Tunai -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">Tunai</span>
            <p class="text-lg font-bold text-slate-900 mt-1">
                Rp {{ number_format($totalTunai, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ $payments->where('payment_method.value', 'tunai')->count() }} transaksi</p>
        </div>

        <!-- QRIS -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">QRIS</span>
            <p class="text-lg font-bold text-slate-900 mt-1">
                Rp {{ number_format($totalQris, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ $payments->where('payment_method.value', 'qris')->count() }} transaksi</p>
        </div>

        <!-- Debit -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">Kartu Debit</span>
            <p class="text-lg font-bold text-slate-900 mt-1">
                Rp {{ number_format($totalDebit, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ $payments->where('payment_method.value', 'debit')->count() }} transaksi</p>
        </div>

        <!-- Total Transaksi -->
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide block">Volume Transaksi</span>
            <p class="text-lg font-bold text-slate-900 mt-1">{{ $totalTransactions }}</p>
            <p class="text-[11px] text-green-700 font-medium mt-0.5">Status 100% lunas</p>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Rincian Transaksi Tanggal {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}
            </h3>
            <span class="text-xs text-slate-500 font-medium">{{ $totalTransactions }} Pembayaran</span>
        </div>

        @if ($payments->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Belum Ada Transaksi</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Tidak ditemukan data pembayaran pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Kode &amp; Meja</th>
                            <th class="py-3 px-4">Pelanggan</th>
                            <th class="py-3 px-4">Petugas Kasir</th>
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Diterima</th>
                            <th class="py-3 px-4">Kembalian</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($payments as $payment)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-medium">
                                    {{ $payment->paid_at ? $payment->paid_at->format('H:i') : '-' }} WIB
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $payment->order->order_code ?? '-' }}</div>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-orange-700 bg-orange-50 px-2 py-0.5 rounded-md border border-orange-200 mt-0.5">
                                        {{ $payment->order->table->table_number ?? 'Meja -' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap font-medium text-slate-800">
                                    {{ $payment->order->customer_name ?? '-' }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                    {{ $payment->cashier->name ?? 'Kasir' }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold
                                        {{ $payment->payment_method->value === 'tunai' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                        {{ $payment->payment_method->value === 'qris' ? 'bg-orange-50 text-orange-700 border border-orange-200' : '' }}
                                        {{ $payment->payment_method->value === 'debit' ? 'bg-purple-50 text-purple-700 border border-purple-200' : '' }}">
                                        {{ $payment->payment_method->label() }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap font-extrabold text-slate-900">
                                    Rp {{ number_format($payment->order->total_amount ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                    Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                    Rp {{ number_format($payment->change_amount, 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                    @if ($payment->order)
                                        <a href="{{ route('kasir.orders.receipt', $payment->order) }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition shadow-xs">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                            Struk
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

