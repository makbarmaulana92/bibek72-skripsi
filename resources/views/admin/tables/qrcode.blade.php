@extends('layouts.app')

@section('title', 'Cetak QR Code - ' . $table->table_number)

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <!-- Non-print Actions Header -->
    <div class="flex items-center justify-between pb-6 border-b border-slate-200 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Kartu Meja &amp; QR Code</h1>
            <p class="text-sm text-slate-500 mt-1">Pratinjau kartu meja siap cetak untuk ditempel pada meja fisik</p>
        </div>
        <a href="{{ route('admin.tables.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-end gap-3 print:hidden">
        <a
            href="{{ route('admin.tables.qrcode.download', $table) }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm rounded-xl transition-colors border border-slate-200"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            <span>Unduh SVG</span>
        </a>

        <button
            type="button"
            onclick="window.print()"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-medium text-sm rounded-xl transition-colors shadow-sm"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak Kartu Meja</span>
        </button>
    </div>

    <!-- Printable Table Card -->
    <div class="bg-white rounded-3xl border-2 border-slate-300 p-8 shadow-sm text-center relative overflow-hidden print:border-slate-800 print:shadow-none print:m-0 print:p-8">
        <!-- Top Banner / Logo -->
        <div class="inline-flex items-center justify-center gap-2.5 mb-6">
            <div class="w-10 h-10 rounded-xl bg-orange-600 text-white flex items-center justify-center font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <span class="text-2xl font-bold tracking-tight text-slate-900">Bibek72</span>
        </div>

        <!-- Table Title -->
        <div class="mb-6">
            <div class="inline-block px-4 py-1.5 rounded-full bg-orange-50 text-orange-700 text-xs font-semibold uppercase tracking-wider mb-2 border border-orange-200">
                Meja Makan Restoran
            </div>
            <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $table->table_number }}</h2>
            <p class="text-xs text-slate-500 mt-1">Kapasitas: {{ $table->capacity }} Orang</p>
        </div>

        <!-- QR Code SVG Container -->
        <div class="w-72 h-72 mx-auto bg-white p-4 rounded-2xl border-2 border-slate-200 flex items-center justify-center shadow-sm">
            <div class="w-full h-full flex items-center justify-center">
                {!! $svg !!}
            </div>
        </div>

        <!-- Instructions -->
        <div class="mt-6 space-y-1.5">
            <p class="text-base font-bold text-slate-900">Pindai QR Code untuk Memesan</p>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Buka kamera smartphone Anda dan arahkan ke QR Code di atas untuk langsung melihat menu dan membuat pesanan.
            </p>
        </div>

        <!-- Order URL direct display -->
        <div class="mt-6 pt-4 border-t border-slate-100 text-[11px] text-slate-400 font-mono">
            {{ $table->order_url }}
        </div>
    </div>
</div>

<style>
@media print {
    body {
        background-color: white !important;
    }
    header, footer, .print\:hidden {
        display: none !important;
    }
    main {
        padding: 0 !important;
    }
}
</style>
@endsection

