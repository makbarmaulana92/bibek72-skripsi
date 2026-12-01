@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Antrean Kasir &amp; Pembayaran</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola verifikasi pembayaran pesanan masuk dan teruskan ke antrean dapur</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('kasir.rekap') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Rekap Transaksi Harian
            </a>
            <button type="button" onclick="location.reload()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-orange-50 border border-orange-200 text-orange-700 hover:bg-orange-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Muat Ulang
            </button>
        </div>
    </div>

    <!-- Overview Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('kasir.dashboard', ['tab' => 'unpaid']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'unpaid' ? 'bg-amber-50/70 border-amber-300 ring-2 ring-amber-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Menunggu Bayar</span>
                <span class="w-2.5 h-2.5 rounded-full {{ $unpaidCount > 0 ? 'bg-amber-500 animate-pulse' : 'bg-slate-300' }}"></span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $unpaidCount }}</p>
            <p class="text-xs text-amber-700 font-medium mt-1">Perlu tindakan kasir</p>
        </a>

        <a href="{{ route('kasir.dashboard', ['tab' => 'kitchen']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'kitchen' ? 'bg-orange-50/70 border-orange-300 ring-2 ring-orange-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Diproses Dapur</span>
                <div class="w-6 h-6 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $kitchenCount }}</p>
            <p class="text-xs text-orange-700 font-medium mt-1">{{ $readyCount }} pesanan siap saji</p>
        </a>

        <a href="{{ route('kasir.dashboard', ['tab' => 'history']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'history' ? 'bg-green-50/70 border-green-300 ring-2 ring-green-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Transaksi Lunas</span>
                <div class="w-6 h-6 rounded-lg bg-green-100 text-green-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $todayPaidCount }}</p>
            <p class="text-xs text-green-700 font-medium mt-1">Hari ini</p>
        </a>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Omset Hari Ini</span>
                <div class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-xl font-bold text-slate-900 mt-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Total penerimaan</p>
        </div>
    </div>

    <!-- Filter & Tab Navigation -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Tab Buttons -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl overflow-x-auto">
            <a href="{{ route('kasir.dashboard', ['tab' => 'unpaid', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'unpaid' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Menunggu Pembayaran</span>
                @if ($unpaidCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">{{ $unpaidCount }}</span>
                @endif
            </a>

            <a href="{{ route('kasir.dashboard', ['tab' => 'verify', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'verify' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Perlu Verifikasi</span>
                @if ($verifyCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-600 text-white">{{ $verifyCount }}</span>
                @endif
            </a>

            <a href="{{ route('kasir.dashboard', ['tab' => 'kitchen', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'kitchen' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Sedang Diproses Dapur</span>
                @if ($kitchenCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-600 text-white">{{ $kitchenCount }}</span>
                @endif
            </a>

            <a href="{{ route('kasir.dashboard', ['tab' => 'history', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'history' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Riwayat Hari Ini</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">{{ $todayPaidCount }}</span>
            </a>
        </div>

        <!-- Search Input -->
        <form method="GET" action="{{ route('kasir.dashboard') }}" class="flex items-center gap-2 w-full md:w-72">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="relative w-full">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari kode pesanan / meja / nama..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            @if ($search)
                <a href="{{ route('kasir.dashboard', ['tab' => $tab]) }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-700 bg-slate-100 rounded-xl">Reset</a>
            @endif
        </form>
    </div>

    <!-- Orders Content Table / Cards -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if ($orders->isEmpty())
            <div class="p-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Tidak Ada Pesanan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    @if ($tab === 'unpaid')
                        Saat ini tidak ada antrean pesanan yang menunggu pembayaran.
                    @elseif ($tab === 'kitchen')
                        Tidak ada pesanan yang sedang aktif di dapur.
                    @else
                        Belum ada riwayat pesanan yang dibayar pada hari ini.
                    @endif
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
                            <th class="py-3 px-4">Rincian Menu</th>
                            <th class="py-3 px-4">Total Tagihan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-500 font-medium">
                                    {{ $order->created_at->format('H:i') }}
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ $order->created_at->diffForHumans() }}</span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">{{ $order->order_code }}</div>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-orange-700 bg-orange-50 px-2 py-0.5 rounded-md border border-orange-200 mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                        </svg>
                                        {{ $order->table->table_number ?? 'Meja -' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <p class="font-semibold text-slate-900">{{ $order->customer_name }}</p>
                                    @if ($order->notes)
                                        <p class="text-[11px] text-slate-500 truncate max-w-xs" title="{{ $order->notes }}">
                                            Catatan: {{ $order->notes }}
                                        </p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="space-y-1 max-w-xs">
                                        @foreach ($order->items->take(2) as $item)
                                            <div class="text-[11px] text-slate-700">
                                                <strong class="text-slate-900">{{ $item->quantity }}x</strong> {{ $item->menu->name ?? 'Menu' }}
                                                @if ($item->special_request)
                                                    <span class="text-amber-700 font-medium">({{ $item->special_request }})</span>
                                                @endif
                                            </div>
                                        @endforeach
                                        @if ($order->items->count() > 2)
                                            <p class="text-[10px] text-slate-400 font-semibold">+{{ $order->items->count() - 2 }} menu lainnya</p>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="text-sm font-extrabold text-slate-900">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </span>
                                    @if ($order->payment)
                                        <span class="block text-[10px] text-slate-500">
                                            {{ $order->payment->payment_method->label() }}
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($order->status->value === 'menunggu_pembayaran')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Menunggu Bayar
                                        </span>
                                    @elseif ($order->status->value === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif ($order->status->value === 'antrean_dapur')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span>
                                            Antrean Dapur
                                        </span>
                                    @elseif ($order->status->value === 'dimasak')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                            Sedang Dimasak
                                        </span>
                                    @elseif ($order->status->value === 'siap_saji')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Siap Disajikan
                                        </span>
                                    @elseif ($order->status->value === 'selesai')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-green-50 text-green-700 border border-green-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                    @if ($order->status->value === 'menunggu_pembayaran')
                                        <a href="{{ route('kasir.orders.pay', $order) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-600 text-white font-semibold text-xs hover:bg-orange-700 transition shadow-xs">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            Proses Bayar
                                        </a>

                                        <form action="{{ route('kasir.orders.cancel', $order) }}" method="POST" class="inline-block ml-1.5"
                                            onsubmit="return confirm('Batalkan pesanan {{ $order->order_code }}? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-700 font-semibold text-xs hover:bg-rose-50 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Batalkan
                                            </button>
                                        </form>
                                    @elseif ($order->status->value === 'menunggu_verifikasi')
                                        <form action="{{ route('kasir.orders.verify', $order) }}" method="POST" class="inline-block"
                                            onsubmit="return confirm('Konfirmasi dana QRIS {{ $order->order_code }} sudah masuk?');">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-600 text-white font-semibold text-xs hover:bg-orange-700 transition shadow-xs">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Verifikasi
                                            </button>
                                        </form>

                                        <form action="{{ route('kasir.orders.reject', $order) }}" method="POST" class="inline-block ml-1.5"
                                            onsubmit="return confirm('Tolak klaim pembayaran {{ $order->order_code }}? Pesanan kembali ke antrean bayar.');">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-700 font-semibold text-xs hover:bg-rose-50 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('kasir.orders.receipt', $order) }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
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

            @if ($orders->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<script>
    // Auto-refresh antrean kasir setiap 15 detik jika halaman sedang tidak aktif mengetik
    setTimeout(function autoReloadDashboard() {
        if (!document.hidden && !document.querySelector('input:focus, textarea:focus')) {
            window.location.reload();
        } else {
            setTimeout(autoReloadDashboard, 10000);
        }
    }, 15000);
</script>
@endsection
