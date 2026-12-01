@extends('layouts.customer')

@section('title', 'Katalog Menu - ' . $table->table_number)

@section('content')
<div class="space-y-5" id="menu-app">
    <!-- Welcome Banner -->
    <div class="bg-orange-600 rounded-2xl p-5 text-white shadow-sm relative overflow-hidden">
        <div class="relative z-10">
            <span class="inline-block px-2.5 py-0.5 rounded-lg bg-orange-500/80 text-orange-100 text-xs font-semibold mb-2">
                {{ $table->table_number }} &bull; Kapasitas {{ $table->capacity }} Orang
            </span>
            <h2 class="text-xl font-bold tracking-tight">Selamat Datang di Bibek72</h2>
            <p class="text-xs text-orange-100 mt-1">Pilih menu favorit Anda, tentukan jumlah, dan pesan langsung dari meja Anda tanpa perlu mendaftar akun.</p>
        </div>
        <div class="absolute -right-6 -bottom-8 w-32 h-32 bg-orange-500/30 rounded-full pointer-events-none"></div>
    </div>

    @unless ($isOpen)
        <div class="rounded-2xl border-2 border-rose-200 bg-rose-50 p-5">
            <h3 class="text-base font-bold text-rose-900">Restoran Sedang Tutup</h3>
            <p class="text-sm text-rose-800 mt-1">
                Pemesanan hanya dapat dilakukan pada jam operasional{{ $operatingHours ? ' ' . $operatingHours : '' }}.
                Silakan kembali lagi nanti.
            </p>
        </div>
    @endunless

    @if ($myOrders->isNotEmpty())
        <div class="rounded-2xl border-2 border-orange-200 bg-orange-50 p-4">
            <h3 class="text-sm font-bold text-orange-900 mb-3">Pesanan Anda yang Sedang Berjalan</h3>

            <div class="space-y-2">
                @foreach ($myOrders as $myOrder)
                    <a href="{{ route('customer.order.status', $myOrder->order_code) }}"
                        class="flex items-center justify-between gap-3 p-3 rounded-xl bg-white border border-orange-200 hover:border-orange-300 transition">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $myOrder->order_code }}</p>
                            <p class="text-xs text-slate-500">{{ $myOrder->status->label() }} &bull; {{ $myOrder->created_at->format('H:i') }} WIB</p>
                        </div>
                        <span class="text-sm font-bold text-orange-600 whitespace-nowrap">
                            Rp {{ number_format($myOrder->total_amount, 0, ',', '.') }}
                        </span>
                    </a>
                @endforeach
            </div>

            <p class="text-[11px] text-orange-800/80 mt-3">Ketuk untuk melihat status pesanan.</p>
        </div>
    @endif

    <!-- Search Bar -->
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <input
            type="text"
            id="search-input"
            oninput="filterMenus()"
            placeholder="Cari makanan atau minuman..."
            class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600 text-sm shadow-xs"
        >
    </div>

    <!-- Category Pills Navigation -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none text-xs font-medium">
        <button
            type="button"
            onclick="selectCategory('all')"
            class="category-pill active whitespace-nowrap px-4 py-2 rounded-xl transition-colors bg-orange-600 text-white font-semibold"
            data-cat="all"
        >
            Semua Menu
        </button>
        @foreach ($categories as $cat)
            <button
                type="button"
                onclick="selectCategory('{{ $cat->id }}')"
                class="category-pill whitespace-nowrap px-4 py-2 rounded-xl transition-colors bg-white border border-slate-200 text-slate-700 hover:bg-slate-50"
                data-cat="{{ $cat->id }}"
            >
                {{ $cat->name }}
            </button>
        @endforeach
    </div>

    <!-- Menus Grouped by Category -->
    @foreach ($categories as $category)
        <div class="category-section space-y-3" id="cat-section-{{ $category->id }}" data-category-id="{{ $category->id }}">
            <div class="flex items-center justify-between pt-2">
                <h3 class="text-base font-bold text-slate-900 tracking-tight">{{ $category->name }}</h3>
                <span class="text-xs text-slate-400">{{ $category->menus->count() }} menu</span>
            </div>

            <div class="space-y-3">
                @foreach ($category->menus as $menu)
                    <div
                        class="menu-item bg-white rounded-2xl border border-slate-200 shadow-xs p-3.5 flex gap-3.5 hover:border-slate-300 transition-colors"
                        data-name="{{ strtolower($menu->name) }}"
                        data-desc="{{ strtolower($menu->description ?? '') }}"
                        data-category-id="{{ $category->id }}"
                    >
                        <!-- Image / Icon -->
                        <div class="w-24 h-24 rounded-xl bg-slate-100 shrink-0 overflow-hidden relative flex items-center justify-center">
                            @if ($menu->image_path)
                                <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-slate-300 flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Info & Action -->
                        <div class="flex-1 flex flex-col justify-between min-w-0">
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm leading-snug">{{ $menu->name }}</h4>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $menu->description ?? 'Hidangan lezat siap saji' }}</p>
                            </div>

                            <div class="flex items-center justify-between mt-2 pt-1">
                                <span class="font-bold text-orange-600 text-sm">{{ $menu->formatted_price }}</span>

                                <!-- Add / Counter Button -->
                                <div id="btn-container-{{ $menu->id }}">
                                    <button
                                        type="button"
                                        onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }})"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-xs font-semibold shadow-xs transition-colors"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>Tambah</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div id="empty-search" class="hidden bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
        <p class="font-medium text-slate-700">Menu tidak ditemukan</p>
        <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
    </div>
