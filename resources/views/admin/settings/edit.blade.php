@extends('layouts.app')

@section('title', 'Pengaturan Pembayaran')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="pb-6 border-b border-slate-200">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Pembayaran</h1>
        <p class="text-sm text-slate-500 mt-1">Unggah QRIS statis restoran agar pelanggan dapat membayar langsung dari meja.</p>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-sm font-medium text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="open_time" class="block text-sm font-medium text-slate-700 mb-1.5">Jam Buka</label>
                    <input type="time" id="open_time" name="open_time" value="{{ old('open_time', $openTime) }}"
                        class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600">
                </div>
                <div>
                    <label for="close_time" class="block text-sm font-medium text-slate-700 mb-1.5">Jam Tutup</label>
                    <input type="time" id="close_time" name="close_time" value="{{ old('close_time', $closeTime) }}"
                        class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600">
                </div>
            </div>
            <p class="text-xs text-slate-500 -mt-2">
                Di luar jam ini pelanggan tidak dapat memesan lewat QR meja. Kosongkan keduanya agar pemesanan selalu terbuka.
                Jam tutup lebih kecil dari jam buka berarti melewati tengah malam, misalnya 17:00 sampai 02:00.
            </p>

            <div>
                <label for="qris_merchant_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Merchant</label>
                <input type="text" id="qris_merchant_name" name="qris_merchant_name"
                    value="{{ old('qris_merchant_name', $qrisMerchantName) }}"
                    placeholder="Bibek72 Digital Dining"
                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-orange-600 focus:border-orange-600">
                <p class="text-xs text-slate-500 mt-1.5">Ditampilkan di bawah QRIS supaya pelanggan yakin tidak salah transfer.</p>
            </div>

            <div>
                <label for="qris_image" class="block text-sm font-medium text-slate-700 mb-1.5">Gambar QRIS</label>
                <input type="file" id="qris_image" name="qris_image" accept="image/*"
                    class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                <p class="text-xs text-slate-500 mt-1.5">JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="py-2.5 px-5 rounded-xl bg-orange-600 text-white font-semibold text-sm hover:bg-orange-700 transition shadow-xs">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h2 class="text-sm font-bold text-slate-900 tracking-tight mb-4">QRIS Aktif</h2>

        @if ($qrisImagePath)
            <div class="flex flex-col sm:flex-row items-start gap-5">
                <img src="{{ asset('storage/' . $qrisImagePath) }}" alt="QRIS {{ $qrisMerchantName }}"
                    class="w-48 h-48 object-contain rounded-xl border border-slate-200 bg-white p-2">
                <div class="space-y-3">
                    <p class="text-sm text-slate-700">
                        Pelanggan melihat QRIS ini di halaman status pesanan saat status masih
                        <strong class="font-semibold">Menunggu Pembayaran</strong>.
                    </p>
                    <form action="{{ route('admin.settings.qris.destroy') }}" method="POST"
                        onsubmit="return confirm('Hapus QRIS? Pelanggan akan kembali diarahkan membayar di kasir.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="py-2 px-4 rounded-xl bg-white border border-rose-200 text-rose-700 font-semibold text-xs hover:bg-rose-50 transition">
                            Hapus QRIS
                        </button>
                    </form>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-500">
                Belum ada QRIS yang diunggah. Selama kosong, pelanggan diarahkan membayar di kasir seperti biasa.
            </p>
        @endif
    </div>
</div>
@endsection
