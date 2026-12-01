@extends('layouts.app')

@section('title', 'Ubah Meja')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-6 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Ubah Data Meja</h1>
            <p class="text-sm text-slate-500 mt-1">Perbarui nomor atau kapasitas meja {{ $table->table_number }}</p>
        </div>
        <a href="{{ route('admin.tables.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <form method="POST" action="{{ route('admin.tables.update', $table) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="table_number" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor / Nama Meja <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    id="table_number"
                    name="table_number"
                    value="{{ old('table_number', $table->table_number) }}"
                    required
                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600 text-sm @error('table_number') border-red-300 @enderror"
                >
                @error('table_number')
                    <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="capacity" class="block text-sm font-medium text-slate-700 mb-1.5">Kapasitas Tempat Duduk <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input
                            type="number"
                            id="capacity"
                            name="capacity"
                            value="{{ old('capacity', $table->capacity) }}"
                            required
                            min="1"
                            max="50"
                            class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600 text-sm @error('capacity') border-red-300 @enderror"
                        >
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 text-sm">Orang</span>
                    </div>
                    @error('capacity')
                        <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Meja <span class="text-red-500">*</span></label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600 text-sm"
                    >
                        <option value="tersedia" {{ old('status', $table->status->value) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="terisi" {{ old('status', $table->status->value) === 'terisi' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.tables.index') }}" class="px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-medium text-sm rounded-xl transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

