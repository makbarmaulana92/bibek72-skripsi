@extends('layouts.app')

@section('title', 'Kitchen Display System (KDS)')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                    <span class="w-2 h-2 rounded-full bg-green-600 animate-pulse"></span>
                    KDS Aktif &bull; Sistem Penguncian FIFO
                </span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Kitchen Display System (KDS)</h1>
            <p class="text-sm text-slate-500 mt-0.5">Antrean tiket masak pesanan restoran dan penguncian tugas koki</p>
        </div>

        <div class="flex items-center gap-2">
            <span id="kdsTimer" class="text-xs font-mono text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200 flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Auto-refresh: 8s
            </span>

            <button type="button" onclick="location.reload()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-orange-50 border border-orange-200 text-orange-700 hover:bg-orange-100 transition shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Perbarui Antrean
            </button>
        </div>
    </div>

    <!-- Quick Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Antrean Masuk -->
        <a href="{{ route('dapur.dashboard', ['tab' => 'queue']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'queue' ? 'bg-amber-50/70 border-amber-300 ring-2 ring-amber-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Antrean Masuk</span>
                <span class="w-2.5 h-2.5 rounded-full {{ $queueCount > 0 ? 'bg-amber-500 animate-pulse' : 'bg-slate-300' }}"></span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $queueCount }}</p>
            <p class="text-xs text-amber-700 font-medium mt-1">Perlu diambil koki</p>
        </a>

        <!-- Sedang Dimasak -->
        <a href="{{ route('dapur.dashboard', ['tab' => 'cooking']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'cooking' ? 'bg-indigo-50/70 border-indigo-300 ring-2 ring-indigo-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Sedang Dimasak</span>
                <div class="w-6 h-6 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $cookingCount }}</p>
            <p class="text-xs text-indigo-700 font-medium mt-1">Dalam proses masak</p>
        </a>

        <!-- Siap Saji -->
        <a href="{{ route('dapur.dashboard', ['tab' => 'ready']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'ready' ? 'bg-emerald-50/70 border-emerald-300 ring-2 ring-emerald-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Siap Disajikan</span>
                <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $readyCount }}</p>
            <p class="text-xs text-emerald-700 font-medium mt-1">Menuju meja saji</p>
        </a>

        <!-- Tugas Saya -->
        <a href="{{ route('dapur.dashboard', ['tab' => 'my_tasks']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ $tab === 'my_tasks' ? 'bg-orange-50/70 border-orange-300 ring-2 ring-orange-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Tugas Saya</span>
                <div class="w-6 h-6 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $myTasksCount }}</p>
            <p class="text-xs text-orange-700 font-medium mt-1">Dikunci oleh Anda</p>
        </a>
    </div>

    <!-- Filter & Tab Navigation -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Tab Buttons -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl overflow-x-auto">
            <a href="{{ route('dapur.dashboard', ['tab' => 'all', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'all' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Semua Antrean</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">{{ $orders->count() }}</span>
            </a>

            <a href="{{ route('dapur.dashboard', ['tab' => 'queue', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'queue' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Antrean Masuk</span>
                @if ($queueCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">{{ $queueCount }}</span>
                @endif
            </a>

            <a href="{{ route('dapur.dashboard', ['tab' => 'cooking', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'cooking' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Sedang Dimasak</span>
                @if ($cookingCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-600 text-white">{{ $cookingCount }}</span>
                @endif
            </a>

            <a href="{{ route('dapur.dashboard', ['tab' => 'ready', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'ready' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Siap Saji</span>
                @if ($readyCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white">{{ $readyCount }}</span>
                @endif
            </a>

            <a href="{{ route('dapur.dashboard', ['tab' => 'my_tasks', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-2 whitespace-nowrap {{ $tab === 'my_tasks' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                <span>Tugas Saya</span>
                @if ($myTasksCount > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-orange-600 text-white">{{ $myTasksCount }}</span>
                @endif
            </a>
        </div>

        <!-- Search Input -->
        <form method="GET" action="{{ route('dapur.dashboard') }}" class="flex items-center gap-2 w-full md:w-72">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="relative w-full">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari kode / meja / nama..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            @if ($search)
                <a href="{{ route('dapur.dashboard', ['tab' => $tab]) }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-700 bg-slate-100 rounded-xl">Reset</a>
            @endif
        </form>
    </div>

    <!-- Kitchen Display Orders Grid (FIFO) -->
    @if ($orders->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-xs">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Tidak Ada Tiket Pesanan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                @if ($tab === 'queue')
                    Tidak ada antrean pesanan baru yang menunggu untuk dimasak.
                @elseif ($tab === 'cooking')
                    Tidak ada pesanan yang sedang dimasak saat ini.
                @elseif ($tab === 'ready')
                    Semua pesanan yang siap saji telah selesai diantarkan.
                @elseif ($tab === 'my_tasks')
                    Anda tidak memiliki pesanan aktif yang sedang Anda kunci.
                @else
                    Antrean dapur saat ini sedang kosong. Dapur siap menerima pesanan baru dari kasir.
                @endif
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($orders as $order)
                @php
                    $isLockedByMe = $order->isLockedBy(auth()->user());
                    $isLockedByOther = $order->isLocked() && ! $isLockedByMe;
                    $lockHolder = $order->activeLock?->chef?->name ?? 'Petugas Lain';
                    $minutesAgo = $order->created_at->diffInMinutes();
                @endphp

                <div class="bg-white rounded-2xl border shadow-xs flex flex-col justify-between transition overflow-hidden
                    {{ $order->status->value === 'dimasak' ? 'border-indigo-300 ring-1 ring-indigo-200' : '' }}
                    {{ $order->status->value === 'siap_saji' ? 'border-emerald-300 ring-1 ring-emerald-200' : '' }}
                    {{ $order->status->value === 'antrean_dapur' ? 'border-slate-200 hover:border-slate-300' : '' }}">

                    <!-- Card Header -->
                    <div class="p-4 border-b border-slate-100 bg-slate-50/60">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-orange-700 bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-200 mb-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                    </svg>
                                    {{ $order->table->table_number ?? 'Meja -' }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 tracking-tight">{{ $order->order_code }}</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pemesan: <strong class="text-slate-800">{{ $order->customer_name }}</strong></p>
                            </div>

                            <div class="text-right">
                                <span class="inline-block text-[11px] font-semibold px-2 py-0.5 rounded-md {{ $minutesAgo > 15 ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $order->created_at->format('H:i') }} ({{ $order->created_at->diffForHumans() }})
                                </span>

                                <div class="mt-2">
                                    @if ($order->status->value === 'antrean_dapur')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Antrean Masuk
                                        </span>
                                    @elseif ($order->status->value === 'dimasak')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                                            Sedang Dimasak
                                        </span>
                                    @elseif ($order->status->value === 'siap_saji')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Siap Disajikan
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Lock Indicator Status Banner -->
                        <div class="mt-3 pt-2.5 border-t border-slate-200/70 flex items-center justify-between text-xs">
                            <span class="text-[11px] text-slate-500">Status Kunci:</span>
                            @if ($isLockedByMe)
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-orange-700 bg-orange-50 px-2 py-0.5 rounded-md border border-orange-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    Anda Memproses
                                </span>
                            @elseif ($isLockedByOther)
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-800 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200" title="Pesanan ini sedang dikerjakan oleh {{ $lockHolder }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    Terkunci: {{ Str::limit($lockHolder, 14) }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">
                                    Belum Diambil
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Card Body (Items List) -->
                    <div class="p-4 space-y-3 flex-1">
                        <div class="divide-y divide-slate-100">
                            @foreach ($order->items as $item)
                                <div class="py-2.5 first:pt-0 last:pb-0 space-y-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-lg bg-orange-600 text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ $item->quantity }}
                                            </span>
                                            <span class="text-sm font-bold text-slate-900 leading-snug">
                                                {{ $item->menu->name ?? 'Menu' }}
                                            </span>
                                        </div>
                                        <span class="text-[10px] text-slate-400 font-medium shrink-0">
                                            {{ $item->menu->category->name ?? '' }}
                                        </span>
                                    </div>

                                    @if ($item->special_request)
                                        <div class="ml-8 p-1.5 rounded-md bg-amber-50 border border-amber-200/70 text-xs text-amber-800 flex items-start gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                            </svg>
                                            <span class="font-semibold">{{ $item->special_request }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if ($order->notes)
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                                <strong>Catatan Pesanan:</strong> {{ $order->notes }}
                            </div>
                        @endif
                    </div>

                    <!-- Card Actions -->
                    <div class="p-4 border-t border-slate-100 bg-slate-50/40">
                        @if ($order->status->value === 'siap_saji')
                            <!-- Action when food is ready to serve -->
                            <form method="POST" action="{{ route('dapur.orders.complete', $order) }}">
                                @csrf
                                <button type="submit"
                                    class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Pesanan Telah Disajikan (Selesai)
                                </button>
                            </form>
                        @elseif ($isLockedByOther)
                            <!-- Action when locked by another chef -->
                            <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-center text-xs text-amber-800 font-medium">
                                Sedang dikerjakan oleh <strong>{{ $lockHolder }}</strong>
                            </div>
                        @elseif ($isLockedByMe)
                            <!-- Action when locked by current chef -->
                            <div class="flex items-center gap-2">
                                @if ($order->status->value === 'antrean_dapur')
                                    <form method="POST" action="{{ route('dapur.orders.start-cooking', $order) }}" class="flex-1">
                                        @csrf
                                        <button type="submit"
                                            class="w-full py-2.5 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                            </svg>
                                            Mulai Masak
                                        </button>
                                    </form>
                                @elseif ($order->status->value === 'dimasak')
                                    <form method="POST" action="{{ route('dapur.orders.finish-cooking', $order) }}" class="flex-1">
                                        @csrf
                                        <button type="submit"
                                            class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Selesai Masak (Siap Saji)
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('dapur.orders.release', $order) }}">
                                    @csrf
                                    <button type="submit" title="Lepaskan kuncian pesanan kembali ke antrean"
                                        class="py-2.5 px-3 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 font-semibold text-xs transition flex items-center justify-center gap-1 cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
                                        Lepas
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Action when order is NOT locked -->
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('dapur.orders.claim', $order) }}" class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-2.5 px-3 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs transition flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        Ambil Pesanan (Klaim)
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('dapur.orders.start-cooking', $order) }}">
                                    @csrf
                                    <button type="submit" title="Ambil dan langsung mulai memasak"
                                        class="py-2.5 px-3 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 hover:bg-indigo-100 font-bold text-xs transition flex items-center justify-center gap-1 cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Masak
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
    // Refresh page every 8 seconds to update queue automatically
    document.addEventListener('DOMContentLoaded', function () {
        let secondsLeft = 8;
        const timerEl = document.getElementById('kdsTimer');

        setInterval(function () {
            secondsLeft--;
            if (timerEl) {
                timerEl.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>Auto-refresh: ${secondsLeft}s`;
            }
            if (secondsLeft <= 0) {
                location.reload();
            }
        }, 1000);
    });
</script>
@endsection