</div>
@endsection

@section('cart-drawer')
<!-- Sticky Bottom Floating Bar -->
<div id="sticky-cart-bar" class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 p-4 shadow-lg transition-transform transform translate-y-full max-w-2xl mx-auto">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-700 flex items-center justify-center font-bold text-sm relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span id="badge-total-qty" class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-orange-600 text-white text-[10px] flex items-center justify-center font-bold">0</span>
            </div>
            <div>
                <p class="text-xs text-slate-500">Total Pembayaran</p>
                <p id="bar-total-amount" class="text-base font-bold text-slate-900 leading-tight">Rp 0</p>
            </div>
        </div>

        <button
            type="button"
            onclick="openCartModal()"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-semibold text-sm rounded-xl transition-colors shadow-sm"
        >
            <span>Lihat Pesanan</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </button>
    </div>
</div>

<!-- Cart & Checkout Modal / Bottom Sheet -->
<div id="cart-modal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-end sm:items-center justify-center hidden">
    <div class="bg-white w-full sm:max-w-lg rounded-t-3xl sm:rounded-2xl max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
        <!-- Modal Header -->
        <div class="p-4 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center font-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base leading-tight">Keranjang Pesanan</h3>
                    <p class="text-xs text-slate-500">{{ $table->table_number }}</p>
                </div>
            </div>

            <button type="button" onclick="closeCartModal()" class="p-1.5 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Form for Checkout -->
        <form method="POST" action="{{ route('customer.order.checkout', $table->qr_token) }}" id="checkout-form" class="flex-1 overflow-y-auto p-4 space-y-4">
            @csrf

            <!-- Cart Items List -->
            <div class="space-y-3" id="cart-items-container">
                <!-- Dynamically populated by JS -->
            </div>

            <!-- Customer Identity (No Registration Required) -->
            <div class="pt-4 border-t border-slate-200 space-y-3">
                <div class="bg-orange-50 border border-orange-200 rounded-xl p-3 text-xs text-orange-800 flex items-start gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-orange-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Pemesanan tanpa akun. Cukup cantumkan nama pemanggil agar pesanan diantar dengan tepat ke meja Anda.</span>
                </div>

                <div>
                    <label for="customer_name" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Pemesan <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="customer_name"
                        name="customer_name"
                        required
                        placeholder="Contoh: Budi Santoso"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:bg-white text-sm"
                    >
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">
                        Catatan Tambahan Keseluruhan (Opsional)
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="Contoh: Tolong disajikan bersamaan..."
                        class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:bg-white text-xs"
                    ></textarea>
                </div>
            </div>

            <!-- Hidden Input for Items JSON payload -->
            <input type="hidden" name="items" id="items-json-input" value="[]">

            <!-- Summary & Submit -->
            <div class="pt-3 border-t border-slate-200 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-600">Total Pembayaran</span>
                    <span id="modal-total-amount" class="text-lg font-bold text-orange-600">Rp 0</span>
                </div>

                <button
                    type="submit"
                    class="w-full py-3 px-4 bg-orange-600 hover:bg-orange-700 text-white font-semibold rounded-xl text-sm transition-colors shadow-sm flex items-center justify-center gap-2"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Kirim Pesanan Sekarang</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // In-memory cart state
    let cart = {};

    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function addToCart(id, name, price) {
        if (!cart[id]) {
            cart[id] = { id, menu_id: id, name, price, quantity: 1, special_request: '' };
        } else {
            cart[id].quantity += 1;
        }
        updateCartUI();
    }

    function decrementItem(id) {
        if (cart[id]) {
            cart[id].quantity -= 1;
            if (cart[id].quantity <= 0) {
                delete cart[id];
            }
            updateCartUI();
        }
    }

    function incrementItem(id) {
        if (cart[id]) {
            cart[id].quantity += 1;
            updateCartUI();
        }
    }

    function updateCartPayload() {
        const payload = Object.values(cart).map(item => ({
            id: item.id,
            menu_id: item.menu_id || item.id,
            name: item.name,
            price: item.price,
            quantity: item.quantity,
            special_request: item.special_request || ''
        }));
        document.getElementById('items-json-input').value = JSON.stringify(payload);
    }

    function updateSpecialRequest(id, note) {
        if (cart[id]) {
            cart[id].special_request = note;
            updateCartPayload();
        }
    }

    function updateCartUI() {
        const itemIds = Object.keys(cart);
        let totalQty = 0;
        let totalAmount = 0;

        itemIds.forEach(id => {
            totalQty += cart[id].quantity;
            totalAmount += cart[id].price * cart[id].quantity;
        });

        // 1. Update Sticky Bottom Bar
        const stickyBar = document.getElementById('sticky-cart-bar');
        const badgeQty = document.getElementById('badge-total-qty');
        const barTotal = document.getElementById('bar-total-amount');

        if (totalQty > 0) {
            stickyBar.classList.remove('translate-y-full');
            badgeQty.innerText = totalQty;
            barTotal.innerText = formatRupiah(totalAmount);
        } else {
            stickyBar.classList.add('translate-y-full');
            closeCartModal();
        }

        // 2. Update Modal Cart Items Container
        const container = document.getElementById('cart-items-container');
        container.innerHTML = '';

        itemIds.forEach(id => {
            const item = cart[id];
            const div = document.createElement('div');
            div.className = 'p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-2';
            div.innerHTML = `
                <div class="flex items-center justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-slate-900 truncate">${item.name}</p>
                        <p class="text-[11px] text-orange-600 font-semibold">${formatRupiah(item.price)}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" onclick="decrementItem(${item.id})" class="w-7 h-7 rounded-lg bg-white border border-slate-300 text-slate-700 flex items-center justify-center font-bold text-xs hover:bg-slate-100">-</button>
                        <span class="w-6 text-center text-xs font-bold text-slate-900">${item.quantity}</span>
                        <button type="button" onclick="incrementItem(${item.id})" class="w-7 h-7 rounded-lg bg-orange-600 text-white flex items-center justify-center font-bold text-xs hover:bg-orange-700">+</button>
                    </div>
                </div>
                <div>
                    <input
                        type="text"
                        placeholder="Catatan menu (contoh: pedas sedang, tanpa es)..."
                        value="${item.special_request || ''}"
                        oninput="updateSpecialRequest(${item.id}, this.value)"
                        class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-orange-600"
                    >
                </div>
            `;
            container.appendChild(div);
        });

        // 3. Update hidden payload and modal total
        updateCartPayload();
        document.getElementById('modal-total-amount').innerText = formatRupiah(totalAmount);
    }

    function openCartModal() {
        document.getElementById('cart-modal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeCartModal() {
        document.getElementById('cart-modal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function selectCategory(catId) {
        // Update pill active styles
        document.querySelectorAll('.category-pill').forEach(btn => {
            if (btn.getAttribute('data-cat') === catId) {
                btn.className = 'category-pill active whitespace-nowrap px-4 py-2 rounded-xl transition-colors bg-orange-600 text-white font-semibold';
            } else {
                btn.className = 'category-pill whitespace-nowrap px-4 py-2 rounded-xl transition-colors bg-white border border-slate-200 text-slate-700 hover:bg-slate-50';
            }
        });

        // Show/hide sections
        document.querySelectorAll('.category-section').forEach(sec => {
            if (catId === 'all' || sec.getAttribute('data-category-id') === catId) {
                sec.classList.remove('hidden');
            } else {
                sec.classList.add('hidden');
            }
        });
    }

    function filterMenus() {
        const query = document.getElementById('search-input').value.toLowerCase().trim();
        let visibleCount = 0;

        document.querySelectorAll('.menu-item').forEach(item => {
            const name = item.getAttribute('data-name');
            const desc = item.getAttribute('data-desc');
            const match = name.includes(query) || desc.includes(query);

            if (match) {
                item.classList.remove('hidden');
                visibleCount++;
            } else {
                item.classList.add('hidden');
            }
        });

        // Hide empty category sections
        document.querySelectorAll('.category-section').forEach(sec => {
            const visibleItems = sec.querySelectorAll('.menu-item:not(.hidden)');
            if (visibleItems.length === 0) {
                sec.classList.add('hidden');
            } else {
                sec.classList.remove('hidden');
            }
        });

        const emptyMsg = document.getElementById('empty-search');
        if (visibleCount === 0) {
            emptyMsg.classList.remove('hidden');
        } else {
            emptyMsg.classList.add('hidden');
        }
    }
</script>
@endsection

