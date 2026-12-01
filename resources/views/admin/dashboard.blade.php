@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Administrator</h1>
            <p class="text-sm text-slate-500 mt-1">Ringkasan performa bisnis, statistik penjualan, dan pemantauan operasional restoran</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 transition shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Laporan Transaksi
            </a>

            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-orange-50 border border-orange-200 text-orange-700 hover:bg-orange-100 transition shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Kelola Staf
            </a>
        </div>
    </div>

    <!-- Overview Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Pendapatan -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Pendapatan</span>
                <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-green-700 font-medium mt-1">Keseluruhan transaksi</p>
        </div>

        <!-- Omset Hari Ini -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Omset Hari Ini</span>
                <div class="w-8 h-8 rounded-lg bg-green-50 text-green-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-orange-600 mt-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $todayOrdersCount }} pesanan hari ini</p>
        </div>

        <!-- Meja Aktif -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Meja Terisi</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $activeTablesCount }} / {{ $totalTablesCount }}</p>
            <p class="text-xs text-amber-700 font-medium mt-1">{{ $totalTablesCount - $activeTablesCount }} meja tersedia</p>
        </div>

        <!-- Menu & Staf -->
        <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Menu &amp; Staf</span>
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $totalMenusCount }} Menu</p>
            <p class="text-xs text-slate-500 mt-1">{{ $totalStaffCount }} staf terdaftar</p>
        </div>
    </div>

    <!-- Charts & Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Daily Sales Bar Chart (7 Days) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Grafik Penjualan 7 Hari Terakhir
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tren omset penjualan harian restoran</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-orange-50 text-orange-700 border border-orange-200">
                    Harian
                </span>
            </div>

            <!-- CSS/Tailwind Bar Chart -->
            <div class="h-56 flex items-end justify-between gap-3 pt-6 pb-2 px-2 border-b border-slate-100">
                @foreach ($dailySales as $day)
                    <div class="flex-1 flex flex-col items-center h-full justify-end group">
                        <!-- Bar Value Tooltip on Hover -->
                        <div class="text-[10px] font-bold text-slate-700 mb-1.5 opacity-90 transition-opacity">
                            @if ($day['revenue'] > 0)
                                Rp {{ number_format($day['revenue'] / 1000, 0) }}k
                            @else
                                0
                            @endif
                        </div>

                        <!-- Bar Pillar -->
                        <div class="w-full max-w-[42px] bg-orange-100 group-hover:bg-orange-600 rounded-t-xl transition-all duration-300 relative"
                            style="height: {{ $day['bar_percent'] }}%;">
                            <div class="absolute inset-0 bg-orange-600 rounded-t-xl opacity-80 group-hover:opacity-100 transition"></div>
                        </div>

                        <!-- Day Label -->
                        <div class="mt-2 text-center">
                            <span class="block text-xs font-bold text-slate-800">{{ $day['day_name'] }}</span>
                            <span class="block text-[10px] text-slate-400">{{ $day['short_date'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Monthly Sales Summary Strip -->
            <div class="pt-4 mt-2 flex items-center justify-between text-xs text-slate-500">
                <span class="font-medium">Omset 6 Bulan Terakhir:</span>
                <div class="flex items-center gap-3 overflow-x-auto">
                    @foreach ($monthlySales as $m)
                        <span class="whitespace-nowrap">
                            <strong>{{ $m['month_name'] }}:</strong> Rp {{ number_format($m['revenue'], 0, ',', '.') }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Top Selling Menu Items -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                        Menu Terlaris
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Paling diminati pelanggan</p>
                </div>
            </div>

            @if ($topSellingMenus->isEmpty())
                <div class="text-center py-10">
                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <p class="text-xs text-slate-500">Belum ada data penjualan menu.</p>
                </div>
            @else
                <div class="space-y-3.5">
                    @foreach ($topSellingMenus as $index => $item)
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50/70 border border-slate-100 hover:bg-slate-50 transition">
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-lg font-extrabold text-xs flex items-center justify-center shrink-0
                                    {{ $index === 0 ? 'bg-amber-100 text-amber-800' : ($index === 1 ? 'bg-slate-200 text-slate-700' : 'bg-orange-50 text-orange-700') }}">
                                    #{{ $index + 1 }}
                                </span>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 leading-tight">{{ $item->menu->name ?? 'Menu' }}</h4>
                                    <span class="text-[10px] text-slate-500">{{ $item->menu->category->name ?? 'Kategori' }}</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-extrabold text-slate-900 block">{{ $item->total_sold }} Porsi</span>
                                <span class="text-[10px] text-slate-500">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Orders Live Oversight Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Pesanan Terbaru Restoran
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Pemantauan aktivitas pesanan secara langsung</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-orange-600 hover:text-orange-700">
                Lihat Semua Laporan &rarr;
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="p-8 text-center text-xs text-slate-500">
                Belum ada transaksi pesanan yang masuk.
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
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $order->created_at->format('H:i') }} WIB</td>
                                <td class="py-3 px-4 font-bold text-slate-900 whitespace-nowrap">{{ $order->order_code }}</td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                                        {{ $order->table->table_number ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-medium text-slate-800 whitespace-nowrap">{{ $order->customer_name }}</td>
                                <td class="py-3 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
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
                                <td class="py-3 px-4 whitespace-nowrap text-slate-600">
                                    {{ $order->payment ? $order->payment->payment_method->label() : 'Belum Bayar' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Quick Shortcuts Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="{{ route('admin.categories.index') }}" class="p-4 bg-white rounded-2xl border border-slate-200 shadow-xs hover:border-orange-400 hover:shadow-sm transition group">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-2 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <h4 class="font-bold text-slate-900 text-xs">Kelola Kategori</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Atur kategori makanan</p>
        </a>

        <a href="{{ route('admin.menus.index') }}" class="p-4 bg-white rounded-2xl border border-slate-200 shadow-xs hover:border-orange-400 hover:shadow-sm transition group">
            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-2 group-hover:bg-green-600 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h4 class="font-bold text-slate-900 text-xs">Katalog Menu</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Harga &amp; status stok</p>
        </a>

        <a href="{{ route('admin.tables.index') }}" class="p-4 bg-white rounded-2xl border border-slate-200 shadow-xs hover:border-orange-400 hover:shadow-sm transition group">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-2 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
            </div>
            <h4 class="font-bold text-slate-900 text-xs">Meja &amp; QR Code</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Cetak QR meja fisik</p>
        </a>

        <a href="{{ route('admin.users.index') }}" class="p-4 bg-white rounded-2xl border border-slate-200 shadow-xs hover:border-orange-400 hover:shadow-sm transition group">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-2 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <h4 class="font-bold text-slate-900 text-xs">Staf Pengguna</h4>
            <p class="text-[11px] text-slate-500 mt-0.5">Kelola akun pegawai</p>
        </a>
    </div>
</div>
@endsection
