<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistem Restoran') - Bibek72</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 font-sans antialiased min-h-screen flex flex-col">
    <!-- Header / Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 w-full shadow-2xs print:hidden">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 w-full gap-4">
                <!-- Left: Logo & Brand -->
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isKasir() ? route('kasir.dashboard') : route('dapur.dashboard')) }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-orange-600 flex items-center justify-center text-white font-bold text-lg shadow-xs shrink-0 group-hover:bg-orange-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="flex items-center">
                            <span class="text-xl font-bold tracking-tight text-slate-900">Bibek72</span>
                            <span class="ml-2 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-orange-50 text-orange-700 border border-orange-200 whitespace-nowrap">
                                {{ auth()->user()->role->label() ?? 'Staff' }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Center: Navigation Menu (Desktop) -->
                @if (auth()->user()->isAdmin())
                    <nav class="hidden md:flex items-center gap-1 lg:gap-1.5">
                        <a href="{{ route('admin.dashboard') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Kategori
                        </a>
                        <a href="{{ route('admin.menus.index') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.menus.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Menu Makanan &amp; Minuman
                        </a>
                        <a href="{{ route('admin.tables.index') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.tables.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Meja &amp; QR Code
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Laporan
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Staf Pengguna
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Pembayaran
                        </a>
                    </nav>
                @elseif (auth()->user()->isKasir())
                    <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                        <a href="{{ route('kasir.dashboard') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('kasir.dashboard') || request()->routeIs('kasir.orders.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Antrean Kasir
                        </a>
                        <a href="{{ route('kasir.rekap') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('kasir.rekap') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Rekap Transaksi
                        </a>
                    </nav>
                @elseif (auth()->user()->isDapur())
                    <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                        <a href="{{ route('dapur.dashboard') }}" class="whitespace-nowrap px-3 py-2 text-xs lg:text-sm font-medium rounded-xl transition-colors {{ request()->routeIs('dapur.dashboard') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Antrean Dapur
                        </a>
                    </nav>
                @endif

                <!-- Right: User Info & Actions -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-slate-900 leading-tight whitespace-nowrap">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 whitespace-nowrap">{{ auth()->user()->email }}</p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors border border-slate-200 hover:border-red-200 shadow-2xs whitespace-nowrap">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>

                    <!-- Mobile Hamburger Button -->
                    <button type="button" id="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Toggle navigation menu" class="md:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition border border-slate-200">
                        <svg id="menu-icon-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="menu-icon-close" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Collapsible Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 shadow-md">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Kategori
                </a>
                <a href="{{ route('admin.menus.index') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.menus.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Menu Makanan &amp; Minuman
                </a>
                <a href="{{ route('admin.tables.index') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.tables.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Meja &amp; QR Code
                </a>
                <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Laporan
                </a>
                <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Staf Pengguna
                </a>
            @elseif (auth()->user()->isKasir())
                <a href="{{ route('kasir.dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('kasir.dashboard') || request()->routeIs('kasir.orders.*') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Antrean Kasir
                </a>
                <a href="{{ route('kasir.rekap') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('kasir.rekap') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Rekap Transaksi
                </a>
            @elseif (auth()->user()->isDapur())
                <a href="{{ route('dapur.dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-xl transition {{ request()->routeIs('dapur.dashboard') ? 'bg-orange-50 text-orange-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                    Antrean Dapur
                </a>
            @endif

            <div class="pt-3 mt-2 border-t border-slate-100 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-500">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </header>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                iconOpen.classList.add('hidden');
                iconClose.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
                iconOpen.classList.remove('hidden');
                iconClose.classList.add('hidden');
            }
        }
    </script>

    <!-- Main Content -->
    <main class="flex-1 py-8 print:py-0 print:m-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 print:max-w-none print:px-0 print:mx-0">
            @if (session('success'))
                <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex items-center gap-3 print:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 flex items-center gap-3 print:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500 print:hidden">
        <div class="max-w-7xl mx-auto px-4">
            Sistem Pemesanan Restoran Berbasis QR Code &copy; {{ date('Y') }}
        </div>
    </footer>
</body>
</html>
