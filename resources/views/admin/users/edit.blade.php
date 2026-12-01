@extends('layouts.app')

@section('title', 'Edit Staf ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Back to Users -->
    <div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Staf
        </a>
    </div>

    <!-- Header Page -->
    <div class="pb-4 border-b border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Data Staf</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi dan hak akses untuk {{ $user->name }}</p>
    </div>

    <!-- Edit User Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
                @error('name')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500" required>
                @error('email')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role Selection -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">Peran Pengguna</label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($roles as $r)
                        <label class="relative flex flex-col p-3 rounded-xl border-2 cursor-pointer transition select-none text-center
                            {{ old('role', $user->role->value) === $r->value ? 'border-orange-600 bg-orange-50/50 text-orange-700 font-bold' : 'border-slate-200 hover:border-slate-300 text-slate-700 font-semibold' }}">
                            <input type="radio" name="role" value="{{ $r->value }}" class="sr-only" {{ old('role', $user->role->value) === $r->value ? 'checked' : '' }}>
                            <span class="text-xs">{{ $r->label() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('role')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                <strong>Ubah Password (Opsional):</strong>
                <p class="text-[11px] text-slate-500">Kosongkan kolom password di bawah ini jika Anda tidak ingin mengubah password akun.</p>
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Password Baru (Opsional)</label>
                <input type="password" name="password" id="password"
                    placeholder="Minimal 8 karakter jika ingin diubah"
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                @error('password')
                    <p class="text-xs text-red-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    placeholder="Ulangi password baru"
                    class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 focus:outline-hidden focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
            </div>

            <!-- Actions -->
            <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold shadow-xs transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

