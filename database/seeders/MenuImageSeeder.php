<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuImageSeeder extends Seeder
{
    /**
     * Folder sumber foto menu (ikut masuk repository).
     */
    protected const ASSET_DIR = __DIR__.'/assets/menu';

    /**
     * Folder tujuan di disk "public": storage/app/public/menus.
     * Diakses view lewat asset('storage/'.$menu->image_path).
     */
    protected const TARGET_DIR = 'menus';

    /**
     * Pemetaan nama menu => nama berkas di folder aset.
     * Foto asli diambil dari katalog GoFood Bibek72, disalin ke disk publik.
     *
     * @var array<string, string>
     */
    protected array $map = [
        'Bihun Bebek Spesial Bibek' => 'bihun-bebek-spesial-bibek.jpg',
        'Nasi Goreng Spesial Bibek' => 'nasi-goreng-spesial-bibek.jpg',
        'Bihun Kari Bebek' => 'bihun-kari-bebek.jpg',
        'Mie Udang Belacan' => 'mie-udang-belacan.jpg',
        'Nasi Goreng Ayam' => 'nasi-goreng-ayam.jpg',
        'Nasi Goreng Kecombrang' => 'nasi-goreng-kecombrang.jpg',
        'Nasi Goreng Kampung' => 'nasi-goreng-kampung.jpg',
        'Nasi Goreng Udang' => 'nasi-goreng-udang.jpg',
        'Kwetiau Goreng Ayam' => 'kwetiau-goreng-ayam.jpg',
        'Kwetiau Goreng Bebek' => 'kwetiau-goreng-bebek.jpg',
        'Kwetiau Goreng Udang' => 'kwetiau-goreng-udang.jpg',
        'Mie Goreng Ayam' => 'mie-goreng-ayam.jpg',
        'Mie Goreng Udang' => 'mie-goreng-udang.jpg',
        'Roti Bakar Kaya' => 'roti-bakar-kaya.jpg',
        'Cireng Bumbu Rujak' => 'cireng-bumbu-rujak.jpg',
        'Pisang Goreng Oma' => 'pisang-goreng-oma.jpg',
        'Singkong Goreng Oma' => 'singkong-goreng-oma.jpg',
        'Kentang Goreng Bibek' => 'kentang-goreng-bibek.jpg',
        'Cakalang Dabu-dabu' => 'cakalang-dabu-dabu.jpg',
        'Ayam Rempah Sambal Belacan' => 'ayam-rempah-sambal-belacan.jpg',
        'Cakalang Rica-rica' => 'cakalang-rica-rica.jpg',
        'Es Kopi Susu' => 'es-kopi-susu.jpg',
        'Es Songkit' => 'es-songkit.jpg',
        'Es Alpukat Cendol' => 'es-alpukat-cendol.jpg',
        'Es Thai Tea' => 'es-thai-tea.jpg',
        'Teh Tarik' => 'teh-tarik.jpg',
    ];

    /**
     * Salin foto ke storage publik lalu tautkan ke tiap menu.
     */
    public function run(): void
    {
        $disk = Storage::disk('public');

        if (! $disk->exists(self::TARGET_DIR)) {
            $disk->makeDirectory(self::TARGET_DIR);
        }

        $attached = 0;
        $missing = [];

        foreach ($this->map as $menuName => $fileName) {
            $source = self::ASSET_DIR.'/'.$fileName;

            if (! is_file($source)) {
                $missing[] = $fileName;

                continue;
            }

            $target = self::TARGET_DIR.'/'.$fileName;

            // Timpa supaya seeder aman dijalankan berulang kali.
            $disk->put($target, file_get_contents($source));

            $updated = Menu::where('name', $menuName)->update(['image_path' => $target]);

            if ($updated > 0) {
                $attached += $updated;
            } else {
                $this->command?->warn("Menu tidak ditemukan: {$menuName}");
            }
        }

        if ($missing !== []) {
            $this->command?->warn('Berkas aset hilang: '.implode(', ', $missing));
        }

        $this->command?->info("Foto menu terpasang: {$attached}");
    }
}
