<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $andalan = Category::where('slug', 'menu-andalan')->first();
        $nasiGoreng = Category::where('slug', 'nasi-goreng')->first();
        $kwetiau = Category::where('slug', 'kwetiau-goreng')->first();
        $mieGoreng = Category::where('slug', 'mie-goreng')->first();
        $rotiBakar = Category::where('slug', 'roti-bakar')->first();
        $cemilan = Category::where('slug', 'cemilan')->first();
        $lauk = Category::where('slug', 'lauk')->first();
        $ngopi = Category::where('slug', 'ngopi')->first();
        $spesial = Category::where('slug', 'spesial-bibek-72')->first();
        $ngeTeh = Category::where('slug', 'nge-teh')->first();

        $menus = [
            // Menu Andalan
            [
                'category_id' => $andalan?->id,
                'name' => 'Bihun Bebek Spesial Bibek',
                'description' => 'Perpaduan kuah rempah aromatik dan potongan daging bebek juicy, ditambah bihun yang smooth andalan Bibek 72.',
                'price' => 59000,
                'is_available' => true,
            ],
            [
                'category_id' => $andalan?->id,
                'name' => 'Nasi Goreng Spesial Bibek',
                'description' => 'Dengan potongan daging bebek yang gurih dan lembut.',
                'price' => 59000,
                'is_available' => true,
            ],
            [
                'category_id' => $andalan?->id,
                'name' => 'Bihun Kari Bebek',
                'description' => 'Kuahnya no santan-santan! Dengan kentang yang di pan-seared (ada aroma smokey) dan daging bebek yang juicy.',
                'price' => 64000,
                'is_available' => true,
            ],
            [
                'category_id' => $andalan?->id,
                'name' => 'Mie Udang Belacan',
                'description' => 'Dimasak dengan belacan khas Medan, rasanya pedas medok dan enak.',
                'price' => 59000,
                'is_available' => true,
            ],

            // Nasi Goreng
            [
                'category_id' => $nasiGoreng?->id,
                'name' => 'Nasi Goreng Ayam',
                'description' => 'Nasi goreng ayam racikan chef dengan potongan ayam yang juicy.',
                'price' => 46000,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGoreng?->id,
                'name' => 'Nasi Goreng Kecombrang',
                'description' => 'Perpaduan aroma smokey dan rasa kecombrang yang bikin candu.',
                'price' => 48000,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGoreng?->id,
                'name' => 'Nasi Goreng Kampung',
                'description' => 'Untuk yang suka nasi goreng agak manis, cocok banget.',
                'price' => 46000,
                'is_available' => true,
            ],
            [
                'category_id' => $nasiGoreng?->id,
                'name' => 'Nasi Goreng Udang',
                'description' => 'Perpaduan aroma smoky dan aroma udang yang menggugah selera.',
                'price' => 56000,
                'is_available' => true,
            ],

            // Kwetiau Goreng
            [
                'category_id' => $kwetiau?->id,
                'name' => 'Kwetiau Goreng Ayam',
                'description' => 'Kwetiau goreng ayam racikan chef dengan potongan ayam yang juicy.',
                'price' => 46000,
                'is_available' => true,
            ],
            [
                'category_id' => $kwetiau?->id,
                'name' => 'Kwetiau Goreng Bebek',
                'description' => 'Perpaduan gurihnya bebek dan lembutnya kwetiau, sedikit smokey.',
                'price' => 51000,
                'is_available' => true,
            ],
            [
                'category_id' => $kwetiau?->id,
                'name' => 'Kwetiau Goreng Udang',
                'description' => 'Perpaduan aroma smoky dan aroma udang yang menggugah selera.',
                'price' => 56000,
                'is_available' => true,
            ],

            // Mie Goreng
            [
                'category_id' => $mieGoreng?->id,
                'name' => 'Mie Goreng Ayam',
                'description' => 'Mie goreng ayam racikan chef dengan potongan ayam yang juicy.',
                'price' => 46000,
                'is_available' => true,
            ],
            [
                'category_id' => $mieGoreng?->id,
                'name' => 'Mie Goreng Udang',
                'description' => 'Perpaduan aroma smoky dan aroma udang yang menggugah selera.',
                'price' => 56000,
                'is_available' => true,
            ],

            // Roti Bakar
            [
                'category_id' => $rotiBakar?->id,
                'name' => 'Roti Bakar Kaya',
                'description' => 'Perpaduan manis selai kaya (srikaya) dan gurihnya butter, meleleh di mulut. Selai kaya racikan chef diolah sendiri di Bibek.',
                'price' => 30000,
                'is_available' => true,
            ],

            // Cemilan
            [
                'category_id' => $cemilan?->id,
                'name' => 'Cireng Bumbu Rujak',
                'description' => 'Cireng dan bumbunya diracik sendiri oleh chef handal Bibek72.',
                'price' => 33000,
                'is_available' => true,
            ],
            [
                'category_id' => $cemilan?->id,
                'name' => 'Pisang Goreng Oma',
                'description' => 'Pisang goreng renyah resep rumahan Oma.',
                'price' => 29000,
                'is_available' => true,
            ],
            [
                'category_id' => $cemilan?->id,
                'name' => 'Singkong Goreng Oma',
                'description' => 'Singkong goreng renyah resep rumahan Oma.',
                'price' => 29000,
                'is_available' => true,
            ],
            [
                'category_id' => $cemilan?->id,
                'name' => 'Kentang Goreng Bibek',
                'description' => 'Kentangnya diimpor dari Dieng, resep dari chef handal dan diolah sendiri di Bibek.',
                'price' => 35000,
                'is_available' => true,
            ],

            // Lauk
            [
                'category_id' => $lauk?->id,
                'name' => 'Cakalang Dabu-dabu',
                'description' => 'Cakalang suwir dengan sambal dabu-dabu segar khas Manado.',
                'price' => 33000,
                'is_available' => true,
            ],
            [
                'category_id' => $lauk?->id,
                'name' => 'Ayam Rempah Sambal Belacan',
                'description' => 'Ayam goreng rempah disajikan dengan sambal belacan.',
                'price' => 42000,
                'is_available' => true,
            ],
            [
                'category_id' => $lauk?->id,
                'name' => 'Cakalang Rica-rica',
                'description' => 'Cakalang dimasak dengan bumbu rica-rica pedas khas Manado.',
                'price' => 33000,
                'is_available' => true,
            ],

            // Ngopi
            [
                'category_id' => $ngopi?->id,
                'name' => 'Es Kopi Susu',
                'description' => 'Kopi susu segar andalan Bibek72.',
                'price' => 30000,
                'is_available' => true,
            ],

            // Spesial Bibek 72
            [
                'category_id' => $spesial?->id,
                'name' => 'Es Songkit',
                'description' => 'Minuman segar khas Bibek72 perpaduan jeruk kingkit dan es.',
                'price' => 33000,
                'is_available' => true,
            ],
            [
                'category_id' => $spesial?->id,
                'name' => 'Es Alpukat Cendol',
                'description' => 'Perpaduan alpukat lembut dengan cendol kenyal dan gula merah.',
                'price' => 36000,
                'is_available' => true,
            ],

            // Nge-Teh
            [
                'category_id' => $ngeTeh?->id,
                'name' => 'Es Thai Tea',
                'description' => 'Thai tea creamy dengan es segar.',
                'price' => 29000,
                'is_available' => true,
            ],
            [
                'category_id' => $ngeTeh?->id,
                'name' => 'Teh Tarik',
                'description' => 'Teh tarik creamy khas Melayu.',
                'price' => 29000,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $m) {
            if ($m['category_id']) {
                Menu::updateOrCreate(
                    ['name' => $m['name'], 'category_id' => $m['category_id']],
                    $m
                );
            }
        }
    }
}
