@extends('layouts.customer')

@section('title', 'Status Pesanan #' . $order->order_code)

@section('content')
<div class="space-y-6">
    <!-- Header Status Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    {{ $order->table->table_number }}
                </span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">{{ $order->order_code }}</h2>
                <p class="text-sm text-slate-500 mt-0.5">Pemesan: <strong class="text-slate-800 font-semibold">{{ $order->customer_name }}</strong> &bull; {{ $order->created_at->format('H:i') }} WIB</p>
            </div>

            <div id="statusBadgeContainer">
                @if ($order->status->value === 'menunggu_pembayaran')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        Menunggu Bayar
                    </span>
                @elseif ($order->status->value === 'antrean_dapur')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200">
                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                        Antrean Dapur
                    </span>
                @elseif ($order->status->value === 'dimasak')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                        Sedang Dimasak
                    </span>
                @elseif ($order->status->value === 'siap_saji')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Siap Disajikan
                    </span>
                @elseif ($order->status->value === 'selesai')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Selesai
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                        Dibatalkan
                    </span>
                @endif
            </div>
        </div>

        <!-- Live Description Box -->
        <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
            <div class="p-2 rounded-lg bg-orange-100/70 text-orange-700 shrink-0 mt-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p id="statusLabel" class="text-sm font-bold text-slate-900">{{ $order->status->label() }}</p>
                <p id="statusDescription" class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $order->status->description() }}</p>
            </div>
        </div>
    </div>

    <!-- Pembayaran QRIS Statis -->
    @if ($qrisImagePath && $order->status === \App\Enums\OrderStatus::MenungguPembayaran)
        <div class="bg-white rounded-2xl border-2 border-orange-200 p-5 shadow-xs">
            <div class="flex items-center gap-2 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
                <h3 class="text-sm font-bold text-slate-900 tracking-tight">Bayar Langsung dari Meja</h3>
            </div>

            <div class="flex flex-col items-center text-center">
                <img src="{{ asset('storage/' . $qrisImagePath) }}" alt="QRIS pembayaran"
                    class="w-52 h-52 object-contain rounded-xl border border-slate-200 bg-white p-2">

                @if ($qrisMerchantName)
                    <p class="mt-3 text-sm font-semibold text-slate-900">{{ $qrisMerchantName }}</p>
                @endif

                <p class="mt-1 text-xs text-slate-500">Nominal yang harus dibayar</p>
                <p class="text-2xl font-extrabold text-orange-600 mt-0.5">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </p>

                <ol class="mt-4 text-left text-xs text-slate-600 space-y-1.5 w-full max-w-xs mx-auto list-decimal list-inside">
                    <li>Scan QRIS di atas dengan aplikasi pembayaran Anda.</li>
                    <li>Masukkan nominal persis seperti tertera.</li>
                    <li>Setelah berhasil, tekan tombol di bawah ini.</li>
                </ol>

                <form action="{{ route('customer.order.qris.claim', $order->order_code) }}" method="POST" class="w-full mt-5"
                    onsubmit="return confirm('Tekan OK hanya jika pembayaran benar-benar sudah berhasil.');">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-orange-600 text-white font-semibold text-sm hover:bg-orange-700 transition shadow-xs">
                        Saya Sudah Bayar
                    </button>
                </form>

                <p class="mt-3 text-[11px] text-slate-500 leading-relaxed">
                    Kasir akan memeriksa pembayaran Anda sebelum pesanan diteruskan ke dapur.
                    Anda juga tetap bisa membayar tunai di kasir.
                </p>
            </div>
        </div>
    @endif

    <!-- Timeline Progress Tracker -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Progres Pesanan
            </h3>
            <span id="syncIndicator" class="text-[11px] text-slate-600 flex items-center gap-1.5 font-normal">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-orange-600 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Memperbarui live...
            </span>
        </div>

        @php
            $currentStep = $order->status->stepIndex();
            $steps = [
                1 => ['label' => 'Pesanan Masuk', 'sub' => $order->status === \App\Enums\OrderStatus::MenungguVerifikasi ? 'Menunggu Verifikasi' : 'Menunggu Bayar'],
                2 => ['label' => 'Antrean Dapur', 'sub' => 'Terverifikasi'],
                3 => ['label' => 'Sedang Dimasak', 'sub' => 'Diproses Koki'],
                4 => ['label' => 'Siap Disajikan', 'sub' => 'Menuju Meja'],
                5 => ['label' => 'Pesanan Selesai', 'sub' => 'Selesai'],
            ];
        @endphp

        <div class="relative pl-6 space-y-6 before:absolute before:left-[15px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
            @foreach ($steps as $stepNum => $step)
                @php
                    $isDone = $currentStep > $stepNum;
                    $isActive = $currentStep === $stepNum;
                    $isPending = $currentStep < $stepNum;
                @endphp
                <div class="relative flex items-start gap-3.5 step-row" data-step="{{ $stepNum }}">
                    <!-- Step circle -->
                    <div class="step-circle -ml-[31px] w-8 h-8 rounded-full border-2 flex items-center justify-center transition-colors shrink-0 z-10
                        {{ $isDone ? 'bg-green-600 border-green-600 text-white' : '' }}
                        {{ $isActive ? 'bg-orange-600 border-orange-600 text-white ring-4 ring-orange-100' : '' }}
                        {{ $isPending ? 'bg-white border-slate-300 text-slate-400' : '' }}">
                        @if ($isDone)
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        @elseif ($isActive)
                            <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
                        @else
                            <span class="text-xs font-semibold">{{ $stepNum }}</span>
                        @endif
                    </div>

                    <!-- Step content -->
                    <div class="pt-0.5">
                        <p class="step-label text-sm font-semibold {{ $isActive ? 'text-orange-600' : ($isDone ? 'text-slate-800' : 'text-slate-400') }}">
                            {{ $step['label'] }}
                        </p>
                        <p class="step-sub text-xs {{ $isActive ? 'text-slate-600' : ($isDone ? 'text-slate-600' : 'text-slate-400') }}">
                            {{ $step['sub'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Order Items Details -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                Rincian Pesanan
            </h3>
            <span class="text-xs text-slate-500 font-medium">{{ $order->items->sum('quantity') }} Item</span>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach ($order->items as $item)
                <div class="p-4 flex items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-orange-50 text-orange-700 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $item->quantity }}x
                            </span>
                            <span class="text-sm font-bold text-slate-900">{{ $item->menu->name ?? 'Menu' }}</span>
                        </div>
                        <p class="text-xs text-slate-500">
                            @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            @if ($item->menu && $item->menu->category)
                                &bull; <span class="text-slate-400">{{ $item->menu->category->name }}</span>
                            @endif
                        </p>
                        @if ($item->special_request)
                            <div class="mt-1.5 flex items-start gap-1.5 text-xs text-amber-700 bg-amber-50/80 px-2.5 py-1 rounded-lg border border-amber-200/60 max-w-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0 mt-0.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                                <span>Catatan: {{ $item->special_request }}</span>
                            </div>
                        @endif
                    </div>

                    <span class="text-sm font-bold text-slate-900 shrink-0">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </span>
                </div>
            @endforeach
        </div>

        @if ($order->notes)
            <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 text-xs text-slate-600 flex items-start gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span><strong>Catatan Pesanan:</strong> {{ $order->notes }}</span>
            </div>
        @endif

        <div class="p-5 bg-slate-50/70 border-t border-slate-200 flex items-center justify-between">
            <span class="text-sm font-bold text-slate-900">Total Pembayaran</span>
            <span class="text-lg font-extrabold text-orange-600">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row items-center gap-3">
        @if (! in_array($order->status, [\App\Enums\OrderStatus::Selesai, \App\Enums\OrderStatus::Dibatalkan], true))
        <a href="{{ route('customer.order.menu', $order->table->qr_token) }}"
            class="w-full sm:flex-1 py-3 px-4 rounded-xl bg-orange-600 text-white font-semibold text-sm hover:bg-orange-700 transition flex items-center justify-center gap-2 shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Pesan Menu Tambahan
        </a>
        @endif

        <button type="button" onclick="location.reload()"
            class="w-full sm:w-auto py-3 px-4 rounded-xl bg-white border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Muat Ulang
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const orderCode = @json($order->order_code);
        const checkUrl = "{{ route('customer.order.status.check', $order->order_code) }}";
        let pollInterval = null;

        const badgeTemplates = {
            menunggu_pembayaran: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>Menunggu Bayar</span>',
            menunggu_verifikasi: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200"><span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>Menunggu Verifikasi</span>',
            antrean_dapur: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200"><span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>Antrean Dapur</span>',
            dimasak: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200"><span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>Sedang Dimasak</span>',
            siap_saji: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>Siap Disajikan</span>',
            selesai: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200"><svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Selesai</span>',
            dibatalkan: '<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">Dibatalkan</span>'
        };

        function updateStepUI(stepIndex) {
            document.querySelectorAll('.step-row').forEach(row => {
                const stepNum = parseInt(row.getAttribute('data-step'), 10);
                const circle = row.querySelector('.step-circle');
                const label = row.querySelector('.step-label');
                const sub = row.querySelector('.step-sub');

                circle.className = 'step-circle -ml-[31px] w-8 h-8 rounded-full border-2 flex items-center justify-center transition-colors shrink-0 z-10';
                label.className = 'step-label text-sm font-semibold';
                sub.className = 'step-sub text-xs';

                if (stepIndex > stepNum) {
                    // Completed
                    circle.classList.add('bg-green-600', 'border-green-600', 'text-white');
                    circle.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
                    label.classList.add('text-slate-800');
                    sub.classList.add('text-slate-600');
                } else if (stepIndex === stepNum) {
                    // Active
                    circle.classList.add('bg-orange-600', 'border-orange-600', 'text-white', 'ring-4', 'ring-orange-100');
                    circle.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-white"></span>';
                    label.classList.add('text-orange-600');
                    sub.classList.add('text-slate-600');
                } else {
                    // Pending
                    circle.classList.add('bg-white', 'border-slate-300', 'text-slate-400');
                    circle.innerHTML = `<span class="text-xs font-semibold">${stepNum}</span>`;
                    label.classList.add('text-slate-400');
                    sub.classList.add('text-slate-400');
                }
            });
        }

        async function pollStatus() {
            try {
                const response = await fetch(checkUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) return;

                const data = await response.json();

                // Update text and description
                const labelEl = document.getElementById('statusLabel');
                const descEl = document.getElementById('statusDescription');
                const badgeContainer = document.getElementById('statusBadgeContainer');

                if (labelEl) labelEl.textContent = data.status_label;
                if (descEl) descEl.textContent = data.status_description;
                if (badgeContainer && badgeTemplates[data.status]) {
                    badgeContainer.innerHTML = badgeTemplates[data.status];
                }

                // Update step progress
                updateStepUI(data.step_index);

                // Stop polling if completed or cancelled
                if (data.status === 'selesai' || data.status === 'dibatalkan') {
                    if (pollInterval) clearInterval(pollInterval);
                    const syncEl = document.getElementById('syncIndicator');
                    if (syncEl) syncEl.innerHTML = '<span class="text-green-600 font-medium">Status final</span>';
                }
            } catch (err) {
                console.error('Polling status error:', err);
            }
        }

        // Poll every 3.5 seconds
        pollInterval = setInterval(pollStatus, 3500);
    });
</script>
@endsection

