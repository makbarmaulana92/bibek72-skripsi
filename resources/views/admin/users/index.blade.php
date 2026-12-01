@extends('layouts.app')

@section('title', 'Manajemen Staf Pengguna')

@section('content')
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Staf Pengguna</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data dan hak akses akun pegawai (Administrator, Kasir, dan Petugas Dapur)</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs shadow-xs transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Staf Baru
            </a>
        </div>
    </div>

    <!-- Quick Role Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.users.index') }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ !request('role') ? 'bg-orange-50/70 border-orange-300 ring-2 ring-orange-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Semua Pengguna</span>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $roleCounts['total'] }}</p>
            <p class="text-xs text-orange-700 font-medium mt-1">Total staf aktif</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ request('role') === 'admin' ? 'bg-orange-50/70 border-orange-300 ring-2 ring-orange-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Administrator</span>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $roleCounts['admin'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Hak akses penuh</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'kasir']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ request('role') === 'kasir' ? 'bg-green-50/70 border-green-300 ring-2 ring-green-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kasir</span>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $roleCounts['kasir'] }}</p>
            <p class="text-xs text-green-700 font-medium mt-1">POS &amp; pembayaran</p>
        </a>

        <a href="{{ route('admin.users.index', ['role' => 'dapur']) }}"
            class="p-4 rounded-2xl border transition shadow-xs {{ request('role') === 'dapur' ? 'bg-amber-50/70 border-amber-300 ring-2 ring-amber-200' : 'bg-white border-slate-200 hover:border-slate-300' }}">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Petugas Dapur</span>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $roleCounts['dapur'] }}</p>
            <p class="text-xs text-amber-700 font-medium mt-1">KDS &amp; pengolahan</p>
        </a>
    </div>

    <!-- Search and Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Filter Tabs -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl overflow-x-auto">
            <a href="{{ route('admin.users.index', ['search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ !request('role') ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Semua
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'admin', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ request('role') === 'admin' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Admin
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'kasir', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ request('role') === 'kasir' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Kasir
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'dapur', 'search' => $search]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ request('role') === 'dapur' ? 'bg-white text-orange-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                Dapur
            </a>
        </div>

        <!-- Search Input -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2 w-full md:w-72">
            @if (request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            <div class="relative w-full">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama atau email..."
                    class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            @if ($search)
                <a href="{{ route('admin.users.index', ['role' => request('role')]) }}" class="px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-700 bg-slate-100 rounded-xl">Reset</a>
            @endif
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        @if ($users->isEmpty())
            <div class="p-12 text-center text-xs text-slate-500">
                Tidak ada data pengguna yang ditemukan.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Nama Lengkap</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Peran (Role)</th>
                            <th class="py-3 px-4">Terdaftar Sejak</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-600 font-bold flex items-center justify-center text-[11px]">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $user->name }}</span>
                                        @if ($user->id === auth()->id())
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-orange-700">Anda</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $user->email }}</td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold
                                        {{ $user->role->value === 'admin' ? 'bg-orange-50 text-orange-700 border border-orange-200' : '' }}
                                        {{ $user->role->value === 'kasir' ? 'bg-green-50 text-green-700 border border-green-200' : '' }}
                                        {{ $user->role->value === 'dapur' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}">
                                        {{ $user->role->label() }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-orange-600 hover:bg-orange-50 transition"
                                            title="Edit Staf">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-1.5 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition cursor-pointer"
                                                    title="Hapus Staf">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

