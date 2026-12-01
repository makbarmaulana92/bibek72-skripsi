@extends('layouts.app')

@section('title', 'Proses Pembayaran #' . $order->order_code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back to Dashboard -->
    <div>
        <a href="{{ route('kasir.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Antrean Kasir
        </a>
    </div>

    <!-- Header Details -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1 text-xs font-bold text-orange-700 bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    {{ $order->table->table_number ?? 'Meja -' }}
                </span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs text-slate-500 font-medium">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pembayaran: {{ $order->order_code }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pemesan: <strong class="text-slate-800">{{ $order->customer_name }}</strong></p>
        </div>

        <div class="text-right sm:text-right bg-orange-50 border border-orange-200 p-4 rounded-2xl">
            <span class="text-xs text-orange-700 font-medium uppercase tracking-wide block">Total Tagihan</span>
            <span class="text-2xl font-extrabold text-orange-600">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Order Items Breakdown -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Item Pesanan
                </h3>
                <span class="text-xs font-semibold text-slate-500">{{ $order->items->sum('quantity') }} porsi</span>
            </div>

            <div class="divide-y divide-slate-100 max-h-[380px] overflow-y-auto">
                @foreach ($order->items as $item)
                    <div class="p-4 flex items-start justify-between gap-3 text-xs">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded bg-orange-50 text-orange-700 font-bold text-[11px]">
                                    {{ $item->quantity }}x
                                </span>
                                <span class="font-bold text-slate-800">{{ $item->menu->name ?? 'Menu' }}</span>
                            </div>
                            <p class="text-slate-400 text-[11px]">@ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                            @if ($item->special_request)
                                <p class="text-amber-700 text-[11px] font-medium bg-amber-50 px-2 py-0.5 rounded border border-amber-200/60 mt-1">
                                    Catatan: {{ $item->special_request }}
                                </p>
                            @endif
                        </div>
                        <span class="font-bold text-slate-900 shrink-0">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            @if ($order->notes)
                <div class="p-3.5 bg-slate-50 border-t border-slate-100 text-xs text-slate-600">
                    <strong>Catatan Khusus Pesanan:</strong>
                    <p class="mt-0.5 text-slate-500 italic">{{ $order->notes }}</p>
                </div>
            @endif

            <div class="p-4 bg-slate-50/50 border-t border-slate-200 flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-700">Subtotal Item</span>
                <span class="font-bold text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Payment Input Form -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Pilih Metode &amp; Selesaikan Pembayaran
            </h3>

            <form method="POST" action="{{ route('kasir.orders.pay.process', $order) }}" id="paymentForm" class="space-y-5">
                @csrf

                <!-- Payment Method Radio Grid -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="payment-method-card relative flex flex-col items-center p-3.5 rounded-xl border-2 cursor-pointer transition text-center select-none border-orange-600 bg-orange-50/50 text-orange-700 font-semibold" data-method="tunai">
                            <input type="radio" name="payment_method" value="tunai" class="sr-only" checked>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mb-1 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span class="text-xs">Uang Tunai</span>
                        </label>

                        <label class="payment-method-card relative flex flex-col items-center p-3.5 rounded-xl border-2 cursor-pointer transition text-center select-none border-slate-200 hover:border-slate-300 text-slate-700 font-semibold" data-method="qris">
                            <input type="radio" name="payment_method" value="qris" class="sr-only">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mb-1 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span class="text-xs">QRIS</span>
                        </label>

                        <label class="payment-method-card relative flex flex-col items-center p-3.5 rounded-xl border-2 cursor-pointer transition text-center select-none border-slate-200 hover:border-slate-300 text-slate-700 font-semibold" data-method="debit">
                            <input type="radio" name="payment_method" value="debit" class="sr-only">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mb-1 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <span class="text-xs">Kartu Debit</span>
                        </label>
                    </div>
                </div>

                <!-- Cash Section -->
                <div id="cashSection" class="space-y-4 pt-2">
                    <div>
                        <label for="amountPaidInput" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                            Nominal Uang Diterima (Rp)
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm">Rp</span>
                            <input type="number" name="amount_paid" id="amountPaidInput"
                                value="{{ old('amount_paid', $order->total_amount) }}"
                                min="{{ $order->total_amount }}" step="500"
                                class="w-full pl-11 pr-4 py-2.5 text-base font-extrabold rounded-xl border border-slate-300 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-slate-900"
                                required>
                        </div>
                        @error('amount_paid')
                            <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Quick Amount Buttons -->
                    <div>
                        <span class="block text-[11px] font-semibold text-slate-500 mb-1.5">Nominal Cepat:</span>
                        @php
                            $total = $order->total_amount;
                            $options = [$total];
                            $quickValues = [20000, 50000, 100000, 200000, 500000];
                            foreach ($quickValues as $qv) {
                                if ($qv > $total && !in_array($qv, $options)) {
                                    $options[] = $qv;
                                }
                            }
                            $options = array_slice($options, 0, 5);
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="setCashAmount({{ $total }})"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                Uang Pas
                            </button>
                            @foreach ($options as $opt)
                                @if ($opt !== $total)
                                    <button type="button" onclick="setCashAmount({{ $opt }})"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                        Rp {{ number_format($opt, 0, ',', '.') }}
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Realtime Change Calculation Box -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-slate-600 block">Kembalian</span>
                            <span class="text-[11px] text-slate-400">Diberikan ke pelanggan</span>
                        </div>
                        <span id="changeDisplay" class="text-xl font-extrabold text-green-600">
                            Rp 0
                        </span>
                    </div>
                </div>

                <!-- QRIS Notice Box -->
                <div id="qrisNotice" class="hidden p-4 rounded-xl bg-orange-50 border border-orange-200 text-xs text-orange-900 space-y-1">
                    <p class="font-bold flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Instruksi Pembayaran QRIS
                    </p>
                    <p class="text-orange-800 leading-relaxed">
                        Arahkan pelanggan untuk memindai QRIS statis/dinamis kasir senilai <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>. Pastikan notifikasi dana masuk telah diterima sebelum menekan tombol konfirmasi.
                    </p>
                </div>

                <!-- Debit Notice Box -->
                <div id="debitNotice" class="hidden p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 space-y-1">
                    <p class="font-bold text-slate-900 flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Instruksi Mesin EDC
                    </p>
                    <p class="text-slate-600 leading-relaxed">
                        Gesek atau masukkan kartu debit pelanggan pada mesin EDC sebesar <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>. Pastikan status transaksi EDC berhasil (Approved).
                    </p>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submitBtn"
                    class="w-full py-3.5 px-4 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Konfirmasi Pembayaran &amp; Teruskan ke Dapur
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const orderTotal = {{ $order->total_amount }};
    const amountPaidInput = document.getElementById('amountPaidInput');
    const changeDisplay = document.getElementById('changeDisplay');
    const submitBtn = document.getElementById('submitBtn');
    const cashSection = document.getElementById('cashSection');
    const qrisNotice = document.getElementById('qrisNotice');
    const debitNotice = document.getElementById('debitNotice');
    let currentMethod = 'tunai';

    function formatRupiah(amount) {
        return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function calculateChange() {
        if (currentMethod !== 'tunai') {
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            return;
        }

        const paid = parseInt(amountPaidInput.value, 10) || 0;
        const change = paid - orderTotal;

        if (change >= 0) {
            changeDisplay.textContent = formatRupiah(change);
            changeDisplay.className = 'text-xl font-extrabold text-green-600';
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            changeDisplay.textContent = 'Kurang ' + formatRupiah(Math.abs(change));
            changeDisplay.className = 'text-xl font-extrabold text-red-600';
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }
    }

    function setCashAmount(value) {
        amountPaidInput.value = value;
        calculateChange();
    }

    amountPaidInput.addEventListener('input', calculateChange);

    // Method selection handling
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.payment-method-card').forEach(c => {
                c.classList.remove('border-orange-600', 'bg-orange-50/50', 'text-orange-700');
                c.classList.add('border-slate-200', 'text-slate-700');
                const svg = c.querySelector('svg');
                if (svg) svg.classList.replace('text-orange-600', 'text-slate-500');
            });

            this.classList.add('border-orange-600', 'bg-orange-50/50', 'text-orange-700');
            this.classList.remove('border-slate-200', 'text-slate-700');
            const svg = this.querySelector('svg');
            if (svg) svg.classList.replace('text-slate-500', 'text-orange-600');

            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            currentMethod = this.getAttribute('data-method');

            if (currentMethod === 'tunai') {
                cashSection.classList.remove('hidden');
                qrisNotice.classList.add('hidden');
                debitNotice.classList.add('hidden');
                amountPaidInput.value = orderTotal;
                calculateChange();
            } else if (currentMethod === 'qris') {
                cashSection.classList.add('hidden');
                qrisNotice.classList.remove('hidden');
                debitNotice.classList.add('hidden');
                amountPaidInput.value = orderTotal;
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else if (currentMethod === 'debit') {
                cashSection.classList.add('hidden');
                qrisNotice.classList.add('hidden');
                debitNotice.classList.remove('hidden');
                amountPaidInput.value = orderTotal;
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });
    });

    calculateChange();
</script>
@endsection

