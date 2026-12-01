<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Halaman pengaturan pembayaran QRIS restoran.
     */
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'qrisImagePath' => Setting::get(Setting::QRIS_IMAGE),
            'qrisMerchantName' => Setting::get(Setting::QRIS_MERCHANT),
            'openTime' => Setting::get(Setting::OPEN_TIME),
            'closeTime' => Setting::get(Setting::CLOSE_TIME),
        ]);
    }

    /**
     * Simpan nama merchant dan gambar QRIS statis.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'qris_merchant_name' => ['nullable', 'string', 'max:255'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'open_time' => ['nullable', 'date_format:H:i'],
            'close_time' => ['nullable', 'date_format:H:i', 'required_with:open_time'],
        ], [
            'qris_image.image' => 'Berkas QRIS harus berupa gambar.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 4 MB.',
            'open_time.date_format' => 'Jam buka harus berformat HH:MM.',
            'close_time.date_format' => 'Jam tutup harus berformat HH:MM.',
            'close_time.required_with' => 'Jam tutup wajib diisi bila jam buka diisi.',
        ]);

        Setting::put(Setting::QRIS_MERCHANT, $request->input('qris_merchant_name'));
        Setting::put(Setting::OPEN_TIME, $request->input('open_time'));
        Setting::put(Setting::CLOSE_TIME, $request->input('close_time'));

        if ($request->hasFile('qris_image')) {
            $previous = Setting::get(Setting::QRIS_IMAGE);

            if ($previous && Storage::disk('public')->exists($previous)) {
                Storage::disk('public')->delete($previous);
            }

            Setting::put(Setting::QRIS_IMAGE, $request->file('qris_image')->store('qris', 'public'));
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan pembayaran berhasil disimpan.');
    }

    /**
     * Hapus gambar QRIS sehingga pelanggan kembali diarahkan ke kasir.
     */
    public function destroyQris(): RedirectResponse
    {
        $path = Setting::get(Setting::QRIS_IMAGE);

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        Setting::put(Setting::QRIS_IMAGE, null);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Gambar QRIS dihapus. Pelanggan kembali diarahkan membayar di kasir.');
    }
}
